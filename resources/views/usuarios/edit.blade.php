@extends('layouts.app')
@section('title','Editar Usuario')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Usuario')
@section('page_subtitle', $usuario->name)

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header">
        <i class="fas fa-pencil me-2 text-azul"></i>Editar Datos del Usuario
    </div>
    <div class="card-body p-4">
        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nombre completo <span class="text-danger">*</span></label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $usuario->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $usuario->email) }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Rol</label>
                <select name="role" class="form-select"
                    {{ $usuario->id === auth()->id() ? 'disabled' : '' }}>
                    <option value="docente" {{ old('role',$usuario->role)==='docente' ? 'selected':'' }}>Docente</option>
                    <option value="admin"   {{ old('role',$usuario->role)==='admin'   ? 'selected':'' }}>Administrador</option>
                </select>
                @if($usuario->id === auth()->id())
                    <input type="hidden" name="role" value="{{ $usuario->role }}">
                    <div class="form-text text-warning">
                        <i class="fas fa-triangle-exclamation me-1"></i>No puedes cambiar tu propio rol.
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Estado</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror"
                    {{ $usuario->id === auth()->id() ? 'disabled' : '' }}>
                    <option value="active"   {{ old('status',$usuario->status)==='active'   ? 'selected':'' }}>✅ Activo</option>
                    <option value="inactive" {{ old('status',$usuario->status)==='inactive' ? 'selected':'' }}>❌ Inactivo</option>
                </select>
                @if($usuario->id === auth()->id())
                    <input type="hidden" name="status" value="{{ $usuario->status }}">
                    <div class="form-text text-warning">
                        <i class="fas fa-triangle-exclamation me-1"></i>No puedes cambiar tu propio estado.
                    </div>
                @endif
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Guardar Cambios
            </button>
        </div>

        </form>
    </div>
</div>
</div></div>
@endsection