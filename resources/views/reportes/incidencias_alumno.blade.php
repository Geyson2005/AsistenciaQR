@extends('layouts.app')
@section('title','R7 — Incidencias por Alumno')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Incidencias por Alumno</li>
@endsection
@section('page_title','Incidencias por Alumno')
@section('page_subtitle','Historial completo de incidencias de un alumno')
@section('page_actions')
    @if($alumno)
    <a href="{{ route('reportes.incidencias.alumno.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.incidencias.alumno.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reportes.incidencias.alumno') }}" class="row g-2 align-items-end">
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
            <div class="col-md-2">
                <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
@if($alumno && $datos->isNotEmpty())
<div class="card">
    <div class="card-header">
        <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
        Incidencias de {{ $alumno->apellidos }}, {{ $alumno->nombres }}
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaR7">
                <thead>
                    <tr><th>#</th><th>Fecha</th><th>Tipo</th><th>Gravedad</th><th>Descripción</th></tr>
                </thead>
                <tbody>
                @foreach($datos as $i=>$fila)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($fila->fecha_incidencia)->isoFormat('D MMM YYYY') }}</td>
                        <td>{{ $fila['tipo'] }}</td>
                        <td><span class="badge bg-{{ $fila['gravedad']=='alta'?'danger':($fila['gravedad']=='media'?'warning':'secondary') }}">
                            {{ ucfirst($fila['nivel_gravedad']) }}
                        </span></td>
                        <td>{{ $fila['descripcion'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@elseif($alumno)
    <div class="alert alert-info">No se encontraron incidencias para este alumno.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR7').DataTable({ order:[[1,'asc']] });
</script>
@endpush