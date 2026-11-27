@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
    <h1>Reportes</h1>

    <form method="GET" class="caja">
        <div class="rejilla">
            <div>
                <label for="desde">Desde</label>
                <input id="desde" type="date" name="desde" value="{{ request('desde') }}">
            </div>
            <div>
                <label for="hasta">Hasta</label>
                <input id="hasta" type="date" name="hasta" value="{{ request('hasta') }}">
            </div>
            <div>
                <label for="area">Área</label>
                <select id="area" name="area">
                    <option value="">Todas</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}" @selected(request('area') == $area->id)>{{ $area->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tipo">Tipo de asunto</label>
                <select id="tipo" name="tipo">
                    <option value="">Todos</option>
                    @foreach ($tipos as $tipo)
                        <option @selected(request('tipo') === $tipo)>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="">Todos</option>
                    @foreach (\App\Models\Solicitud::ESTADOS as $clave => $texto)
                        <option value="{{ $clave }}" @selected(request('estado') === $clave)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <p>
            <button class="btn" type="submit">Consultar</button>
            <a class="btn sec" href="{{ route('reportes.exportar', request()->query()) }}">Exportar CSV</a>
        </p>
    </form>

    <div class="tarjetas">
        <div class="tarjeta"><span>{{ $resumen['total'] }}</span>Solicitudes</div>
        <div class="tarjeta amarillo"><span>{{ $resumen['pendientes'] }}</span>Pendientes</div>
        <div class="tarjeta atendida"><span>{{ $resumen['atendidas'] }}</span>Atendidas</div>
        <div class="tarjeta rojo"><span>{{ $resumen['vencidas'] }}</span>Vencidas</div>
        <div class="tarjeta"><span>{{ $resumen['prorroga'] }}</span>Con prórroga</div>
        <div class="tarjeta"><span>{{ $resumen['promedio'] }}</span>Días hábiles promedio de atención</div>
    </div>

    <h2>Por área responsable</h2>
    <div class="tabla-scroll">
        <table>
            <thead><tr><th>Área</th><th>Turnadas</th><th>Pendientes</th><th>Atendidas</th><th style="width: 30%;">Avance</th></tr></thead>
            <tbody>
                @forelse ($porArea as $fila)
                    <tr>
                        <td>{{ $fila['nombre'] }}</td>
                        <td>{{ $fila['total'] }}</td>
                        <td>{{ $fila['pendientes'] }}</td>
                        <td>{{ $fila['atendidos'] }}</td>
                        <td style="width: 40%;"><div class="barra-graf"><i style="{{ 'width: '.round($cantidad / $maximo * 100).'%;' }}"></i></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay solicitudes turnadas con estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rejilla">
        <div>
            <h2>Por tipo de asunto</h2>
            @php($maximo = max($porTipo->max(), 1))
            <table>
                @forelse ($porTipo as $tipo => $cantidad)
                    <tr>
                        <td>{{ $tipo }}</td>
                        <td>{{ $cantidad }}</td>
                        <td style="width: 40%;"><div class="barra-graf"><i style="{{ 'width: '.round($cantidad / $maximo * 100).'%;' }}"></i></div></td>
                    </tr>
                @empty
                    <tr><td>Sin datos.</td></tr>
                @endforelse
            </table>
        </div>
        <div>
            <h2>Por estado</h2>
            @php($maximo = max($porEstado->max(), 1))
            <table>
                @forelse ($porEstado as $estado => $cantidad)
                    <tr>
                        <td>{{ \App\Models\Solicitud::ESTADOS[$estado] ?? $estado }}</td>
                        <td>{{ $cantidad }}</td>
                        <td style="width: 40%;"><div class="barra-graf"><i style="{{ 'width: '.round($cantidad / $maximo * 100).'%;' }}"></i></div></td>
                    </tr>
                @empty
                    <tr><td>Sin datos.</td></tr>
                @endforelse
            </table>
        </div>
    </div>

    <h2>Solicitudes del reporte</h2>
    @include('solicitudes._tabla', ['lista' => $solicitudes])
@endsection