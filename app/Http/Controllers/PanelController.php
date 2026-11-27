<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function index(Request $request)
    {
        $solicitudes = Solicitud::visiblesPara($request->user())
            ->with('turnos.area')
            ->latest('id')
            ->get();

        $conteo = $solicitudes->countBy(fn ($s) => $s->semaforo);

        $urgentes = $solicitudes
            ->filter(fn ($s) => in_array($s->semaforo, ['rojo', 'amarillo'], true))
            ->sortByDesc('dias_transcurridos')
            ->take(10);

        return view('panel', compact('solicitudes', 'conteo', 'urgentes'));
    }
}