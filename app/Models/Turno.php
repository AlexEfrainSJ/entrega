<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'en_proceso' => 'En proceso',
        'atendido' => 'Atendido',
    ];

    protected $fillable = [
        'solicitud_id', 'area_id', 'estado', 'canalizada_at', 'respuesta',
        'respondida_at', 'recordatorio_at', 'apercibimiento_at',
    ];

    protected function casts(): array
    {
        return [
            'canalizada_at' => 'datetime',
            'respondida_at' => 'datetime',
            'recordatorio_at' => 'datetime',
            'apercibimiento_at' => 'datetime',
        ];
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}