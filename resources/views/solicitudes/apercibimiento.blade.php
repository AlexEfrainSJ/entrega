<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Apercibimiento {{ $solicitud->folio }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
<div class="hoja">
    <p class="no-imprimir">
        <button class="btn" onclick="window.print()">Imprimir</button>
        <a href="{{ route('solicitudes.show', $solicitud) }}">Volver al expediente</a>
    </p>

    <img class="logo logo-hoja" src="{{ asset('img/municipio.jpg') }}" alt="Municipio de Salina Cruz 2025-2027">

    <p style="margin: 0; text-align: center;">H. Ayuntamiento de Salina Cruz · Oficialía de Partes</p>
    <h1 style="margin: 4px 0 16px; text-align: center;">Aviso de apercibimiento</h1>
    <p style="text-align: right;">Salina Cruz, Oaxaca, a {{ now()->format('d/m/Y') }}.</p>

    @foreach ($solicitud->turnos->whereNotNull('apercibimiento_at') as $turno)
        <div style="margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid var(--borde);">
            <p><strong>Para:</strong> Titular de {{ $turno->area->nombre }}</p>
            <p><strong>Con copia a:</strong> Recursos Humanos ({{ config('services.oficialia.correo_rh') }})</p>
            <p><strong>Folio:</strong> {{ $solicitud->folio }} · <strong>Asunto:</strong> {{ $solicitud->asunto }}</p>
            <p>
                Se hace de su conocimiento que la solicitud citada fue turnada a su área el
                {{ $turno->canalizada_at->format('d/m/Y') }} y que, a la fecha,
                {{ \App\Support\DiasHabiles::entre($turno->canalizada_at, now()) }} días hábiles después,
                no se ha recibido en Oficialía de Partes la respuesta ni la evidencia de su atención.
                Se le exhorta a atender el asunto a la brevedad y a remitir la documentación correspondiente.
            </p>
        </div>
    @endforeach

    <p><small>Este documento es un borrador generado por el sistema y queda sujeto a la validación de las autoridades y a los procedimientos administrativos del Ayuntamiento.</small></p>

    <div style="margin-top: 60px; width: 50%; padding-top: 6px; text-align: center; border-top: 1px solid var(--texto);">Oficialía de Partes</div>
</div>
</body>
</html>