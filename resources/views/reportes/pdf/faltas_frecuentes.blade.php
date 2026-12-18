{{-- faltas_frecuentes.blade.php --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;color:#1e293b;margin:0;padding:14px;}table{width:100%;border-collapse:collapse;}th{background:#dc3545;color:#fff;padding:6px 8px;font-size:9px;}td{padding:5px 8px;border-bottom:1px solid #e5e7eb;}tr:nth-child(even){background:#f8fafc;}.footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}</style>
</head><body>
@include('reportes.pdf._header',['titulo'=>'ALUMNOS CON FALTAS FRECUENTES','subtitulo'=>\Carbon\Carbon::create()->month($mes)->isoFormat('MMMM').' '.$anio.' — Mínimo '.$minFaltas.' faltas'])
<table><thead><tr><th>#</th><th>Alumno</th><th>Código</th><th>Faltas</th><th>Apoderado</th><th>Teléfono</th></tr></thead>
<tbody>@foreach($datos as $i=>$d)<tr><td>{{ $i+1 }}</td><td>{{ $d['alumno']?->apellidos }}, {{ $d['alumno']?->nombres }}</td><td>{{ $d['alumno']?->codigo_alumno }}</td><td style="color:#dc3545;font-weight:bold;text-align:center;">{{ $d['total_faltas'] }}</td><td>{{ $d['apoderado'] ? $d['apoderado']->apellidos.', '.$d['apoderado']->nombres : '—' }}</td><td>{{ $d['apoderado']?->telefono ?? '—' }}</td></tr>@endforeach</tbody>
</table>
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>