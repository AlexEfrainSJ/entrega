@extends('layouts.app')

@section('titulo', 'Nueva solicitud')

@section('contenido')
    <h1>Registrar solicitud</h1>

    <form method="POST" action="{{ route('solicitudes.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="caja">
            <h2 style="margin-top: 0;">1. Datos de la solicitud</h2>
            <div class="rejilla">
                <div>
                    <label for="fecha_recepcion">Fecha de recepción</label>
                    <input id="fecha_recepcion" type="date" name="fecha_recepcion" value="{{ old('fecha_recepcion', now()->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label for="tipo_asunto">Tipo de asunto</label>
                    <select id="tipo_asunto" name="tipo_asunto">
                        @foreach ($tipos as $tipo)
                            <option @selected(old('tipo_asunto') === $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="dependencia_origen">Dependencia de origen (si aplica)</label>
                    <input id="dependencia_origen" name="dependencia_origen" maxlength="120" value="{{ old('dependencia_origen') }}">
                </div>
            </div>
            <label for="asunto">Asunto</label>
            <input id="asunto" name="asunto" maxlength="200" value="{{ old('asunto') }}" required>
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
        </div>

        <div class="caja">
            <h2 style="margin-top: 0;">2. Persona solicitante</h2>
            <div class="rejilla">
                <div>
                    <label for="solicitante_nombre">Nombre completo</label>
                    <input id="solicitante_nombre" name="solicitante_nombre" maxlength="150" value="{{ old('solicitante_nombre') }}" required>
                </div>
                <div>
                    <label for="solicitante_telefono">Teléfono (10 dígitos)</label>
                    <input id="solicitante_telefono" name="solicitante_telefono" inputmode="numeric" maxlength="10" value="{{ old('solicitante_telefono') }}" required>
                </div>
                <div>
                    <label for="solicitante_correo">Correo electrónico (opcional)</label>
                    <input id="solicitante_correo" type="email" name="solicitante_correo" maxlength="120" value="{{ old('solicitante_correo') }}">
                </div>
                <div>
                    <label for="solicitante_colonia">Colonia</label>
                    <input id="solicitante_colonia" name="solicitante_colonia" maxlength="120" value="{{ old('solicitante_colonia') }}" required>
                </div>
            </div>
        </div>

        <div class="caja">
            <h2 style="margin-top: 0;">3. Revisión inicial</h2>
            <label class="check"><input type="checkbox" name="legible" value="1" @checked(old('asunto') === null || old('legible'))> El documento es legible</label>
            <label class="check"><input type="checkbox" name="cumple_requisitos" value="1" @checked(old('asunto') === null || old('cumple_requisitos'))> Cumple los requisitos básicos de recepción</label>
            <label for="revision_notas">Observaciones de la revisión</label>
            <textarea id="revision_notas" name="revision_notas" rows="2">{{ old('revision_notas') }}</textarea>
        </div>

        <div class="caja">
            <h2 style="margin-top: 0;">4. Documento digitalizado</h2>
            <label for="documento">Archivo de la solicitud (PDF, JPG o PNG, máximo 10 MB)</label>
            <input id="documento" type="file" name="documento" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>

        <div class="caja">
            <h2 style="margin-top: 0;">5. Canalización</h2>
            <button type="button" id="btn-ia" class="btn sec chico">Sugerir áreas con IA</button>
            <p id="ia-salida" style="color: var(--gris);"></p>
            <div class="rejilla">
                @foreach ($areas as $area)
                    <label class="check">
                        <input type="checkbox" name="areas[]" value="{{ $area->id }}" @checked(in_array($area->id, old('areas', [])))>
                        {{ $area->nombre }}
                    </label>
                @endforeach
            </div>
            <label for="etiquetas">Etiquetas</label>
            <input id="etiquetas" name="etiquetas" maxlength="200" value="{{ old('etiquetas') }}">
            <p><small>Si no elige áreas ahora, podrá turnar la solicitud después desde el expediente. Presidencia y Secretaría reciben copia de cada turnado.</small></p>
        </div>

        <button class="btn" type="submit">Registrar solicitud y generar folio</button>
    </form>

    <script>
        document.getElementById('btn-ia').addEventListener('click', async () => {
            const salida = document.getElementById('ia-salida');
            salida.textContent = 'Analizando la solicitud...';
            try {
                const respuesta = await fetch("{{ route('ia.sugerir') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        asunto: document.getElementById('asunto').value,
                        descripcion: document.getElementById('descripcion').value,
                    }),
                });
                if (!respuesta.ok) {
                    salida.textContent = 'Escriba primero el asunto para obtener una sugerencia.';
                    return;
                }
                const datos = await respuesta.json();
                document.querySelectorAll('input[name="areas[]"]').forEach((caja) => {
                    caja.checked = datos.areas.includes(Number(caja.value));
                });
                if (datos.etiquetas.length) {
                    document.getElementById('etiquetas').value = datos.etiquetas.join(', ');
                }
                let texto = 'Sugerencia (' + datos.origen + '): '
                    + (datos.areas.length ? 'se marcaron las áreas sugeridas.' : 'no se encontraron áreas probables.')
                    + ' Revise antes de guardar.';
                if (datos.faltantes.length) {
                    texto += ' Datos que podrían faltar: ' + datos.faltantes.join('; ') + '.';
                }
                salida.textContent = texto;
            } catch (error) {
                salida.textContent = 'No se pudo obtener la sugerencia.';
            }
        });
    </script>
@endsection