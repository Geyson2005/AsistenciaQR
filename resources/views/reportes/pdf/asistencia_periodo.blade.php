{{-- ══════════════════════════════════════════════════
     INSTRUCCIÓN: Crear cada uno en su archivo .blade.php
     dentro de resources/views/reportes/pdf/
     Todos siguen el mismo patrón de estructura HTML+CSS
══════════════════════════════════════════════════ --}}

{{-- ARCHIVO: asistencia_periodo.blade.php --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>
    body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;color:#1e293b;margin:0;padding:14px;}
    table{width:100%;border-collapse:collapse;}
    th{background:#1a3a6b;color:#fff;padding:6px 8px;font-size:9px;}
    td{padding:5px 8px;border-bottom:1px solid #e5e7eb;}
    tr:nth-child(even){background:#f8fafc;}
    .bajo{color:#dc3545;font-weight:bold;}
    .footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}
</style></head><body>
@include('reportes.pdf._header',['titulo'=>'ASISTENCIA POR PERÍODO','subtitulo'=>'Del '.($fechaDesde?date('d/m/Y',strtotime($fechaDesde)):'').' al '.($fechaHasta?date('d/m/Y',strtotime($fechaHasta)):'') ])
<table>
    <thead><tr><th>#</th><th>Alumno</th><th>Código</th><th class="text-center">T.Días</th><th class="text-center">Presentes</th><th class="text-center">Tardanzas</th><th class="text-center">Faltas</th><th class="text-center">Justif.</th><th class="text-center">% Asist.</th></tr></thead>
    <tbody>
    @foreach($datos as $i=>$d)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $d['alumno']->apellidos }}, {{ $d['alumno']->nombres }}</td>
        <td>{{ $d['alumno']->codigo_alumno }}</td>
        <td style="text-align:center;">{{ $d['total_dias'] }}</td>
        <td style="text-align:center;">{{ $d['presentes'] }}</td>
        <td style="text-align:center;">{{ $d['tardanzas'] }}</td>
        <td style="text-align:center;">{{ $d['faltas'] }}</td>
        <td style="text-align:center;">{{ $d['justificados'] }}</td>
        <td style="text-align:center;" class="{{ $d['pct']<70?'bajo':'' }}">{{ $d['pct'] }}%</td>
    </tr>
    @endforeach
    </tbody>
</table>
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>