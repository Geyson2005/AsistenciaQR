{{-- usuarios/create.blade.php --}}
@extends('layouts.app')
@section('title','Nuevo Usuario')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page_header') @endsection
@section('page_title','Nuevo Usuario del Sistema')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header">
        <i class="fas fa-user-plus me-2 text-azul"></i>Crear Nuevo Usuario
    </div>
    <div class="card-body p-4">
        <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nombre completo <span class="text-danger">*</span></label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Apellidos, Nombres" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="usuario@colegio.com" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Mínimo 8 caracteres" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Confirmar contraseña <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation"
                       class="form-control" placeholder="Repetir contraseña" required>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror">
                    <option value="docente" {{ old('role','docente') === 'docente' ? 'selected':'' }}>Docente</option>
                    <option value="admin"   {{ old('role','docente') === 'admin'   ? 'selected':'' }}>Administrador</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Estado</label>
                <select name="status" class="form-select">
                    <option value="active"   {{ old('status','active') === 'active'   ? 'selected':'' }}>✅ Activo</option>
                    <option value="inactive" {{ old('status','active') === 'inactive' ? 'selected':'' }}>❌ Inactivo</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Crear Usuario
            </button>
        </div>

        </form>
    </div>
</div>
</div></div>
@endsection