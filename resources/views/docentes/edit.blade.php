{{-- ══════════════════════════════════════════════
     resources/views/docentes/edit.blade.php
══════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','Editar Docente')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('docentes.index') }}">Docentes</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Docente')
@section('page_subtitle', $docente->apellidos . ', ' . $docente->nombres)

@section('content')
<form action="{{ route('docentes.update', $docente) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-pencil me-2 text-azul"></i>Editar Datos del Docente
            </div>
            <div class="card-body p-4">
                @include('docentes._form')
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-camera me-2 text-azul"></i>Foto del Docente
            </div>
            <div class="card-body p-4 text-center">
                @if($docente->foto)
                    <img id="foto-preview"
                         src="{{ asset('storage/'.$docente->foto) }}"
                         style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid var(--azul);margin:0 auto 12px;display:block;">
                @else
                    <div id="foto-placeholder"
                         style="width:120px;height:120px;border-radius:50%;background:#f0f2f5;border:2px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="fas fa-user fa-2x text-muted"></i>
                    </div>
                    <img id="foto-preview" style="display:none;width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid var(--azul);margin:0 auto 12px;">
                @endif
                <label for="foto" class="btn btn-outline-secondary btn-sm w-100 mb-2">
                    <i class="fas fa-upload me-1"></i> Cambiar foto
                </label>
                <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
                <div class="form-text mb-2">JPG, PNG o WEBP. Máx. 2 MB.</div>
                @if($docente->foto)
                    <div class="form-check text-start">
                        <input class="form-check-input" type="checkbox"
                               name="eliminar_foto" id="eliminar_foto" value="1">
                        <label class="form-check-label text-danger" for="eliminar_foto" style="font-size:.78rem;">
                            <i class="fas fa-trash me-1"></i> Eliminar foto actual
                        </label>
                    </div>
                @endif
            </div>
        </div>

        {{-- Info usuario --}}
        @if($docente->user)
        <div class="card mt-3">
            <div class="card-header">
                <i class="fas fa-user-cog me-2 text-azul"></i>Usuario del Sistema
            </div>
            <div class="card-body p-3" style="font-size:.82rem;">
                <div class="fw-semibold">{{ $docente->user->name }}</div>
                <div class="text-muted">{{ $docente->user->email }}</div>
                <div class="mt-2">
                    <span class="badge {{ $docente->user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $docente->user->status === 'active' ? 'Activo' : 'Inactivo' }}
                    </span>
                    <span class="badge bg-light text-dark border ms-1">
                        {{ ucfirst($docente->user->role) }}
                    </span>
                </div>
                <a href="{{ route('usuarios.edit', $docente->user) }}"
                   class="btn btn-outline-secondary btn-sm w-100 mt-2">
                    <i class="fas fa-pencil me-1"></i> Editar usuario
                </a>
            </div>
        </div>
        @endif
    </div>

</div>

<div class="d-flex gap-2 justify-content-end mt-3 mb-4">
    <a href="{{ route('docentes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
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