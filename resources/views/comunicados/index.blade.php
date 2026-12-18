@extends('layouts.app')
@section('title','Comunicados')
@section('breadcrumb')
    <li class="breadcrumb-item active">Comunicados</li>
@endsection
@section('page_header') @endsection
@section('page_title','Comunicados')
@section('page_subtitle','Avisos y comunicaciones dirigidos a la comunidad escolar')
@section('page_actions')
    <a href="{{ route('comunicados.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Comunicado
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('comunicados.index') }}"
              class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Dirigido a</label>
                <select name="dirigido_a" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="todos"             {{ request('dirigido_a')==='todos'             ? 'selected':'' }}>📢 Todos</option>
                    <option value="seccion"           {{ request('dirigido_a')==='seccion'           ? 'selected':'' }}>🏫 Por Sección</option>
                    <option value="grado"             {{ request('dirigido_a')==='grado'             ? 'selected':'' }}>📚 Por Grado</option>
                    <option value="alumno_especifico" {{ request('dirigido_a')==='alumno_especifico' ? 'selected':'' }}>👤 Alumno específico</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Estado</label>
                <select name="activo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="1" {{ request('activo')==='1' ? 'selected':'' }}>✅ Activo</option>
                    <option value="0" {{ request('activo')==='0' ? 'selected':'' }}>❌ Inactivo</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Desde</label>
                <input type="text" name="fecha_desde" id="f_desde"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_desde') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Hasta</label>
                <input type="text" name="fecha_hasta" id="f_hasta"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_hasta') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filtrar
                </button>
                <a href="{{ route('comunicados.index') }}"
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
        <i class="fas fa-envelope text-azul"></i>
        <span>Listado de Comunicados</span>
        <span class="badge bg-secondary ms-auto">{{ $comunicados->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($comunicados->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-envelope-open fa-2x mb-3 opacity-25"></i>
                <p class="mb-1">No hay comunicados registrados.</p>
                <a href="{{ route('comunicados.create') }}" class="btn btn-azul btn-sm mt-2">
                    <i class="fas fa-plus me-1"></i> Crear el primero
                </a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaComunicados">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Dirigido a</th>
                        <th>F. Publicación</th>
                        <th>Autor</th>
                        <th class="text-center">Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comunicados as $com)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.85rem;">
                                {{ $com->titulo }}
                                @if($com->esNuevo())
                                    <span class="badge bg-danger ms-1" style="font-size:.62rem;">NUEVO</span>
                                @endif
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af;">
                                {{ Str::limit(strip_tags($com->contenido), 60) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-size:.72rem;">
                                {{ $com->destinatarioDescripcion() }}
                            </span>
                        </td>
                        <td style="font-size:.82rem;">
                            {{ $com->fecha_publicacion->format('d/m/Y') }}
                        </td>
                        <td style="font-size:.78rem;">
                            {{ $com->autor?->name ?? '—' }}
                        </td>
                        <td class="text-center">
                            <form method="POST"
                                  action="{{ route('comunicados.toggle.activo', $com) }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-xs border-0 bg-transparent"
                                        title="{{ $com->activo ? 'Activo — clic para desactivar' : 'Inactivo — clic para activar' }}">
                                    @if($com->activo)
                                        <span class="badge bg-success">✅ Activo</span>
                                    @else
                                        <span class="badge bg-secondary">❌ Inactivo</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('comunicados.show', $com) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('comunicados.edit', $com) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('comunicados.destroy', $com) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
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
    $('#tablaComunicados').DataTable({ order: [[2,'desc']] });
    flatpickr('#f_desde', { dateFormat:'Y-m-d', altInput:true, altFormat:'d/m/Y' });
    flatpickr('#f_hasta', { dateFormat:'Y-m-d', altInput:true, altFormat:'d/m/Y' });
</script>
@endpush