{{-- ════════════════════════════════════════
     resources/views/matriculas/create.blade.php
════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','Nueva Matrícula')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('matriculas.index') }}">Matrículas</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Matrícula')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="fas fa-file-signature me-2 text-azul"></i>Datos de la Matrícula</div>
    <div class="card-body p-4">
        <form action="{{ route('matriculas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Alumno <span class="text-danger">*</span></label>
            <select name="alumno_id" class="form-select select2 @error('alumno_id') is-invalid @enderror" required>
                <option value="">-- Buscar alumno --</option>
                @foreach($alumnos as $a)
                    <option value="{{ $a->id }}"
                        {{ old('alumno_id', $alumnoPreseleccionado?->id) == $a->id ? 'selected':'' }}>
                        {{ $a->apellidos }}, {{ $a->nombres }} ({{ $a->codigo_alumno }})
                    </option>
                @endforeach
            </select>
            @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Año Lectivo <span class="text-danger">*</span></label>
                <select name="anio_lectivo_id" class="form-select select2 @error('anio_lectivo_id') is-invalid @enderror" required>
                    <option value="">-- Seleccionar año --</option>
                    @foreach($anios as $a)
                        <option value="{{ $a->id }}"
                            {{ old('anio_lectivo_id', $anioActivo?->id) == $a->id ? 'selected':'' }}>
                            {{ $a->nombre }} {{ $a->estado === 'activo' ? '(Activo)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('anio_lectivo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Sección <span class="text-danger">*</span></label>
                <select name="seccion_id" class="form-select select2 @error('seccion_id') is-invalid @enderror" required>
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}"
                            {{ old('seccion_id', $seccionPreseleccionada) == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
                @error('seccion_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Fecha de Matrícula <span class="text-danger">*</span></label>
                <input type="text" name="fecha_matricula" id="fecha_matricula"
                       class="form-control @error('fecha_matricula') is-invalid @enderror"
                       value="{{ old('fecha_matricula', date('Y-m-d')) }}" required>
                @error('fecha_matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activo">✅ Activo</option>
                    <option value="retirado">❌ Retirado</option>
                    <option value="trasladado">🔄 Trasladado</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="{{ route('matriculas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Registrar Matrícula
            </button>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection

@push('scripts')
<script>
    flatpickr('#fecha_matricula', {
        dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y',
    });
</script>
@endpush