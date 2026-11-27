<?php

namespace App\Services;

use App\Mail\AvisoMail;
use App\Models\Area;
use App\Models\Solicitud;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class Avisos
{
    public static function enviar(array $para, string $asunto, string $titulo, array $lineas, array $copia = []): void
    {
        $para = array_values(array_unique(array_filter($para)));
        if (empty($para)) {
            return;
        }
        $copia = array_values(array_diff(array_unique(array_filter($copia)), $para));

        try {
            $correo = Mail::to($para);
            if (! empty($copia)) {
                $correo->cc($copia);
            }
            $correo->send(new AvisoMail($asunto, $titulo, $lineas));
        } catch (Throwable $e) {
            Log::warning('No se pudo enviar el correo: '.$e->getMessage());
        }
    }

    /** Aviso a la persona solicitante, solo si dejó un correo. */
    public static function alCiudadano(Solicitud $solicitud, string $titulo, string $mensaje): void
    {
        if (! $solicitud->solicitante_correo) {
            return;
        }
        self::enviar(
            [$solicitud->solicitante_correo],
            'Folio '.$solicitud->folio.': '.$titulo,
            $titulo,
            [
                $mensaje,
                'Folio: '.$solicitud->folio,
                'Puede consultar el avance en el portal de consulta ciudadana con su folio y los últimos 4 dígitos de su teléfono.',
            ]
        );
    }

    /** Correos de las áreas que reciben copia de todo (Despacho de Presidencia y Secretaría Municipal). */
    public static function correosCopia(): array
    {
        return Area::where('recibe_copia', true)->pluck('correo')->all();
    }
}