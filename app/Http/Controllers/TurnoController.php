<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use App\Models\User;
use App\Services\Avisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TurnoController extends Controller
{
    public function responder(Request $request, Turno $turno)
    {
        $usuario = $request->user();
        abort_unless($usuario->rol !== 'area' || $usuario->area_id === $turno->area_id, 403);

        $solicitud = $turno->solicitud;
        abort_unless($solicitud, 404);

        $datos = $request->validate([
            'estado' => ['required', Rule::in(['en_proceso', 'atendido'])],
            'respuesta' => 'required|string|min:3|max:3000',
            'evidencia' => 'required_if:estado,atendido|nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        DB::transaction(function () use ($request, $turno, $solicitud, $datos) {
            $turno->update([
                'estado' => $datos['estado'],
                'respuesta' => $datos['respuesta'],
                'respondida_at' => $datos['estado'] === 'atendido' ? now() : null,
            ]);

            if ($request->hasFile('evidencia')) {
                $solicitud->guardarDocumento($request->file('evidencia'), 'respuesta', $turno->id);
            }

            $solicitud->registrar(
                'Respuesta de área',
                $turno->area->nombre.' ('.Turno::ESTADOS[$datos['estado']].'): '.$datos['respuesta']
            );
            $solicitud->actualizarEstadoPorTurnos();
        });

        Avisos::enviar(
            User::whereIn('rol', ['admin', 'ventanilla'])->pluck('email')->all(),
            'Respuesta registrada: '.$solicitud->folio,
            'Un área registró una respuesta',
            [
                'Folio: '.$solicitud->folio,
                'Área: '.$turno->area->nombre,
                'Estado: '.Turno::ESTADOS[$datos['estado']],
                'Ingrese al sistema para revisar la evidencia.',
            ]
        );

        return back()->with('ok', 'Respuesta registrada.');
    }
}