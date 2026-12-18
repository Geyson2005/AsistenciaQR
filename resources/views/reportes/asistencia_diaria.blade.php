{{-- ════════════════════════════════════════════════════
     resources/views/reportes/asistencia_diaria.blade.php
════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','R1 — Asistencia Diaria')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Asistencia Diaria</li>
@endsection
@section('page_header') @endsection
@section('page_title','Asistencia Diaria por Sección')
@section('page_subtitle','Lista completa de asistencia de una sección en una fecha específica')
@section('page_actions')
    @if($seccion)
    <a href="{{ route('reportes.asistencia.diaria.pdf', request()->all()) }}"
       target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.asistencia.diaria.excel', request()->all()) }}"
       class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection
@section('content')
{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reportes.asistencia.diaria') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Sección <span class="text-danger">*</span></label>
                <select name="seccion_id" class="form-select select2" required>
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}" {{ request('seccion_id')==$s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Fecha</label>
                <input type="text" name="fecha" id="fecha_r" class="form-control" value="{{ request('fecha', date('Y-m-d')) }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
            </div>
        </form>
    </div>
</div>
{{-- Resumen --}}
@if($seccion && !empty($resumen))
<div class="row g-3 mb-4">
    @php $cards = [['Presentes','success',$resumen['presentes']],['Tardanzas','warning',$resumen['tardanzas']],['Faltas','danger',$resumen['faltas']],['Justificados','info',$resumen['justificados']],['Sin Registro','secondary',$resumen['sin_registro']]]; @endphp
    @foreach($cards as [$label,$color,$val])
    <div class="col"><div class="card text-center"><div class="card-body py-2"><div style="font-size:1.4rem;font-weight:700;" class="text-{{ $color }}">{{ $val }}</div><div style="font-size:.72rem;color:#9ca3af;">{{ $label }}</div></div></div></div>
    @endforeach
    <div class="col"><div class="card text-center"><div class="card-body py-2"><div style="font-size:1.4rem;font-weight:700;color:var(--azul);">{{ $resumen['pct'] }}%</div><div style="font-size:.72rem;color:#9ca3af;">Asistencia</div></div></div></div>
</div>
@endif
{{-- Tabla --}}
@if($seccion && $datos->isNotEmpty())
<div class="card">
    <div class="card-header"><i class="fas fa-clipboard-check me-2 text-azul"></i>
        {{ $seccion->grado->nombre }} "{{ $seccion->nombre }}" — {{ \Carbon\Carbon::parse($fecha)->isoFormat('D [de] MMMM [de] YYYY') }}
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaR1">
                <thead><tr><th>#</th><th>Código</th><th>Alumno</th><th class="text-center">Estado</th><th class="text-center">Hora</th><th>Tipo</th><th>Observación</th></tr></thead>
                <tbody>
                @foreach($datos as $i=>$fila)
                @php $colores=['presente'=>'success','tardanza'=>'warning','falta'=>'danger','justificado'=>'info','sin_registro'=>'secondary']; @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><span class="badge bg-secondary" style="font-size:.7rem;">{{ $fila['alumno']->codigo_alumno }}</span></td>
                    <td class="fw-semibold">{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                    <td class="text-center"><span class="badge bg-{{ $colores[$fila['estado']] ?? 'secondary' }}">{{ ucfirst(str_replace('_',' ',$fila['estado'])) }}</span></td>
                    <td class="text-center">{{ $fila['hora'] ? \Carbon\Carbon::parse($fila['hora'])->format('h:i A') : '—' }}</td>
                    <td>{{ $fila['tipo'] === 'qr' ? 'QR' : ($fila['tipo'] ? 'Manual' : '—') }}</td>
                    <td>{{ $fila['observacion'] ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@elseif($seccion)
    <div class="alert alert-info">No hay datos de asistencia para esta sección en la fecha seleccionada.</div>
@endif
@endsection
@push('scripts')
<script>
    $('#tablaR1').DataTable({ order:[[2,'asc']] });
    flatpickr('#fecha_r', { dateFormat:'Y-m-d', altInput:true, altFormat:'d/m/Y' });
</script>
@endpush