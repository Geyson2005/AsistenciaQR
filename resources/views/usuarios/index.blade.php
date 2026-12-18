@extends('layouts.app')
@section('title','Usuarios')
@section('breadcrumb')
    <li class="breadcrumb-item active">Usuarios</li>
@endsection
@section('page_header') @endsection
@section('page_title','Usuarios del Sistema')
@section('page_subtitle','Gestión de cuentas de acceso al sistema')
@section('page_actions')
    <a href="{{ route('usuarios.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Usuario
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('usuarios.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       value="{{ request('buscar') }}" placeholder="Nombre o correo...">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Rol</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="admin"   {{ request('role')==='admin'   ? 'selected':'' }}>Admin</option>
                    <option value="docente" {{ request('role')==='docente' ? 'selected':'' }}>Docente</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Estado</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="active"   {{ request('status')==='active'   ? 'selected':'' }}>Activo</option>
                    <option value="inactive" {{ request('status')==='inactive' ? 'selected':'' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-search me-1"></i> Buscar
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-users text-azul"></i>
        <span>Listado de Usuarios</span>
        <span class="badge bg-secondary ms-auto">{{ $usuarios->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th class="text-center">Rol</th>
                        <th>Docente vinculado</th>
                        <th class="text-center">Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $u)
                    <tr class="{{ $u->status === 'inactive' ? 'opacity-75':'' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.7rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($u->name,0,2)) }}
                                </div>
                                <span class="fw-semibold" style="font-size:.85rem;">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:.82rem;">{{ $u->email }}</td>
                        <td class="text-center">
                            @if($u->role === 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-primary">Docente</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;">
                            @if($u->docente)
                                <a href="{{ route('docentes.show', $u->docente) }}"
                                   class="text-decoration-none text-azul">
                                    <i class="fas fa-chalkboard-user me-1" style="font-size:.72rem;"></i>
                                    {{ $u->docente->apellidos }}, {{ $u->docente->nombres }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('usuarios.toggle.estado', $u) }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-xs border-0 bg-transparent"
                                        {{ $u->id === auth()->id() ? 'disabled title=No puedes cambiar tu propio estado' : '' }}>
                                    @if($u->status === 'active')
                                        <span class="badge bg-success">✅ Activo</span>
                                    @else
                                        <span class="badge bg-secondary">❌ Inactivo</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('usuarios.edit', $u) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                {{-- Reset contraseña --}}
                                <button class="btn btn-sm btn-outline-warning"
                                        title="Restablecer contraseña"
                                        onclick="abrirReset({{ $u->id }}, '{{ addslashes($u->name) }}')">
                                    <i class="fas fa-key"></i>
                                </button>
                                {{-- Eliminar --}}
                                @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('usuarios.destroy', $u) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete(this.closest('form'))"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No se encontraron usuarios.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Reset Contraseña --}}
<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Restablecer Contraseña</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formReset" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted mb-3" id="reset-nombre" style="font-size:.82rem;"></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nueva contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="nueva_password"
                               class="form-control" placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Confirmar contraseña <span class="text-danger">*</span></label>
                        <input type="password" name="nueva_password_confirmation"
                               class="form-control" placeholder="Repetir contraseña" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning btn-sm">
                        <i class="fas fa-key me-1"></i> Restablecer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('#tablaUsuarios').DataTable({ order: [[0,'asc']] });

    function abrirReset(userId, nombre) {
        document.getElementById('formReset').action = `/usuarios/${userId}/reset-password`;
        document.getElementById('reset-nombre').textContent = `Usuario: ${nombre}`;
        new bootstrap.Modal(document.getElementById('modalReset')).show();
    }
</script>
@endpush