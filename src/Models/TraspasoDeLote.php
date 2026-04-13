<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Historial de traspasos de lotes entre propietarios
 *
 * @property int $lote_id
 * @property int $propietario_anterior_id
 * @property int $propietario_nuevo_id
 * @property \Carbon\Carbon $fecha_traspaso
 * @property \Carbon\Carbon $fecha_inicio_anterior
 */
class TraspasoDeLote extends Model
{
    protected $table = 'traspasos_de_lotes';

    protected $fillable = [
        'lote_id',
        'propietario_anterior_id',
        'propietario_nuevo_id',
        'fecha_traspaso',
        'fecha_inicio_anterior',
        'motivo',
        'documento_soporte',
        'observaciones',
        'autorizado_por',
    ];

    protected $casts = [
        'fecha_traspaso' => 'date',
        'fecha_inicio_anterior' => 'date',
    ];

    /**
     * Lote que se traspasa
     */
    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }

    /**
     * Propietario que cede el lote
     */
    public function propietarioAnterior(): BelongsTo
    {
        return $this->belongsTo(Propietario::class, 'propietario_anterior_id');
    }

    /**
     * Propietario que recibe el lote
     */
    public function propietarioNuevo(): BelongsTo
    {
        return $this->belongsTo(Propietario::class, 'propietario_nuevo_id');
    }

    /**
     * Directivo que autorizó el traspaso
     */
    public function autorizadoPor(): BelongsTo
    {
        return $this->belongsTo(Directivo::class, 'autorizado_por');
    }

    /**
     * Calcular días que el propietario anterior tuvo el lote
     */
    public function getDiasPropiedad(): int
    {
        return $this->fecha_inicio_anterior->diffInDays($this->fecha_traspaso);
    }
}