<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Docente extends Model
{
    protected $fillable = [
        'user_id', 'dni', 'nombres', 'apellidos',
        'telefono', 'email_personal', 'especialidad',
        'foto', 'status',
    ];

    // ── Relaciones ──────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function secciones(): HasMany
    {
        return $this->hasMany(Seccion::class);
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function incidencias(): HasMany
    {
        return $this->hasMany(Incidencia::class);
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class);
    }

    // ── Accessors ───────────────────────────────────────────────────
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->apellidos}, {$this->nombres}";
    }

    // ── Scopes ──────────────────────────────────────────────────────
    public function scopeActivo($query)
    {
        return $query->where('status', 'active');
    }
}