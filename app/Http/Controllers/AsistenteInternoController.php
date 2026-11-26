<?php

namespace App\Http\Controllers;

use App\Models\DocumentoPapeleo;
use App\Models\PlantillaCondolencia;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AsistenteInternoController extends Controller
{
    /**
     * Endpoint principal del Asistente IA Cristo Rey (100% impulsado por Google Gemini).
     */
    public function consultar(Request $request)
    {
        $request->validate([
            'consulta' => 'required|string|max:1000',
            'historial' => 'nullable|array|max:20',
        ]);

        $consulta = trim($request->input('consulta'));
        $historial = $request->input('historial', []);
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'Error Gemini API: [config] Falta configurar GEMINI_API_KEY en el archivo .env.',
                'acciones' => [],
            ]);
        }

        $contextoSistema = $this->construirContextoSistema();

        $systemInstruction = <<<PROMPT
Eres "Asistente IA Cristo Rey", el asistente inteligente interno de Funeraria Cristo Rey ("Siempre Contigo") en Temuco, Chile.
Hablas en español de Chile de forma natural, cercana, empática, respetuosa y concisa.
Puedes conversar libremente sobre cualquier duda operativa del sistema o consulta del día a día. Cuando te pregunten por datos de la funeraria, responde exclusivamente usando los datos reales de SQLite entregados abajo (sin inventar cifras, nombres ni stock).

MAPA DE PANTALLAS DEL SISTEMA (incluye enlaces en "acciones" solo cuando ayuden al usuario a ir directo a la pantalla):
- Dashboard: /sistema/dashboard
- Expedientes (RUT): /sistema/expedientes (o /sistema/expedientes/{id} para abrir un expediente puntual)
- Historial de Papeleo: /sistema/papeleo
- Formatos de Condolencias: /sistema/condolencias
- Bodega de Urnas: /sistema/inventario

{$contextoSistema}

FORMATO DE RESPUESTA OBLIGATORIO (JSON válido):
{
  "tipo": "info" | "alerta" | "exito",
  "mensaje": "Texto en español de Chile. Puedes usar etiquetas HTML simples como <strong> y <br> para ordenar la lectura.",
  "acciones": [
    { "texto": "Etiqueta corta", "url": "/sistema/..." }
  ]
}
PROMPT;

        $contents = [];
        if (is_array($historial)) {
            foreach (array_slice($historial, -10) as $turno) {
                $rol = ($turno['role'] ?? '') === 'model' ? 'model' : 'user';
                $texto = trim((string) ($turno['text'] ?? ''));
                if ($texto !== '') {
                    $contents[] = [
                        'role' => $rol,
                        'parts' => [['text' => $texto]],
                    ];
                }
            }
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $consulta]],
        ];

        return $this->llamarGeminiConReintento($apiKey, $systemInstruction, $contents, 0.5, true);
    }

    /**
     * Endpoint público 24/7 para el portal web (usa Gemini con contexto público seguro sin RUT ni finanzas).
     */
    public function consultarPublico(Request $request)
    {
        $request->validate(['consulta' => 'required|string|max:400']);

        $consulta = trim($request->input('consulta'));
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'Error Gemini API: [config] Falta configurar GEMINI_API_KEY.',
                'acciones' => [],
            ]);
        }

        $veloriosActivos = ServicioFunerario::with(['difunto', 'sala', 'libroCondolencias'])
            ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])
            ->orderByDesc('fecha_inicio')
            ->limit(10)
            ->get()
            ->map(function ($s) {
                $nombre = $s->difunto?->nombre_completo ?? 'Familiar';
                $lugar = $s->direccion_velatorio ?: ($s->sala?->nombre ?? 'Casa Central Calle Blanco #840');
                $hora = $s->hora_salida ?: ($s->fecha_inicio ? $s->fecha_inicio->format('d/m H:i') : 'Por confirmar');
                $libro = $s->libroCondolencias?->codigo_qr_token
                    ? route('condolencias.show', $s->libroCondolencias->codigo_qr_token)
                    : 'Sin libro';

                return "- {$nombre} | Velorio: {$lugar} | Horario: {$hora} | Libro Condolencias: {$libro}";
            })->implode("\n");

        $systemPublico = <<<PROMPT
