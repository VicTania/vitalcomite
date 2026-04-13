<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Lista de asistencia de propietarios a asambleas
 *
 * @property int $asamblea_id
 * @property int $propietario_id
 * @property string $status
 * @property string $motivo_justificacion
 * @property \Carbon\Carbon $hora_llegada
 */
class ListaAsistencia extends Model
{
    protected $table = 'listas_asistencia';

    protected $fillable = [
        'asamblea_id',
        'propietario_id',
        'status',
        'motivo_justificacion',
        'hora_llegada',
        'observaciones',
        'representado_por',
        'poder_notarial',
    ];

    protected $casts = [
        'hora_llegada' => 'datetime',
    ];

    /**
     * Estados de asistencia disponibles
     */
    public static function statusDisponibles(): array
    {
        return [
            'presente' => 'Presente',
            'ausente' => 'Ausente',
            'justificado' => 'Justificado',
            'representado' => 'Representado',
        ];
    }

    /**
     * Asamblea a la que corresponde esta asistencia
     */
    public function asamblea(): BelongsTo
    {
        return $this->belongsTo(Asamblea::class);
    }

    /**
     * Propietario registrado en la lista
     */
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class);
    }

    /**
     * Propietario que representa (si aplica)
     */
    public function representante(): BelongsTo
    {
        return $this->belongsTo(Propietario::class, 'representado_por');
    }

    /**
     * Scope para asistencias presentes
     */
    public function scopePresentes($query)
    {
        return $query->whereIn('status', ['presente', 'representado']);
    }

    /**
     * Scope para asistencias ausentes
     */
    public function scopeAusentes($query)
    {
        return $query->where('status', 'ausente');
    }

    /**
     * Verificar si llegó tarde
     */
    public function getLlegoTardeAttribute(): bool
    {
        if (!$this->hora_llegada || $this->status !== 'presente') {
            return false;
        }

        return $this->hora_llegada->isAfter($this->asamblea->fecha_hora);
    }

    /**
     * Obtener el status formateado
     */
    public function getStatusFormateadoAttribute(): string
    {
        return static::statusDisponibles()[$this->status] ?? ucfirst($this->status);
    }
}