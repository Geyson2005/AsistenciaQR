<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comunicado extends Model
{
    protected $fillable = [
        'titulo', 'contenido', 'dirigido_a',
        'seccion_id', 'grado_id', 'alumno_id',
        'anio_lectivo_id', 'user_id',
        'fecha_publicacion', 'activo',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'activo'            => 'boolean',
    ];

    // ── Relaciones ──────────────────────────────────────────────────
    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class);
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class);
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function anioLectivo(): BelongsTo
    {
        return $this->belongsTo(AnioLectivo::class, 'anio_lectivo_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ── Helpers ─────────────────────────────────────────────────────

    /**
     * Retorna true si fue publicado en los últimos 3 días.
     */
    public function esNuevo(): bool
    {
        return $this->fecha_publicacion->diffInDays(now()) <= 3;
    }

    /**
     * Descripción legible del destinatario.
     */
    public function destinatarioDescripcion(): string
    {
        return match ($this->dirigido_a) {
            'todos'             => '📢 Todos',
            'seccion'           => '🏫 ' . ($this->seccion
                ? $this->seccion->grado->nombre . ' "' . $this->seccion->nombre . '"'
                : 'Sección'),
            'grado'             => '📚 ' . ($this->grado
                ? $this->grado->nombre . ' ' . ucfirst($this->grado->nivel)
                : 'Grado'),
            'alumno_especifico' => '👤 ' . ($this->alumno
                ? $this->alumno->apellidos . ', ' . $this->alumno->nombres
                : 'Alumno'),
            default             => ucfirst($this->dirigido_a),
        };
    }
}