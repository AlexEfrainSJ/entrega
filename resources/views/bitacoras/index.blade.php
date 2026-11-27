@extends('layouts.app')

@section('titulo', 'Bitácora')

@section('contenido')
    <h1>Bitácora de movimientos</h1>

    <form method="GET" class="caja">
        <label for="folio">Folio</label>
        <input id="folio" name="folio" value="{{ request('folio') }}" placeholder="OP-2026-000001">
        <p>
            <button class="btn" type="submit">Buscar</button>
            <a class="btn sec" href="{{ route('bitacora') }}">Limpiar</a>
        </p>
    </form>

    <div class="tabla-scroll">
        <table>
            <thead><tr><th>Fecha</th><th>Folio</th><th>Usuario</th><th>Acción</th><th>Detalle</th></tr></thead>
            <tbody>
                @forelse ($movimientos as $movimiento)
                    <tr>
                        <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movimiento->folio }}</td>
                        <td>{{ $movimiento->user->name ?? 'Sistema' }}</td>
                        <td>{{ $movimiento->accion }}</td>
                        <td>{{ $movimiento->detalle }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay movimientos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection