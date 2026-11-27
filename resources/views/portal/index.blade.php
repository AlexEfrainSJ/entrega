@extends('layouts.publico')

@section('contenido')
    <div class="caja">
        <h2 style="margin-top: 0;">Consulte el estado de su solicitud</h2>
        <p>Escriba el folio que aparece en su acuse y los últimos 4 dígitos del teléfono que registró en ventanilla.</p>
        <form method="POST" action="{{ route('portal.consultar') }}">
            @csrf
            <div class="rejilla">
                <div>
                    <label for="folio">Folio</label>
                    <input id="folio" name="folio" placeholder="OP-2026-000001" value="{{ old('folio') }}" required>
                </div>
                <div>
                    <label for="telefono">Últimos 4 dígitos del teléfono</label>
                    <input id="telefono" name="telefono" inputmode="numeric" maxlength="4" required>
                </div>
            </div>
            <p><button class="btn" type="submit">Consultar</button></p>
        </form>
    </div>

    <div class="caja">
        <h2 style="margin-top: 0;">Asistente de consulta</h2>
        <p>Pregunte cómo consultar su solicitud o qué significa cada estado.</p>
        <div id="chat" class="chat">Escriba su pregunta abajo.</div>
        <form id="form-asistente">
            <label for="pregunta">Su pregunta</label>
            <input id="pregunta" maxlength="300" placeholder="Por ejemplo: ¿qué significa Canalizada?">
            <p><button class="btn sec" type="submit">Preguntar</button></p>
        </form>
    </div>

    <script>
        document.getElementById('form-asistente').addEventListener('submit', async (evento) => {
            evento.preventDefault();
            const pregunta = document.getElementById('pregunta').value.trim();
            if (!pregunta) {
                return;
            }
            const chat = document.getElementById('chat');
            chat.textContent = 'Un momento...';
            try {
                const respuesta = await fetch("{{ route('portal.asistente') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ pregunta }),
                });
                const datos = await respuesta.json();
                chat.textContent = datos.respuesta || 'No se pudo obtener una respuesta. Intente de nuevo en un momento.';
            } catch (error) {
                chat.textContent = 'No se pudo conectar con el asistente.';
            }
        });
    </script>
@endsection