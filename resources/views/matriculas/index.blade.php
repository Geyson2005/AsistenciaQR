@extends('layouts.app')
@section('title','Matrículas')
@section('breadcrumb')
    <li class="breadcrumb-item active">Matrículas</li>
@endsection
@section('page_header') @endsection
@section('page_title','Matrículas')
@section('page_subtitle','Control de matrículas por año lectivo')
@section('page_actions')
    <a href="{{ route('matriculas.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nueva Matrícula
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('matriculas.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Año Lectivo</label>
                <select name="anio_id" class="form-select form-select-sm select2">
                    <option value="">Todos</option>
                    @foreach($anios as $a)
                        <option value="{{ $a->id }}" {{ request('anio_id') == $a->id ? 'selected':'' }}>
                            {{ $a->nombre }} {{ $a->estado === 'activo' ? '(Activo)':'' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Sección</label>
                <select name="seccion_id" class="form-select form-select-sm select2">
                    <option value="">Todas</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}" {{ request('seccion_id') == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}"
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Estado</label>
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="activo"     {{ request('estado') === 'activo'     ? 'selected':'' }}>Activo</option>
                    <option value="retirado"   {{ request('estado') === 'retirado'   ? 'selected':'' }}>Retirado</option>
                    <option value="trasladado" {{ request('estado') === 'trasladado' ? 'selected':'' }}>Trasladado</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filtrar
                </button>
                <a href="{{ route('matriculas.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-file-signature text-azul"></i>
        <span>Listado de Matrículas</span>
        <span class="badge bg-secondary ms-auto">{{ $matriculas->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($matriculas->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron matrículas con los filtros aplicados.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaMatriculas">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Código</th>
                        <th>Año Lectivo</th>
                        <th>Sección</th>
                        <th>Turno</th>
                        <th>F. Matrícula</th>
                        <th class="text-center">Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matriculas as $mat)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.83rem;">
                                {{ $mat->alumno->apellidos }}, {{ $mat->alumno->nombres }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary" style="font-size:.7rem;">
                                {{ $mat->alumno->codigo_alumno }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $mat->anioLectivo->estado === 'activo' ? 'bg-success':'bg-secondary' }}">
                                {{ $mat->anioLectivo->nombre }}
                            </span>
                        </td>
                        <td>
                            {{ $mat->seccion->grado->nombre }}
                            "{{ $mat->seccion->nombre }}"
                        </td>
                        <td>
                            {{ ucfirst($mat->seccion->turno) }}
                        </td>
                        <td>{{ $mat->fecha_matricula->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @php
                                $estadoColor = [
                                    'activo'     => 'success',
                                    'retirado'   => 'danger',
                                    'trasladado' => 'warning',
                                ];
                                $estadoIcon = [
                                    'activo'     => 'fa-circle-check',
                                    'retirado'   => 'fa-circle-xmark',
                                    'trasladado' => 'fa-right-left',
                                ];
                            @endphp
                            <span class="badge bg-{{ $estadoColor[$mat->estado] ?? 'secondary' }}">
                                <i class="fas {{ $estadoIcon[$mat->estado] ?? '' }} me-1"></i>
                                {{ ucfirst($mat->estado) }}
                            </span>
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('alumnos.show', $mat->alumno) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver alumno">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('matriculas.edit', $mat) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('matriculas.destroy', $mat) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            title="Eliminar"
                                            onclick="confirmDelete(this.closest('form'))">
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
    $('#tablaMatriculas').DataTable({ order: [[2,'desc'],[0,'asc']] });
</script>
@endpush