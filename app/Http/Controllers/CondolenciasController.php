<?php

namespace App\Http\Controllers;

use App\Models\Difunto;
use App\Models\LibroCondolencias;
use App\Models\MensajeCondolencia;
use App\Models\PlantillaCondolencia;
use App\Models\ServicioFunerario;
use App\Rules\RutChileno;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CondolenciasController extends Controller
{
    /**
     * Módulo interno: Formatos de Condolencias con 6 plantillas, foto del fallecido,
     * plantillas personalizadas y exportación PDF.
     */
    public function index()
    {
        $expedientes = ServicioFunerario::with(['difunto', 'sala', 'libroCondolencias'])
            ->orderByDesc('id')
            ->get();

        $expedientesJson = $expedientes->map(function ($srv) {
            $dif = $srv->difunto;
            $velorio = $srv->direccion_velatorio ?: ($srv->sala ? ('Sala Velatoria '.$srv->sala->nombre.' - Calle Blanco Encalada #840, Temuco') : 'Casa Central Funeraria Cristo Rey, Temuco');
            $fechaFuneral = $srv->fecha_inicio ? $srv->fecha_inicio->format('d/m/Y') : '';
            if ($srv->hora_salida) {
                $fechaFuneral = trim($fechaFuneral.' · '.substr((string) $srv->hora_salida, 0, 5).' hrs');
            }
            $cementerio = $srv->nombre_cementerio ?: ($dif->cementerio_destino ?? '');

            return [
                'id' => $srv->id,
                'folio' => $srv->folio,
                'rut' => $dif->rut_difunto ?? '',
                'nombre' => $dif->nombre_completo ?? '',
                'fecha_fallecimiento' => $dif && $dif->fecha_fallecimiento ? $dif->fecha_fallecimiento->format('d/m/Y') : '',
                'fecha_fallecimiento_iso' => $dif && $dif->fecha_fallecimiento ? $dif->fecha_fallecimiento->format('Y-m-d') : '',
                'velorio' => $velorio,
                'funeral' => $fechaFuneral,
                'cementerio' => $cementerio,
                'foto_url' => $dif && $dif->foto_difunto ? $dif->foto_url : '',
                'hora_salida' => substr(trim(preg_replace('/(?:\s*hrs?\.?)+$/i', '', (string) $srv->hora_salida) ?? ''), 0, 5),
                'plantilla_esquela' => $srv->libroCondolencias?->plantilla_esquela,
                'esquela_titulo' => $srv->libroCondolencias?->esquela_titulo,
                'esquela_dedicatoria' => $srv->libroCondolencias?->esquela_dedicatoria,
                'esquela_foto_url' => $srv->libroCondolencias?->esquela_foto ? Storage::disk('public')->url($srv->libroCondolencias->esquela_foto) : '',
                'plantilla_condolencia_id' => $srv->libroCondolencias?->plantilla_condolencia_id,
                'esquela_marco_foto' => $srv->libroCondolencias?->esquela_marco_foto,
                'plantilla_grafica' => $srv->libroCondolencias?->plantilla_condolencia_id
                    ? 'custom_'.$srv->libroCondolencias->plantilla_condolencia_id
                    : 'palomas',
                'esquela_lugar_velacion' => $srv->libroCondolencias?->esquela_lugar_velacion,
                'esquela_hora_salida' => $srv->libroCondolencias?->esquela_hora_salida,
                'esquela_destino_final' => $srv->libroCondolencias?->esquela_destino_final,
                'esquela_fecha_nacimiento' => $srv->libroCondolencias?->esquela_fecha_nacimiento,
                'esquela_fecha_fallecimiento' => $srv->libroCondolencias?->esquela_fecha_fallecimiento,
                'esquela_ajustes' => $srv->libroCondolencias?->esquela_ajustes,
            ];
        })->filter(fn ($e) => $e['nombre'] !== '')->values();

        $plantillasPersonalizadas = PlantillaCondolencia::orderByDesc('id')->get();
        $temasFondo = PlantillaCondolencia::TEMAS_FONDO;

        return view('condolencias.index', compact(
            'expedientes',
            'expedientesJson',
            'plantillasPersonalizadas',
            'temasFondo'
        ));
    }

    public function guardarEsquela(Request $request)
    {
        $rutFallecido = $request->input('rut_fallecido');
        if (is_string($rutFallecido)) {
            $request->merge(['rut_fallecido' => RutChileno::normalizar($rutFallecido)]);
        }

        $reglasRut = $request->filled('servicio_id')
            ? ['nullable', 'string', 'max:15']
            : ['required', 'string', 'max:15', new RutChileno];

        $validated = $request->validate([
            'servicio_id' => 'nullable|integer|exists:servicios_funerarios,id',
            'rut_fallecido' => $reglasRut,
            'nombre_fallecido' => 'required|string|max:255',
            'fecha_fallecimiento_expediente' => 'nullable|required_without:servicio_id|date|before_or_equal:today',
            'esquela_titulo' => 'nullable|string|max:180',
            'esquela_dedicatoria' => 'nullable|string|max:1500',
            'esquela_foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'esquela_lugar_velacion' => 'nullable|string|max:255',
            'esquela_hora_salida' => 'nullable|string|max:80',
            'esquela_destino_final' => 'nullable|string|max:255',
            'esquela_fecha_nacimiento' => 'nullable|string|max:60',
            'esquela_fecha_fallecimiento' => 'nullable|string|max:60',
            'plantilla' => ['required', 'string', 'max:80', 'regex:/^(palomas|custom_[1-9][0-9]*)$/'],
            'marco_foto' => 'required|string|in:circular_dorado,ovalado_clasico,sin_foto',
            'foto_tamano' => 'nullable|integer|between:80,260',
            'foto_offset_x' => 'nullable|integer|between:-120,120',
            'foto_offset_y' => 'nullable|integer|between:-120,120',
            'foto_zoom' => 'nullable|numeric|between:1,2.5',
            'foto_pos_x' => 'nullable|integer|between:0,100',
            'foto_pos_y' => 'nullable|integer|between:0,100',
            'foto_sin_borde' => 'nullable|boolean',
            'fechas_y' => 'nullable|integer|between:-150,150',
            'fechas_size' => 'nullable|integer|between:9,20',
            'nombre_y' => 'nullable|integer|between:-150,150',
            'nombre_size' => 'nullable|integer|between:22,58',
            'caja_y' => 'nullable|integer|between:-150,150',
            'caja_size' => 'nullable|integer|between:9,18',
            'caja_sin_fondo' => 'nullable|boolean',
            'ocultar_encabezado' => 'nullable|boolean',
        ]);

        $plantillaKey = $validated['plantilla'];

        $plantillaGrafica = null;
        if (str_starts_with($validated['plantilla'], 'custom_')) {
            $plantillaGrafica = PlantillaCondolencia::find((int) substr($validated['plantilla'], 7));
            if (! $plantillaGrafica) {
                return back()->withErrors(['plantilla' => 'Seleccione una plantilla gráfica disponible.'])->withInput();
            }
        }

        $servicioId = $validated['servicio_id'] ?? null;
        if (! $servicioId && Difunto::withTrashed()
            ->whereNotNull('rut_difunto')
            ->conRutEquivalente($validated['rut_fallecido'])
            ->exists()) {
            return back()->withErrors([
                'rut_fallecido' => 'Ya existe un expediente asociado a ese RUT. Seleccione el expediente existente en el paso 3.',
            ])->withInput();
        }

        $destinoFinal = trim((string) ($validated['esquela_destino_final'] ?? ''));
        $lugarVelacion = trim((string) ($validated['esquela_lugar_velacion'] ?? ''));
        $lugarVelacion = $lugarVelacion ?: 'Casa Central Funeraria Cristo Rey, Temuco';
        $horaSalida = trim((string) ($validated['esquela_hora_salida'] ?? ''));
        $horaSalida = trim(preg_replace('/(?:\s*hrs?\.?)+$/i', '', $horaSalida) ?? $horaSalida);
        $ajustesEsquela = [
            'foto_tamano' => (int) ($validated['foto_tamano'] ?? 130),
            'foto_offset_x' => (int) ($validated['foto_offset_x'] ?? 0),
            'foto_offset_y' => (int) ($validated['foto_offset_y'] ?? 0),
            'foto_zoom' => (float) ($validated['foto_zoom'] ?? 1),
            'foto_pos_x' => (int) ($validated['foto_pos_x'] ?? 50),
            'foto_pos_y' => (int) ($validated['foto_pos_y'] ?? 50),
            'foto_sin_borde' => $request->boolean('foto_sin_borde'),
            'fechas_y' => (int) ($validated['fechas_y'] ?? 0),
            'fechas_size' => (int) ($validated['fechas_size'] ?? 11),
            'nombre_y' => (int) ($validated['nombre_y'] ?? 0),
            'nombre_size' => (int) ($validated['nombre_size'] ?? 34),
            'caja_y' => (int) ($validated['caja_y'] ?? 0),
            'caja_size' => (int) ($validated['caja_size'] ?? 11),
            'caja_sin_fondo' => $request->boolean('caja_sin_fondo'),
            'ocultar_encabezado' => $request->boolean('ocultar_encabezado'),
        ];

        $disk = Storage::disk('public');
        $fondoNuevo = null;
        $fotoNueva = null;

        try {
            if ($plantillaGrafica?->imagen_fondo) {
                if (! $disk->exists($plantillaGrafica->imagen_fondo)) {
                    return back()->withErrors(['plantilla' => 'No se encontró la imagen de fondo de la plantilla seleccionada.'])->withInput();
                }

                $extension = pathinfo($plantillaGrafica->imagen_fondo, PATHINFO_EXTENSION) ?: 'jpg';
                $fondoNuevo = 'esquelas/fondos/'.Str::uuid().'.'.$extension;
                if (! $disk->copy($plantillaGrafica->imagen_fondo, $fondoNuevo)) {
                    throw new \RuntimeException('No fue posible copiar el fondo de la plantilla seleccionada.');
                }
            } elseif ($validated['plantilla'] === 'palomas') {
                $fondoFuente = public_path('images/esquelas/palomas.svg');
                if (! is_file($fondoFuente)) {
                    throw new \RuntimeException('No se encontró el fondo institucional de la plantilla Palomas.');
                }

                $fondoNuevo = 'esquelas/fondos/'.Str::uuid().'.svg';
                if (! $disk->put($fondoNuevo, File::get($fondoFuente))) {
                    throw new \RuntimeException('No fue posible guardar el fondo institucional de la plantilla Palomas.');
                }
            }

            if ($request->hasFile('esquela_foto') && $request->file('esquela_foto')->isValid()) {
                $fotoNueva = $request->file('esquela_foto')->store('esquelas', 'public');
            }

            $resultado = DB::transaction(function () use (
                $validated,
                $servicioId,
                $destinoFinal,
                $lugarVelacion,
                $horaSalida,
                $ajustesEsquela,
                $fotoNueva,
                $fondoNuevo,
                $plantillaKey,
                $plantillaGrafica
            ): array {
                if ($servicioId) {
                    $servicio = ServicioFunerario::with('difunto')->findOrFail((int) $servicioId);
                    $difunto = $servicio->difunto;
                    $difunto->nombre_completo = $validated['nombre_fallecido'];

                    if (! empty($validated['fecha_fallecimiento_expediente'])) {
                        $difunto->fecha_fallecimiento = $validated['fecha_fallecimiento_expediente'];
                    }

                    if ($destinoFinal !== '') {
                        $difunto->cementerio_destino = $destinoFinal;
                        $servicio->nombre_cementerio = $destinoFinal;
                    }

                    if ($fotoNueva) {
                        $difunto->foto_difunto = 'storage/'.$fotoNueva;
                    }

                    $difunto->save();
                    $servicio->direccion_velatorio = $lugarVelacion;
                    $servicio->hora_salida = $horaSalida ?: $servicio->hora_salida;
                    $servicio->estado = 'Activo';
                    $servicio->etapa_servicio = 'Velatorio';
                    $servicio->etapa_traslado = 'velatorio';
                    $servicio->updated_at = now();
                    $servicio->save();
                } else {
                    $difunto = Difunto::create([
                        'rut_difunto' => $validated['rut_fallecido'],
                        'nombre_completo' => $validated['nombre_fallecido'],
                        'fecha_fallecimiento' => $validated['fecha_fallecimiento_expediente'],
                        'cementerio_destino' => $destinoFinal ?: null,
                        'foto_difunto' => $fotoNueva ? 'storage/'.$fotoNueva : null,
                    ]);

                    ServicioFunerario::withTrashed()
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    $servicio = ServicioFunerario::create([
                        'folio' => ServicioFunerario::siguienteFolio(),
                        'cliente_id' => null,
                        'difunto_id' => $difunto->id,
                        'urna_id' => null,
                        'fecha_inicio' => $validated['fecha_fallecimiento_expediente'].' 12:00:00',
                        'hora_salida' => $horaSalida ?: '15:00',
                        'direccion_velatorio' => $lugarVelacion,
                        'etapa_traslado' => 'velatorio',
                        'nombre_cementerio' => $destinoFinal ?: null,
                        'estado' => 'Activo',
                        'etapa_servicio' => 'Velatorio',
                        'tipo_plan' => 'Esquela conmemorativa',
                        'observaciones' => 'Expediente inicial creado desde Formatos de Condolencias; pendiente completar datos de contratación y urna.',
                    ]);
                }

                $libro = $servicio->libroCondolencias()->first();
                if (! $libro) {
                    $libro = $servicio->libroCondolencias()->create([
                        'codigo_qr_token' => $this->generarTokenEsquela($servicio),
                        'activo' => true,
                    ]);
                }

                $fondoAnterior = $libro->esquela_fondo;
                $fotoAnterior = $libro->esquela_foto;
                $libro->fill([
                    'plantilla_esquela' => $plantillaKey,
                    'esquela_titulo' => $validated['esquela_titulo'] ?? null,
                    'esquela_dedicatoria' => $validated['esquela_dedicatoria'] ?? null,
                    'esquela_foto' => $fotoNueva ?: $libro->esquela_foto,
                    'esquela_lugar_velacion' => ($validated['esquela_lugar_velacion'] ?? '') ?: $lugarVelacion,
                    'esquela_hora_salida' => $validated['esquela_hora_salida'] ?? null,
                    'esquela_destino_final' => $validated['esquela_destino_final'] ?? null,
                    'esquela_fecha_nacimiento' => $validated['esquela_fecha_nacimiento'] ?? null,
                    'esquela_fecha_fallecimiento' => $validated['esquela_fecha_fallecimiento'] ?? null,
                    'esquela_ajustes' => $ajustesEsquela,
                    'plantilla_condolencia_id' => $plantillaGrafica?->id,
                    'esquela_fondo' => $fondoNuevo,
                    'esquela_tema_fondo' => $plantillaGrafica?->tema_fondo ?: 'palomas',
                    'esquela_marco_foto' => $validated['marco_foto'],
                    'esquela_color_acento' => $plantillaGrafica?->color_acento,
                ])->save();

                return compact('servicio', 'libro', 'fondoAnterior', 'fotoAnterior');
            }, 3);
        } catch (\Throwable $exception) {
            if ($fondoNuevo) {
                $disk->delete($fondoNuevo);
            }
            if ($fotoNueva) {
                $disk->delete($fotoNueva);
            }
            throw $exception;
        }

        if ($resultado['fondoAnterior'] && $resultado['fondoAnterior'] !== $resultado['libro']->esquela_fondo) {
            $disk->delete($resultado['fondoAnterior']);
        }
        if ($resultado['fotoAnterior'] && $resultado['fotoAnterior'] !== $resultado['libro']->esquela_foto) {
            $disk->delete($resultado['fotoAnterior']);
        }

        return redirect()->route('condolencias.index')
            ->with('success', 'Persona y esquela publicadas correctamente en el portal familiar');
    }

    private function generarTokenEsquela(ServicioFunerario $servicio): string
    {
        do {
            $token = 'CRISTO-REY-'.$servicio->id.'-'.Str::upper(Str::random(12));
        } while (LibroCondolencias::where('codigo_qr_token', $token)->exists());

        return $token;
    }

    /**
     * Guardar una nueva plantilla personalizada en la base de datos.
     * Permite subir imagen_fondo (Canva/Photoshop) a storage/app/public/plantillas_condolencia.
     */
    public function storePlantilla(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:120',
            'tema_fondo' => 'required|string|in:'.implode(',', array_keys(PlantillaCondolencia::TEMAS_FONDO)),
            'encabezado' => 'nullable|string|max:180',
            'mensaje_predeterminado' => 'nullable|string|max:1500',
            'color_acento' => 'nullable|string|max:20',
            'imagen_fondo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        $imagenFondoPath = null;
        if ($request->hasFile('imagen_fondo') && $request->file('imagen_fondo')->isValid()) {
            $imagenFondoPath = $request->file('imagen_fondo')->store('plantillas_condolencia', 'public');
        }

        PlantillaCondolencia::create([
            'nombre' => $validated['nombre'],
            'tema_fondo' => $validated['tema_fondo'],
            'encabezado' => $validated['encabezado'] ?: 'FUNERARIA CRISTO REY · RENATO OSSES',
            'mensaje_predeterminado' => $validated['mensaje_predeterminado'] ?? null,
            'color_acento' => $validated['color_acento'] ?: '#c5a059',
            'imagen_fondo' => $imagenFondoPath,
        ]);

        return redirect()->route('condolencias.index')->with('success', "Plantilla '{$validated['nombre']}' guardada correctamente.");
    }

    /**
     * Eliminar una plantilla personalizada y su imagen de fondo si existe.
     */
    public function destroyPlantilla($id)
    {
        $tpl = PlantillaCondolencia::findOrFail($id);
        $nombre = $tpl->nombre;

        if ($tpl->imagen_fondo && Storage::disk('public')->exists($tpl->imagen_fondo)) {
            Storage::disk('public')->delete($tpl->imagen_fondo);
        }

        $tpl->delete();

        return redirect()->route('condolencias.index')->with('success', "Plantilla '{$nombre}' eliminada.");
    }

    /**
     * Guardar calibración visual (coordenadas, tamaños y opciones) en JSON para una plantilla personalizada.
     */
    public function guardarAjustes(Request $request, $id)
    {
        $tpl = PlantillaCondolencia::findOrFail($id);

        $validated = $request->validate([
            'ajustes' => 'required|array',
        ]);

        $tpl->ajustes_layout = $validated['ajustes'];
        $tpl->save();

        return response()->json([
            'ok' => true,
            'message' => "Posiciones guardadas para '{$tpl->nombre}'.",
            'ajustes' => $tpl->ajustes_layout,
        ]);
    }

    /**
     * Generar y descargar tarjeta/obituario de condolencias en PDF con DomPDF.
     */
    public function descargarPdf(Request $request)
    {
        $data = $request->validate([
            'plantilla' => 'required|string|max:80',
            'marco_foto' => 'nullable|string|in:circular_dorado,ovalado_clasico,sin_foto',
            'ocultar_encabezado' => 'nullable|boolean',
            'foto_tamano' => 'nullable|integer|min:70|max:260',
            'foto_offset_x' => 'nullable|integer|min:-150|max:150',
            'foto_offset_y' => 'nullable|integer|min:-150|max:150',
            'foto_sin_borde' => 'nullable|boolean',
            'fechas_y' => 'nullable|integer|min:-150|max:150',
            'fechas_size' => 'nullable|integer|min:9|max:22',
            'nombre_y' => 'nullable|integer|min:-150|max:150',
            'nombre_size' => 'nullable|integer|min:20|max:64',
            'caja_y' => 'nullable|integer|min:-150|max:150',
            'caja_size' => 'nullable|integer|min:8|max:20',
            'caja_sin_fondo' => 'nullable|boolean',
            'nombre_fallecido' => 'required|string|max:255',
            'fecha_nacimiento' => 'nullable|string|max:60',
            'fecha_fallecimiento' => 'nullable|string|max:60',
            'esquela_fecha_nacimiento' => 'nullable|string|max:60',
            'esquela_fecha_fallecimiento' => 'nullable|string|max:60',
            'lugar_velorio' => 'nullable|string|max:255',
            'esquela_lugar_velacion' => 'nullable|string|max:255',
            'fecha_hora_funeral' => 'nullable|string|max:120',
            'cementerio' => 'nullable|string|max:255',
            'esquela_destino_final' => 'nullable|string|max:255',
            'mensaje' => 'nullable|string|max:1500',
            'esquela_dedicatoria' => 'nullable|string|max:1500',
            'foto_fallecido' => 'nullable|image|max:5120',
            'esquela_foto' => 'nullable|image|max:5120',
        ]);

        // Resolver foto del fallecido a base64 para DomPDF
        $fotoDataUri = null;
        $marco = $data['marco_foto'] ?? 'circular_dorado';
        $fotoSubida = $request->file('esquela_foto') ?: $request->file('foto_fallecido');
        if ($marco !== 'sin_foto' && $fotoSubida && $fotoSubida->isValid()) {
            $file = $fotoSubida;
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $fotoDataUri = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($file->getRealPath()));
        }

        // Resolver plantilla base o personalizada + imagen_fondo base64
        $plantillaKey = $data['plantilla'] === 'palomas' ? 'floral_oficial' : $data['plantilla'];
        $temaVisual = $plantillaKey;
        $encabezado = 'FUNERARIA CRISTO REY · RENATO OSSES';
        $colorAcento = '#c5a059';
        $fondoDataUri = null;

        if (str_starts_with($plantillaKey, 'custom_')) {
            $customId = (int) substr($plantillaKey, strlen('custom_'));
            $custom = PlantillaCondolencia::find($customId);
            if ($custom) {
                $temaVisual = $custom->tema_fondo ?: 'floral_oficial';
                $encabezado = $custom->encabezado ?: $encabezado;
                $colorAcento = $custom->color_acento ?: $colorAcento;
                if ($custom->imagen_fondo && Storage::disk('public')->exists($custom->imagen_fondo)) {
                    $absPath = Storage::disk('public')->path($custom->imagen_fondo);
                    $mimeBg = mime_content_type($absPath) ?: 'image/jpeg';
                    $fondoDataUri = 'data:'.$mimeBg.';base64,'.base64_encode(file_get_contents($absPath));
                }
            } else {
                $temaVisual = 'floral_oficial';
            }
        }

        $viewData = array_merge($data, [
            'fecha_nacimiento' => $data['esquela_fecha_nacimiento'] ?? $data['fecha_nacimiento'] ?? '',
            'fecha_fallecimiento' => $data['esquela_fecha_fallecimiento'] ?? $data['fecha_fallecimiento'] ?? '',
            'lugar_velorio' => $data['esquela_lugar_velacion'] ?? $data['lugar_velorio'] ?? '',
            'cementerio' => $data['esquela_destino_final'] ?? $data['cementerio'] ?? '',
            'mensaje' => $data['esquela_dedicatoria'] ?? $data['mensaje'] ?? '',
            'tema_visual' => $temaVisual,
            'marco_foto' => $marco,
            'ocultar_encabezado' => $request->boolean('ocultar_encabezado'),
            'foto_tamano' => (int) ($data['foto_tamano'] ?? 130),
            'foto_offset_x' => (int) ($data['foto_offset_x'] ?? 0),
            'foto_offset_y' => (int) ($data['foto_offset_y'] ?? 0),
            'foto_sin_borde' => $request->boolean('foto_sin_borde'),
            'fechas_y' => (int) ($data['fechas_y'] ?? 0),
            'fechas_size' => (int) ($data['fechas_size'] ?? 11),
            'nombre_y' => (int) ($data['nombre_y'] ?? 0),
            'nombre_size' => (int) ($data['nombre_size'] ?? 32),
            'caja_y' => (int) ($data['caja_y'] ?? 0),
            'caja_size' => (int) ($data['caja_size'] ?? 11),
            'caja_sin_fondo' => $request->boolean('caja_sin_fondo'),
            'foto_data_uri' => $fotoDataUri,
            'fondo_data_uri' => $fondoDataUri,
            'encabezado' => $encabezado,
            'color_acento' => $colorAcento,
        ]);

        $pdf = Pdf::loadView('condolencias.pdf', $viewData)
            ->setPaper('letter', 'portrait');

        $slug = Str::slug($data['nombre_fallecido']) ?: 'condolencia';

        return $pdf->download("condolencia-{$slug}.pdf");
    }

    public function show($token)
    {
        $libro = LibroCondolencias::with([
            'servicio.difunto',
            'servicio.sala',
            'servicio.urna',
            'plantillaCondolencia',
            'mensajes',
        ])
            ->where('codigo_qr_token', $token)
            ->firstOrFail();

        $servicio = $libro->servicio;
        $difunto = $servicio->difunto;
        $plantillaGrafica = $libro->plantillaCondolencia;
        $plantillaKey = $plantillaGrafica
            ? 'custom_'.$plantillaGrafica->id
            : ($libro->plantilla_esquela ?: ($difunto->plantilla_esquela ?: 'clasico_palomas'));
        $difuntoTienePlantillaEsquela = trim((string) $difunto->plantilla_esquela) !== '';
        $difunto->setAttribute('plantilla_esquela', $plantillaKey);
        $plantilla = $difunto->plantilla_info;
        $plantillaPersonalizada = $plantillaGrafica;
        $fondoEsquelaUrl = null;

        if (preg_match('/^custom_(\d+)$/', $plantillaKey, $coincidencias) === 1) {
            $plantillaPersonalizada ??= PlantillaCondolencia::find((int) $coincidencias[1]);
            if ($plantillaPersonalizada) {
                $tema = $plantillaPersonalizada->tema_fondo;
                $plantilla['nombre'] = $plantillaPersonalizada->nombre;
                $plantilla['adorno'] = match ($tema) {
                    'rosas_lirios' => '🌸',
                    'cielo_celestial' => '☁️',
                    'solemne_marino' => '✝️',
                    default => '🕊️',
                };
                $plantilla['bg_gradient'] = match ($tema) {
                    'cielo_celestial' => 'from-sky-50 via-white to-amber-50',
                    'rosas_lirios' => 'from-rose-50 via-white to-pink-50',
                    'solemne_marino' => 'from-slate-950 via-[#162E4D] to-slate-950 text-white',
                    default => 'from-emerald-50 via-white to-slate-50',
                };
                $plantilla['estilo_borde'] = $tema === 'solemne_marino' ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-300 ring-2 ring-slate-200';
                $plantilla['marco_foto'] = 'rounded-full border-4 border-slate-300 shadow-md ring-4 ring-white';
                $fondoEsquelaUrl = $plantillaPersonalizada->imagen_fondo_url;
            }
        }

        if ($libro->esquela_tema_fondo) {
            $plantilla['bg_gradient'] = match ($libro->esquela_tema_fondo) {
                'cielo_celestial' => 'from-sky-50 via-white to-amber-50',
                'rosas_lirios' => 'from-rose-50 via-white to-pink-50',
                'solemne_marino' => 'from-slate-950 via-[#162E4D] to-slate-950 text-white',
                'palomas' => 'from-slate-50 via-white to-slate-100',
                default => 'from-emerald-50 via-white to-slate-50',
            };
        }

        if ($libro->esquela_fondo) {
            $fondoEsquelaUrl = Storage::disk('public')->url($libro->esquela_fondo);
        } elseif (! $fondoEsquelaUrl && $plantillaGrafica?->imagen_fondo) {
            $fondoEsquelaUrl = $plantillaGrafica->imagen_fondo_url;
        } elseif ($libro->esquela_tema_fondo === 'palomas') {
            $fondoEsquelaUrl = asset('images/esquelas/palomas.svg');
        }

        $tituloGenerico = 'Ha partido a la presencia del Señor';
        $esquelaConfigurada = $libro->plantilla_condolencia_id !== null
            || $libro->esquela_fondo !== null
            || $libro->esquela_tema_fondo !== null
            || $libro->plantilla_esquela !== null
            || $difuntoTienePlantillaEsquela
            || $libro->esquela_foto !== null
            || $libro->esquela_dedicatoria !== null
            || $libro->esquela_marco_foto !== null
            || $libro->esquela_lugar_velacion !== null
            || $libro->esquela_hora_salida !== null
            || $libro->esquela_destino_final !== null
            || $libro->esquela_fecha_nacimiento !== null
            || $libro->esquela_fecha_fallecimiento !== null
            || trim((string) $libro->esquela_titulo) !== '';
        $tituloGuardado = trim((string) $libro->esquela_titulo);
        $esquelaTitulo = $esquelaConfigurada ? $tituloGuardado : $tituloGenerico;
        if ($esquelaConfigurada && ($esquelaTitulo === '' || strcasecmp($esquelaTitulo, $tituloGenerico) === 0)) {
            $esquelaTitulo = 'En Memoria de';
        }

        $esquelaDedicatoria = trim(str_replace(['«', '»'], '', (string) $libro->esquela_dedicatoria));
        if (! $esquelaConfigurada) {
            $esquelaDedicatoria = trim(str_replace(['«', '»'], '', (string) $plantilla['cita']));
        }
        $esquelaFotoUrl = $libro->esquela_foto
            ? Storage::disk('public')->url($libro->esquela_foto)
            : ($difunto->foto_difunto ? $difunto->foto_url : null);
        $esquelaLugarVelacion = $libro->esquela_lugar_velacion ?: ($servicio->direccion_velatorio ?: 'Casa Central Funeraria Cristo Rey, Temuco');
        $horaSalida = $libro->esquela_hora_salida ?: $servicio->hora_salida_formateada;
        $horaSalida = preg_replace('/(?:\s*hrs?\.?)+$/i', '', trim((string) $horaSalida)) ?? $horaSalida;
        $esquelaHoraSalida = ($horaSalida ?: '15:00').' hrs';
        $esquelaDestinoFinal = $libro->esquela_destino_final ?: ($servicio->nombre_cementerio ?: ($difunto->cementerio_destino ?: 'Cementerio Municipal de Temuco'));
        $esquelaFechaNacimiento = $libro->esquela_fecha_nacimiento;
        $esquelaFechaFallecimiento = $libro->esquela_fecha_fallecimiento
            ?: $difunto->fecha_fallecimiento?->format('d/m/Y');
        $esquelaFechaFuneral = trim(($servicio->fecha_inicio?->format('d/m/Y') ?? '').' · '.$esquelaHoraSalida, ' ·');
        $esquelaAjustes = $libro->esquela_ajustes ?? [];
        $temaEsquela = $plantillaPersonalizada?->tema_fondo
            ?: ($libro->esquela_tema_fondo ?: match ($plantillaKey) {
                'solemne_dorado', 'cruz_tradicional', 'sobrio_laico', 'clasico_palomas' => $plantillaKey,
                default => $esquelaConfigurada ? 'floral_oficial' : 'palomas',
            });
        $esquelaEncabezado = trim((string) $plantillaGrafica?->encabezado) ?: 'Renato Osses';
        $colorAcento = $libro->esquela_color_acento ?: $plantillaPersonalizada?->color_acento;
        $colorAcento ??= match ($plantillaKey) {
            'solemne_dorado' => '#D4AF37',
            'cruz_tradicional' => '#162E4D',
            'sobrio_laico' => '#44403C',
            default => null,
        };
        $esquelaColorAcento = $colorAcento && preg_match('/^#[0-9a-fA-F]{6}$/', $colorAcento) === 1
            ? $colorAcento
            : null;
        $totalMensajes = $libro->mensajes->count();

        return view('condolencias.show', compact(
            'libro',
            'servicio',
            'difunto',
            'totalMensajes',
            'plantilla',
            'esquelaTitulo',
            'esquelaDedicatoria',
            'esquelaFotoUrl',
            'esquelaLugarVelacion',
            'esquelaHoraSalida',
            'esquelaDestinoFinal',
            'esquelaFechaNacimiento',
            'esquelaFechaFallecimiento',
            'esquelaFechaFuneral',
            'esquelaAjustes',
            'temaEsquela',
            'esquelaEncabezado',
            'fondoEsquelaUrl',
            'esquelaColorAcento',
            'plantillaPersonalizada'
        ));
    }

    public function store(Request $request, $token)
    {
        $libro = LibroCondolencias::where('codigo_qr_token', $token)->firstOrFail();

        $request->validate([
            'nombre_visitante' => 'required|string|max:255',
            'parentesco' => 'nullable|string|max:100',
            'mensaje' => 'required|string|max:2000',
            'fotografia' => 'nullable|image|max:4096',
        ]);

        $fotoUrl = null;
        if ($request->hasFile('fotografia')) {
            $fotoUrl = $request->file('fotografia')->store('condolencias', 'public');
        }

        MensajeCondolencia::create([
            'libro_id' => $libro->id,
            'nombre_visitante' => $request->nombre_visitante,
            'parentesco' => $request->parentesco,
            'mensaje' => $request->mensaje,
            'fotografia' => $fotoUrl,
        ]);

        return back()->with('success', 'Tu mensaje de condolencia ha sido publicado con respeto y cariño para la familia.');
    }

    public function encenderVela($token)
    {
        $libro = LibroCondolencias::where('codigo_qr_token', $token)->firstOrFail();
        $libro->increment('velas_virtuales');

        return back()->with('success', 'Has encendido una vela en memoria y honor a la persona recordada.');
    }

    public function qr($id)
    {
        $servicio = ServicioFunerario::with(['difunto', 'libroCondolencias'])->findOrFail($id);
        $libro = $servicio->libroCondolencias;

        return view('condolencias.qr', compact('servicio', 'libro'));
    }
}
