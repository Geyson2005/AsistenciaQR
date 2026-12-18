@extends('layouts.app')

@section('title', 'Editar Año Lectivo')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('anios-lectivos.index') }}">Años Lectivos</a>
    </li>
    <li class="breadcrumb-item active">Editar — {{ $anio->nombre }}</li>
@endsection

@section('page_header') @endsection
@section('page_title', 'Editar Año Lectivo')
@section('page_subtitle', 'Modificar período académico: ' . $anio->nombre)

@section('content')

<div class="row justify-content-center">
<div class="col-lg-7">

<form action="{{ route('anios-lectivos.update', $anio) }}" method="POST">
@csrf
@method('PUT')

<div class="card">
    <div class="card-header">
        <i class="fas fa-calendar-pen me-2 text-azul"></i>Datos del Año Lectivo
    </div>
    <div class="card-body p-4">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold" for="nombre">
                    Nombre <span class="text-danger">*</span>
                </label>
                <input type="text" id="nombre" name="nombre"
                       class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre', $anio->nombre) }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold" for="estado">Estado</label>
                <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror">
                    <option value="activo"  {{ old('estado', $anio->estado) === 'activo'  ? 'selected' : '' }}>✅ Activo</option>
                    <option value="cerrado" {{ old('estado', $anio->estado) === 'cerrado' ? 'selected' : '' }}>🔒 Cerrado</option>
                </select>
                @if($anio->estado === 'activo')
                    <div class="form-text text-warning">
                        <i class="fas fa-triangle-exclamation me-1"></i>
                        Este año está activo. Cerrarlo dejará el sistema sin año activo.
                    </div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold" for="fecha_inicio">
                    Fecha de Inicio <span class="text-danger">*</span>
                </label>
                <input type="text" id="fecha_inicio" name="fecha_inicio"
                       class="form-control @error('fecha_inicio') is-invalid @enderror"
                       value="{{ old('fecha_inicio', $anio->fecha_inicio->format('Y-m-d')) }}">
                @error('fecha_inicio')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold" for="fecha_fin">
                    Fecha de Fin <span class="text-danger">*</span>
                </label>
                <input type="text" id="fecha_fin" name="fecha_fin"
                       class="form-control @error('fecha_fin') is-invalid @enderror"
                       value="{{ old('fecha_fin', $anio->fecha_fin->format('Y-m-d')) }}">
                @error('fecha_fin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>
</div>

{{-- Estadísticas del año --}}
<div class="card mt-3">
    <div class="card-header">
        <i class="fas fa-chart-bar me-2 text-azul"></i>Resumen de este Año Lectivo
    </div>
    <div class="card-body">
        <div class="row g-3 text-center">
            <div class="col-4">
                <div class="p-3 rounded-3" style="background:#f0f4ff;">
                    <div class="fw-bold text-azul" style="font-size:1.4rem;">
                        {{ $anio->secciones()->count() }}
                    </div>
                    <small class="text-muted">Secciones</small>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded-3" style="background:#f0fdf4;">
                    <div class="fw-bold text-success" style="font-size:1.4rem;">
                        {{ $anio->matriculas()->where('estado','activo')->count() }}
                    </div>
                    <small class="text-muted">Matrículas activas</small>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded-3" style="background:#fff7ed;">
                    <div class="fw-bold text-warning" style="font-size:1.4rem;">
                        {{ $anio->asistencias()->count() }}
                    </div>
                    <small class="text-muted">Asistencias</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end mt-3 mb-4">
    <a href="{{ route('anios-lectivos.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-xmark me-1"></i> Cancelar
    </a>
    <button type="submit" class="btn btn-azul px-4">
        <i class="fas fa-floppy-disk me-1"></i> Guardar Cambios
    </button>
</div>

</form>
</div>
</div>

@endsection

@push('scripts')
<script>
    flatpickr('#fecha_inicio', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
    flatpickr('#fecha_fin',    { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
</script>
@endpush