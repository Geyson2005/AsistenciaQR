@extends('layouts.app')
@section('title','R3 — Asistencia Mensual Sección')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Asistencia Mensual Sección</li>
@endsection
@section('page_title','Asistencia Mensual por Sección')
@section('page_subtitle','Grilla completa de asistencia por sección y mes')
@section('page_actions')
    @if($seccion)
    <a href="{{ route('reportes.asistencia.seccion.mensual.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.asistencia.seccion.mensual.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection
@section('content')
<form method="GET" action="{{ route('reportes.asistencia.seccion.mensual') }}" class="row g-2 mb-3">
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

@if($seccion)
    <h5>{{ $seccion->grado->nombre }} "{{ $seccion->nombre }}"</h5>
    <table class="table table-bordered">
        <thead><tr><th>Alumno</th>@foreach($diasMes as $d)<th>{{ $d }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($grilla as $fila)
            <tr>
                <td>{{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}</td>
                @foreach($fila['dias'] as $estado)
                    <td>{{ ucfirst($estado ?? '-') }}</td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
@endsection

