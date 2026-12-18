<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PlantillaAlumnosExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string
    {
        return 'Alumnos';
    }

    /**
     * Cabeceras del Excel.
     */
    public function headings(): array
    {
        return [
            'DNI Alumno',
            'Nombres',
            'Apellidos',
            'Fecha Nacimiento (dd/mm/aaaa)',
            'Género (M/F)',
            'Grado (ej: 3°)',
            'Nivel (primaria/secundaria)',
            'Sección (ej: A)',
            'DNI Apoderado',
            'Nombres Apoderado',
            'Apellidos Apoderado',
            'Parentesco (padre/madre/tutor/otro)',
            'Teléfono Apoderado',
        ];
    }

    /**
     * Filas de ejemplo.
     */
    public function array(): array
    {
        return [
            ['12345678', 'Juan Carlos',  'García López',  '15/03/2010', 'M', '3°', 'secundaria', 'A', '87654321', 'María',   'López Torres',  'madre', '999888777'],
            ['23456789', 'Ana Sofía',    'Pérez Ruiz',    '22/07/2011', 'F', '2°', 'secundaria', 'B', '76543210', 'Roberto', 'Pérez Gómez',   'padre', '988777666'],
            ['',         'Luis Alberto', 'Torres Medina', '10/01/2012', 'M', '1°', 'primaria',   'A', '65432109', 'Carmen',  'Medina Silva',  'madre', '977666555'],
        ];
    }

    /**
     * Estilos del Excel.
     */
    public function styles(Worksheet $sheet): array
    {
        // Estilo del encabezado
        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1A3A6B'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
        ]);

        // Altura del encabezado
        $sheet->getRowDimension(1)->setRowHeight(35);

        // Filas de ejemplo con fondo alternado
        $sheet->getStyle('A2:M2')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
        ]);
        $sheet->getStyle('A3:M3')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
        ]);
        $sheet->getStyle('A4:M4')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
        ]);

        // Bordes
        $sheet->getStyle('A1:M4')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'E2E8F0'],
                ],
            ],
        ]);

        // Alineación de datos
        $sheet->getStyle('A2:M4')->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
        ]);

        return [];
    }

    /**
     * Ancho de columnas.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 14,  // DNI Alumno
            'B' => 18,  // Nombres
            'C' => 18,  // Apellidos
            'D' => 26,  // Fecha Nac.
            'E' => 14,  // Género
            'F' => 14,  // Grado
            'G' => 24,  // Nivel
            'H' => 12,  // Sección
            'I' => 16,  // DNI Apoderado
            'J' => 18,  // Nombres Apoderado
            'K' => 18,  // Apellidos Apoderado
            'L' => 32,  // Parentesco
            'M' => 18,  // Teléfono
        ];
    }
}