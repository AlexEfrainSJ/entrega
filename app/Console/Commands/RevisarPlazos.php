<?php

namespace App\Console\Commands;

use App\Models\Solicitud;
use App\Models\Turno;
use App\Services\Avisos;
use App\Support\DiasHabiles;
use Illuminate\Console\Command;

class RevisarPlazos extends Command
{
    protected $signature = 'solicitudes:revisar-plazos';

    protected $description = 'Envía recordatorios a los 15 días hábiles y genera apercibimientos a los 30 días hábiles sin respuesta';

    public function handle(): int
    {
        $hoy = now();
        $recordatorios = 0;
        $apercibimientos = 0;

        $turnos = Turno::with(['solicitud', 'area'])
            ->whereIn('estado', ['pendiente', 'en_proceso'])
            ->whereHas('solicitud')
            ->get();

        foreach ($turnos as $turno) {
            $solicitud = $turno->solicitud;
            $area = $turno->area;
            $dias = DiasHabiles::entre($turno->canalizada_at, $hoy);

            if ($dias >= Solicitud::PLAZO_MAXIMO && ! $turno->apercibimiento_at) {
                $turno->update(['apercibimiento_at' => $hoy]);
                $solicitud->registrar(
                    'Apercibimiento',
                    'Se cumplieron '.$dias.' días hábiles sin respuesta de '.$area->nombre.'. Documento generado, sujeto a validación del Ayuntamiento.'
                );
                Avisos::enviar(
                    [$area->correo],
                    'Apercibimiento: '.$solicitud->folio,
                    'Aviso de apercibimiento por falta de respuesta',
                    [
                        'Folio: '.$solicitud->folio,
                        'Asunto: '.$solicitud->asunto,
                        'Han transcurrido '.$dias.' días hábiles desde que se turnó a su área sin que se reciba respuesta.',
                        'Este aviso está sujeto a la validación de las autoridades y de los procedimientos administrativos del Ayuntamiento.',
                    ],
                    array_merge(Avisos::correosCopia(), [config('services.oficialia.correo_rh')])
                );
                $apercibimientos++;
            } elseif ($dias >= Solicitud::PLAZO_BASE && ! $turno->recordatorio_at) {
                $turno->update(['recordatorio_at' => $hoy]);
                $solicitud->registrar(
                    'Recordatorio',
                    'Se cumplieron '.$dias.' días hábiles sin atención de '.$area->nombre.'. Recordatorio enviado al área.'
                );
                Avisos::enviar(
                    [$area->correo],
                    'Recordatorio de plazo: '.$solicitud->folio,
                    'Solicitud pendiente de respuesta',
                    [
                        'Folio: '.$solicitud->folio,
                        'Asunto: '.$solicitud->asunto,
                        'Han transcurrido '.$dias.' días hábiles desde que se turnó a su área.',
                        'Por favor registre su respuesta y la evidencia de atención en el sistema.',
                    ]
                );
                $recordatorios++;
            }
        }

        $this->info('Recordatorios enviados: '.$recordatorios.'. Apercibimientos generados: '.$apercibimientos.'.');

        return self::SUCCESS;
    }
}