<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function ver(Request $request, Documento $documento)
    {
        $solicitud = $documento->solicitud;
        abort_unless($solicitud && $solicitud->visiblePara($request->user()), 403);
        abort_unless(Storage::exists($documento->ruta), 404);

        return $request->boolean('descargar')
            ? Storage::download($documento->ruta, $documento->nombre)
            : Storage::response($documento->ruta, $documento->nombre);
    }
}
