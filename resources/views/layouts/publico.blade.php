<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Consulta de solicitudes') · Oficialía de Partes</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('img/m.jpeg') }}">
</head>
<body>
<div class="portada">
    <div class="publico" style="padding-top: 0; padding-bottom: 0; display: flex; align-items: center; gap: 20px;">
        <img class="logo logo-portada" src="{{ asset('img/m.jpeg') }}" alt="Municipio de Salina Cruz 2025-2027">
        <div>
            <h1>Oficialía de Partes</h1>
            <p style="margin: 4px 0 0;">H. Ayuntamiento de Salina Cruz · Consulta de solicitudes ciudadanas</p>
        </div>
    </div>
</div>

<div class="publico">
    @if ($errors->any())
        <div class="aviso error">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')

    <p style="margin-top: 32px; font-size: .85rem; text-align: center;">
        <a href="{{ route('login') }}">Acceso para personal municipal</a>
    </p>
</div>
</body>
</html>