@extends('layouts.app')
@section('title','Docentes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Docentes</li>
@endsection
@section('page_header') @endsection
@section('page_title','Docentes')
@section('page_subtitle','Gestión del personal docente')
@section('page_actions')
    <a href="{{ route('docentes.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Docente
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('docentes.index') }}"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       value="{{ request('buscar') }}"
                       placeholder="Nombre, apellido o DNI...">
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
                <a href="{{ route('docentes.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-chalkboard-user text-azul"></i>
        <span>Listado de Docentes</span>
        <span class="badge bg-secondary ms-auto">{{ $docentes->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($docentes->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-chalkboard-user fa-2x mb-3 opacity-25"></i>
                <p class="mb-1">No se encontraron docentes.</p>
                <a href="{{ route('docentes.create') }}" class="btn btn-azul btn-sm mt-2">
                    <i class="fas fa-plus me-1"></i> Agregar el primero
                </a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaDocentes">
                <thead>
                    <tr>
                        <th>Docente</th>
                        <th>DNI</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Usuario del sistema</th>
                        <th class="text-center">Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($docentes as $doc)
                    <tr class="{{ $doc->status === 'inactive' ? 'opacity-75' : '' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($doc->foto)
                                    <img src="{{ asset('storage/'.$doc->foto) }}"
                                         style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e5e7eb;">
                                @else
                                    <div style="width:36px;height:36px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.7rem;font-weight:700;flex-shrink:0;">
                                        {{ strtoupper(substr($doc->nombres,0,1).substr($doc->apellidos,0,1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold" style="font-size:.85rem;">
                                        {{ $doc->apellidos }}, {{ $doc->nombres }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $doc->dni }}</td>
                        <td>{{ $doc->especialidad ?? '—' }}</td>
                        <td>{{ $doc->telefono ?? '—' }}</td>
                        <td>
                            @if($doc->user)
                                <div style="font-size:.8rem;">
                                    <i class="fas fa-user me-1 text-muted" style="font-size:.7rem;"></i>
                                    {{ $doc->user->email }}
                                </div>
                                <span class="badge {{ $doc->user->status === 'active' ? 'bg-success' : 'bg-secondary' }}"
                                      style="font-size:.62rem;">
                                    {{ $doc->user->status === 'active' ? 'Activo' : 'Inactivo' }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">Sin usuario</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($doc->status === 'active')
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('docentes.show', $doc) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver perfil">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('docentes.edit', $doc) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('docentes.destroy', $doc) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete(this.closest('form'))"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('#tablaDocentes').DataTable({ order: [[0,'asc']] });
</script>
@endpush