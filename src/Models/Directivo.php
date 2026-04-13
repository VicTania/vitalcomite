<?php

namespace Kaely\VitalComite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Integrante de la mesa directiva
 *
 * @property string $cargo
 * @property string $titular
 * @property \Carbon\Carbon $fecha_inicio
 * @property \Carbon\Carbon $fecha_fin
 * @property bool $vigente
 */
class Directivo extends Model
{
    protected $table = 'directivos';

    protected $fillable = [
        'cargo',
        'titular',
        'fecha_inicio',
        'fecha_fin',
        'periodo',
        'vigente',
        'telefono',
        'correo',
        'notas',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'vigente' => 'boolean',
    ];

    /**
     * Cargos disponibles en la mesa directiva
     */
    public static function cargosDisponibles(): array
    {
        return [
            'presidente' => 'Presidente',
            'vicepresidente' => 'Vicepresidente',
            'secretario' => 'Secretario',
            'tesorero' => 'Tesorero',
            'vocal_1' => 'Vocal 1',
            'vocal_2' => 'Vocal 2',
            'vocal_3' => 'Vocal 3',
            'sindico' => 'Síndico',
        ];
    }

    /**
     * Firma digital del directivo
     */
    public function firmaDigital(): HasOne
    {
        return $this->hasOne(FirmaDigital::class);
    }

    /**
     * Asambleas donde participó como directivo
     */
    public function asambleas(): HasMany
    {
        return $this->hasMany(Asamblea::class, 'presidente_id');
    }

    /**
     * Documentos firmados por este directivo
     */
    public function documentosFirmados(): HasMany
    {
        return $this->hasMany(Documento::class, 'firmado_por');
    }

    /**
     * Scope para directivos vigentes
     */
    public function scopeVigentes($query)
    {
        return $query->where('vigente', true)
            ->where('fecha_inicio', '<=', now())
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                  ->orWhere('fecha_fin', '>=', now());
            });
    }

    /**
     * Scope por cargo específico
     */
    public function scopeByCargo($query, string $cargo)
    {
        return $query->where('cargo', $cargo);
    }

    /**
     * Verificar si el directivo está vigente
     */
    public function getEsVigenteAttribute(): bool
    {
        return $this->vigente &&
               $this->fecha_inicio <= now() &&
               ($this->fecha_fin === null || $this->fecha_fin >= now());
    }

    /**
     * Obtener el nombre del cargo formateado
     */
    public function getCargoFormateadoAttribute(): string
    {
        return static::cargosDisponibles()[$this->cargo] ?? ucfirst($this->cargo);
    }
}