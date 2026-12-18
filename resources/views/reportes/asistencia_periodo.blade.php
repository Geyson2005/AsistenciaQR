@extends('layouts.app')
@section('title','R4 — Asistencia por Período')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Asistencia por Período</li>
@endsection
@section('page_title','Asistencia por Período')
@section('page_subtitle','Resumen de asistencia de un alumno en un rango de fechas')
@section('page_actions')
    @isset($alumno)
    <a href="{{ route('reportes.asistencia.periodo.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.asistencia.periodo.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reportes.asistencia.periodo') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1">Alumno <span class="text-danger">*</span></label>
                <select name="alumno_id" class="form-select select2" required>
                    <option value="">-- Seleccionar alumno --</option>
                    @foreach($alumnos as $a)
                        <option value="{{ $a->id }}" {{ request('alumno_id')==$a->id ? 'selected':'' }}>
                            {{ $a->apellidos }}, {{ $a->nombres }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1">Desde</label>
                <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
            </div>
        </form>
    </div>
</div>

{{-- Resumen --}}
@if($alumno && !empty($resumen))
<div class="row g-3 mb-4">
    @php $cards = [
        ['Presentes','success',$resumen['presentes']],
        ['Tardanzas','warning',$resumen['tardanzas']],
        ['Faltas','danger',$resumen['faltas']],
        ['Justificados','info',$resumen['justificados']],
        ['Sin Registro','secondary',$resumen['sin_registro']]
    ]; @endphp
    @foreach($cards as [$label,$color,$val])
    <div class="col">
        <div class="card text-center">
            <div class="card-body py-2">
                <div style="font-size:1.4rem;font-weight:700;" class="text-{{ $color }}">{{ $val }}</div>
                <div style="font-size:.72rem;color:#9ca3af;">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
    <div class="col">
        <div class="card text-center">
            <div class="card-body py-2">
                <div style="font-size:1.4rem;font-weight:700;color:var(--azul);">{{ $resumen['pct'] }}%</div>
                <div style="font-size:.72rem;color:#9ca3af;">Asistencia</div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Tabla --}}
@if($alumno && $datos->isNotEmpty())
<div class="card">
    <div class="card-header">
        <i class="fas fa-clipboard-check me-2 text-azul"></i>
        {{ $alumno->apellidos }}, {{ $alumno->nombres }} — 
        {{ \Carbon\Carbon::parse(request('desde'))->isoFormat('D MMM YYYY') }} 
        a {{ \Carbon\Carbon::parse(request('hasta'))->isoFormat('D MMM YYYY') }}
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaR4">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Alumno</th>
                    <th>Total días</th>
                    <th>Presentes</th>
                    <th>Tardanzas</th>
                    <th>Faltas</th>
                    <th>Justificados</th>
                    <th>% Asistencia</th>
                </tr>
                </thead>
                <tbody>
                @foreach($datos as $i=>$fila)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                    <td>{{ $fila['total_dias'] }}</td>
                    <td>{{ $fila['presentes'] }}</td>
                    <td>{{ $fila['tardanzas'] }}</td>
                    <td>{{ $fila['faltas'] }}</td>
                    <td>{{ $fila['justificados'] }}</td>
                    <td>{{ $fila['pct'] }}%</td>
                </tr>
                @endforeach
                </tbody>


            </table>
        </div>
    </div>
</div>
@elseif($alumno)
    <div class="alert alert-info">No hay datos de asistencia para este alumno en el período seleccionado.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR4').DataTable({ order:[[1,'asc']] });
</script>
@endpush