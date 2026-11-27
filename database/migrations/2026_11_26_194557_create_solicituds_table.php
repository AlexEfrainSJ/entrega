<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 30)->unique();
            $table->date('fecha_recepcion');
            $table->string('asunto', 200);
            $table->text('descripcion')->nullable();
            $table->string('tipo_asunto', 60);
            $table->string('dependencia_origen', 120)->nullable();

            $table->string('solicitante_nombre', 150);
            $table->string('solicitante_telefono', 20);
            $table->string('solicitante_correo', 120)->nullable();
            $table->string('solicitante_colonia', 120);

            $table->boolean('legible')->default(true);
            $table->boolean('cumple_requisitos')->default(true);
            $table->text('revision_notas')->nullable();
            $table->string('etiquetas', 200)->nullable();

            $table->string('estado', 20)->default('recibida');
            $table->date('fecha_limite');
            $table->boolean('prorroga')->default(false);
            $table->text('prorroga_motivo')->nullable();
            $table->dateTime('canalizada_at')->nullable();
            $table->dateTime('atendida_at')->nullable();

            $table->foreignId('recibido_por')->constrained('users');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};