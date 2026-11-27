<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

class DiasHabiles
{
    /** Días inhábiles adicionales a los fines de semana. Ejemplo: '2026-12-25'. */
    public const FESTIVOS = [];

    public static function esHabil(Carbon $fecha): bool
    {
        return $fecha->isWeekday() && ! in_array($fecha->format('Y-m-d'), self::FESTIVOS, true);
    }

    /** Días hábiles transcurridos después de $desde, hasta $hasta inclusive. */
    public static function entre(DateTimeInterface $desde, DateTimeInterface $hasta): int
    {
        $inicio = Carbon::instance($desde)->startOfDay();
        $fin = Carbon::instance($hasta)->startOfDay();
        $dias = 0;

        for ($f = $inicio->copy()->addDay(); $f->lessThanOrEqualTo($fin); $f->addDay()) {
            if (self::esHabil($f)) {
                $dias++;
            }
        }
        return $dias;
    }

    /** Fecha que resulta de sumar $dias días hábiles a $desde. */
    public static function sumar(DateTimeInterface $desde, int $dias): Carbon
    {
        $fecha = Carbon::instance($desde)->startOfDay();

        while ($dias > 0) {
            $fecha->addDay();
            if (self::esHabil($fecha)) {
                $dias--;
            }
        }
        return $fecha;
    }
}