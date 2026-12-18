@extends('layouts.app')
@section('title','Nuevo Alumno')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Nuevo Alumno')

@section('content')
<form action="{{ route('alumnos.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-4">

    {{-- Datos del alumno --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-graduate me-2 text-azul"></i>Datos del Alumno
            </div>
            <div class="card-body p-4">
                @include('alumnos._form')
            </div>
            </div>
            <div class="row g-3 mt-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Año Lectivo <span class="text-danger">*</span></label>
                <select name="anio_lectivo_id" class="form-select select2" required>
                    @foreach($anios as $a)
                        <option value="{{ $a->id }}" {{ $a->estado === 'activo' ? 'selected':'' }}>
                            {{ $a->nombre }} {{ $a->estado === 'activo' ? '(Activo)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Sección <span class="text-danger">*</span></label>
                <select name="seccion_id" class="form-select select2" required>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        </div>


    {{-- Foto --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-camera me-2 text-azul"></i>Foto del Alumno
            </div>
            <div class="card-body p-4 text-center">
                <div class="mb-3">
                    <div id="foto-placeholder"
                         style="width:140px;height:140px;border-radius:12px;background:#f0f2f5;border:2px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto;">
                        <i class="fas fa-user fa-2x text-muted mb-2"></i>
                        <small class="text-muted">Sin foto</small>
                    </div>
                    <img id="foto-preview"
                         style="display:none;width:140px;height:140px;border-radius:12px;object-fit:cover;border:2px solid #e5e7eb;margin:0 auto;">
                </div>
                <label for="foto" class="btn btn-outline-secondary btn-sm w-100 mb-2">
                    <i class="fas fa-upload me-1"></i> Subir foto
                </label>
                <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
                <div class="form-text">JPG, PNG o WEBP. Máx. 2 MB.</div>
                @error('foto') <div class="text-danger mt-1" style="font-size:.78rem;">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Info QR --}}
        <div class="card mt-3">
            <div class="card-body p-3">
                <div class="d-flex gap-2 align-items-start">
                    <i class="fas fa-qrcode fa-lg text-azul mt-1"></i>
                    <div style="font-size:.78rem;">
                        <div class="fw-semibold mb-1">QR Automático</div>
                        <div class="text-muted">
                            Al guardar el alumno, se generarán automáticamente:
                            <ul class="mt-1 mb-0 ps-3">
                                <li>QR de Asistencia (para docentes)</li>
                                <li>QR de Incidencias (para padres)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="d-flex gap-2 justify-content-end mt-3 mb-4">
    <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-xmark me-1"></i> Cancelar
    </a>
    <button type="submit" class="btn btn-azul px-4">
        <i class="fas fa-floppy-disk me-1"></i> Registrar Alumno
    </button>
</div>

</form>
@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('foto-preview').src = e.target.result;
            document.getElementById('foto-preview').style.display = 'block';
            document.getElementById('foto-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush