<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;margin:0;padding:14px;}table{width:100%;border-collapse:collapse;}th{background:#1a3a6b;color:#fff;padding:6px 8px;font-size:9px;}td{padding:5px 8px;border-bottom:1px solid #e5e7eb;vertical-align:top;}tr:nth-child(even){background:#f8fafc;}.badge{padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold;}.leve{background:#d1fae5;color:#065f46;}.moderado{background:#fef3c7;color:#92400e;}.grave{background:#fee2e2;color:#991b1b;}.logro{background:#dbeafe;color:#1e40af;}.footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}</style>
</head><body>
@include('reportes.pdf._header',['titulo'=>'INCIDENCIAS DEL ALUMNO','subtitulo'=> $alumno?->apellidos.', '.$alumno?->nombres.' ('.$alumno?->codigo_alumno.')'])
@if($alumno && $incidencias->isNotEmpty())
@php $iconos=['comportamiento'=>'😠','academico'=>'📚','disciplina'=>'🚫','logro'=>'🌟','otro'=>'📌']; @endphp
<table>
    <thead><tr><th>Fecha</th><th>Tipo</th><th>Título</th><th>Descripción</th><th>Gravedad</th><th>Docente</th></tr></thead>
    <tbody>
    @foreach($incidencias as $inc)
    <tr>
        <td style="white-space:nowrap;">{{ $inc->fecha_incidencia->format('d/m/Y') }}</td>
        <td>{{ $iconos[$inc->tipo]??'📌' }} {{ ucfirst($inc->tipo) }}</td>
        <td>{{ $inc->titulo }}</td>
        <td style="max-width:200px;">{{ Str::limit($inc->descripcion,80) }}</td>
        <td><span class="badge {{ $inc->nivel_gravedad }}">{{ ucfirst($inc->nivel_gravedad) }}</span></td>
        <td>{{ $inc->docente?->apellidos }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
<p style="margin-top:8px;font-size:9px;"><strong>Total:</strong> {{ $resumen['total'] }} incidencias</p>
@endif
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>