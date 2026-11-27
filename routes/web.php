<?php

use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::pattern('solicitud', '[0-9]+');

// ---- Público: portal de consulta ciudadana ----
Route::get('/', [PortalController::class, 'inicio'])->name('portal');
Route::post('/consulta', [PortalController::class, 'consultar'])->middleware('throttle:10,1')->name('portal.consultar');
Route::get('/consulta/{folio}/documento/{documento}', [PortalController::class, 'documento'])->name('portal.documento');
Route::post('/asistente', [PortalController::class, 'asistente'])->middleware('throttle:10,1')->name('portal.asistente');

// ---- Acceso del personal ----
Route::get('/login', [SesionController::class, 'formulario'])->middleware('guest')->name('login');
Route::post('/login', [SesionController::class, 'entrar'])->middleware('guest');
Route::post('/logout', [SesionController::class, 'salir'])->middleware('auth')->name('logout');

// ---- Personal con sesión ----
Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    Route::get('/solicitudes', [SolicitudController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/{solicitud}', [SolicitudController::class, 'show'])->name('solicitudes.show');
    Route::get('/documentos/{documento}', [DocumentoController::class, 'ver'])->name('documentos.ver');
    Route::post('/turnos/{turno}/respuesta', [TurnoController::class, 'responder'])->name('turnos.responder');

    // Ventanilla y administrador
    Route::middleware('rol:admin,ventanilla')->group(function () {
        Route::get('/solicitudes/nueva', [SolicitudController::class, 'create'])->name('solicitudes.create');
        Route::post('/solicitudes', [SolicitudController::class, 'store'])->name('solicitudes.store');
        Route::post('/ia/sugerir', [SolicitudController::class, 'sugerir'])->name('ia.sugerir');

        Route::get('/solicitudes/{solicitud}/acuse', [SolicitudController::class, 'acuse'])->name('solicitudes.acuse');
        Route::get('/solicitudes/{solicitud}/apercibimiento', [SolicitudController::class, 'apercibimiento'])->name('solicitudes.apercibimiento');
        Route::post('/solicitudes/{solicitud}/documentos', [SolicitudController::class, 'documento'])->name('solicitudes.documento');
        Route::post('/solicitudes/{solicitud}/canalizar', [SolicitudController::class, 'canalizar'])->name('solicitudes.canalizar');
        Route::post('/solicitudes/{solicitud}/estado', [SolicitudController::class, 'estado'])->name('solicitudes.estado');
        Route::post('/solicitudes/{solicitud}/prorroga', [SolicitudController::class, 'prorroga'])->name('solicitudes.prorroga');

        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/exportar', [ReporteController::class, 'exportar'])->name('reportes.exportar');
    });

    // Solo administrador
    Route::middleware('rol:admin')->group(function () {
        Route::get('/bitacora', [BitacoraController::class, 'index'])->name('bitacora');
    });
});