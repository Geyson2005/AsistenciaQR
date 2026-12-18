@extends('layouts.app')
@section('title','R6 — Asistencia por Docente')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Asistencia por Docente</li>
@endsection
@section('page_title','Asistencia por Docente')
@section('page_subtitle','Cantidad de veces que cada docente pasó lista')
@section('page_actions')
    @if($datos->isNotEmpty())
    <a href="{{ route('reportes.asistencia.docente.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.asistencia.docente.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
<form method="GET" action="{{ route('reportes.asistencia.docente') }}" class="row g-2 mb-3">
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

@if($datos->isNotEmpty())
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaR6">
            <thead><tr><th>#</th><th>Docente</th><th>Veces que pasó lista</th></tr></thead>
            <tbody>
            @foreach($datos as $i=>$fila)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $fila['docente']->apellidos }}, {{ $fila['docente']->nombres }}</td>
                    <td><span class="badge bg-primary">{{ $fila['conteo'] }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="alert alert-info">No se encontraron registros de asistencia de docentes en el período seleccionado.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR6').DataTable({ order:[[2,'desc']] });
</script>
@endpush