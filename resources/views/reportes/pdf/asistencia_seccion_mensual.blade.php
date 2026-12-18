{{-- asistencia_seccion_mensual.blade.php --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>
    body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:8px;color:#1e293b;margin:0;padding:10px;}
    table{width:100%;border-collapse:collapse;}
    th{background:#1a3a6b;color:#fff;padding:3px 2px;font-size:7px;text-align:center;}
    td{padding:2px 3px;border:1px solid #e5e7eb;text-align:center;}
    .p{background:#d1fae5;color:#065f46;font-weight:bold;font-size:7px;}
    .t{background:#fef3c7;color:#92400e;font-weight:bold;font-size:7px;}
    .f{background:#fee2e2;color:#991b1b;font-weight:bold;font-size:7px;}
    .j{background:#dbeafe;color:#1e40af;font-weight:bold;font-size:7px;}
    .footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:7px;color:#9ca3af;}
</style></head><body>
@include('reportes.pdf._header',[
    'titulo'=>'ASISTENCIA MENSUAL POR SECCIÓN',
    'subtitulo'=> $seccion
        ? $seccion->grado->nombre.' "'.$seccion->nombre.'" — '.
          \Carbon\Carbon::createFromDate($anio, (int)$mes, 1)->isoFormat('MMMM').' '.$anio
        : ''
])


@if(!empty($grilla) && !empty($diasMes))
<table>
    <thead>
        <tr>
            <th style="text-align:left;width:120px;">Alumno</th>
            @foreach($diasMes as $dia)<th style="width:18px;">{{ \Carbon\Carbon::parse($dia)->day }}</th>@endforeach
            <th>P</th><th>T</th><th>F</th><th>J</th><th>%</th>
        </tr>
    </thead>
    <tbody>
        @foreach($grilla as $fila)
        <tr>
            <td style="text-align:left;">{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
            @foreach($diasMes as $dia)
            @php $e=$fila['dias'][$dia]??null; $cl=['presente'=>'p','tardanza'=>'t','falta'=>'f','justificado'=>'j'][$e??'']??''; $l=['presente'=>'P','tardanza'=>'T','falta'=>'F','justificado'=>'J'][$e??'']??'—'; @endphp
            <td class="{{ $cl }}">{{ $l }}</td>
            @endforeach
            <td>{{ $fila['resumen']['presentes'] }}</td>
            <td>{{ $fila['resumen']['tardanzas'] }}</td>
            <td>{{ $fila['resumen']['faltas'] }}</td>
            <td>{{ $fila['resumen']['justificados'] }}</td>
            <td style="{{ $fila['resumen']['pct']<70?'color:#dc3545;':'color:#198754;' }}font-weight:bold;">{{ $fila['resumen']['pct'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>