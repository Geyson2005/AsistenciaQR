@extends('layouts.app')
@section('title','Editar Matrícula')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('matriculas.index') }}">Matrículas</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Matrícula')
@section('page_subtitle', $matricula->alumno->apellidos . ', ' . $matricula->alumno->nombres)

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header">
        <i class="fas fa-pencil me-2 text-azul"></i>Editar Datos de la Matrícula
    </div>
    <div class="card-body p-4">

        {{-- Info del alumno (solo lectura) --}}
        <div class="p-3 rounded-2 mb-4" style="background:#f0f4ff;border:1px solid #c7d7f5;">
            <div class="fw-semibold text-azul mb-1" style="font-size:.85rem;">
                <i class="fas fa-user-graduate me-1"></i>
                {{ $matricula->alumno->apellidos }}, {{ $matricula->alumno->nombres }}
            </div>
            <div class="text-muted" style="font-size:.78rem;">
                Código: {{ $matricula->alumno->codigo_alumno }}
                · DNI: {{ $matricula->alumno->dni ?? '—' }}
                · Año Lectivo: {{ $matricula->anioLectivo->nombre }}
            </div>
        </div>

        <form action="{{ route('matriculas.update', $matricula) }}" method="POST">
        @csrf @method('PUT')

        <div class="row g-3">

            <div class="col-12">
                <label class="form-label fw-semibold">Sección <span class="text-danger">*</span></label>
                <select name="seccion_id" class="form-select select2 @error('seccion_id') is-invalid @enderror" required>
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}"
                            {{ old('seccion_id', $matricula->seccion_id) == $s->id ? 'selected':'' }}>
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
                       value="{{ old('fecha_matricula', $matricula->fecha_matricula->format('Y-m-d')) }}" required>
                @error('fecha_matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                <select name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                    <option value="activo"     {{ old('estado', $matricula->estado) === 'activo'     ? 'selected':'' }}>✅ Activo</option>
                    <option value="retirado"   {{ old('estado', $matricula->estado) === 'retirado'   ? 'selected':'' }}>❌ Retirado</option>
                    <option value="trasladado" {{ old('estado', $matricula->estado) === 'trasladado' ? 'selected':'' }}>🔄 Trasladado</option>
                </select>
                @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

        </div>

        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="{{ route('alumnos.show', $matricula->alumno_id) }}" class="btn btn-outline-secondary">
                Cancelar
            </a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Guardar Cambios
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