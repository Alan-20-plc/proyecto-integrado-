<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\ClienteContratante;
use App\Models\Comprobante;
use App\Models\Difunto;
use App\Models\NotaHistorial;
use App\Models\PlantillaCondolencia;
use App\Models\SalaVelatoria;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use App\Rules\RutChileno;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpedienteController extends Controller
{
    private const PLANTILLAS_ESQUELA_INSTITUCIONALES = [
        'clasico_palomas',
        'solemne_dorado',
        'cruz_tradicional',
        'sobrio_laico',
    ];

    /**
     * Verificación de acceso a los expedientes.
     * Choferes y personal de taller no pueden acceder.
     */
    private function verificarAccesoExpedientes(): void
    {
        $user = Auth::user();

        abort_unless($user, 401, 'Debes iniciar sesión.');

        abort_if(
            $user->esChofer() || $user->esTaller(),
            403,
            'Acceso denegado: Los expedientes están restringidos al personal autorizado.'
        );
    }

    /**
     * Plantillas institucionales más los diseños gráficos configurados en Condolencias.
     *
     * @return array<int, array{clave: string, nombre: string, descripcion: string, adorno: string, tipo: string, tema_fondo: string, imagen_fondo_url: ?string}>
     */
    private function plantillasEsquelaDisponibles(): array
    {
        $institucionales = array_map(static function (string $clave): array {
            $difunto = new Difunto(['plantilla_esquela' => $clave]);
            $info = $difunto->plantilla_info;

            return [
                'clave' => $clave,
                'nombre' => $info['nombre'],
                'descripcion' => $info['subtitulo'],
                'adorno' => $info['adorno'],
                'tipo' => 'Institucional',
                'tema_fondo' => $clave,
                'imagen_fondo_url' => null,
            ];
        }, self::PLANTILLAS_ESQUELA_INSTITUCIONALES);

        $personalizadas = PlantillaCondolencia::query()
            ->orderByDesc('id')
            ->get()
            ->map(static fn (PlantillaCondolencia $plantilla): array => [
                'clave' => 'custom_'.$plantilla->id,
                'nombre' => $plantilla->nombre,
                'descripcion' => $plantilla->mensaje_predeterminado ?: 'Plantilla gráfica personalizada.',
                'adorno' => match ($plantilla->tema_fondo) {
                    'rosas_lirios' => '🌸',
                    'cielo_celestial' => '☁️',
                    'solemne_marino' => '✝️',
                    default => '🕊️',
                },
                'tipo' => 'Plantilla gráfica',
                'tema_fondo' => $plantilla->tema_fondo,
                'imagen_fondo_url' => $plantilla->imagen_fondo_url,
            ])
            ->all();

        return array_merge($institucionales, $personalizadas);
    }

    private function sincronizarPlantillaEsquela(
        Difunto $difunto,
        ServicioFunerario $servicio,
        string $plantillaKey,
        bool $actualizarFotografia = false
    ): void {
        $plantillaPersonalizada = null;
        if (preg_match('/^custom_([1-9][0-9]*)$/', $plantillaKey, $coincidencias) === 1) {
            $plantillaPersonalizada = PlantillaCondolencia::findOrFail((int) $coincidencias[1]);
        }

        $difunto->plantilla_esquela = $plantillaKey;
        $difunto->save();

        $libro = $servicio->libroCondolencias()->firstOrCreate([], [
            'codigo_qr_token' => 'CRISTO-REY-'.$servicio->id.'-'.Str::upper(Str::random(12)),
            'activo' => true,
        ]);
        $libro->fill([
            'plantilla_esquela' => $plantillaKey,
            'plantilla_condolencia_id' => $plantillaPersonalizada?->id,
            'esquela_fondo' => $plantillaPersonalizada?->imagen_fondo,
            'esquela_tema_fondo' => $plantillaPersonalizada?->tema_fondo ?: $plantillaKey,
            'esquela_color_acento' => $plantillaPersonalizada?->color_acento ?: match ($plantillaKey) {
                'solemne_dorado' => '#D4AF37',
                'cruz_tradicional' => '#162E4D',
                'sobrio_laico' => '#44403C',
                default => '#c5a059',
            },
        ]);

        if ($actualizarFotografia) {
            $libro->esquela_foto = null;
        }

        $libro->save();
    }

    /**
     * Listado general de expedientes.
     * Búsqueda histórica completa: incluye servicios activos, finalizados
     * y archivados (SoftDeletes). Busca por folio, RUT/nombre del contratante,
     * RUT/nombre del difunto y cementerio de destino.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user && ($user->esChofer() || $user->esTaller())) {
            $destino = $user->esChofer()
                ? 'chofer.movil'
                : 'inventario.index';

            return redirect()->route($destino)
                ->with('error', 'Acceso denegado: Los expedientes familiares están restringidos a Gerencia y Secretaría.');
        }

        $busqueda = trim((string) $request->input('buscar'));
        $busquedaRut = RutChileno::normalizar($busqueda);
        $estado = $request->input('estado');

        $servicios = ServicioFunerario::withTrashed()
            ->with([
                'cliente',
                'difunto',
                'urna',
                'vehiculo',
                'chofer',
            ])
            ->when($busqueda !== '', function ($query) use ($busqueda, $busquedaRut) {
                $query->where(function ($q) use ($busqueda, $busquedaRut) {

                    $q->where('folio', 'like', "%{$busqueda}%")

                        ->orWhereHas('cliente', function ($cliente) use ($busqueda, $busquedaRut) {
                            $cliente->whereRaw(
                                "LOWER(REPLACE(REPLACE(rut, '.', ''), ' ', '')) LIKE ?",
                                ["%{$busquedaRut}%"]
                            )
                                ->orWhere('nombre_completo', 'like', "%{$busqueda}%");
                        })

                        ->orWhereHas('difunto', function ($difunto) use ($busqueda, $busquedaRut) {
                            $difunto->withTrashed()
                                ->where(function ($d) use ($busqueda, $busquedaRut) {
                                    $d->whereRaw(
                                        "LOWER(REPLACE(REPLACE(rut_difunto, '.', ''), ' ', '')) LIKE ?",
                                        ["%{$busquedaRut}%"]
                                    )
                                        ->orWhere('nombre_completo', 'like', "%{$busqueda}%")
                                        ->orWhere('cementerio_destino', 'like', "%{$busqueda}%");
                                });
                        });
                });
            })
            ->when($estado, function ($query, $estado) {
                $query->where('estado', $estado);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Contador del archivo legal completo (incluye archivados)
        $totalHistorico = ServicioFunerario::withTrashed()->count();

        return view('expedientes.index', compact(
            'servicios',
            'busqueda',
            'estado',
            'totalHistorico'
        ));
    }

    /**
     * Formulario de creación de expedientes.
     */
    public function create()
    {
        $this->verificarAccesoExpedientes();

        $urnas = Urna::where('stock', '>', 0)->get();

        $vehiculos = Vehiculo::all();

        $salas = SalaVelatoria::all();

        $choferes = User::where('rol', 'chofer')->get();
        $plantillasEsquela = $this->plantillasEsquelaDisponibles();

        return view('expedientes.create', compact(
            'urnas',
            'vehiculos',
            'salas',
            'choferes',
            'plantillasEsquela'
        ));
    }

    /**
     * Registro de un nuevo expediente funerario.
     */
    public function store(Request $request)
    {
        $this->verificarAccesoExpedientes();

        $rutDifunto = $request->input('difunto_rut');
        if (is_string($rutDifunto)) {
            $request->merge(['difunto_rut' => RutChileno::normalizar($rutDifunto)]);
        }

        $rutCliente = $request->input('cliente_rut');
        if (is_string($rutCliente)) {
            $request->merge(['cliente_rut' => RutChileno::normalizar($rutCliente)]);
        }

        /*
         * 1. VALIDACIÓN DE DATOS
         */

        $plantillasEsquela = $this->plantillasEsquelaDisponibles();
        $clavesPlantillaEsquela = array_column($plantillasEsquela, 'clave');

        $validated = $request->validate([

            // Contratante
            'cliente_rut' => ['required', 'string', 'max:15', new RutChileno],
            'cliente_nombre' => 'required|string|max:255',
            'cliente_telefono' => 'required|string|max:30',
            'cliente_email' => 'nullable|email|max:255',
            'cliente_direccion' => 'nullable|string|max:255',
            'cliente_parentesco' => 'required|string|max:100',
            // Segundo Contacto de Emergencia / Respaldo
            'segundo_contacto_nombre' => 'nullable|string|max:255',
            'segundo_contacto_telefono' => 'nullable|string|max:30',
            'segundo_contacto_parentesco' => 'nullable|string|max:100',

            // Difunto
            'difunto_rut' => ['required', 'string', 'max:15', new RutChileno],
            'difunto_nombre' => 'required|string|max:255',
            'fecha_fallecimiento' => 'required|date',
            'credo' => 'required|string|max:100',
            'escolaridad' => 'nullable|string|max:100',
            'ultimo_oficio' => 'nullable|string|max:150',
            'lugar_fallecimiento_tipo' => 'nullable|string|max:100',
            'oficio_fiscalia' => 'nullable|string|max:100',
            'folio_seremi' => 'nullable|string|max:100',
            'nro_inscripcion_registro_civil' => 'nullable|string|max:100',
            'circunscripcion_registro_civil' => 'nullable|string|max:100',
            'lugar_culto' => 'nullable|string|max:255',
            'lider_espiritual' => 'nullable|string|max:255',
            'cementerio_destino' => 'required|string|max:255',
            'foto_difunto' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'plantilla_esquela' => ['nullable', 'string', Rule::in($clavesPlantillaEsquela)],

            // Cementerios: Municipal vs Privado (Parque) y Derechos/Suplidos
            'tipo_cementerio' => 'nullable|string|max:100',
            'tipo_sepultura' => 'nullable|string|max:150',
            'numero_orden_municipal' => 'nullable|string|max:100',
            'monto_derechos_cementerio' => 'nullable|numeric|min:0',
            'tiene_sepultura_propia' => 'nullable',
            'sector_sepultura' => 'nullable|string|max:150',
            'hora_limite_parque' => 'nullable|string|max:50',
            'estado_pago_cementerio' => 'nullable|string|max:100',

            // Logística
            'urna_id' => 'required|exists:urnas,id',
            'vehiculo_id' => 'nullable|exists:vehiculos,id',
            'sala_id' => 'nullable|exists:salas_velatorias,id',
            'chofer_id' => 'nullable|exists:users,id',
            'fecha_inicio' => 'required|date',
            'hora_salida' => 'required|string|max:20',
            'direccion_velatorio' => 'required|string|max:255',

            // Plan comercial y adicionales (alimentan el dashboard)
            'tipo_plan' => ['required', Rule::in(array_keys(config('funeraria.planes')))],
            'adicionales' => ['nullable', 'array'],
            'adicionales.*' => [Rule::in(array_keys(config('funeraria.adicionales')))],

            // Finanzas
            'monto_total' => 'required|numeric|min:0',
            'abono_inicial' => 'nullable|numeric|min:0|lte:monto_total',
            'medio_pago' => 'nullable|string|max:100',
            'institucion' => 'nullable|string|max:100',

            // Observaciones
            'observaciones' => 'nullable|string',

        ]);

        /*
         * 2. VALIDAR DISPONIBILIDAD DEL CHOFER
         */

        if (! empty($validated['chofer_id'])) {

            $choferAsignado = User::findOrFail($validated['chofer_id']);

            if ($choferAsignado->rol !== 'chofer') {
                return back()->withInput()->withErrors([
                    'chofer_id' => 'El usuario seleccionado no tiene el rol de chofer.',
                ]);
            }

            if (! $choferAsignado->estaDisponible()) {

                return back()->withInput()->withErrors([
                    'chofer_id' => "El conductor {$choferAsignado->name} no puede ser asignado: actualmente tiene registrado '{$choferAsignado->estado_disponibilidad}'.",
                ]);
            }
        }

        /*
         * 3. VALIDAR SOLAPAMIENTO DE HORARIOS
         */

        $conflicto = ServicioFunerario::validarSolapamiento(
            $validated['vehiculo_id'] ?? null,
            $validated['sala_id'] ?? null,
            $validated['fecha_inicio']
        );

        if ($conflicto) {
            return back()->withInput()->withErrors([
                'vehiculo_id' => $conflicto,
            ]);
        }

        /*
         * 4. TRANSACCIÓN DE BASE DE DATOS
         */

        try {

            $servicio = DB::transaction(function () use ($validated, $request) {

                /*
                 * INVENTARIO: BLOQUEAR Y DESCONTAR URNA
                 */

                $urna = Urna::where('id', $validated['urna_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($urna->stock <= 0) {
                    throw new \RuntimeException(
                        "Stock insuficiente para la urna {$urna->nombre_modelo}."
                    );
                }

                if (! $urna->descontarStock()) {
                    throw new \RuntimeException(
                        'No fue posible descontar el stock de la urna seleccionada.'
                    );
                }

                /*
                 * CLIENTE CONTRATANTE
                 */

                $cliente = ClienteContratante::where('rut', $validated['cliente_rut'])->first()
                    ?? ClienteContratante::conRutEquivalente($validated['cliente_rut'])->first()
                    ?? new ClienteContratante;

                $cliente->fill([
                    'rut' => $validated['cliente_rut'],
                    'nombre_completo' => $validated['cliente_nombre'],
                    'telefono' => $validated['cliente_telefono'],
                    'email' => $validated['cliente_email'] ?? null,
                    'direccion' => $validated['cliente_direccion'] ?? null,
                    'parentesco_habitual' => $validated['cliente_parentesco'],
                ])->save();

                /*
                 * REGISTRO DEL DIFUNTO
                 * Se busca incluyendo archivados. Si el RUT ya existía y estaba
                 * archivado, se restaura en vez de duplicarlo o fallar.
                 */

                $difunto = Difunto::withTrashed()
                    ->where('rut_difunto', $validated['difunto_rut'])
                    ->first();

                if (! $difunto) {
                    $difunto = Difunto::withTrashed()
                        ->conRutEquivalente($validated['difunto_rut'])
                        ->first();
                }

                if (! $difunto) {
                    $difunto = new Difunto(['rut_difunto' => $validated['difunto_rut']]);
                }

                if ($difunto->trashed()) {
                    $difunto->restore();
                }

                $difunto->fill([
                    'rut_difunto' => $validated['difunto_rut'],
                    'nombre_completo' => $validated['difunto_nombre'],
                    'fecha_fallecimiento' => $validated['fecha_fallecimiento'],
                    'credo' => $validated['credo'],
                    'escolaridad' => $validated['escolaridad'] ?? null,
                    'ultimo_oficio' => $validated['ultimo_oficio'] ?? null,
                    'lugar_fallecimiento_tipo' => $validated['lugar_fallecimiento_tipo'] ?? null,
                    'oficio_fiscalia' => $validated['oficio_fiscalia'] ?? null,
                    'folio_seremi' => $validated['folio_seremi'] ?? null,
                    'lugar_culto' => $validated['lugar_culto'] ?? null,
                    'lider_espiritual' => $validated['lider_espiritual'] ?? null,
                    'cementerio_destino' => $validated['cementerio_destino'],
                    'plantilla_esquela' => $validated['plantilla_esquela'] ?? 'clasico_palomas',
                ]);

                // Procesar fotografía del fallecido si se adjuntó
                if ($request->hasFile('foto_difunto') && $request->file('foto_difunto')->isValid()) {
                    $fotoPath = $request->file('foto_difunto')->store('images/difuntos', 'public');
                    if (! $fotoPath) {
                        throw new \RuntimeException('No fue posible guardar la fotografía del fallecido.');
                    }

                    $difunto->foto_difunto = "storage/{$fotoPath}";
                }

                $difunto->save();

                /*
                 * GENERACIÓN DE FOLIO SECUENCIAL
                 * withTrashed(): si el último servicio está archivado,
                 * el folio no se repite.
                 */

                ServicioFunerario::withTrashed()
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                $nuevoFolio = ServicioFunerario::siguienteFolio();

                /*
                 * CÁLCULO FINANCIERO
                 */

                $montoTotal = (float) $validated['monto_total'];

                $abonoInicial = (float) ($validated['abono_inicial'] ?? 0);

                $saldoPendiente = round(
                    max(0, $montoTotal - $abonoInicial),
                    2
                );

                /*
                 * CREACIÓN DEL SERVICIO FUNERARIO
                 */

                $servicio = ServicioFunerario::create([

                    'folio' => $nuevoFolio,

                    'cliente_id' => $cliente->id,

                    'difunto_id' => $difunto->id,

                    'urna_id' => $urna->id,

                    'vehiculo_id' => $validated['vehiculo_id'] ?? null,

                    'sala_id' => $validated['sala_id'] ?? null,

                    'chofer_id' => $validated['chofer_id'] ?? null,

                    'fecha_inicio' => $validated['fecha_inicio'],

                    'hora_salida' => $validated['hora_salida'],

                    'direccion_velatorio' => $validated['direccion_velatorio'],

                    'etapa_traslado' => 'salida',

                    'estado' => 'Activo',

                    'tipo_plan' => $validated['tipo_plan'],

                    'adicionales' => $validated['adicionales'] ?? [],

                    'monto_total' => $montoTotal,

                    'saldo_pendiente' => $saldoPendiente,

                    'observaciones' => $validated['observaciones'] ?? null,

                    // Cementerios: Municipal vs Privado (Parque) y Derechos/Suplidos
                    'tipo_cementerio' => $validated['tipo_cementerio'] ?? 'Municipal',
                    'nombre_cementerio' => $validated['cementerio_destino'] ?? null,
                    'tipo_sepultura' => $validated['tipo_sepultura'] ?? null,
                    'numero_orden_municipal' => $validated['numero_orden_municipal'] ?? null,
                    'monto_derechos_cementerio' => (float) ($validated['monto_derechos_cementerio'] ?? 0),
                    'tiene_sepultura_propia' => ! empty($validated['tiene_sepultura_propia']),
                    'sector_sepultura' => $validated['sector_sepultura'] ?? null,
                    'hora_limite_parque' => $validated['hora_limite_parque'] ?? null,
                    'estado_pago_cementerio' => $validated['estado_pago_cementerio'] ?? 'Pendiente',

                    // Segundo Contacto y Registro Civil
                    'segundo_contacto_nombre' => $validated['segundo_contacto_nombre'] ?? null,
                    'segundo_contacto_telefono' => $validated['segundo_contacto_telefono'] ?? null,
                    'segundo_contacto_parentesco' => $validated['segundo_contacto_parentesco'] ?? null,
                    'nro_inscripcion_registro_civil' => $validated['nro_inscripcion_registro_civil'] ?? null,
                    'circunscripcion_registro_civil' => $validated['circunscripcion_registro_civil'] ?? 'Temuco',

                ]);

                $this->sincronizarPlantillaEsquela(
                    $difunto,
                    $servicio,
                    $validated['plantilla_esquela'] ?? 'clasico_palomas',
                    $request->hasFile('foto_difunto')
                );

                /*
                 * REGISTRO DE ABONO INICIAL
                 */

                if ($abonoInicial > 0) {

                    $abono = Abono::create([

                        'servicio_id' => $servicio->id,

                        'monto' => $abonoInicial,

                        'medio_pago' => $validated['medio_pago'] ?? 'Efectivo',

                        'institucion' => $validated['institucion'] ?? null,

                        'saldo_restante' => $saldoPendiente,

                        'fecha_abono' => now(),

                        'registrado_por' => Auth::id(),

                        'notas' => 'Abono inicial / Aporte previsional en apertura de expediente.',

                    ]);

                    /*
                     * GENERACIÓN DE COMPROBANTE
                     */

                    Comprobante::create([

                        'servicio_id' => $servicio->id,

                        'abono_id' => $abono->id,

                        'numero_comprobante' => 'REC-'.date('Y').'-'.
                            str_pad($servicio->id, 5, '0', STR_PAD_LEFT),

                        'fecha_emision' => now(),

                        'monto' => $abonoInicial,

                        'detalle' => "Comprobante de ingreso inicial - Expediente {$nuevoFolio}",

                    ]);
                }

                /*
                 * HISTORIAL DEL EXPEDIENTE (con ID único del ataúd y plan)
                 */

                NotaHistorial::create([

                    'servicio_id' => $servicio->id,

                    'user_id' => Auth::id(),

                    'descripcion' => "Expediente {$nuevoFolio} aperturado exitosamente. Plan: {$validated['tipo_plan']}. Urna asignada: {$urna->nombre_modelo} (ID {$urna->codigo_unico}). Stock actualizado correctamente.",

                ]);

                return $servicio;

            }, 3);

            /*
             * 5. CONFIRMACIÓN DEL REGISTRO
             */

            return redirect()
                ->route('expedientes.show', $servicio->id)
                ->with(
                    'success',
                    "¡Expediente {$servicio->folio} creado correctamente! Stock actualizado, datos registrados, abono procesado y logística programada."
                );

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'No fue posible registrar el expediente. Verifica los datos e inténtalo nuevamente. Si el problema continúa, revisa los registros del sistema.',
                ]);
        }
    }

    /**
     * Visualización del expediente.
     * withTrashed(): se puede abrir un expediente archivado
     * desde el buscador histórico.
     */
    public function show($id)
    {
        $this->verificarAccesoExpedientes();

        $servicio = ServicioFunerario::withTrashed()->with([

            'cliente',
            'difunto',
            'urna',
            'vehiculo',
            'sala',
            'chofer',
            'abonos.usuario',
            'comprobantes',
            'libroCondolencias.mensajes',
            'libroCondolencias.plantillaCondolencia',
            'notasHistorial.usuario',

        ])->findOrFail($id);

        $choferes = User::where('rol', 'chofer')->get();

        $vehiculos = Vehiculo::all();
        $plantillasEsquela = $this->plantillasEsquelaDisponibles();

        return view('expedientes.show', compact(
            'servicio',
            'choferes',
            'vehiculos',
            'plantillasEsquela'
        ));
    }

    /**
     * Archiva un expediente (borrado lógico).
     * Nunca elimina datos físicos: solo marca deleted_at y deja constancia
     * en el historial. Solo Gerencia puede hacerlo.
     */
    public function destroy($id)
    {
        $this->verificarAccesoExpedientes();

        abort_unless(Auth::user()->esGerencia(), 403, 'Solo Gerencia puede archivar expedientes.');

        $servicio = ServicioFunerario::findOrFail($id);

        DB::transaction(function () use ($servicio) {

            NotaHistorial::create([
                'servicio_id' => $servicio->id,
                'user_id' => Auth::id(),
                'descripcion' => "Expediente {$servicio->folio} archivado por ".Auth::user()->name.'. Los datos se conservan como respaldo legal.',
            ]);

            $servicio->delete(); // SoftDeletes: solo marca deleted_at
        });

        return redirect()
            ->route('expedientes.index')
            ->with('success', "Expediente {$servicio->folio} archivado. Sigue disponible en el historial.");
    }

    /**
     * Actualiza la etapa operativa del servicio funerario (Línea de Tiempo).
     * Registra en NotaHistorial la fecha, hora y usuario responsable.
     */
    public function actualizarEtapaServicio(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $etapasValidas = array_keys(ServicioFunerario::etapasServicio());

        $request->validate([
            'etapa_servicio' => ['required', Rule::in($etapasValidas)],
            'observacion' => 'nullable|string|max:500',
        ]);

        $servicio = ServicioFunerario::withTrashed()->findOrFail($id);
        $etapaAnterior = $servicio->etapa_servicio ?: 'Ingreso';
        $nuevaEtapa = $request->etapa_servicio;

        DB::transaction(function () use ($servicio, $etapaAnterior, $nuevaEtapa, $request) {
            $servicio->etapa_servicio = $nuevaEtapa;

            // Sincronizar estado operativo general
            if ($nuevaEtapa === 'Cerrado') {
                $servicio->estado = 'Finalizado';
                $servicio->etapa_traslado = 'completado';
            } elseif ($nuevaEtapa === 'Velatorio') {
                $servicio->estado = 'En velatorio';
                $servicio->etapa_traslado = 'velatorio';
            } elseif (in_array($nuevaEtapa, ['Retiro/Traslado', 'Sepultación'])) {
                $servicio->estado = 'Traslado en curso';
                $servicio->etapa_traslado = $nuevaEtapa === 'Sepultación' ? 'cementerio' : 'salida';
            } else {
                $servicio->estado = 'Activo';
            }

            $servicio->save();

            $usuario = Auth::user();
            $detalleObs = $request->observacion ? " - Obs: {$request->observacion}" : '';
            $descripcionHistorial = "Avance de etapa operativa: De '{$etapaAnterior}' a '{$nuevaEtapa}'. Registrado por {$usuario->name} ({$usuario->cargo}) el ".now()->format('d/m/Y H:i')." hrs{$detalleObs}.";

            NotaHistorial::create([
                'servicio_id' => $servicio->id,
                'user_id' => $usuario->id,
                'descripcion' => $descripcionHistorial,
            ]);
        });

        return back()->with('success', "Etapa del servicio actualizada exitosamente a '{$nuevaEtapa}'. Registrado en el historial inmutable.");
    }

    /**
     * Subida de documentos obligatorios para el checklist legal.
     */
    public function subirDocumento(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $request->validate([
            'tipo_documento' => 'required|in:doc_certificado_medico,doc_inscripcion_civil,doc_pase_sepultacion,doc_autorizacion_traslado',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $servicio = ServicioFunerario::withTrashed()->findOrFail($id);

        $tipoDoc = $request->tipo_documento;
        $file = $request->file('archivo');

        $directorioDestino = public_path('documentos/'.$servicio->id);
        if (! file_exists($directorioDestino)) {
            mkdir($directorioDestino, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $nombreArchivo = $tipoDoc.'_'.time().'.'.$extension;
        $file->move($directorioDestino, $nombreArchivo);

        $rutaRelativa = 'documentos/'.$servicio->id.'/'.$nombreArchivo;
        $servicio->{$tipoDoc} = $rutaRelativa;
        $servicio->save();

        $titulos = [
            'doc_certificado_medico' => 'Certificado Médico de Defunción',
            'doc_inscripcion_civil' => 'Inscripción Registro Civil',
            'doc_pase_sepultacion' => 'Pase de Sepultación',
            'doc_autorizacion_traslado' => 'Autorización de Traslado Sanitario',
        ];
        $nombreDoc = $titulos[$tipoDoc] ?? $tipoDoc;

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id(),
            'descripcion' => "Documento legal adjuntado: [{$nombreDoc}]. Archivo respaldado: {$nombreArchivo} por ".Auth::user()->name.' el '.now()->format('d/m/Y H:i').' hrs.',
        ]);

        return back()->with('success', "Documento '{$nombreDoc}' adjuntado correctamente al expediente.");
    }

    /**
     * Consulta de cliente mediante RUT.
     */
    public function consultarRut(Request $request)
    {
        $this->verificarAccesoExpedientes();

        $rut = $request->input('rut');
        if (is_string($rut)) {
            $request->merge(['rut' => RutChileno::normalizar($rut)]);
        }

        $validated = $request->validate([
            'rut' => ['required', 'string', 'max:15', new RutChileno],
        ]);

        $rut = $validated['rut'];

        $cliente = ClienteContratante::with([
            'servicios' => fn ($q) => $q->withTrashed(), // historial completo
            'servicios.difunto',
        ])
            ->conRutEquivalente($rut)
            ->first();

        if ($cliente) {

            return response()->json([

                'encontrado' => true,

                'cliente' => $cliente,

                'historial_servicios' => $cliente->servicios,

            ]);
        }

        return response()->json([
            'encontrado' => false,
        ]);
    }

    /**
     * Generación de contrato / Orden de Servicio PDF.
     */
    public function generarContratoPDF($id)
    {
        $this->verificarAccesoExpedientes();

        $servicio = ServicioFunerario::withTrashed()->with([

            'cliente',
            'difunto',
            'urna',
            'vehiculo',
            'sala',

        ])->findOrFail($id);

        $pdf = Pdf::loadView(
            'expedientes.contrato_pdf',
            compact('servicio')
        );

        return $pdf->download(
            'Orden_Servicio_'.$servicio->folio.'.pdf'
        );
    }

    /**
     * Hoja de medidas técnicas para el cementerio.
     */
    public function generarHojaMedidasPDF($id)
    {
        $this->verificarAccesoExpedientes();

        $servicio = ServicioFunerario::withTrashed()->with([

            'cliente',
            'difunto',
            'urna',
            'vehiculo',
            'chofer',

        ])->findOrFail($id);

        abort_unless($servicio->urna, 404, 'Este expediente no tiene urna asignada.');

        $fosa = $servicio->urna->fosa_recomendada;

        $pdf = Pdf::loadView(
            'expedientes.hoja_medidas_pdf',
            compact('servicio', 'fosa')
        );

        return $pdf->download(
            'Hoja_Medidas_Panteonero_'.$servicio->folio.'.pdf'
        );
    }

    /**
     * Registro y actualización de costos de proveedores para cálculo de utilidad real
     */
    public function actualizarCostos(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $validated = $request->validate([
            'costo_urna' => 'required|numeric|min:0',
            'costo_cementerio_crematorio' => 'required|numeric|min:0',
            'costo_flores' => 'required|numeric|min:0',
            'costo_otros_proveedores' => 'required|numeric|min:0',
        ]);

        $servicio = ServicioFunerario::withTrashed()->findOrFail($id);
        $servicio->update($validated);

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? 1,
            'descripcion' => 'Costos de proveedores actualizados por '.Auth::user()->name.'. Costo total: $'.number_format($servicio->costo_total_operativo, 0, ',', '.').' | Utilidad Neta Real: $'.number_format($servicio->utilidad_neta, 0, ',', '.').' ('.$servicio->margen_utilidad_porcentaje.'% margen).',
        ]);

        return back()->with('success', "Costos operativos y utilidad neta actualizados correctamente para el folio {$servicio->folio}.");
    }

    /**
     * Gestión de Cementerio (Municipal vs Privado/Parque), Aranceles y Suplidos.
     */
    public function actualizarCementerio(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $validated = $request->validate([
            'tipo_cementerio' => 'required|in:Municipal,Privado - Parque',
            'nombre_cementerio' => 'required|string|max:255',
            'tipo_sepultura' => 'nullable|string|max:150',
            'numero_orden_municipal' => 'nullable|string|max:100',
            'monto_derechos_cementerio' => 'required|numeric|min:0',
            'tiene_sepultura_propia' => 'nullable',
            'sector_sepultura' => 'nullable|string|max:150',
            'hora_limite_parque' => 'nullable|string|max:50',
            'estado_pago_cementerio' => 'required|string|max:100',
            'comprobante_archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $servicio = ServicioFunerario::withTrashed()->findOrFail($id);

        $datosUpdate = [
            'tipo_cementerio' => $validated['tipo_cementerio'],
            'nombre_cementerio' => $validated['nombre_cementerio'],
            'tipo_sepultura' => $validated['tipo_sepultura'] ?? null,
            'numero_orden_municipal' => $validated['numero_orden_municipal'] ?? null,
            'monto_derechos_cementerio' => (float) $validated['monto_derechos_cementerio'],
            'tiene_sepultura_propia' => ! empty($validated['tiene_sepultura_propia']),
            'sector_sepultura' => $validated['sector_sepultura'] ?? null,
            'hora_limite_parque' => $validated['hora_limite_parque'] ?? null,
            'estado_pago_cementerio' => $validated['estado_pago_cementerio'],
        ];

        // Manejo de archivo adjunto de comprobante / orden de ingreso
        if ($request->hasFile('comprobante_archivo')) {
            $file = $request->file('comprobante_archivo');
            $dir = public_path('documentos/'.$servicio->id);
            if (! file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = $file->getClientOriginalExtension();
            $fileName = 'comprobante_cementerio_'.time().'.'.$ext;
            $file->move($dir, $fileName);
            $datosUpdate['comprobante_cementerio'] = 'documentos/'.$servicio->id.'/'.$fileName;
        }

        $servicio->update($datosUpdate);

        // Sincronizar destino en el difunto para concordancia en toda la app
        if ($servicio->difunto) {
            $servicio->difunto->update([
                'cementerio_destino' => $validated['nombre_cementerio'],
            ]);
        }

        $tipoDesc = $validated['tipo_cementerio'] === 'Municipal'
            ? "Cementerio Municipal (Orden #{$validated['numero_orden_municipal']})"
            : "Cementerio Privado / Parque (Llegada: {$validated['hora_limite_parque']})";

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? 1,
            'descripcion' => 'Trámite de Cementerio actualizado por '.(Auth::user()?->name ?? 'Gerencia').": {$tipoDesc} - Derechos / Suplido: $".number_format($validated['monto_derechos_cementerio'], 0, ',', '.')." [{$validated['estado_pago_cementerio']}].",
        ]);

        return back()->with('success', 'Datos del trámite de cementerio y derechos de sepultación actualizados con éxito.');
    }

    /**
     * Actualizar fotografía del difunto y boceto/plantilla de esquela conmemorativa.
     */
    public function actualizarEsquela(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $plantillasEsquela = $this->plantillasEsquelaDisponibles();
        $clavesPlantillaEsquela = array_column($plantillasEsquela, 'clave');

        $validated = $request->validate([
            'plantilla_esquela' => ['required', 'string', Rule::in($clavesPlantillaEsquela)],
            'foto_difunto' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $servicio = ServicioFunerario::withTrashed()->with('difunto')->findOrFail($id);
        $difunto = $servicio->difunto;

        if (! $difunto) {
            return back()->with('error', 'No se encontró el registro del difunto asociado a este expediente.');
        }

        $fotoSubida = false;
        if ($request->hasFile('foto_difunto') && $request->file('foto_difunto')->isValid()) {
            $fotoPath = $request->file('foto_difunto')->store('images/difuntos', 'public');
            if (! $fotoPath) {
                throw new \RuntimeException('No fue posible guardar la fotografía del fallecido.');
            }

            $difunto->foto_difunto = "storage/{$fotoPath}";
            $fotoSubida = true;
        }

        DB::transaction(function () use ($difunto, $servicio, $validated, $fotoSubida): void {
            $this->sincronizarPlantillaEsquela(
                $difunto,
                $servicio,
                $validated['plantilla_esquela'],
                $fotoSubida
            );
        });

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? 1,
            'descripcion' => "Boceto de esquela conmemorativa actualizado a [{$difunto->plantilla_info['nombre']}]".($request->hasFile('foto_difunto') ? ' con nueva fotografía del fallecido.' : '.'),
        ]);

        return back()->with('success', 'Boceto conmemorativo y fotografía del difunto actualizados exitosamente.');
    }

    /**
     * Anulación formal de expediente con motivo escrito obligatorio (Auditoría y SoftDeletes).
     */
    public function anularExpediente(Request $request, $id)
    {
        $this->verificarAccesoExpedientes();

        $request->validate([
            'motivo_anulacion' => 'required|string|min:8|max:1000',
        ]);

        $servicio = ServicioFunerario::findOrFail($id);
        $user = Auth::user();

        $servicio->estado = 'Cancelado';
        $servicio->motivo_anulacion = $request->motivo_anulacion;
        $servicio->save();

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => $user->id,
            'descripcion' => "⚠️ [ANULACIÓN OFICIAL] Expediente {$servicio->folio} anulado por {$user->name}. Motivo escrito: \"{$request->motivo_anulacion}\". Registro conservado en archivo inmutable.",
        ]);

        // Borrado lógico para cumplir con no-repudio y auditoría legal
        $servicio->delete();

        return redirect()->route('expedientes.index')
            ->with('success', "Expediente {$servicio->folio} anulado y archivado. El motivo ha quedado registrado en la bitácora inmutable.");
    }
}
