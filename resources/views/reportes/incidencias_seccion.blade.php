@extends('layouts.app')
@section('title','R8 — Incidencias por Sección')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Incidencias por Sección</li>
@endsection
@section('page_title','Incidencias por Sección')
@section('page_subtitle','Lista filtrable por sección y período')
@section('page_actions')
    @if($seccion)
    <a href="{{ route('reportes.incidencias.seccion.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.incidencias.seccion.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('reportes.incidencias.seccion') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <label class="form-label">Sección</label>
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
        <label class="form-label">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
    </div>
</form>

@if($seccion && $datos->isNotEmpty())
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaR8">
            <thead><tr><th>#</th><th>Alumno</th><th>Fecha</th><th>Tipo</th><th>Gravedad</th><th>Descripción</th></tr></thead>
            <tbody>
            @foreach($datos as $i=>$fila)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                    <td>{{ \Carbon\Carbon::parse($fila['fecha'])->isoFormat('D MMM YYYY') }}</td>
                    <td>{{ $fila['tipo'] }}</td>
                    <td>{{ ucfirst($fila['nivel_gravedad']) }}</td>
                    <td>{{ $fila['descripcion'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@elseif($seccion)
    <div class="alert alert-info">No se encontraron incidencias para esta sección en el período seleccionado.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR8').DataTable({ order:[[2,'asc']] });
</script>
@endpush