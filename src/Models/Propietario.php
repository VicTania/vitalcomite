<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Propietario de lotes en el comité
 *
 * @property string $nombre
 * @property string $rfc
 * @property string $telefono
 * @property string $correo
 * @property bool $activo
 */
class Propietario extends Model
{
    use SoftDeletes;

    protected $table = 'propietarios';

    protected $fillable = [
        'nombre',
        'rfc',
        'telefono',
        'correo',
        'activo',
        'fecha_registro',
        'notas',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_registro' => 'date',
    ];

    /**
     * Lotes que posee actualmente el propietario
     */
    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }

    /**
     * Historial de lotes que ha tenido (incluyendo traspasos)
     */
    public function historialLotes(): HasMany
    {
        return $this->hasMany(TraspasoDeLote::class, 'propietario_anterior_id')
            ->orWhere('propietario_nuevo_id', $this->id);
    }

    /**
     * Cooperaciones asignadas a este propietario
     */
    public function cooperaciones(): HasMany
    {
        return $this->hasMany(Cooperacion::class);
    }

    /**
     * Pagos realizados por el propietario
     */
    public function pagos(): HasMany
    {
        return $this->hasMany(PagoCooperacion::class);
    }

    /**
     * Recibos emitidos al propietario
     */
    public function recibos(): HasMany
    {
        return $this->hasMany(Recibo::class);
    }

    /**
     * Asistencias a asambleas
     */
    public function asistencias(): HasMany
    {
        return $this->hasMany(ListaAsistencia::class);
    }

    /**
     * Scope para propietarios activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Total de cooperaciones pendientes
     */
    public function getTotalPendienteAttribute(): float
    {
        return $this->cooperaciones()
            ->whereDoesntHave('pago')
            ->sum('monto_total');
    }

    /**
     * Cantidad de lotes que posee
     */
    public function getCantidadLotesAttribute(): int
    {
        return $this->lotes()->count();
    }
}