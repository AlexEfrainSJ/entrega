@extends('layouts.publico')

@section('titulo', 'Acceso del personal')

@section('contenido')
    <div class="caja">
        <h2 style="margin-top: 0;">Acceso del personal municipal</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Correo</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" required>

            <label class="check"><input type="checkbox" name="recordar"> Mantener la sesión abierta</label>
            <button class="btn" type="submit">Entrar</button>
        </form>
    </div>
@endsection