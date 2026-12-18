<?php

namespace App\Observers;

use App\Models\Alumno;
use App\Services\QrService;

class AlumnoObserver
{
    /**
     * Handle the Alumno "created" event.
     */
    public function created(Alumno $alumno): void
    {
        // ✅ Generar QR automáticamente al crear
        try {
            app(QrService::class)->generarQrAlumno($alumno);
        } catch (\Exception $e) {
            \Log::error("Error generando QR para alumno {$alumno->id}: " . $e->getMessage());
        }
    }

    /**
     * Handle the Alumno "updated" event.
     */
    public function updated(Alumno $alumno): void
    {
        // Opcional: regenerar si cambió el código
    }

    /**
     * Handle the Alumno "deleted" event.
     */
    public function deleted(Alumno $alumno): void
    {
        // Limpiar QR al eliminar
    }
}