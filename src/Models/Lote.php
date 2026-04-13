<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Lote dentro del paraje/fraccionamiento
 *
 * @property string $clave
 * @property float $superficie
 * @property string $direccion_interna
 * @property int $propietario_id
 */
class Lote extends Model
{
    protected $table = 'lotes';

    protected $fillable = [
        'clave',
        'superficie',
        'direccion_interna',
        'propietario_id',
        'fecha_asignacion',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'superficie' => 'decimal:2',
        'fecha_asignacion' => 'date',
        'activo' => 'boolean',
    ];

    /**
     * Propietario actual del lote
     */
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class);
    }

    /**
     * Historial de traspasos de este lote
     */
    public function traspasos(): HasMany
    {
        return $this->hasMany(TraspasoDeLote::class)->orderBy('fecha_traspaso', 'desc');
    }

    /**
     * Scope para lotes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Obtener el historial completo de propietarios
     */
    public function getHistorialPropietariosAttribute(): array
    {
        $historial = [];

        // Propietario actual
        if ($this->propietario) {
            $historial[] = [
                'propietario' => $this->propietario->nombre,
                'desde' => $this->fecha_asignacion,
                'hasta' => null,
                'actual' => true,
            ];
        }

        // Propietarios anteriores
        foreach ($this->traspasos as $traspaso) {
            $historial[] = [
                'propietario' => $traspaso->propietarioAnterior->nombre,
                'desde' => $traspaso->fecha_inicio_anterior,
                'hasta' => $traspaso->fecha_traspaso,
                'actual' => false,
            ];
        }

        return $historial;
    }
}