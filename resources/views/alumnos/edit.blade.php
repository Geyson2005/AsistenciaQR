@extends('layouts.app')
@section('title','Editar Alumno')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
    <li class="breadcrumb-item"><a href="{{ route('alumnos.show', $alumno) }}">{{ $alumno->apellidos }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Alumno')
@section('page_subtitle', $alumno->apellidos . ', ' . $alumno->nombres . ' — ' . $alumno->codigo_alumno)

@section('content')
<form action="{{ route('alumnos.update', $alumno) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-pencil me-2 text-azul"></i>Editar Datos del Alumno
            </div>
            <div class="card-body p-4">
                @include('alumnos._form')
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-camera me-2 text-azul"></i>Foto del Alumno
            </div>
            <div class="card-body p-4 text-center">
                @if($alumno->foto)
                    <img id="foto-preview"
                         src="{{ asset('storage/'.$alumno->foto) }}"
                         style="width:140px;height:140px;border-radius:12px;object-fit:cover;border:2px solid #e5e7eb;">
                @else
                    <div id="foto-placeholder"
                         style="width:140px;height:140px;border-radius:12px;background:#f0f2f5;border:2px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto;">
                        <i class="fas fa-user fa-2x text-muted mb-2"></i>
                        <small class="text-muted">Sin foto</small>
                    </div>
                    <img id="foto-preview" style="display:none;width:140px;height:140px;border-radius:12px;object-fit:cover;border:2px solid #e5e7eb;">
                @endif
                <label for="foto" class="btn btn-outline-secondary btn-sm w-100 mt-3 mb-2">
                    <i class="fas fa-upload me-1"></i> Cambiar foto
                </label>
                <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
                <div class="form-text">JPG, PNG o WEBP. Máx. 2 MB.</div>
                @if($alumno->foto)
                    <div class="form-check text-start mt-2">
                        <input class="form-check-input" type="checkbox"
                               name="eliminar_foto" id="eliminar_foto" value="1">
                        <label class="form-check-label text-danger" for="eliminar_foto" style="font-size:.78rem;">
                            <i class="fas fa-trash me-1"></i> Eliminar foto actual
                        </label>
                    </div>
                @endif
                @error('foto') <div class="text-danger mt-1" style="font-size:.78rem;">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

</div>

<div class="d-flex gap-2 justify-content-end mt-3 mb-4">
    <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-outline-secondary">
        <i class="fas fa-xmark me-1"></i> Cancelar
    </a>
    <button type="submit" class="btn btn-azul px-4">
        <i class="fas fa-floppy-disk me-1"></i> Guardar Cambios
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
            const img = document.getElementById('foto-preview');
            const ph  = document.getElementById('foto-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush