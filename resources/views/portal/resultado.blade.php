@extends('layouts.publico')

@section('titulo', 'Folio '.$solicitud->folio)

@section('contenido')
    <div class="caja">
        <h2 style="margin-top: 0;">Folio {{ $solicitud->folio }}</h2>
        <dl class="datos">
            <div><dt>Estado</dt><dd>{{ $solicitud->estado_texto }}</dd></div>
            <div><dt>Seguimiento</dt><dd>@include('partials.semaforo', ['s' => $solicitud])</dd></div>
            <div><dt>Fecha de recepción</dt><dd>{{ $solicitud->fecha_recepcion->format('d/m/Y') }}</dd></div>
            <div><dt>Fecha límite de respuesta</dt><dd>{{ $solicitud->fecha_limite->format('d/m/Y') }}</dd></div>
        </dl>
        <p><strong>Asunto:</strong> {{ $solicitud->asunto }}</p>
    </div>

    <h2>Áreas que atienden su solicitud</h2>
    @forelse ($solicitud->turnos as $turno)
        <div class="caja">
            <strong>{{ $turno->area->nombre }}</strong> — {{ \App\Models\Turno::ESTADOS[$turno->estado] }}
            @if ($turno->estado === 'atendido' && $turno->respuesta)
                <p>{{ $turno->respuesta }}</p>
            @endif
        </div>
    @empty
        <div class="caja">Su solicitud todavía no ha sido turnada a un área.</div>
    @endforelse

    <h2>Documentos disponibles</h2>
    <div class="caja">
        @forelse ($documentos as $documento)
            <p>
                <a href="{{ route('portal.documento', [$solicitud->folio, $documento]) }}">{{ $documento->nombre }}</a>
                ({{ $documento->tipo === 'permiso' ? 'permiso o aviso autorizado' : 'respuesta' }})
            </p>
        @empty
            <p>Todavía no hay documentos disponibles para descargar.</p>
        @endforelse
    </div>

    <h2>Avance</h2>
    <div class="caja">
        <ul class="linea">
            @foreach ($historial as $movimiento)
                <li>
                    <strong>{{ $movimiento->accion }}</strong><br>
                    <small>{{ $movimiento->created_at->format('d/m/Y H:i') }}</small>
                </li>
            @endforeach
        </ul>
    </div>

    <p><a href="{{ route('portal') }}">Hacer otra consulta</a></p>
@endsection
