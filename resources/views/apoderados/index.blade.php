{{-- ════════════════════════════════════════
     resources/views/apoderados/index.blade.php
════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','Apoderados')
@section('breadcrumb')
    <li class="breadcrumb-item active">Apoderados</li>
@endsection
@section('page_header') @endsection
@section('page_title','Listado de Apoderados')
@section('page_subtitle','Gestión de apoderados vinculados a alumnos')
@section('page_actions')
    <a href="{{ route('apoderados.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Apoderado
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('apoderados.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       value="{{ request('buscar') }}"
                       placeholder="Nombre, apellidos, DNI, teléfono...">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filtrar
                </button>
                <a href="{{ route('apoderados.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-user-tie text-azul"></i>
        <span>Listado de Apoderados</span>
        <span class="badge bg-secondary ms-auto">{{ $apoderados->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaApoderados">
                <thead>
                    <tr>
                        <th>Apoderado</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Alumno Asociado</th>
                        <th>Parentesco</th>
                        <th class="text-center">Principal</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($apoderados as $a)
                    <tr>
                        <td>{{ $a->apellidos }}, {{ $a->nombres }}</td>
                        <td>{{ $a->dni ?? '—' }}</td>
                        <td>{{ $a->telefono }}</td>
                        <td>{{ $a->email ?? '—' }}</td>
                        <td>
                            @if($a->alumno)
                                {{ $a->alumno->apellidos }}, {{ $a->alumno->nombres }}
                                <div style="font-size:.7rem;color:#9ca3af;">
                                    Código: {{ $a->alumno->codigo_alumno }}
                                </div>
                            @else
                                <span class="text-muted">Sin alumno</span>
                            @endif
                        </td>
                        <td>{{ ucfirst($a->parentesco) }}</td>
                        <td class="text-center">
                            @if($a->es_principal)
                                <span class="badge bg-success">Sí</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('apoderados.edit', $a) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('apoderados.destroy', $a) }}">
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
                    @empty
                    <tr>
                        <td class="text-center py-4 text-muted">No se encontraron apoderados</td>
                        <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#tablaApoderados').DataTable({ order: [[0,'asc']] });

    function confirmDelete(form) {
        Swal.fire({
            title: '¿Eliminar este apoderado?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }
</script>
@endpush