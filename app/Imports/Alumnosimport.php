<?php

namespace App\Imports;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Apoderado;
use App\Models\Grado;
use App\Models\Matricula;
use App\Models\Seccion;
use App\Services\QrService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class AlumnosImport implements ToCollection, SkipsOnError
{
    use SkipsErrors;

    private array $resultados = ['creados' => 0, 'errores' => 0];
    private QrService $qrService;

    public function __construct()
    {
        $this->qrService = app(QrService::class);
    }

    /**
     * Procesa cada fila del Excel.
     * Fila 1 = encabezados (se omite).
     * Columnas: DNI, Nombres, Apellidos, FechaNac, Genero, Grado, Nivel, Seccion,
     *           DNI_Apod, Nombres_Apod, Apellidos_Apod, Parentesco, Telefono_Apod
     */
    public function collection(Collection $rows)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        foreach ($rows as $index => $row) {
            // Saltar fila de encabezados
            if ($index === 0) continue;

            // Saltar filas vacías
            if (empty(trim($row[1] ?? '')) || empty(trim($row[2] ?? ''))) continue;

            try {
                $dni      = trim($row[0] ?? '');
                $nombres  = trim($row[1] ?? '');
                $apellidos= trim($row[2] ?? '');
                $fechaNac = trim($row[3] ?? '');
                $genero   = strtoupper(trim($row[4] ?? 'M'));
                $gradoNom = trim($row[5] ?? '');
                $nivel    = strtolower(trim($row[6] ?? 'primaria'));
                $secNom   = strtoupper(trim($row[7] ?? 'A'));

                // Apoderado
                $dniApod    = trim($row[8]  ?? '');
                $nomApod    = trim($row[9]  ?? '');
                $apelApod   = trim($row[10] ?? '');
                $parentesco = strtolower(trim($row[11] ?? 'madre'));
                $telApod    = trim($row[12] ?? '');

                // Validar que no exista el DNI del alumno
                if (!empty($dni) && Alumno::where('dni', $dni)->exists()) {
                    $this->resultados['errores']++;
                    continue;
                }

                // Buscar grado y sección
                $grado = Grado::where('nombre', $gradoNom)->where('nivel', $nivel)->first();
                if (!$grado || !$anioActivo) {
                    $this->resultados['errores']++;
                    continue;
                }

                $seccion = Seccion::where('anio_lectivo_id', $anioActivo->id)
                    ->where('grado_id', $grado->id)
                    ->where('nombre', $secNom)
                    ->first();

                if (!$seccion) {
                    $this->resultados['errores']++;
                    continue;
                }

                // Crear alumno
                $alumno = Alumno::create([
                    'dni'              => !empty($dni) ? $dni : null,
                    'codigo_alumno'    => Alumno::generarCodigo(),
                    'nombres'          => $nombres,
                    'apellidos'        => $apellidos,
                    'fecha_nacimiento' => !empty($fechaNac)
                        ? Carbon::createFromFormat('d/m/Y', $fechaNac)->format('Y-m-d')
                        : null,
                    'genero'           => in_array($genero, ['M','F']) ? $genero : 'M',
                    'status'           => 'active',
                ]);

                // Crear matrícula
                Matricula::create([
                    'alumno_id'       => $alumno->id,
                    'seccion_id'      => $seccion->id,
                    'anio_lectivo_id' => $anioActivo->id,
                    'fecha_matricula' => now()->format('Y-m-d'),
                    'estado'          => 'activo',
                ]);

                // Crear apoderado si hay datos
                if (!empty($nomApod) && !empty($apelApod) && !empty($telApod)) {
                    Apoderado::create([
                        'alumno_id'   => $alumno->id,
                        'dni'         => !empty($dniApod) ? $dniApod : null,
                        'nombres'     => $nomApod,
                        'apellidos'   => $apelApod,
                        'parentesco'  => in_array($parentesco, ['padre','madre','tutor','otro'])
                            ? $parentesco : 'madre',
                        'telefono'    => $telApod,
                        'es_principal'=> true,
                    ]);
                }

                // Generar QRs
                $this->qrService->generarQrAlumno($alumno);

                $this->resultados['creados']++;

            } catch (\Exception $e) {
                $this->resultados['errores']++;
            }
        }
    }

    public function getResultados(): array
    {
        return $this->resultados;
    }
}