@extends('layouts.app')
@section('title','R2 — Kardex de Alumno')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Kardex de Alumno</li>
@endsection
@section('page_title','Asistencia Mensual de Alumno')
@section('page_subtitle','Grilla de asistencia individual por mes')
@section('page_actions')
    @if($alumno)
    <a href="{{ route('reportes.asistencia.alumno.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.asistencia.alumno.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection
@section('content')
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reportes.asistencia.alumno') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Alumno</label>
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
                <label class="form-label">Mes</label>
                <input type="number" name="mes" class="form-control" value="{{ $mes }}" min="1" max="12">
            </div>
            <div class="col-md-2">
                <label class="form-label">Año</label>
                <input type="number" name="anio" class="form-control" value="{{ $anio }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-azul w-100"><i class="fas fa-search me-1"></i>Generar</button>
            </div>
        </form>
    </div>
</div>

@if($alumno)
    <h5 class="mb-3">{{ $alumno->apellidos }}, {{ $alumno->nombres }}</h5>
    <table class="table table-bordered">
        <thead><tr><th>Día</th><th>Estado</th><th>Hora</th></tr></thead>
        <tbody>
        @foreach($datos as $fila)
            <tr>
                <td>{{ \Carbon\Carbon::parse($fila['dia'])->isoFormat('D MMM') }}</td>
                <td>{{ ucfirst($fila['estado'] ?? 'Sin registro') }}</td>
                <td>{{ $fila['hora'] ?? '—' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
@endsection