@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
    <h1>Panel de seguimiento</h1>

    <div class="tarjetas">
        <div class="tarjeta"><span>{{ $solicitudes->count() }}</span>Solicitudes</div>
        <div class="tarjeta verde"><span>{{ $conteo['verde'] ?? 0 }}</span>En tiempo</div>
        <div class="tarjeta amarillo"><span>{{ $conteo['amarillo'] ?? 0 }}</span>Por vencer</div>
        <div class="tarjeta rojo"><span>{{ $conteo['rojo'] ?? 0 }}</span>Vencidas</div>
        <div class="tarjeta atendida"><span>{{ $conteo['atendida'] ?? 0 }}</span>Atendidas</div>
        <div class="tarjeta"><span>{{ $solicitudes->where('prorroga', true)->count() }}</span>Con prórroga</div>
    </div>

    <h2>Requieren atención</h2>
    @include('solicitudes._tabla', ['lista' => $urgentes])
    <p><a href="{{ route('solicitudes.index') }}">Ver todas las solicitudes</a></p>
@endsection