<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QrAlumno extends Model
{
    protected $table = 'qr_alumnos';

    protected $fillable = [
        'alumno_id',
        'qr_codigo',
        'qr_incidencias_codigo',
        'qr_asistencia_path',
        'qr_incidencias_path',
    ];

    // ── Relaciones ──────────────────────────────────────────────────────
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    // ── Helpers ─────────────────────────────────────────────────────────

    /**
     * URL pública de la imagen del QR de asistencia.
     */
    public function getUrlQrAsistenciaAttribute(): ?string
    {
        return $this->qr_asistencia_path
            ? asset('storage/' . $this->qr_asistencia_path)
            : null;
    }

    /**
     * URL pública de la imagen del QR de incidencias.
     */
    public function getUrlQrIncidenciasAttribute(): ?string
    {
        return $this->qr_incidencias_path
            ? asset('storage/' . $this->qr_incidencias_path)
            : null;
    }

    /**
     * URL que codifica el QR de asistencia (destino del escaneo).
     */
    public function getUrlEscaneoAsistenciaAttribute(): string
    {
        return url("/asistencia/scan/{$this->qr_codigo}");
    }

    /**
     * URL pública para padres (destino del QR de incidencias).
     */
    public function getUrlVistaPublicaAttribute(): string
    {
        return url("/incidencias/padre/{$this->qr_incidencias_codigo}");
    }
}