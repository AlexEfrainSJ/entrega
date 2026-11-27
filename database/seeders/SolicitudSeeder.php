<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Solicitud;
use App\Models\User;
use App\Support\DiasHabiles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SolicitudSeeder extends Seeder
{
    public function run(): void
    {
        $ventanilla = User::where('rol', 'ventanilla')->first();

        $casos = [
            [
                'asunto' => 'Lámpara de alumbrado público descompuesta en el parque central',
                'tipo' => 'Servicios públicos', 'colonia' => 'Centro',
                'nombre' => 'Ana Martínez Peña', 'telefono' => '9711234567',
                'area' => 'Regiduría de Parques y Jardines', 'dias' => 2, 'estado' => 'en_proceso', 'turno' => 'en_proceso',
                'respuesta' => 'Se programó la visita de la cuadrilla.', 'prorroga' => false,
            ],
            [
                'asunto' => 'Bache de gran tamaño en la avenida Tampico',
                'tipo' => 'Servicios públicos', 'colonia' => 'Rincón del Bosque',
                'nombre' => 'Luis Hernández Núñez', 'telefono' => '9712345678',
                'area' => 'Secretaría de Obras Públicas y Desarrollo Urbano', 'dias' => 11, 'estado' => 'canalizada', 'turno' => 'pendiente',
                'respuesta' => null, 'prorroga' => false,
            ],
            [
                'asunto' => 'Fuga de agua potable en la esquina de la calle Cuauhtémoc',
                'tipo' => 'Servicios públicos', 'colonia' => 'Santa Rosa',
                'nombre' => 'Carla Ñáñez Ruiz', 'telefono' => '9713456789',
                'area' => 'Regiduría de Aguas Residuales y Alcantarillado', 'dias' => 18, 'estado' => 'canalizada', 'turno' => 'pendiente',
                'respuesta' => null, 'prorroga' => false,
            ],
            [
                'asunto' => 'Permiso para evento deportivo en la unidad deportiva',
                'tipo' => 'Permiso', 'colonia' => 'Cantarranas',
                'nombre' => 'Jorge Ruiz López', 'telefono' => '9714567890',
                'area' => 'Comisaría de Seguridad Pública Municipal', 'dias' => 20, 'estado' => 'atendida', 'turno' => 'atendido',
                'respuesta' => 'Permiso autorizado. Se anexa el oficio correspondiente.', 'prorroga' => false,
            ],
            [
                'asunto' => 'Solicitud de apoyo para el techado de una vivienda',
                'tipo' => 'Petición', 'colonia' => 'Lomas de Salina Cruz',
                'nombre' => 'María Gómez Cruz', 'telefono' => '9715678901',
                'area' => 'Presidencia Honoraria del Sistema Municipal DIF', 'dias' => 18, 'estado' => 'en_proceso', 'turno' => 'en_proceso',
                'respuesta' => 'Se realizó el estudio socioeconómico.', 'prorroga' => true,
            ],
        ];

        foreach ($casos as $c) {
            $recepcion = now()->subWeekdays($c['dias'])->startOfDay();

            $solicitud = Solicitud::create([
                'folio' => 'TEMP-'.Str::random(20),
                'fecha_recepcion' => $recepcion,
                'asunto' => $c['asunto'],
                'descripcion' => $c['asunto'].'. Se solicita la atención del Ayuntamiento.',
                'tipo_asunto' => $c['tipo'],
                'solicitante_nombre' => $c['nombre'],
                'solicitante_telefono' => $c['telefono'],
                'solicitante_colonia' => $c['colonia'],
                'estado' => $c['estado'],
                'fecha_limite' => DiasHabiles::sumar($recepcion, $c['prorroga'] ? 30 : 15),
                'prorroga' => $c['prorroga'],
                'prorroga_motivo' => $c['prorroga'] ? 'Asunto de mayor complejidad.' : null,
                'canalizada_at' => $recepcion,
                'atendida_at' => $c['estado'] === 'atendida' ? now()->subWeekdays(5) : null,
                'recibido_por' => $ventanilla->id,
            ]);
            $solicitud->update(['folio' => sprintf('OP-%s-%06d', now()->format('Y'), $solicitud->id)]);

            $solicitud->turnos()->create([
                'area_id' => Area::where('nombre', $c['area'])->value('id'),
                'estado' => $c['turno'],
                'canalizada_at' => $recepcion,
                'respuesta' => $c['respuesta'],
                'respondida_at' => $c['turno'] === 'atendido' ? now()->subWeekdays(5) : null,
            ]);

            $solicitud->registrar('Solicitud registrada', 'Datos de ejemplo.');
            $solicitud->registrar('Canalización', 'Área: '.$c['area']);
        }
    }
}