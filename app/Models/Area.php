<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['nombre', 'correo', 'recibe_copia', 'palabras_clave'];

    protected function casts(): array
    {
        return ['recibe_copia' => 'boolean'];
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }
}