@extends('layouts.app')

@section('titulo', 'Solicitudes')

@section('contenido')
    <h1>Solicitudes</h1>

    <form method="GET" class="caja">
        <div class="rejilla">
            <div>
                <label for="q">Folio, nombre o asunto</label>
                <input id="q" name="q" value="{{ request('q') }}">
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
            <div>
                <label for="semaforo">Semáforo</label>
                <select id="semaforo" name="semaforo">
                    <option value="">Todos</option>
                    @foreach (['verde' => 'En tiempo', 'amarillo' => 'Por vencer', 'rojo' => 'Vencida', 'atendida' => 'Atendida'] as $clave => $texto)
                        <option value="{{ $clave }}" @selected(request('semaforo') === $clave)>{{ $texto }}</option>
                    @endforeach
                </select>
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
        </div>
        <p>
            <button class="btn" type="submit">Filtrar</button>
            <a class="btn sec" href="{{ route('solicitudes.index') }}">Limpiar</a>
        </p>
    </form>

    @include('solicitudes._tabla', ['lista' => $solicitudes])
@endsection