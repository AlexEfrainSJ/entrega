<?php

namespace App\Services;

use App\Models\Area;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class Asistente
{
    public static function disponible(): bool
    {
        return filled(config('services.anthropic.key'));
    }

    private static function preguntar(string $sistema, string $mensaje, int $maxTokens): ?string
    {
        if (! self::disponible()) {
            return null;
        }
        try {
            $respuesta = Http::timeout(25)
                ->withHeaders([
                    'x-api-key' => config('services.anthropic.key'),
                    'anthropic-version' => '2023-06-01',
                ])
                ->post('https://api.anthropic.com/v1/messages', [
                    'model' => config('services.anthropic.model'),
                    'max_tokens' => $maxTokens,
                    'system' => $sistema,
                    'messages' => [['role' => 'user', 'content' => $mensaje]],
                ]);

            if (! $respuesta->successful()) {
                Log::warning('La API de IA respondió con el código '.$respuesta->status());
                return null;
            }
            return $respuesta->json('content.0.text');
        } catch (Throwable $e) {
            Log::warning('No se pudo consultar la IA: '.$e->getMessage());
            return null;
        }
    }

    /** Sugiere áreas, etiquetas y datos faltantes. Devuelve siempre un arreglo con esas claves. */
    public static function sugerir(string $asunto, string $descripcion): array
    {
        $areas = Area::orderBy('nombre')->get();
        $lista = $areas->map(fn ($a) => $a->id.': '.$a->nombre)->implode(PHP_EOL);

        $sistema = 'Eres un asistente de la Oficialía de Partes de un municipio. Sugieres a qué áreas turnar una solicitud ciudadana. '
            .'Responde SOLO con un JSON válido, sin texto adicional, con la forma {"areas":[ids],"etiquetas":["..."],"faltantes":["..."]}. '
            .'Usa únicamente ids de esta lista, máximo 3 áreas y 4 etiquetas, y en faltantes indica datos que parezca que faltan:'
            .PHP_EOL.$lista;

        $texto = self::preguntar($sistema, 'Asunto: '.$asunto.PHP_EOL.'Descripción: '.$descripcion, 500);
        $limpio = $texto ? trim(preg_replace('/^`{3}(?:json)?[[:space:]]*|[[:space:]]*`{3}$/m', '', $texto)) : '';
        $datos = $limpio !== '' ? json_decode($limpio, true) : null;

        if (is_array($datos) && isset($datos['areas']) && is_array($datos['areas'])) {
            $validas = $areas->pluck('id')->all();
            return [
                'origen' => 'inteligencia artificial',
                'areas' => array_values(array_intersect(array_map('intval', $datos['areas']), $validas)),
                'etiquetas' => array_slice(array_map('strval', (array) ($datos['etiquetas'] ?? [])), 0, 4),
                'faltantes' => array_map('strval', (array) ($datos['faltantes'] ?? [])),
            ];
        }

        return self::porPalabras($areas, $asunto.' '.$descripcion);
    }

    /** Respaldo sin IA: cuenta cuántas palabras clave de cada área aparecen en el texto. */
    private static function porPalabras($areas, string $texto): array
    {
        $texto = mb_strtolower($texto);
        $puntos = [];

        foreach ($areas as $area) {
            $coincidencias = 0;
            foreach (array_filter(array_map('trim', explode(',', (string) $area->palabras_clave))) as $palabra) {
                if (str_contains($texto, mb_strtolower($palabra))) {
                    $coincidencias++;
                }
            }
            if ($coincidencias > 0) {
                $puntos[$area->id] = $coincidencias;
            }
        }
        arsort($puntos);

        return [
            'origen' => 'palabras clave',
            'areas' => array_slice(array_keys($puntos), 0, 3),
            'etiquetas' => [],
            'faltantes' => [],
        ];
    }

    /** Responde preguntas de la ciudadanía sobre cómo consultar su solicitud. */
    public static function responder(string $pregunta): string
    {
        $sistema = 'Eres el asistente de consulta ciudadana de la Oficialía de Partes del H. Ayuntamiento de Salina Cruz. '
            .'Orientas sobre cómo consultar una solicitud: se necesita el folio (formato OP-AAAA-NNNNNN, que aparece en el acuse) '
            .'y los últimos 4 dígitos del teléfono registrado en ventanilla. Explicas los estados: Recibida (registrada en ventanilla), '
            .'Canalizada (turnada a las áreas), En proceso (el área la atiende) y Atendida (ya hay respuesta). '
            .'El plazo estimado de respuesta es de 15 a 30 días hábiles. Semáforo: verde en tiempo, amarillo por vencer, rojo vencida. '
            .'No inventes datos de ninguna solicitud ni pidas datos personales. Si la consulta requiere a una persona del Ayuntamiento, indícalo. '
            .'Responde en español, breve y claro.';

        return self::preguntar($sistema, $pregunta, 400)
            ?? 'El asistente no está disponible por ahora. Puede consultar su solicitud con su folio y los últimos 4 dígitos de su teléfono, o acudir a la ventanilla de Oficialía de Partes.';
    }
}