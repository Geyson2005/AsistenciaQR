<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incidencia extends Model
{
    protected $fillable = [
        'alumno_id', 'docente_id', 'seccion_id', 'anio_lectivo_id',
        'tipo', 'titulo', 'descripcion', 'nivel_gravedad',
        'fecha_incidencia', 'hora_incidencia', 'es_visible_padre',
    ];

    protected $casts = [
        'fecha_incidencia' => 'date',
        'es_visible_padre' => 'boolean',
    ];

    // ── Relaciones ──────────────────────────────────────────────────────
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class);
    }

    public function anioLectivo(): BelongsTo
    {
        return $this->belongsTo(AnioLectivo::class, 'anio_lectivo_id');
    }

    // ── Scopes ──────────────────────────────────────────────────────────
    public function scopeVisiblePadre($query)
    {
        return $query->where('es_visible_padre', true);
    }

    public function scopeLogros($query)
    {
        return $query->where('nivel_gravedad', 'logro');
    }

    // ── Helpers ─────────────────────────────────────────────────────────
    public function colorGravedad(): string
    {
        return match($this->nivel_gravedad) {
            'leve'     => 'success',
            'moderado' => 'warning',
            'grave'    => 'danger',
            'logro'    => 'primary',
            default    => 'secondary',
        };
    }

    public function iconoTipo(): string
    {
        return match($this->tipo) {
            'comportamiento' => 'fa-face-angry',
            'academico'      => 'fa-book',
            'disciplina'     => 'fa-ban',
            'logro'          => 'fa-star',
            default          => 'fa-circle-info',
        };
    }
}