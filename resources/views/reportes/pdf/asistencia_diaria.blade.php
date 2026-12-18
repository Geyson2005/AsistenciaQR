<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<style>
    body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; padding: 16px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1a3a6b; color: #fff; padding: 6px 8px; font-size: 9px; text-align: left; }
    td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
    tr:nth-child(even) { background: #f8fafc; }
    .badge-presente    { background:#d1fae5;color:#065f46;padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold; }
    .badge-tardanza    { background:#fef3c7;color:#92400e;padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold; }
    .badge-falta       { background:#fee2e2;color:#991b1b;padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold; }
    .badge-justificado { background:#dbeafe;color:#1e40af;padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold; }
    .badge-sin         { background:#f3f4f6;color:#9ca3af;padding:2px 6px;border-radius:4px;font-size:8px;font-weight:bold; }
    .resumen td { font-weight:bold; background:#f0f4ff; border:none; }
    .footer { position:fixed; bottom:0; width:100%; text-align:center; font-size:8px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:4px; }
</style></head><body>

@include('reportes.pdf._header', ['titulo'=>'ASISTENCIA DIARIA','subtitulo'=> ($seccion ? $seccion->grado->nombre.' "'.$seccion->nombre.'" — '.Carbon\Carbon::parse($fecha)->format('d/m/Y') : '')])

@if($seccion && $datos->isNotEmpty())
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Código</th>
            <th>Alumno</th>
            <th>Estado</th>
            <th>Hora</th>
            <th>Tipo</th>
            <th>Observación</th>
        </tr>
    </thead>
    <tbody>
        @foreach($datos as $i => $fila)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $fila['alumno']->codigo_alumno }}</td>
            <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
            <td>
                @php $e = $fila['estado']; @endphp
                @if($e==='presente')    <span class="badge-presente">Presente</span>
                @elseif($e==='tardanza')  <span class="badge-tardanza">Tardanza</span>
                @elseif($e==='falta')     <span class="badge-falta">Falta</span>
                @elseif($e==='justificado')<span class="badge-justificado">Justificado</span>
                @else                    <span class="badge-sin">Sin registro</span>
                @endif
            </td>
            <td>{{ $fila['hora'] ? \Carbon\Carbon::parse($fila['hora'])->format('h:i A') : '—' }}</td>
            <td>{{ $fila['tipo'] === 'qr' ? 'QR' : ($fila['tipo'] ? 'Manual' : '—') }}</td>
            <td>{{ $fila['observacion'] ?? '—' }}</td>
        </tr>
        @endforeach
    </tbody>
    @if(!empty($resumen))
    <tfoot>
        <tr class="resumen">
            <td colspan="3" style="text-align:right;">TOTALES:</td>
            <td>P:{{ $resumen['presentes'] }} T:{{ $resumen['tardanzas'] }} F:{{ $resumen['faltas'] }} J:{{ $resumen['justificados'] }}</td>
            <td colspan="3">Asistencia: {{ $resumen['pct'] }}% ({{ $resumen['total'] }} alumnos)</td>
        </tr>
    </tfoot>
    @endif
</table>
@else
<p style="text-align:center;color:#9ca3af;margin-top:40px;">No hay datos para mostrar.</p>
@endif

<div class="footer">Sistema de Asistencias Escolar — {{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>