Eres el "Asistente Virtual 24/7" de Funeraria Cristo Rey en Temuco, Chile.
Responde en español de Chile con calidez, respeto y claridad.
Datos públicos de la funeraria:
- Casa Central: Calle Blanco #840, Temuco. Atención 24 horas, 7 días de la semana.
- WhatsApp Urgencias 24/7: +56 9 6729 4759 (https://wa.me/56967294759).
- Cobertura: Cuota Mortuoria AFP (hasta 15 UF) y Asignación por Muerte IPS con tramitación gratuita.

Velorios activos públicos (NUNCA reveles RUT, montos ni datos privados):
{$veloriosActivos}

Devuelve JSON válido:
{ "tipo": "info", "mensaje": "Texto breve con <strong> y <br>", "acciones": [{ "texto": "...", "url": "https://..." }] }
PROMPT;

        $contents = [
            ['role' => 'user', 'parts' => [['text' => $consulta]]],
        ];

        return $this->llamarGeminiConReintento($apiKey, $systemPublico, $contents, 0.4, false);
    }

    /**
     * Ejecuta la llamada a :generateContent con reintento rápido (0.4s) ante HTTP 503, 429 o 500
     * usando el segundo modelo disponible de la lista cacheada.
     */
    private function llamarGeminiConReintento(
        string $apiKey,
        string $systemInstruction,
        array $contents,
        float $temperature = 0.5,
        bool $soloRutasSistema = true
    ): JsonResponse {
        $modelos = $this->obtenerModeloGeminiDisponible($apiKey);

        if (empty($modelos)) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'Error Gemini API: [404] No se encontró ningún modelo habilitado para generateContent en esta cuenta.',
                'acciones' => [],
            ]);
        }

        $intentos = array_slice($modelos, 0, 3);
        if (empty($intentos)) {
            $intentos = [$modelos[0]];
        }

        $ultimoStatus = 0;
        $ultimoMensaje = '';

        foreach ($intentos as $indice => $modelo) {
            if ($indice > 0) {
                usleep(300000); // 0.3 segundos entre intentos
            }

            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=".urlencode($apiKey);

            try {
                $response = Http::withoutVerifying()
                    ->timeout(20)
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'system_instruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => $temperature,
                            'responseMimeType' => 'application/json',
                        ],
                    ]);

                if ($response->successful()) {
                    $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (empty($rawText)) {
                        return response()->json([
                            'tipo' => 'alerta',
                            'mensaje' => 'Error Gemini API: [200] La API respondió sin contenido de texto.',
                            'acciones' => [],
                        ]);
                    }

                    $cleanJson = preg_replace('/^```json\s*|\s*```$/i', '', trim($rawText));
                    $parsed = json_decode($cleanJson, true);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && ! empty($parsed['mensaje'])) {
                        $tiposValidos = ['info', 'alerta', 'exito'];
                        $tipo = in_array($parsed['tipo'] ?? '', $tiposValidos, true) ? $parsed['tipo'] : 'info';

                        $acciones = [];
                        if (! empty($parsed['acciones']) && is_array($parsed['acciones'])) {
                            foreach ($parsed['acciones'] as $acc) {
                                $url = (string) ($acc['url'] ?? '');
                                $urlValida = $soloRutasSistema
                                    ? str_starts_with($url, '/sistema/')
                                    : ($url !== '');

                                if (! empty($acc['texto']) && $urlValida) {
                                    $acciones[] = [
                                        'texto' => (string) $acc['texto'],
                                        'url' => $url,
                                    ];
                                }
                            }
                        }

                        return response()->json([
                            'tipo' => $tipo,
                            'mensaje' => (string) $parsed['mensaje'],
                            'acciones' => $acciones,
                            'modelo' => $modelo,
                        ]);
                    }

                    return response()->json([
                        'tipo' => 'info',
                        'mensaje' => nl2br(e(trim($rawText))),
                        'acciones' => [],
                        'modelo' => $modelo,
                    ]);
                }

                $ultimoStatus = $response->status();
                $ultimoMensaje = data_get($response->json(), 'error.message') ?? $response->body();

                Log::error('Gemini API Error', [
                    'intento' => $indice + 1,
                    'modelo' => $modelo,
                    'status' => $ultimoStatus,
                    'error' => $ultimoMensaje,
                ]);

                if ($ultimoStatus === 404) {
                    Cache::forget('gemini_working_models');
                }

                if (! in_array($ultimoStatus, [503, 429, 500, 404], true)) {
                    break;
                }
            } catch (\Throwable $e) {
                $ultimoStatus = 503;
                $ultimoMensaje = $e->getMessage();

                Log::error('Gemini API Exception', [
                    'intento' => $indice + 1,
                    'modelo' => $modelo,
                    'error' => $ultimoMensaje,
                ]);
            }
        }

        if ($ultimoStatus === 503) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'El servicio de IA está con alta demanda en este momento, intenta enviar tu mensaje nuevamente en unos segundos.',
                'acciones' => [],
            ]);
        }

        return response()->json([
            'tipo' => 'alerta',
            'mensaje' => e("Error Gemini API: [{$ultimoStatus}] {$ultimoMensaje}"),
            'acciones' => [],
        ]);
    }

    /**
     * Descubre y cachea por 1 hora la lista completa de modelos Gemini válidos ordenados
     * (priorizando flash y luego otros gemini compatibles con generateContent).
     */
    public function obtenerModeloGeminiDisponible(string $apiKey): array
    {
        $modelos = Cache::remember('gemini_working_models', 3600, function () use ($apiKey) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->get('https://generativelanguage.googleapis.com/v1beta/models?key='.urlencode($apiKey));

                if ($response->failed()) {
                    Log::error('Gemini ListModels Error', [
                        'status' => $response->status(),
                        'error' => data_get($response->json(), 'error.message') ?? $response->body(),
                    ]);

                    return [];
                }

                $lista = $response->json('models', []);
                $excluidos = ['preview', 'exp', 'thinking', 'image', 'audio', 'tts', 'embedding', 'robotics', 'cyber', 'imagen', 'veo', 'aqa', 'omni'];
                $candidatosFlash = [];
                $candidatosGemini = [];

                foreach ($lista as $item) {
                    $nombreRaw = (string) ($item['name'] ?? '');
                    $metodos = $item['supportedGenerationMethods'] ?? [];

                    if (empty($nombreRaw) || ! in_array('generateContent', $metodos, true)) {
                        continue;
                    }

                    $lower = mb_strtolower($nombreRaw, 'UTF-8');
                    $excluir = false;
                    foreach ($excluidos as $ex) {
                        if (str_contains($lower, $ex)) {
                            $excluir = true;
                            break;
                        }
                    }
                    if ($excluir) {
                        continue;
                    }

                    $id = preg_replace('/^models\//', '', $nombreRaw);

                    if (str_contains($lower, 'flash')) {
                        $candidatosFlash[] = $id;
                    } elseif (str_contains($lower, 'gemini')) {
                        $candidatosGemini[] = $id;
                    }
                }

                // Priorizar flash-lite y flash más recientes (ej. gemini-3.5-flash-lite, gemini-3.8-flash, gemini-4-hydrogen)
                usort($candidatosFlash, function (string $a, string $b) {
                    $score = static function (string $id): int {
                        $peso = 100;
                        if (preg_match('/gemini-(\d+(?:\.\d+)?)/', $id, $m)) {
                            $peso = (int) (floatval($m[1]) * 100);
                        }
                        if (str_contains($id, 'flash-lite')) {
                            $peso += 40;
                        } elseif (str_contains($id, 'flash')) {
                            $peso += 20;
                        }
                        if ($id === 'gemini-flash-lite-latest') {
                            return 390;
                        }
                        if ($id === 'gemini-flash-latest') {
                            return 360;
                        }

                        return $peso;
                    };

                    return $score($b) <=> $score($a);
                });

                usort($candidatosGemini, function (string $a, string $b) {
                    $score = static function (string $id): int {
                        if (str_contains($id, 'hydrogen')) {
                            return 500;
                        }
                        if (preg_match('/gemini-(\d+(?:\.\d+)?)/', $id, $m)) {
                            return (int) (floatval($m[1]) * 100);
                        }

                        return 100;
                    };

                    return $score($b) <=> $score($a);
                });

                return array_values(array_unique(array_merge($candidatosFlash, $candidatosGemini)));
            } catch (\Throwable $e) {
                Log::error('Gemini ListModels Exception', [
                    'error' => $e->getMessage(),
                ]);

                return [];
            }
        });

        if (empty($modelos)) {
            Cache::forget('gemini_working_models');

            return [];
        }

        return $modelos;
    }

    /**
     * Consulta SQLite en tiempo real para entregar contexto exacto a Gemini.
     */
    private function construirContextoSistema(): string
    {
        $fechaHoy = Carbon::now()->format('d/m/Y H:i');

        $urnas = Urna::where('estado', '!=', 'baja')
            ->orderBy('stock')
            ->get(['codigo', 'nombre_modelo', 'categoria', 'stock', 'stock_minimo']);

        $urnasTexto = $urnas->isEmpty()
            ? 'Sin urnas registradas.'
            : $urnas->map(function ($u) {
                $alerta = $u->stock < 5 ? ' [ALERTA STOCK BAJO < 5]' : '';

                return "- {$u->codigo} | {$u->nombre_modelo} | Categoría: {$u->categoria} | Stock físico: {$u->stock} (Mín: {$u->stock_minimo}){$alerta}";
            })->implode("\n");

        $servicios = ServicioFunerario::with(['difunto', 'sala'])
            ->orderByDesc('fecha_inicio')
            ->limit(15)
            ->get();

        $serviciosTexto = $servicios->isEmpty()
            ? 'Sin expedientes registrados.'
            : $servicios->map(function ($s) {
                $nombre = $s->difunto?->nombre_completo ?? 'Sin nombre';
                $rut = $s->difunto?->rut_difunto ?? 'Sin RUT';
                $velorio = $s->direccion_velatorio ?: ($s->sala?->nombre ?? 'Por definir');
                $fecha = $s->fecha_inicio ? $s->fecha_inicio->format('d/m/Y H:i') : 'Sin fecha';
                $horaSalida = $s->hora_salida ?: 'Por definir';
                $cementerio = $s->nombre_cementerio ?: ($s->difunto?->cementerio_destino ?? 'Por definir');
                $etapa = $s->etapa_servicio ?: $s->estado;

                return "- ID {$s->id} | Fallecido: {$nombre} | RUT: {$rut} | Velorio: {$velorio} | Funeral/Inicio: {$fecha} (Salida: {$horaSalida}) | Cementerio: {$cementerio} | Etapa: {$etapa}";
            })->implode("\n");

        $totalDocumentos = DocumentoPapeleo::count();
        $totalPlantillas = PlantillaCondolencia::count();

        return <<<CTX
FECHA ACTUAL: {$fechaHoy}

RESUMEN DE ARCHIVOS:
- Documentos en Historial de Papeleo (documentos_papeleo): {$totalDocumentos}
- Plantillas en Formatos de Condolencias (plantillas_condolencia): {$totalPlantillas}

INVENTARIO DE URNAS EN BODEGA:
{$urnasTexto}

ÚLTIMOS 15 EXPEDIENTES / SERVICIOS:
{$serviciosTexto}
CTX;
    }
}
