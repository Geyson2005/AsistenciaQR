@extends('layouts.app')
@section('title','Nuevo Docente')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('docentes.index') }}">Docentes</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Nuevo Docente')

@section('content')
<form action="{{ route('docentes.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-4">

    {{-- Datos del docente --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chalkboard-user me-2 text-azul"></i>Datos del Docente
            </div>
            <div class="card-body p-4">
                @include('docentes._form')
            </div>
        </div>

        {{-- Crear usuario del sistema --}}
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-cog me-2 text-azul"></i>Acceso al Sistema
            </div>
            <div class="card-body p-4">

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox"
                           name="crear_usuario" id="crear_usuario" value="1"
                           {{ old('crear_usuario') ? 'checked':'' }}
                           onchange="toggleUsuario(this.checked)">
                    <label class="form-check-label fw-semibold" for="crear_usuario">
                        Crear usuario del sistema automáticamente
                    </label>
                </div>

                <div id="campos-usuario" style="{{ old('crear_usuario') ? '' : 'display:none;' }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Correo del sistema <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="user_email"
                                   class="form-control @error('user_email') is-invalid @enderror"
                                   value="{{ old('user_email') }}"
                                   placeholder="docente@colegio.com">
                            @error('user_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Contraseña inicial <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="user_password"
                                   class="form-control @error('user_password') is-invalid @enderror"
                                   placeholder="Mínimo 8 caracteres">
                            @error('user_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div id="info-auto" style="{{ old('crear_usuario') ? 'display:none;' : '' }}">
                    <div class="p-3 rounded-3" style="background:#f0f4ff;font-size:.8rem;">
                        <i class="fas fa-circle-info me-2 text-azul"></i>
                        Si no creas usuario, se generará uno automáticamente con correo basado en el nombre
                        del docente y contraseña = DNI.
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Foto --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-camera me-2 text-azul"></i>Foto del Docente
            </div>
            <div class="card-body p-4 text-center">
                <div id="foto-placeholder"
                     style="width:120px;height:120px;border-radius:50%;background:#f0f2f5;border:2px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 12px;">
                    <i class="fas fa-user fa-2x text-muted"></i>
                </div>
                <img id="foto-preview"
                     style="display:none;width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid var(--azul);margin:0 auto 12px;">
                <label for="foto" class="btn btn-outline-secondary btn-sm w-100 mb-2">
                    <i class="fas fa-upload me-1"></i> Subir foto
                </label>
                <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
                <div class="form-text">JPG, PNG o WEBP. Máx. 2 MB.</div>
                @error('foto') <div class="text-danger mt-1" style="font-size:.78rem;">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

</div>

<div class="d-flex gap-2 justify-content-end mt-3 mb-4">
    <a href="{{ route('docentes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-azul px-4">
        <i class="fas fa-floppy-disk me-1"></i> Registrar Docente
    </button>
</div>

</form>
@endsection

@push('scripts')
<script>
    function toggleUsuario(activo) {
        document.getElementById('campos-usuario').style.display = activo ? '' : 'none';
        document.getElementById('info-auto').style.display      = activo ? 'none' : '';
    }

    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('foto-preview');
            const ph  = document.getElementById('foto-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            ph.style.display  = 'none';
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush