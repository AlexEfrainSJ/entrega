<div class="tabla-scroll">
    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Recepción</th>
                <th>Asunto</th>
                <th>Solicitante</th>
                <th>Áreas</th>
                <th>Estado</th>
                <th>Seguimiento</th>
                <th>Días hábiles</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lista as $s)
                <tr>
                    <td><a href="{{ route('solicitudes.show', $s) }}">{{ $s->folio }}</a></td>
                    <td>{{ $s->fecha_recepcion->format('d/m/Y') }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($s->asunto, 60) }}</td>
                    <td>{{ $s->solicitante_nombre }}</td>
                    <td>{{ $s->turnos->pluck('area.nombre')->implode(', ') ?: '—' }}</td>
                    <td>{{ $s->estado_texto }}</td>
                    <td>@include('partials.semaforo', ['s' => $s])</td>
                    <td>{{ $s->dias_transcurridos }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No hay solicitudes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>