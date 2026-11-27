<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Acuse {{ $solicitud->folio }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
<div class="hoja">
    <p class="no-imprimir">
        <button class="btn" onclick="window.print()">Imprimir</button>
        <a href="{{ route('solicitudes.show', $solicitud) }}">Volver al expediente</a>
    </p>

    <img class="logo logo-hoja" src="{{ asset('img/m.jpeg') }}" alt="Municipio de Salina Cruz 2025-2027">

    <p style="margin: 0; text-align: center;">H. Ayuntamiento de Salina Cruz</p>
    <h1 style="margin: 4px 0 0; text-align: center;">Acuse de recibo</h1>
    <p style="margin: 0 0 16px; text-align: center;">Oficialía de Partes</p>

    <div style="margin-bottom: 18px; padding: 14px; text-align: center; border: 2px solid var(--verde); border-radius: 10px;">
        <small>Folio</small>
        <div style="font-size: 1.8rem; font-weight: 700; letter-spacing: 1px;">{{ $solicitud->folio }}</div>
    </div>

    <dl class="datos">
        <div><dt>Fecha de recepción</dt><dd>{{ $solicitud->fecha_recepcion->format('d/m/Y') }}</dd></div>
        <div><dt>Recibió</dt><dd>{{ $solicitud->recibio->name }}</dd></div>
        <div><dt>Persona solicitante</dt><dd>{{ $solicitud->solicitante_nombre }}</dd></div>
        <div><dt>Tipo de asunto</dt><dd>{{ $solicitud->tipo_asunto }}</dd></div>
        <div><dt>Plazo estimado de respuesta</dt><dd>De 15 a 30 días hábiles</dd></div>
        <div><dt>Fecha límite ordinaria</dt><dd>{{ $solicitud->fecha_limite->format('d/m/Y') }}</dd></div>
    </dl>

    <p><strong>Asunto:</strong> {{ $solicitud->asunto }}</p>
    @if ($solicitud->turnos->isNotEmpty())
        <p><strong>Turnada a:</strong> {{ $solicitud->turnos->pluck('area.nombre')->implode(', ') }}</p>
    @endif

    <p>
        Para conocer el avance de su solicitud, ingrese a {{ url('/') }} y capture su folio y los
        últimos 4 dígitos del teléfono que registró en ventanilla.
    </p>

    <h2>Datos para la copia física</h2>
    <p style="padding: 10px; border: 1px dashed var(--gris);">
        Recibido el {{ $solicitud->fecha_recepcion->format('d/m/Y') }} por {{ $solicitud->recibio->name }}.
        Folio {{ $solicitud->folio }}.
    </p>

    <div style="display: flex; gap: 40px; margin-top: 60px; text-align: center;">
        <div style="flex: 1; padding-top: 6px; border-top: 1px solid var(--texto);">Recibió (Oficialía de Partes)</div>
        <div style="flex: 1; padding-top: 6px; border-top: 1px solid var(--texto);">Persona solicitante</div>
    </div>
</div>
</body>
</html>