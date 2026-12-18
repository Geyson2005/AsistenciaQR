@extends('layouts.app')
@section('title','R5 — Faltas Frecuentes')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Faltas Frecuentes</li>
@endsection
@section('page_title','Faltas Frecuentes')
@section('page_subtitle','Alumnos con más de N faltas en el período seleccionado')
@section('page_actions')
    @if($datos->isNotEmpty())
    <a href="{{ route('reportes.faltas.frecuentes.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.faltas.frecuentes.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('reportes.faltas.frecuentes') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <label class="form-label">Desde</label>
        <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Hasta</label>
        <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Mínimo de faltas</label>
        <input type="number" name="min_faltas" class="form-control" value="{{ request('min_faltas',3) }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
    </div>
</form>

@if($datos->isNotEmpty())
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaR5">
            <thead><tr><th>#</th><th>Alumno</th><th>Faltas</th><th>Apoderado</th></tr></thead>
            <tbody>
            @foreach($datos as $i=>$fila)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                    <td><span class="badge bg-danger">{{ $fila['faltas'] }}</span></td>
                    <td>{{ $fila['apoderado'] ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="alert alert-info">No se encontraron alumnos con faltas frecuentes en el período seleccionado.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR5').DataTable({ order:[[2,'desc']] });
</script>
@endpush