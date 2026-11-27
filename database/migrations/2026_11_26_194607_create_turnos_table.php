<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('areas');
            $table->string('estado', 20)->default('pendiente');
            $table->dateTime('canalizada_at');
            $table->text('respuesta')->nullable();
            $table->dateTime('respondida_at')->nullable();
            $table->dateTime('recordatorio_at')->nullable();
            $table->dateTime('apercibimiento_at')->nullable();
            $table->timestamps();

            $table->unique(['solicitud_id', 'area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};