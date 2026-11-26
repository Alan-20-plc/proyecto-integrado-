<?php

namespace App\Http\Controllers;

use App\Models\ClienteContratante;
use App\Models\Difunto;
use App\Models\NotaHistorial;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChoferController extends Controller
{
    // ─── PASO 1: PANTALLA DE SELECCIÓN DE CARROZA ────────────────────────
    public function seleccionarVehiculo()
    {
        $vehiculos = Vehiculo::all();

        return view('chofer.seleccionar_vehiculo', compact('vehiculos'));
    }

    // ─── PASO 2: GUARDAR CARROZA ELEGIDA Y REPORTE INICIAL ───────────────
    public function asignarVehiculo(Request $request)
    {
        $request->validate([
            'vehiculo_id' => 'required',
            'novedades_iniciales' => 'nullable|string|max:500',
        ]);

        // Guardamos la carroza elegida en la sesión del turno actual
        session(['vehiculo_turno_id' => $request->vehiculo_id]);

        // Si el chofer reportó alguna falla o novedad inicial, lo dejamos registrado
        if ($request->filled('novedades_iniciales')) {
            $servicioActivo = ServicioFunerario::whereNotIn('estado', ['Concluido', 'completado', 'Finalizado'])->first();
            if ($servicioActivo) {
                NotaHistorial::create([
                    'servicio_id' => $servicioActivo->id,
                    'user_id' => Auth::id() ?? 1,
                    'descripcion' => 'Reporte inicial de vehículo (Vehículo #'.$request->vehiculo_id.'): '.$request->novedades_iniciales,
                ]);
            }
        }

        return redirect()->route('chofer.inicio')
            ->with('success', 'Jornada iniciada y vehículo asignado correctamente.');
    }

    // ─── INICIO: Agenda del día del chofer ───────────────────────────────
    public function inicio()
    {
        $currentUser = Auth::user() ?? User::first();

        if (! in_array($currentUser->rol, ['chofer', 'gerencia'])) {
            return redirect()->route('dashboard')->with('error', 'Acceso denegado.');
        }

        // Si es chofer y aún no selecciona qué carroza usará hoy, lo mandamos a elegirla primero
        if ($currentUser->rol === 'chofer' && ! session()->has('vehiculo_turno_id')) {
            return redirect()->route('chofer.seleccionar_vehiculo');
        }

        $serviciosHoy = ServicioFunerario::with(['difunto', 'vehiculo', 'cliente'])
            ->whereNotIn('estado', ['Concluido', 'completado', 'Finalizado'])
            ->when($currentUser->rol === 'chofer', function ($query) use ($currentUser) {
                $query->where(function ($q) use ($currentUser) {
                    $q->where('chofer_id', $currentUser->id)
                        ->orWhereNull('chofer_id')
                        ->orWhere('es_guardia_nocturna', true);
                });
            })
            ->orderBy('hora_salida')
            ->get();

        $serviciosFinalizadosHoy = ServicioFunerario::with(['difunto', 'vehiculo', 'cliente'])
            ->whereIn('estado', ['Concluido', 'completado', 'Finalizado'])
            ->whereDate('updated_at', today())
            ->when($currentUser->rol === 'chofer', function ($q) use ($currentUser) {
                $q->where('chofer_id', $currentUser->id);
            })
            ->latest('updated_at')
            ->get();

        $vehiculoSeleccionado = session('vehiculo_turno_id')
            ? Vehiculo::find(session('vehiculo_turno_id'))
            : null;

        // Permiso estricto de Don Renato: Solo se activa la opción de guardia nocturna si Don Renato le asignó el turno nocturno (o es Gerencia)
        $mostrarBotonNocturno = ($currentUser->turno_semanal === 'nocturno') || ($currentUser->esGerencia());

        return view('chofer.inicio', compact(
            'currentUser',
            'serviciosHoy',
            'serviciosFinalizadosHoy',
            'vehiculoSeleccionado',
            'mostrarBotonNocturno'
        ));
    }

    // ─── RUTA MÓVIL EN TERRENO ───────────────────────────────────────────
    public function index(Request $request)
    {
        $servicioId = $request->input('servicio_id');

        if ($servicioId) {
            $servicio = ServicioFunerario::with(['difunto', 'cliente', 'urna', 'vehiculo', 'chofer'])->findOrFail($servicioId);
        } else {
            $user = Auth::user();
            if ($user && $user->esChofer()) {
                $servicio = ServicioFunerario::with(['difunto', 'cliente', 'urna', 'vehiculo', 'chofer'])
                    ->where('chofer_id', $user->id)
                    ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])
                    ->first();
            } else {
                $servicio = null;
            }

            if (! $servicio) {
                $servicio = ServicioFunerario::with(['difunto', 'cliente', 'urna', 'vehiculo', 'chofer'])
                    ->where('folio', '#1045')
                    ->first() ?? ServicioFunerario::with(['difunto', 'cliente', 'urna', 'vehiculo', 'chofer'])->latest()->first();
            }
        }

        $todosLosServicios = ServicioFunerario::whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])->get();

        return view('chofer.movil', compact('servicio', 'todosLosServicios'));
    }

    // ─── INICIAR RECORRIDO Y AVISAR A LA FAMILIA ─────────────────────────
    public function iniciarRecorrido($id)
    {
        $servicio = ServicioFunerario::findOrFail($id);
        $servicio->estado = 'Traslado en curso';
        $servicio->save();

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? $servicio->chofer_id ?? 1,
            'descripcion' => 'Chofer inició el recorrido. La familia ha sido notificada mediante el sistema de seguimiento.',
        ]);

        return back()->with('success', 'Recorrido iniciado. La familia ha sido notificada en su seguimiento online.');
    }

    // ─── AVANCE DE ETAPAS (VELATORIO / CEMENTERIO / FINALIZADO) ──────────
    public function avanzarEtapa(Request $request, $id)
    {
        $servicio = ServicioFunerario::findOrFail($id);
        $nuevaEtapa = $request->input('etapa');

        if ($nuevaEtapa === 'velatorio') {
            $servicio->etapa_traslado = 'velatorio';
            $servicio->estado = 'Traslado en curso';
            $mensaje = 'Llegada a Velatorio confirmada.';
        } elseif ($nuevaEtapa === 'cementerio') {
            $servicio->etapa_traslado = 'cementerio';
            $servicio->estado = 'Traslado en curso';
            $mensaje = 'Llegada al Cementerio confirmada con éxito.';
        } elseif ($nuevaEtapa === 'completado') {
            $servicio->etapa_traslado = 'completado';
            $servicio->estado = 'Finalizado';

            if ($servicio->vehiculo) {
                $servicio->vehiculo->estado = 'Disponible';
                $servicio->vehiculo->save();
            }
            $mensaje = 'Traslado y servicio finalizado satisfactoriamente.';
        } else {
            $servicio->etapa_traslado = 'salida';
            $servicio->estado = 'Traslado en curso';
            $mensaje = 'Salida de casa central iniciada.';
        }

        $servicio->save();

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? $servicio->chofer_id ?? 1,
            'descripcion' => "Chofer en terreno reporta: {$mensaje}",
        ]);

        if ($nuevaEtapa === 'completado' || $request->input('redirigir_finalizado') == '1') {
            return redirect()->route('chofer.finalizado', $servicio->id)->with('success', $mensaje);
        }

        return back()->with('success', $mensaje);
    }

    // ─── FINALIZADO: Pantalla de cierre del traslado ─────────────────────
    public function finalizado($id)
    {
        $servicio = ServicioFunerario::with(['difunto', 'vehiculo', 'cliente'])->findOrFail($id);
        $currentUser = Auth::user() ?? User::first();

        $proximoServicio = ServicioFunerario::with(['difunto', 'vehiculo'])
            ->where('id', '!=', $servicio->id)
            ->whereNotIn('estado', ['Concluido', 'completado', 'Finalizado'])
            ->orderBy('hora_salida')
            ->first();

        return view('chofer.finalizado', compact('servicio', 'currentUser', 'proximoServicio'));
    }

    // ─── ALERTA DE CAMBIO A ÚLTIMO MOMENTO ──────────────────────────────
    public function alertaCambio($id)
    {
        $servicio = ServicioFunerario::findOrFail($id);

        $notaAlerta = 'ALERTA: Cambio de último momento reportado por chofer a las '.now()->format('H:i').' hrs.';

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? $servicio->chofer_id ?? 1,
            'descripcion' => $notaAlerta,
        ]);

        return redirect()->route('chofer.finalizado', $id)
            ->with('success', '⚠️ Alerta enviada a la secretaría. Se registró el cambio de último momento.');
    }

    // ─── PASO 5: REGISTRAR KILOMETRAJE / NOVEDAD Y VOLVER A HOJA DE RUTA ──
    public function cerrarServicio(Request $request, $id)
    {
        $servicio = ServicioFunerario::findOrFail($id);
        $servicio->estado = 'Finalizado';
        $servicio->etapa_traslado = 'completado';
        $servicio->save();

        if ($request->filled('kilometraje_final') && $servicio->vehiculo) {
            $servicio->vehiculo->kilometraje = (int) $request->kilometraje_final;
            $servicio->vehiculo->estado = 'Disponible';
            if ($request->filled('novedades_mecanicas')) {
                $servicio->vehiculo->notas_mantenimiento = $request->novedades_mecanicas;
            }
            $servicio->vehiculo->save();
        }

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? $servicio->chofer_id ?? 1,
            'descripcion' => 'Chofer cerró el servicio. Kilometraje final registrado: '.($request->kilometraje_final ?? 'No informado').'. Retorno a base confirmado.',
        ]);

        return redirect()->route('chofer.inicio')
            ->with('success', "Servicio {$servicio->folio} concluido exitosamente. Retornaste a tu Hoja de Ruta.");
    }

    // ─── FICHA EXPRESS DE RETIRO NOCTURNO (PERMISO DON RENATO) ──────────
    public function guardarRetiroNocturno(Request $request)
    {
        $request->validate([
            'difunto_nombre' => 'required|string|max:255',
            'lugar_retiro' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $telefono = $request->input('telefono_contacto') ?? $request->input('familiar_telefono') ?? 'Sin teléfono informado';
        $nombreFamiliar = $request->input('familiar_nombre') ?? 'Familiar de Contacto (Guardia Nocturna)';

        // 1. Generación de folio secuencial
        $nuevoFolio = ServicioFunerario::siguienteFolio();

        // 2. Registro de difunto
        $difunto = Difunto::create([
            'rut_difunto' => 'S/R-'.rand(100000, 999999),
            'nombre_completo' => $request->difunto_nombre,
            'fecha_fallecimiento' => today(),
            'credo' => 'Católico',
            'lugar_fallecimiento_tipo' => str_contains(strtoupper($request->lugar_retiro), 'HOSPITAL') ? 'Hospital' : 'Domicilio',
        ]);

        // 3. Registro preliminar de cliente
        $cliente = ClienteContratante::create([
            'rut' => 'S/R-'.rand(100000, 999999),
            'nombre_completo' => $nombreFamiliar,
            'telefono' => $telefono,
            'parentesco_habitual' => 'Familiar',
        ]);

        $urnaDefault = Urna::where('stock', '>', 0)->first() ?? Urna::first();
        $vehiculoId = session('vehiculo_turno_id') ?? Vehiculo::first()?->id;

        // 4. Servicio con pre-carga para la bitácora de Don Renato
        $servicio = ServicioFunerario::create([
            'folio' => $nuevoFolio,
            'cliente_id' => $cliente->id,
            'difunto_id' => $difunto->id,
            'urna_id' => $urnaDefault?->id ?? 1,
            'chofer_id' => $user?->id,
            'vehiculo_id' => $vehiculoId,
            'fecha_inicio' => now(),
            'hora_salida' => now()->format('H:i'),
            'direccion_velatorio' => $request->lugar_retiro,
            'estado' => 'Activo',
            'etapa_traslado' => 'salida',
            'es_guardia_nocturna' => true,
            'tipo_plan' => 'Servicio Completo AFP',
            'monto_total' => 1450000,
            'saldo_pendiente' => 1450000,
            'observaciones' => "[RETIRO NOCTURNO EXPRESS] Retirado de madrugada en: '{$request->lugar_retiro}'. Familiar: '{$nombreFamiliar}' ({$telefono}). Chofer de guardia: '{$user->name}'. Pendiente formalización a las 08:30 AM.",
        ]);

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => $user?->id ?? 1,
            'descripcion' => "🌙 [GUARDIA NOCTURNA 24/7] Chofer {$user->name} ingresó Retiro Nocturno para {$request->difunto_nombre} en '{$request->lugar_retiro}'. Registrado en bitácora de Don Renato.",
        ]);

        return redirect()->route('chofer.inicio')
            ->with('success', "🌙 Retiro nocturno de {$request->difunto_nombre} registrado con éxito (Folio {$nuevoFolio}). Quedó en la Bitácora de Don Renato para las 08:30 AM.");
    }
}
