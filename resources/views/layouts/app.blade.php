<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Panel') · Oficialía de Partes</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('img/m.jpeg') }}">
</head>
<body>
<header class="barra no-imprimir">
    <a class="marca" href="{{ route('panel') }}">
        <img class="logo logo-barra" src="{{ asset('img/m.jpeg') }}" alt="Municipio de Salina Cruz 2025-2027">
        <span>Oficialía de Partes <small>Salina Cruz</small></span>
    </a>
    <nav>
        <a href="{{ route('panel') }}" @class(['activo' => request()->routeIs('panel')])>Panel</a>
        <a href="{{ route('solicitudes.index') }}" @class(['activo' => request()->routeIs('solicitudes.index', 'solicitudes.show')])>Solicitudes</a>
        @if (auth()->user()->rol !== 'area')
            <a href="{{ route('solicitudes.create') }}" @class(['activo' => request()->routeIs('solicitudes.create')])>Nueva solicitud</a>
            <a href="{{ route('reportes.index') }}" @class(['activo' => request()->routeIs('reportes.*')])>Reportes</a>
        @endif
        @if (auth()->user()->rol === 'admin')
            <a href="{{ route('bitacora') }}" @class(['activo' => request()->routeIs('bitacora')])>Bitácora</a>
        @endif
    </nav>
    <div class="usuario">
        <span>{{ auth()->user()->name }} · {{ auth()->user()->rol }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn sec chico" type="submit">Salir</button>
        </form>
    </div>
</header>

<main>
    @if (session('ok'))
        <div class="aviso ok">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="aviso error">
            <strong>Revise lo siguiente:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</main>
</body>
</html>