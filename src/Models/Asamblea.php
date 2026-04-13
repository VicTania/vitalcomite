<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Asamblea de propietarios
 *
 * @property \Carbon\Carbon $fecha_hora
 * @property string $lugar
 * @property string $convocatoria
 * @property int $presidente_id
 */
class Asamblea extends Model
{
    protected $table = 'asambleas';

    protected $fillable = [
        'fecha_hora',
        'lugar',
        'convocatoria',
        'presidente_id',
        'tipo_asamblea',
        'quorum_requerido',
        'quorum_obtenido',
        'acta_generada',
        'observaciones',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'quorum_requerido' => 'integer',
        'quorum_obtenido' => 'integer',
        'acta_generada' => 'boolean',
    ];

    /**
     * Tipos de asamblea
     */
    public static function tiposAsamblea(): array
    {
        return [
            'ordinaria' => 'Asamblea Ordinaria',
            'extraordinaria' => 'Asamblea Extraordinaria',
            'constitutiva' => 'Asamblea Constitutiva',
            'urgente' => 'Asamblea Urgente',
        ];
    }

    /**
     * Presidente que dirigió la asamblea
     */
    public function presidente(): BelongsTo
    {
        return $this->belongsTo(Directivo::class, 'presidente_id');
    }

    /**
     * Lista de asistencia de la asamblea
     */
    public function asistencias(): HasMany
    {
        return $this->hasMany(ListaAsistencia::class);
    }

    /**
     * Acuerdos tomados en la asamblea
     */
    public function acuerdos(): HasMany
    {
        return $this->hasMany(Acuerdo::class);
    }

    /**
     * Cooperaciones acordadas en esta asamblea
     */
    public function cooperaciones(): HasMany
    {
        return $this->hasMany(Cooperacion::class);
    }

    /**
     * Propietarios que asistieron
     */
    public function getPresentesAttribute()
    {
        return $this->asistencias()->where('status', 'presente')->count();
    }

    /**
     * Propietarios que faltaron sin justificación
     */
    public function getAusentesAttribute()
    {
        return $this->asistencias()->where('status', 'ausente')->count();
    }

    /**
     * Propietarios que faltaron con justificación
     */
    public function getJustificadosAttribute()
    {
        return $this->asistencias()->where('status', 'justificado')->count();
    }

    /**
     * Verificar si se alcanzó el quórum
     */
    public function getAlcanzoQuorumAttribute(): bool
    {
        return $this->quorum_obtenido >= $this->quorum_requerido;
    }
}