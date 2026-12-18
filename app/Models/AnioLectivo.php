<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnioLectivo extends Model
{
    protected $table = 'anios_lectivos';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin'    => 'date',
    ];

    // ── Relaciones ──────────────────────────────────────────────────────
    public function secciones(): HasMany
    {
        return $this->hasMany(Seccion::class);
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function incidencias(): HasMany
    {
        return $this->hasMany(Incidencia::class);
    }

    // ── Scopes ──────────────────────────────────────────────────────────
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    // ── Helpers ─────────────────────────────────────────────────────────
    public function isActivo(): bool
    {
        return $this->estado === 'activo';
    }
}