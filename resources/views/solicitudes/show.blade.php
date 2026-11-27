@extends('layouts.app')

@section('titulo', $solicitud->folio)

@section('contenido')
    @php($usuario = auth()->user())
    @php($gestiona = $usuario->rol !== 'area')

    <h1>Expediente {{ $solicitud->folio }} @include('partials.semaforo', ['s' => $solicitud])</h1>

    <div class="caja">
        <dl class="datos">
            <div><dt>Estado</dt><dd>{{ $solicitud->estado_texto }}</dd></div>
            <div><dt>Fecha de recepción</dt><dd>{{ $solicitud->fecha_recepcion->format('d/m/Y') }}</dd></div>
            <div>
                <dt>Fecha límite</dt>
                <dd>{{ $solicitud->fecha_limite->format('d/m/Y') }} @if ($solicitud->prorroga) (con prórroga) @endif</dd>
            </div>
            <div><dt>Días hábiles transcurridos</dt><dd>{{ $solicitud->dias_transcurridos }} de {{ $solicitud->plazo_vigente }}</dd></div>
            <div><dt>Tipo de asunto</dt><dd>{{ $solicitud->tipo_asunto }}</dd></div>
            <div><dt>Dependencia de origen</dt><dd>{{ $solicitud->dependencia_origen ?: '—' }}</dd></div>
            <div><dt>Recibió</dt><dd>{{ $solicitud->recibio->name }}</dd></div>
            <div><dt>Persona solicitante</dt><dd>{{ $solicitud->solicitante_nombre }}</dd></div>
            <div><dt>Teléfono</dt><dd>{{ $solicitud->solicitante_telefono }}</dd></div>
            <div><dt>Correo</dt><dd>{{ $solicitud->solicitante_correo ?: '—' }}</dd></div>
            <div><dt>Colonia</dt><dd>{{ $solicitud->solicitante_colonia }}</dd></div>
            <div><dt>Etiquetas</dt><dd>{{ $solicitud->etiquetas ?: '—' }}</dd></div>
        </dl>

        <p><strong>Asunto:</strong> {{ $solicitud->asunto }}</p>
        @if ($solicitud->descripcion)
            <p>{{ $solicitud->descripcion }}</p>
        @endif
        <p>
            <small>
                Revisión inicial: documento legible, {{ $solicitud->legible ? 'sí' : 'no' }};
                cumple requisitos, {{ $solicitud->cumple_requisitos ? 'sí' : 'no' }}.
                {{ $solicitud->revision_notas }}
            </small>
        </p>

        @if ($gestiona)
            <a class="btn sec chico" target="_blank" href="{{ route('solicitudes.acuse', $solicitud) }}">Ver e imprimir acuse</a>
            @if ($solicitud->turnos->whereNotNull('apercibimiento_at')->isNotEmpty())
                <a class="btn peligro chico" target="_blank" href="{{ route('solicitudes.apercibimiento', $solicitud) }}">Ver apercibimiento</a>
            @endif
        @endif
    </div>

    <h2>Documentos del expediente</h2>
    <div class="caja">
        @forelse ($solicitud->documentos as $documento)
            <p>
                <strong>{{ \App\Models\Documento::TIPOS[$documento->tipo] ?? $documento->tipo }}:</strong>
                {{ $documento->nombre }} —
                <a href="{{ route('documentos.ver', $documento) }}" target="_blank">Ver</a> ·
                <a href="{{ route('documentos.ver', [$documento, 'descargar' => 1]) }}">Descargar</a>
            </p>
        @empty
            <p>Este expediente no tiene documentos.</p>
        @endforelse

        @if ($gestiona)
            <form method="POST" action="{{ route('solicitudes.documento', $solicitud) }}" enctype="multipart/form-data">
                @csrf
                <div class="rejilla">
                    <div>
                        <label for="tipo">Tipo de documento</label>
                        <select id="tipo" name="tipo">
                            <option value="solicitud">Documento de la solicitud</option>
                            <option value="respuesta">Respuesta (visible para la ciudadanía)</option>
                            <option value="permiso">Permiso o aviso autorizado (visible para la ciudadanía)</option>
                        </select>
                    </div>
                    <div>
                        <label for="documento">Archivo (PDF, JPG o PNG)</label>
                        <input id="documento" type="file" name="documento" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                </div>
                <p><button class="btn sec chico" type="submit">Adjuntar al expediente</button></p>
            </form>
        @endif
    </div>

    <h2>Áreas responsables</h2>
    @forelse ($solicitud->turnos as $turno)
        <div class="caja">
            <strong>{{ $turno->area->nombre }}</strong>
            · {{ \App\Models\Turno::ESTADOS[$turno->estado] }}
            · canalizada el {{ $turno->canalizada_at->format('d/m/Y') }}
            @if ($turno->recordatorio_at) · recordatorio enviado el {{ $turno->recordatorio_at->format('d/m/Y') }} @endif
            @if ($turno->apercibimiento_at) · apercibimiento generado el {{ $turno->apercibimiento_at->format('d/m/Y') }} @endif

            @if ($turno->respuesta)
                <p><strong>Respuesta:</strong> {{ $turno->respuesta }}</p>
            @endif

            @if ($turno->estado !== 'atendido' && ($gestiona || $usuario->area_id === $turno->area_id))
                <form method="POST" action="{{ route('turnos.responder', $turno) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="rejilla">
                        <div>
                            <label>Estado de la atención</label>
                            <select name="estado">
                                <option value="en_proceso">En proceso</option>
                                <option value="atendido">Atendido</option>
                            </select>
                        </div>
                        <div>
                            <label>Evidencia (obligatoria al marcar como atendido)</label>
                            <input type="file" name="evidencia" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    <label>Respuesta u observaciones</label>
                    <textarea name="respuesta" rows="3" required></textarea>
                    <p><button class="btn chico" type="submit">Registrar respuesta</button></p>
                </form>
            @endif
        </div>
    @empty
        <div class="caja">Esta solicitud todavía no se ha turnado a ningún área.</div>
    @endforelse

    @if ($gestiona && $areasLibres->isNotEmpty())
        <div class="caja">
            <form method="POST" action="{{ route('solicitudes.canalizar', $solicitud) }}">
                @csrf
                <strong>Turnar a áreas</strong>
                <div class="rejilla">
                    @foreach ($areasLibres as $area)
                        <label class="check"><input type="checkbox" name="areas[]" value="{{ $area->id }}"> {{ $area->nombre }}</label>
                    @endforeach
                </div>
                <button class="btn chico" type="submit">Turnar y notificar por correo</button>
            </form>
        </div>
    @endif

    @if ($gestiona)
        <h2>Seguimiento</h2>
        <div class="caja rejilla">
            <form method="POST" action="{{ route('solicitudes.estado', $solicitud) }}">
                @csrf
                <label for="estado">Cambiar el estado manualmente</label>
                <select id="estado" name="estado">
                    @foreach (\App\Models\Solicitud::ESTADOS as $clave => $texto)
                        <option value="{{ $clave }}" @selected($solicitud->estado === $clave)>{{ $texto }}</option>
                    @endforeach
                </select>
                <label for="nota">Nota (queda en el historial)</label>
                <input id="nota" name="nota" maxlength="300" required>
                <p><button class="btn chico" type="submit">Actualizar estado</button></p>
            </form>

            @if (! $solicitud->prorroga && $solicitud->estado !== 'atendida')
                <form method="POST" action="{{ route('solicitudes.prorroga', $solicitud) }}">
                    @csrf
                    <label for="motivo_prorroga">Autorizar prórroga de 15 días hábiles</label>
                    <input id="motivo_prorroga" name="motivo" minlength="5" maxlength="300" placeholder="Motivo y quién la autorizó" required>
                    <p><button class="btn sec chico" type="submit">Registrar prórroga</button></p>
                </form>
            @endif
        </div>
    @endif

    

    <h2>Historial de movimientos</h2>
    <div class="caja">
        <ul class="linea">
            @foreach ($solicitud->movimientos as $movimiento)
                <li>
                    <strong>{{ $movimiento->accion }}</strong>
                    <small>{{ $movimiento->created_at->format('d/m/Y H:i') }} · {{ $movimiento->user->name ?? 'Sistema' }}</small>
                    @if ($movimiento->detalle)
                        <br>{{ $movimiento->detalle }}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endsection