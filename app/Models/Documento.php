<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    public const TIPOS = [
        'solicitud' => 'Solicitud',
        'respuesta' => 'Respuesta',
        'permiso' => 'Permiso o aviso',
    ];

    protected $fillable = ['solicitud_id', 'turno_id', 'tipo', 'nombre', 'ruta', 'subido_por'];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function subio()
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}