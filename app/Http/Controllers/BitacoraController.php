<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        $movimientos = Movimiento::with('user')
            ->when($request->query('folio'), fn ($q, $folio) => $q->where('folio', 'like', '%'.$folio.'%'))
            ->latest('id')
            ->limit(300)
            ->get();

        return view('bitacora.index', compact('movimientos'));
    }
}