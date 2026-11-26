<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PublicAsistenteController extends Controller
{
    /**
     * Asistente de atención y orientación al público 24/7 en la página principal (/).
     * Seguridad estricta: NO consulta expedientes, fallecidos ni inventario interno.
     */
    public function consultar(Request $request)
    {
        $request->validate([
            'consulta' => 'required|string|max:600',
            'historial' => 'nullable|array|max:16',
        ]);

        $consulta = trim($request->input('consulta'));
        $historial = $request->input('historial', []);
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'En este momento nuestro asistente automático no está disponible. Por favor contáctanos directo al WhatsApp 24/7 (+56 9 6729 4759).',
                'acciones' => [
                    ['texto' => '💬 WhatsApp 24/7', 'url' => 'https://wa.me/56967294759', 'external' => true],
                ],
            ]);
        }

        $modelos = $this->obtenerModelosDisponibles($apiKey);
        if (empty($modelos)) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'Nuestro servicio de orientación en línea está temporalmente ocupado. Puedes escribirnos directo al WhatsApp 24/7.',
                'acciones' => [
                    ['texto' => '💬 WhatsApp 24/7', 'url' => 'https://wa.me/56967294759', 'external' => true],
                ],
            ]);
        }

        $systemInstruction = <<<'PROMPT'
Eres el asistente de orientación y acompañamiento de Funeraria Cristo Rey ("Siempre Contigo") en la página web pública.
Tu propósito es orientar con calidez, respeto, empatía y contención a familias y visitantes en español de Chile.

