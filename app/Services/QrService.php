<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\QrAlumno;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrService
{
    /**
     * Genera o regenera los 2 QRs de un alumno.
     */
    public function generarQrAlumno(Alumno $alumno, bool $regenerar = false): QrAlumno
    {
        $qr = QrAlumno::where('alumno_id', $alumno->id)->first();

        if ($qr && !$regenerar) {
            $necesitaImagen =
                !$qr->qr_asistencia_path
                || !Storage::disk('public')->exists($qr->qr_asistencia_path)
                || !$qr->qr_incidencias_path
                || !Storage::disk('public')->exists($qr->qr_incidencias_path);

            if (!$necesitaImagen) {
                return $qr;
            }
        }

        // Eliminar archivos anteriores si se regenera
        if ($qr && $regenerar) {
            if ($qr->qr_asistencia_path) {
                Storage::disk('public')->delete($qr->qr_asistencia_path);
            }
            if ($qr->qr_incidencias_path) {
                Storage::disk('public')->delete($qr->qr_incidencias_path);
            }
        }

        // Generar tokens únicos
        $codigoAsistencia  = ($regenerar || !$qr)
            ? $this->generarTokenUnico('qr_codigo')
            : $qr->qr_codigo;

        $codigoIncidencias = ($regenerar || !$qr)
            ? $this->generarTokenUnico('qr_incidencias_codigo')
            : $qr->qr_incidencias_codigo;

        // URLs que codifican los QR
        $urlAsistencia  = url("/asistencia/scan/{$codigoAsistencia}");
        $urlIncidencias = url("/incidencias/padre/{$codigoIncidencias}");

        // Nombre seguro para el archivo (sin caracteres especiales)
        $codigoSafe = preg_replace('/[^a-zA-Z0-9_-]/', '-', $alumno->codigo_alumno);

        // Rutas relativas con SLASH NORMAL (no backslash) — funciona en Windows y Linux
        $pathAsistencia  = 'alumnos/qr/asistencia/' . $codigoSafe . '.png';
$pathIncidencias = 'alumnos/qr/incidencias/' . $codigoSafe . '.png';

        // Generar y guardar las imágenes PNG
        $this->generarPng($urlAsistencia,  $pathAsistencia,  300);
        $this->generarPng($urlIncidencias, $pathIncidencias, 250);

        // Guardar en la base de datos
        $qr = QrAlumno::updateOrCreate(
            ['alumno_id' => $alumno->id],
            [
                'qr_codigo'             => $codigoAsistencia,
                'qr_incidencias_codigo' => $codigoIncidencias,
                'qr_asistencia_path'    => $pathAsistencia,
                'qr_incidencias_path'   => $pathIncidencias,
            ]
        );

        return $qr;
    }

    /**
     * Genera el PNG del QR y lo guarda en storage/public.
     */
    private function generarPng(string $contenido, string $path, int $size = 300): void
    {
        // Asegurar que la carpeta exista
        $dirRelativo    = dirname($path);
        $dirAbsoluto    = storage_path('app/public/' . $dirRelativo);

        if (!is_dir($dirAbsoluto)) {
            mkdir($dirAbsoluto, 0755, true);
        }

        // Generar PNG con simplesoftwareio/simple-qrcode
        $png = QrCode::format('png')
            ->size($size)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($contenido);

        // Guardar usando Storage (maneja las barras correctamente en todos los SO)
        Storage::disk('public')->put($path, $png);
    }

    /**
     * Genera un token UUID único.
     */
    private function generarTokenUnico(string $columna): string
    {
        do {
            $token = Str::uuid()->toString();
        } while (QrAlumno::where($columna, $token)->exists());

        return $token;
    }

    /**
     * Genera QRs para todos los alumnos.
     */
    public function generarTodos(bool $regenerar = false, callable $onProgress = null): array
    {
        $alumnos    = Alumno::all();
        $procesados = 0;
        $errores    = 0;

        foreach ($alumnos as $alumno) {
            try {
                $this->generarQrAlumno($alumno, $regenerar);
                $procesados++;
                if ($onProgress) $onProgress($alumno, true);
            } catch (\Exception $e) {
                $errores++;
                if ($onProgress) $onProgress($alumno, false, $e->getMessage());
            }
        }

        return ['procesados' => $procesados, 'errores' => $errores];
    }
}