@extends('layouts.app')
@section('title','Alumnos')
@section('breadcrumb')
    <li class="breadcrumb-item active">Alumnos</li>
@endsection
@section('page_header') @endsection
@section('page_title','Alumnos')
@section('page_subtitle','Gestión de alumnos matriculados')
@section('page_actions')
    <a href="{{ route('alumnos.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Alumno
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('alumnos.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       value="{{ request('buscar') }}"
                       placeholder="Nombre, código, DNI...">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Sección (año activo)</label>
                <select name="seccion_id" class="form-select form-select-sm select2">
                    <option value="">Todas las secciones</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}" {{ request('seccion_id') == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Estado</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected':'' }}>Activo</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected':'' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Filtrar
                </button>
                <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}


<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-user-graduate text-azul"></i>
        <span>Listado de Alumnos</span>
        <span class="badge bg-secondary ms-auto">{{ $alumnos->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaAlumnos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>DNI</th>
                        <th>Sección Actual</th>
                        <th class="text-center">Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumnos as $alumno)
                    @php
                        $mat = $alumno->matriculas->first();
                    @endphp
                    <tr class="{{ $alumno->status === 'inactive' ? 'table-secondary opacity-75' : '' }}">
                        <td>
                            <span class="badge bg-secondary" style="font-size:.7rem;">
                                {{ $alumno->codigo_alumno }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($alumno->foto)
                                    <img src="{{ asset('storage/'.$alumno->foto) }}"
                                         style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                @else
                                    <div style="width:32px;height:32px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.65rem;font-weight:700;flex-shrink:0;">
                                        {{ strtoupper(substr($alumno->nombres,0,1).substr($alumno->apellidos,0,1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold" style="font-size:.83rem;">
                                        {{ $alumno->apellidos }}, {{ $alumno->nombres }}
                                    </div>
                                    <div style="font-size:.7rem;color:#9ca3af;">
                                        {{ $alumno->genero === 'M' ? '♂ Masculino' : '♀ Femenino' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $alumno->dni ?? '—' }}</td>
                        <td>
                            @if($mat)
                                <span class="badge" style="background:#e0e7ff;color:#1a3a6b;font-size:.72rem;">
                                    {{ $mat->seccion->grado->nombre }} "{{ $mat->seccion->nombre }}"
                                </span>
                                <div style="font-size:.7rem;color:#9ca3af;">
                                    {{ ucfirst($mat->seccion->turno) }}
                                </div>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">Sin matrícula</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($alumno->status === 'active')
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('alumnos.show', $alumno) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver perfil">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('alumnos.edit', $alumno) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <a href="{{ route('alumnos.qr', $alumno) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Ver QR">
                                    <i class="fas fa-qrcode"></i>
                                </a>
                                {{-- Toggle estado --}}
                                <form method="POST" action="{{ route('alumnos.destroy', $alumno) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-sm {{ $alumno->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $alumno->status === 'active' ? 'Desactivar' : 'Activar' }}"
                                            onclick="confirmToggle(this.closest('form'), '{{ $alumno->status }}')">
                                        <i class="fas {{ $alumno->status === 'active' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center py-4 text-muted" style="text-center">No se encontraron alumnos</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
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
    $('#tablaAlumnos').DataTable({
        order: [[1,'asc']],
        columnDefs: [
            { targets: '_all', defaultContent: '' }
        ]
    });

    function confirmToggle(form, estado) {
        const accion = estado === 'active' ? 'desactivar' : 'activar';
        Swal.fire({
            title: `¿${accion.charAt(0).toUpperCase() + accion.slice(1)} este alumno?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: estado === 'active' ? '#f59e0b' : '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Sí, ${accion}`,
            cancelButtonText: 'Cancelar',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }
</script>
@endpush