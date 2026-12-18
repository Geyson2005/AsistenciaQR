@extends('layouts.app')
@section('title', 'Secciones')
@section('breadcrumb')
    <li class="breadcrumb-item active">Secciones</li>
@endsection
@section('page_header') @endsection
@section('page_title', 'Secciones')
@section('page_subtitle', 'Gestión de secciones por grado y año lectivo')
@section('page_actions')
    <a href="{{ route('secciones.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nueva Sección
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('secciones.index') }}"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Año Lectivo</label>
                <select name="anio_id" class="form-select form-select-sm select2">
                    <option value="">Todos los años</option>
                    @foreach($anios as $a)
                        <option value="{{ $a->id }}" {{ $anioId == $a->id ? 'selected' : '' }}>
                            {{ $a->nombre }} {{ $a->estado === 'activo' ? '(Activo)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Grado</label>
                <select name="grado_id" class="form-select form-select-sm select2">
                    <option value="">Todos los grados</option>
                    @foreach($grados as $g)
                        <option value="{{ $g->id }}" {{ $gradoId == $g->id ? 'selected' : '' }}>
                            {{ $g->nombre }} {{ ucfirst($g->nivel) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Turno</label>
                <select name="turno" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="mañana"  {{ $turno === 'mañana'  ? 'selected' : '' }}>Mañana</option>
                    <option value="tarde"   {{ $turno === 'tarde'   ? 'selected' : '' }}>Tarde</option>
                    <option value="noche"   {{ $turno === 'noche'   ? 'selected' : '' }}>Noche</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filtrar
                </button>
                <a href="{{ route('secciones.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-layer-group text-azul"></i>
        <span>Listado de Secciones</span>
        <span class="badge bg-secondary ms-auto">{{ $secciones->count() }} secciones</span>
    </div>
    <div class="card-body p-0">
        @if($secciones->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron secciones con los filtros aplicados.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaSecciones">
                <thead>
                    <tr>
                        <th>Año Lectivo</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Turno</th>
                        <th>Docente Tutor</th>
                        <th class="text-center">Alumnos</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($secciones as $sec)
                    <tr>
                        <td>
                            <span class="badge {{ $sec->anioLectivo->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $sec->anioLectivo->nombre }}
                            </span>
                        </td>
                        <td>{{ $sec->grado->nombre }} {{ ucfirst($sec->grado->nivel) }}</td>
                        <td>
                            <span class="fw-bold" style="font-size:.95rem;">"{{ $sec->nombre }}"</span>
                        </td>
                        <td>
                            @php
                                $turnoBadge = ['mañana'=>'primary','tarde'=>'warning','noche'=>'dark'];
                                $turnoIcon  = ['mañana'=>'fa-sun','tarde'=>'fa-cloud-sun','noche'=>'fa-moon'];
                            @endphp
                            <span class="badge bg-{{ $turnoBadge[$sec->turno] ?? 'secondary' }}">
                                <i class="fas {{ $turnoIcon[$sec->turno] ?? '' }} me-1"></i>
                                {{ ucfirst($sec->turno) }}
                            </span>
                        </td>
                        <td>
                            @if($sec->docente)
                                <span style="font-size:.82rem;">
                                    {{ $sec->docente->apellidos }}, {{ $sec->docente->nombres }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">Sin asignar</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('secciones.alumnos', $sec) }}"
                               class="badge bg-azul text-decoration-none"
                               style="background:var(--azul)!important;">
                                {{ $sec->matriculas_count }} alumnos
                            </a>
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('secciones.alumnos', $sec) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver alumnos">
                                    <i class="fas fa-users"></i>
                                </a>
                                <a href="{{ route('horarios.index', ['seccion_id' => $sec->id]) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Ver horario">
                                    <i class="fas fa-calendar-days"></i>
                                </a>
                                <a href="{{ route('secciones.edit', $sec) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('secciones.destroy', $sec) }}">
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
    $('#tablaSecciones').DataTable({ order: [[0,'desc'],[1,'asc']] });
</script>
@endpush