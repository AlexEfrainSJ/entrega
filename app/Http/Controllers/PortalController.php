<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Solicitud;
use App\Services\Asistente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    public function inicio()
    {
        return view('portal.index');
    }

    public function consultar(Request $request)
    {
        $datos = $request->validate([
            'folio' => 'required|string|max:30',
            'telefono' => 'required|digits:4',
        ]);

        $solicitud = Solicitud::where('folio', strtoupper(trim($datos['folio'])))->first();
        $ultimos = $solicitud
            ? substr(preg_replace('/[^0-9]/', '', $solicitud->solicitante_telefono), -4)
            : null;

        if (! $solicitud || $ultimos !== $datos['telefono']) {
            return back()
                ->withInput($request->only('folio'))
                ->withErrors(['folio' => 'No encontramos una solicitud con esos datos. Verifique el folio y los últimos 4 dígitos del teléfono.']);
        }

        $request->session()->put('consulta_folio', $solicitud->folio);

        $solicitud->load('turnos.area');
        $documentos = $solicitud->documentos()->whereIn('tipo', ['respuesta', 'permiso'])->get();
        $historial = $solicitud->movimientos()
            ->whereIn('accion', ['Solicitud registrada', 'Canalización', 'Cambio de estado', 'Prórroga autorizada'])
            ->reorder('id')
            ->get();

        return view('portal.resultado', compact('solicitud', 'documentos', 'historial'));
    }

    public function documento(Request $request, string $folio, Documento $documento)
    {
        abort_unless($request->session()->get('consulta_folio') === $folio, 403);

        $solicitud = $documento->solicitud;
        abort_unless(
            $solicitud && $solicitud->folio === $folio && in_array($documento->tipo, ['respuesta', 'permiso'], true),
            404
        );
        abort_unless(Storage::exists($documento->ruta), 404);

        return Storage::download($documento->ruta, $documento->nombre);
    }

    public function asistente(Request $request)
    {
        $datos = $request->validate(['pregunta' => 'required|string|max:300']);

        return response()->json(['respuesta' => Asistente::responder($datos['pregunta'])]);
    }
}