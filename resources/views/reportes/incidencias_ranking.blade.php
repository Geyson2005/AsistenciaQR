@extends('layouts.app')
@section('title','R9 — Ranking de Incidencias')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Ranking de Incidencias</li>
@endsection
@section('page_title','Ranking de Incidencias')
@section('page_subtitle','Top 20 alumnos con más incidencias registradas')
@section('page_actions')
    @if($datos->isNotEmpty())
    <a href="{{ route('reportes.incidencias.ranking.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.incidencias.ranking.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
@if($datos->isNotEmpty())
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="tablaR9">
            <thead>
                <tr><th>#</th><th>Alumno</th><th>Sección</th><th>Total Incidencias</th></tr>
            </thead>
            <tbody>
            @foreach($datos as $i=>$fila)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                    <td>{{ $fila['seccion']->grado->nombre }} "{{ $fila['seccion']->nombre }}"</td>
                    <td><span class="badge bg-danger">{{ $fila['total'] }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="alert alert-info">No se encontraron incidencias para generar el ranking.</div>
@endif
@endsection

@push('scripts')
<script>
    $('#tablaR9').DataTable({ order:[[3,'desc']] });
</script>
@endpush