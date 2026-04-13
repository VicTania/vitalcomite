<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Acuerdos tomados en las asambleas
 *
 * @property int $asamblea_id
 * @property string $numero_acuerdo
 * @property string $descripcion
 * @property string $tipo_acuerdo
 * @property int $votos_favor
 * @property int $votos_contra
 * @property int $abstenciones
 */
class Acuerdo extends Model
{
    protected $table = 'acuerdos';

    protected $fillable = [
        'asamblea_id',
        'numero_acuerdo',
        'descripcion',
        'tipo_acuerdo',
        'votos_favor',
        'votos_contra',
        'abstenciones',
        'aprobado',
        'fecha_cumplimiento',
        'responsable',
        'observaciones',
        'urgente',
    ];

    protected $casts = [
        'aprobado' => 'boolean',
        'urgente' => 'boolean',
        'fecha_cumplimiento' => 'date',
        'votos_favor' => 'integer',
        'votos_contra' => 'integer',
        'abstenciones' => 'integer',
    ];

    /**
     * Tipos de acuerdo disponibles
     */
    public static function tiposAcuerdo(): array
    {
        return [
            'financiero' => 'Acuerdo Financiero',
            'operativo' => 'Acuerdo Operativo',
            'administrativo' => 'Acuerdo Administrativo',
            'infraestructura' => 'Acuerdo de Infraestructura',
            'normativo' => 'Acuerdo Normativo',
            'social' => 'Acuerdo Social',
            'disciplinario' => 'Acuerdo Disciplinario',
        ];
    }

    /**
     * Asamblea donde se tomó el acuerdo
     */
    public function asamblea(): BelongsTo
    {
        return $this->belongsTo(Asamblea::class);
    }

    /**
     * Cooperaciones que se derivan de este acuerdo
     */
    public function cooperaciones(): HasMany
    {
        return $this->hasMany(Cooperacion::class);
    }

    /**
     * Directivo responsable del seguimiento
     */
    public function responsableDirectivo(): BelongsTo
    {
        return $this->belongsTo(Directivo::class, 'responsable');
    }

    /**
     * Scope para acuerdos aprobados
     */
    public function scopeAprobados($query)
    {
        return $query->where('aprobado', true);
    }

    /**
     * Scope para acuerdos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('aprobado', true)
            ->where(function ($q) {
                $q->whereNull('fecha_cumplimiento')
                  ->orWhere('fecha_cumplimiento', '>', now());
            });
    }

    /**
     * Scope para acuerdos urgentes
     */
    public function scopeUrgentes($query)
    {
        return $query->where('urgente', true);
    }

    /**
     * Total de votos emitidos
     */
    public function getTotalVotosAttribute(): int
    {
        return $this->votos_favor + $this->votos_contra + $this->abstenciones;
    }

    /**
     * Porcentaje de aprobación
     */
    public function getPorcentajeAprobacionAttribute(): float
    {
        if ($this->total_votos === 0) {
            return 0;
        }

        return round(($this->votos_favor / $this->total_votos) * 100, 2);
    }

    /**
     * Verificar si el acuerdo está vencido
     */
    public function getEstaVencidoAttribute(): bool
    {
        return $this->aprobado &&
               $this->fecha_cumplimiento &&
               $this->fecha_cumplimiento->isPast();
    }

    /**
     * Obtener el tipo de acuerdo formateado
     */
    public function getTipoFormateadoAttribute(): string
    {
        return static::tiposAcuerdo()[$this->tipo_acuerdo] ?? ucfirst($this->tipo_acuerdo);
    }
}