<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alumno extends Model
{

    protected $fillable = [
        'dni', 'codigo_alumno', 'nombres', 'apellidos',
        'fecha_nacimiento', 'genero', 'direccion',
        'telefono_casa', 'foto', 'status',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    // ── Relaciones ──────────────────────────────────────────────────────
    public function qr(): HasOne
    {
        return $this->hasOne(QrAlumno::class);
    }

    public function apoderados(): HasMany
    {
        return $this->hasMany(Apoderado::class);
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

    // ── Accessors ───────────────────────────────────────────────────────
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->apellidos}, {$this->nombres}";
    }

    /** Retorna la matrícula activa del año lectivo activo */
    public function matriculaActual()
    {
        $anio = AnioLectivo::where('estado', 'activo')->first();
        if (!$anio) return null;

        return $this->matriculas()
            ->where('anio_lectivo_id', $anio->id)
            ->where('estado', 'activo')
            ->with('seccion.grado')
            ->first();
    }

    /** Genera el siguiente código de alumno (año-correlativo) */
    public static function generarCodigo(): string
    {
        $anio   = date('Y');
        $ultimo = self::where('codigo_alumno', 'like', "{$anio}-%")
            ->orderByDesc('codigo_alumno')
            ->value('codigo_alumno');

        $correlativo = $ultimo
            ? ((int) substr($ultimo, 5)) + 1
            : 1;

        return $anio . '-' . str_pad($correlativo, 3, '0', STR_PAD_LEFT);
    }

    // ── Scopes ──────────────────────────────────────────────────────────
    public function scopeActivo($query)
    {
        return $query->where('status', 'active');
    }
}