{{-- ════════════════════════════════════════════════════
     resources/views/reportes/pdf/asistencia_alumno.blade.php
     KARDEX MENSUAL DEL ALUMNO
════════════════════════════════════════════════════ --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>
    body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:9px;color:#1e293b;margin:0;padding:12px;}
    table{width:100%;border-collapse:collapse;}
    th{background:#1a3a6b;color:#fff;padding:4px 3px;font-size:8px;text-align:center;}
    td{padding:3px;border:1px solid #e5e7eb;text-align:center;}
    .p{background:#d1fae5;color:#065f46;font-weight:bold;}
    .t{background:#fef3c7;color:#92400e;font-weight:bold;}
    .f{background:#fee2e2;color:#991b1b;font-weight:bold;}
    .j{background:#dbeafe;color:#1e40af;font-weight:bold;}
    .footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:7px;color:#9ca3af;}
    .alumno-info{margin-bottom:10px;padding:8px;background:#f0f4ff;border-radius:4px;}
</style></head><body>
@include('reportes.pdf._header',[
    'titulo'=>'KARDEX DE ASISTENCIA',
    'subtitulo'=>$alumno?->apellidos.', '.$alumno?->nombres.' — '.\Carbon\Carbon::createFromDate($anio, (int)$mes, 1)->isoFormat('MMMM').' '.$anio
])


@if($alumno && $datos->isNotEmpty())
<table>
    <thead>
        <tr>
            <th style="width:140px;text-align:left;">Alumno</th>
            @foreach($diasMes as $dia) <th style="width:22px;">{{ \Carbon\Carbon::parse($dia)->day }}</th> @endforeach
            <th>P</th><th>T</th><th>F</th><th>J</th><th>%</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align:left;">{{ $alumno->apellidos }}, {{ $alumno->nombres }}</td>
            @foreach($datos as $d)
            @php $cl=['presente'=>'p','tardanza'=>'t','falta'=>'f','justificado'=>'j'][$d['estado']??'']??''; $l=['presente'=>'P','tardanza'=>'T','falta'=>'F','justificado'=>'J'][$d['estado']??'']??'—'; @endphp
            <td class="{{ $cl }}">{{ $l }}</td>
            @endforeach
            <td style="background:#f0fdf4;font-weight:bold;">{{ $resumen['presentes'] }}</td>
            <td style="background:#fffbeb;font-weight:bold;">{{ $resumen['tardanzas'] }}</td>
            <td style="background:#fef2f2;font-weight:bold;">{{ $resumen['faltas'] }}</td>
            <td style="background:#eff6ff;font-weight:bold;">{{ $resumen['justificados'] }}</td>
            <td style="font-weight:bold;">{{ $resumen['pct'] }}%</td>
        </tr>
    </tbody>
</table>
@endif
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>