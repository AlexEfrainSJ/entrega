<?php

namespace App\Models;

use App\Services\Avisos;
use App\Support\DiasHabiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class Solicitud extends Model
{
    use SoftDeletes;

    protected $table = 'solicitudes';

    public const TIPOS = ['Petición', 'Queja', 'Permiso', 'Servicios públicos', 'Información', 'Otro'];

    public const ESTADOS = [
        'recibida' => 'Recibida',
        'canalizada' => 'Canalizada',
        'en_proceso' => 'En proceso',
        'atendida' => 'Atendida',
    ];

    public const PLAZO_BASE = 15;
    public const PLAZO_MAXIMO = 30;

    protected $fillable = [
        'folio', 'fecha_recepcion', 'asunto', 'descripcion', 'tipo_asunto', 'dependencia_origen',
        'solicitante_nombre', 'solicitante_telefono', 'solicitante_correo', 'solicitante_colonia',
        'legible', 'cumple_requisitos', 'revision_notas', 'etiquetas',
        'estado', 'fecha_limite', 'prorroga', 'prorroga_motivo',
        'canalizada_at', 'atendida_at', 'recibido_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_recepcion' => 'date',
            'fecha_limite' => 'date',
            'canalizada_at' => 'datetime',
            'atendida_at' => 'datetime',
            'legible' => 'boolean',
            'cumple_requisitos' => 'boolean',
            'prorroga' => 'boolean',
        ];
    }

    // ---- Relaciones ----

    public function recibio()
    {
        return $this->belongsTo(User::class, 'recibido_por');
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class)->orderByDesc('id');
    }

    // ---- Datos calculados ----

    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    /** Días hábiles desde la recepción hasta hoy (o hasta que se atendió). */
    public function getDiasTranscurridosAttribute(): int
    {
        return DiasHabiles::entre($this->fecha_recepcion, $this->atendida_at ?? now());
    }

    /** 15 días hábiles, o 30 si se autorizó prórroga. */
    public function getPlazoVigenteAttribute(): int
    {
        return $this->prorroga ? self::PLAZO_MAXIMO : self::PLAZO_BASE;
    }

    /** verde, amarillo, rojo o atendida. */
    public function getSemaforoAttribute(): string
    {
        if ($this->estado === 'atendida') {
            return 'atendida';
        }
        $dias = $this->dias_transcurridos;
        if ($dias > $this->plazo_vigente) {
            return 'rojo';
        }
        if ($dias >= (int) ceil($this->plazo_vigente * 0.6)) {
            return 'amarillo';
        }
        return 'verde';
    }

    // ---- Permisos de consulta ----

    public function visiblePara(User $usuario): bool
    {
        if ($usuario->rol !== 'area') {
            return true;
        }
        return $this->turnos()->where('area_id', $usuario->area_id)->exists();
    }

    public function scopeVisiblesPara($consulta, User $usuario)
    {
        if ($usuario->rol === 'area') {
            $consulta->whereHas('turnos', fn ($t) => $t->where('area_id', $usuario->area_id));
        }
        return $consulta;
    }

    // ---- Acciones ----

    /** Agrega una línea al historial del folio. */
    public function registrar(string $accion, ?string $detalle = null): void
    {
        Movimiento::create([
            'solicitud_id' => $this->id,
            'folio' => $this->folio,
            'user_id' => Auth::id(),
            'accion' => $accion,
            'detalle' => $detalle,
        ]);
    }

    /** Cambia el estado, lo deja en el historial y avisa a la persona solicitante. */
    public function cambiarEstado(string $nuevo, ?string $nota = null): void
    {
        if ($this->estado === $nuevo) {
            return;
        }
        $anterior = $this->estado;
        $this->estado = $nuevo;
        $this->atendida_at = $nuevo === 'atendida' ? now() : null;
        $this->save();

        $this->registrar(
            'Cambio de estado',
            self::ESTADOS[$anterior].' → '.self::ESTADOS[$nuevo].($nota ? '. '.$nota : '')
        );
        Avisos::alCiudadano(
            $this,
            'Su solicitud cambió de estado',
            'El estado de su solicitud ahora es: '.self::ESTADOS[$nuevo].'.'
        );
    }

    /** Turna la solicitud a las áreas indicadas (ignora las que ya la tienen) y las notifica. */
    public function canalizar(array $areaIds): void
    {
        $nuevas = Area::whereIn('id', $areaIds)
            ->whereNotIn('id', $this->turnos()->pluck('area_id'))
            ->get();
        if ($nuevas->isEmpty()) {
            return;
        }

        foreach ($nuevas as $area) {
            $this->turnos()->create(['area_id' => $area->id, 'canalizada_at' => now()]);
        }
        if (! $this->canalizada_at) {
            $this->canalizada_at = now();
            $this->save();
        }
        $this->registrar('Canalización', 'Turnada a: '.$nuevas->pluck('nombre')->implode(', '));

        Avisos::enviar(
            $nuevas->pluck('correo')->all(),
            'Solicitud turnada: '.$this->folio,
            'Nueva solicitud turnada a su área',
            [
                'Folio: '.$this->folio,
                'Asunto: '.$this->asunto,
                'Fecha de recepción: '.$this->fecha_recepcion->format('d/m/Y'),
                'Fecha límite de atención: '.$this->fecha_limite->format('d/m/Y'),
                'Ingrese al sistema para consultar el expediente y registrar su respuesta.',
            ],
            Avisos::correosCopia()
        );

        if ($this->estado === 'recibida') {
            $this->cambiarEstado('canalizada');
        }
    }

    /** Ajusta el estado general según lo que respondieron las áreas. */
    public function actualizarEstadoPorTurnos(): void
    {
        $turnos = $this->turnos()->get();
        if ($turnos->isEmpty()) {
            return;
        }
        if ($turnos->every(fn ($t) => $t->estado === 'atendido')) {
            $this->cambiarEstado('atendida');
        } elseif ($turnos->contains(fn ($t) => in_array($t->estado, ['en_proceso', 'atendido']))) {
            $this->cambiarEstado('en_proceso');
        } else {
            $this->cambiarEstado('canalizada');
        }
    }

    /** Guarda un archivo en el disco privado y lo registra en el expediente. */
    public function guardarDocumento(UploadedFile $archivo, string $tipo, ?int $turnoId = null): Documento
    {
        return $this->documentos()->create([
            'turno_id' => $turnoId,
            'tipo' => $tipo,
            'nombre' => $archivo->getClientOriginalName(),
            'ruta' => $archivo->store('expedientes/'.$this->id),
            'subido_por' => Auth::id(),
        ]);
    }
}