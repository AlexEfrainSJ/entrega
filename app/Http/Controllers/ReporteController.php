<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    private function consulta(Request $request)
    {
        $consulta = Solicitud::with('turnos.area')->orderByDesc('fecha_recepcion');

        if ($desde = $request->query('desde')) {
            $consulta->whereDate('fecha_recepcion', '>=', $desde);
        }
        if ($hasta = $request->query('hasta')) {
            $consulta->whereDate('fecha_recepcion', '<=', $hasta);
        }
        if ($area = $request->query('area')) {
            $consulta->whereHas('turnos', fn ($t) => $t->where('area_id', $area));
        }
        if ($tipo = $request->query('tipo')) {
            $consulta->where('tipo_asunto', $tipo);
        }
        if ($estado = $request->query('estado')) {
            $consulta->where('estado', $estado);
        }

        return $consulta->get();
    }

    public function index(Request $request)
    {
        $solicitudes = $this->consulta($request);
        $atendidas = $solicitudes->where('estado', 'atendida');

        $resumen = [
            'total' => $solicitudes->count(),
            'pendientes' => $solicitudes->where('estado', '!=', 'atendida')->count(),
            'atendidas' => $atendidas->count(),
            'vencidas' => $solicitudes->filter(fn ($s) => $s->semaforo === 'rojo')->count(),
            'prorroga' => $solicitudes->where('prorroga', true)->count(),
            'promedio' => $atendidas->isEmpty() ? 0 : round($atendidas->avg('dias_transcurridos'), 1),
        ];

        $porArea = Area::orderBy('nombre')->get()->map(function ($area) use ($solicitudes) {
            $turnos = $solicitudes->flatMap(fn ($s) => $s->turnos)->where('area_id', $area->id);

            return [
                'nombre' => $area->nombre,
                'total' => $turnos->count(),
                'pendientes' => $turnos->where('estado', '!=', 'atendido')->count(),
                'atendidos' => $turnos->where('estado', 'atendido')->count(),
            ];
        })->filter(fn ($fila) => $fila['total'] > 0)->values();

        return view('reportes.index', [
            'solicitudes' => $solicitudes,
            'resumen' => $resumen,
            'porArea' => $porArea,
            'porTipo' => $solicitudes->countBy('tipo_asunto'),
            'porEstado' => $solicitudes->countBy('estado'),
            'areas' => Area::orderBy('nombre')->get(),
            'tipos' => Solicitud::TIPOS,
        ]);
    }

    public function exportar(Request $request)
    {
        $solicitudes = $this->consulta($request);
        $textos = ['verde' => 'En tiempo', 'amarillo' => 'Por vencer', 'rojo' => 'Vencida', 'atendida' => 'Atendida'];

        return response()->streamDownload(function () use ($solicitudes, $textos) {
            $archivo = fopen('php://output', 'w');
            fwrite($archivo, pack('CCC', 0xEF, 0xBB, 0xBF)); // marca UTF-8 para que Excel muestre bien los acentos

            fputcsv($archivo, [
                'Folio', 'Fecha de recepción', 'Asunto', 'Tipo de asunto', 'Colonia', 'Estado',
                'Semáforo', 'Días hábiles transcurridos', 'Fecha límite', 'Prórroga', 'Áreas',
            ], ',', '"', '');

            foreach ($solicitudes as $s) {
                fputcsv($archivo, [
                    $s->folio,
                    $s->fecha_recepcion->format('d/m/Y'),
                    $s->asunto,
                    $s->tipo_asunto,
                    $s->solicitante_colonia,
                    $s->estado_texto,
                    $textos[$s->semaforo],
                    $s->dias_transcurridos,
                    $s->fecha_limite->format('d/m/Y'),
                    $s->prorroga ? 'Sí' : 'No',
                    $s->turnos->pluck('area.nombre')->implode(' / '),
                ], ',', '"', '');
            }
            fclose($archivo);
        }, 'reporte-solicitudes-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}