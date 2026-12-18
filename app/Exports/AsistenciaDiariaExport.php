<?php
// ══════════════════════════════════════════════════════════════════
// app/Exports/AsistenciaDiariaExport.php
// Clase base que sirve de plantilla para todos los exports.
// Las demás clases siguen el mismo patrón.
// ══════════════════════════════════════════════════════════════════

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class AsistenciaDiariaExport implements FromArray, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    public function __construct(private array $data) {}

    public function title(): string { return 'Asistencia Diaria'; }

    public function headings(): array
    {
        return ['#','Código','Apellidos','Nombres','Estado','Hora','Tipo','Observación'];
    }

    public function array(): array
    {
        $rows = [];
        foreach ($this->data['datos'] as $i => $fila) {
            $rows[] = [
                $i + 1,
                $fila['alumno']->codigo_alumno,
                $fila['alumno']->apellidos,
                $fila['alumno']->nombres,
                ucfirst(str_replace('_', ' ', $fila['estado'])),
                $fila['hora'] ? Carbon::parse($fila['hora'])->format('h:i A') : '—',
                $fila['tipo'] === 'qr' ? 'QR' : ($fila['tipo'] ? 'Manual' : '—'),
                $fila['observacion'] ?? '',
            ];
        }

        // Fila de totales
        if (!empty($this->data['resumen'])) {
            $r = $this->data['resumen'];
            $rows[] = ['', '', 'TOTALES', '', "P:{$r['presentes']} T:{$r['tardanzas']} F:{$r['faltas']} J:{$r['justificados']}", '', '', "{$r['pct']}% asistencia"];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A3A6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        return [];
    }

    public function columnWidths(): array
    {
        return ['A'=>6,'B'=>14,'C'=>22,'D'=>22,'E'=>14,'F'=>10,'G'=>10,'H'=>30];
    }
}