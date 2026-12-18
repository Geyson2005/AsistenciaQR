{{-- asistencia_docente.blade.php --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style>body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;margin:0;padding:14px;}table{width:100%;border-collapse:collapse;}th{background:#1a3a6b;color:#fff;padding:6px 8px;font-size:9px;}td{padding:5px 8px;border-bottom:1px solid #e5e7eb;}tr:nth-child(even){background:#f8fafc;}.footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}</style></head><body>
@include('reportes.pdf._header',['titulo'=>'ASISTENCIA POR DOCENTE','subtitulo'=>'Del '.date('d/m/Y',strtotime($fechaDesde)).' al '.date('d/m/Y',strtotime($fechaHasta))])
<table><thead><tr><th>#</th><th>Docente</th><th>Total Registros</th><th>Días con Lista</th><th>Secciones</th></tr></thead>
<tbody>@foreach($datos as $i=>$d)<tr><td>{{ $i+1 }}</td><td>{{ $d['docente']?->apellidos }}, {{ $d['docente']?->nombres }}</td><td style="text-align:center;">{{ $d['total_registros'] }}</td><td style="text-align:center;">{{ $d['dias_lista'] }}</td><td style="text-align:center;">{{ $d['secciones'] }}</td></tr>@endforeach</tbody>
</table>
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>