INFORMACIÓN PÚBLICA OFICIAL DE FUNERARIA CRISTO REY:
- Dirección: Casa Central Calle Blanco Encalada #840, Temuco, Región de La Araucanía.
- Horario de atención: Atención continua las 24 horas del día, los 7 días de la semana (24/7), todo el año.
- Teléfono y WhatsApp 24/7: +56 9 6729 4759 (enlace directo: https://wa.me/56967294759).
- Cobertura previsional:
  * Cuota Mortuoria AFP: Hasta 15 UF para afiliados al sistema de AFP.
  * Asignación por Muerte IPS: Aproximadamente $1.070.000 para pensionados del IPS / PGU / ex cajas.
  * Funeraria Cristo Rey realiza toda la tramitación previsional sin costo adicional para la familia.
- Servicios: Traslado inmediato desde domicilio, hospital o SML; velatorio en salas institucionales o domicilio; trámites legales de defunción (Certificado Médico de Defunción, inscripción en Registro Civil y Pase de Sepultación); ceremonias y catálogo de urnas.
- Catálogo público de urnas: disponible en esta misma página (enlace interno: /#catalogo-urnas).

REGLAS DE PRIVACIDAD Y SEGURIDAD ESTRICTAS:
- NO tienes acceso a expedientes internos, nombres de fallecidos, RUT, horarios privados de velorios ni stock interno de bodega.
- Si alguien pregunta por un velorio específico o por un expediente privado, indícale con respeto que por privacidad puede confirmarlo directamente con nuestra guardia 24/7 por WhatsApp (+56 9 6729 4759) o revisando la sección de velatorios publicados en el portal.

FORMATO DE RESPUESTA OBLIGATORIO (JSON válido):
{
  "tipo": "info" | "alerta" | "exito",
  "mensaje": "Texto breve, cálido y claro en español de Chile. Puedes usar etiquetas HTML simples como <strong> y <br>.",
  "acciones": [
    { "texto": "Etiqueta corta con emoji", "url": "/#catalogo-urnas o https://wa.me/56967294759", "external": false }
  ]
}
(Usa "external": true cuando la URL sea externa como WhatsApp, y "external": false cuando sea un enlace al catálogo /#catalogo-urnas).
PROMPT;

        $contents = [];
        if (is_array($historial)) {
            foreach (array_slice($historial, -8) as $turno) {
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

        $intentos = array_slice($modelos, 0, 3);
        $ultimoStatus = 0;
        $ultimoMensaje = '';

        foreach ($intentos as $indice => $modelo) {
            if ($indice > 0) {
                usleep(300000);
            }

            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=".urlencode($apiKey);

            try {
                $response = Http::withoutVerifying()
                    ->timeout(20)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post($endpoint, [
                        'system_instruction' => ['parts' => [['text' => $systemInstruction]]],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.5,
                            'responseMimeType' => 'application/json',
                        ],
                    ]);

                if ($response->successful()) {
                    $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
                    $cleanJson = preg_replace('/^```json\s*|\s*```$/i', '', trim($rawText));
                    $parsed = json_decode($cleanJson, true);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($parsed) && ! empty($parsed['mensaje'])) {
                        $acciones = [];
                        if (! empty($parsed['acciones']) && is_array($parsed['acciones'])) {
                            foreach ($parsed['acciones'] as $acc) {
                                $url = (string) ($acc['url'] ?? '');
                                $permitida = str_starts_with($url, '/#')
                                    || str_starts_with($url, 'https://wa.me/')
                                    || str_starts_with($url, 'tel:');
                                if (! empty($acc['texto']) && $permitida) {
                                    $acciones[] = [
                                        'texto' => (string) $acc['texto'],
                                        'url' => $url,
                                        'external' => (bool) ($acc['external'] ?? str_starts_with($url, 'https://')),
                                    ];
                                }
                            }
                        }

                        return response()->json([
                            'tipo' => in_array($parsed['tipo'] ?? '', ['info', 'alerta', 'exito'], true) ? $parsed['tipo'] : 'info',
                            'mensaje' => (string) $parsed['mensaje'],
                            'acciones' => $acciones,
                        ]);
                    }

                    if (! empty($rawText)) {
                        return response()->json([
                            'tipo' => 'info',
                            'mensaje' => nl2br(e(trim($rawText))),
                            'acciones' => [],
                        ]);
                    }
                }

                $ultimoStatus = $response->status();
                $ultimoMensaje = data_get($response->json(), 'error.message') ?? $response->body();

                Log::error('Public Gemini API Error', [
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

                Log::error('Public Gemini API Exception', [
                    'intento' => $indice + 1,
                    'modelo' => $modelo,
                    'error' => $ultimoMensaje,
                ]);
            }
        }

        if ($ultimoStatus === 503 || $ultimoStatus === 429) {
            return response()->json([
                'tipo' => 'alerta',
                'mensaje' => 'Nuestro asistente en línea está con alta demanda en este momento. Intenta nuevamente en unos segundos o escríbenos directo a nuestro WhatsApp 24/7.',
                'acciones' => [
                    ['texto' => '💬 Hablar por WhatsApp 24/7', 'url' => 'https://wa.me/56967294759', 'external' => true],
                ],
            ]);
        }

        return response()->json([
            'tipo' => 'alerta',
            'mensaje' => 'No pudimos procesar tu consulta en este momento. Para atención inmediata las 24 horas contáctanos por WhatsApp.',
            'acciones' => [
                ['texto' => '💬 WhatsApp 24/7 (+56 9 6729 4759)', 'url' => 'https://wa.me/56967294759', 'external' => true],
            ],
        ]);
    }

    /**
     * Descubre y cachea los modelos Gemini válidos (compartiendo el caché con el sistema).
     */
    private function obtenerModelosDisponibles(string $apiKey): array
    {
        $modelos = Cache::remember('gemini_working_models', 3600, function () use ($apiKey) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->get('https://generativelanguage.googleapis.com/v1beta/models?key='.urlencode($apiKey));

                if ($response->failed()) {
                    return [];
                }

                $lista = $response->json('models', []);
                $excluidos = ['preview', 'exp', 'thinking', 'image', 'audio', 'tts', 'embedding', 'robotics', 'cyber', 'imagen', 'veo', 'aqa', 'omni'];
                $flash = [];
                $otros = [];

                foreach ($lista as $item) {
                    $nombreRaw = (string) ($item['name'] ?? '');
                    $metodos = $item['supportedGenerationMethods'] ?? [];
                    if (empty($nombreRaw) || ! in_array('generateContent', $metodos, true)) {
                        continue;
                    }

                    $lower = mb_strtolower($nombreRaw, 'UTF-8');
                    $saltar = false;
                    foreach ($excluidos as $ex) {
                        if (str_contains($lower, $ex)) {
                            $saltar = true;
                            break;
                        }
                    }
                    if ($saltar) {
                        continue;
                    }

                    $id = preg_replace('/^models\//', '', $nombreRaw);
                    if (str_contains($lower, 'flash')) {
                        $flash[] = $id;
                    } elseif (str_contains($lower, 'gemini')) {
                        $otros[] = $id;
                    }
                }

                usort($flash, function (string $a, string $b) {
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

                return array_values(array_unique(array_merge($flash, $otros)));
            } catch (\Throwable $e) {
                return [];
            }
        });

        if (empty($modelos)) {
            Cache::forget('gemini_working_models');

            return [];
        }

        return $modelos;
    }
}
