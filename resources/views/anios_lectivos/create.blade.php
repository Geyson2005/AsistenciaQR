@extends('layouts.app')

@section('title', 'Años Lectivos')

@section('breadcrumb')
    <li class="breadcrumb-item active">Años Lectivos</li>
@endsection

@section('page_header') @endsection
@section('page_title', 'Años Lectivos')
@section('page_subtitle', 'Gestión de períodos académicos del colegio')

@section('page_actions')
    <a href="{{ route('anios-lectivos.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nuevo Año Lectivo
    </a>
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-calendar-check text-azul"></i>
        <span>Listado de Años Lectivos</span>
        <span class="badge bg-secondary ms-auto">{{ $anios->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($anios->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-calendar-xmark fa-2x mb-3 opacity-25"></i>
                <p class="mb-0">No hay años lectivos registrados.</p>
                <a href="{{ route('anios-lectivos.create') }}" class="btn btn-azul btn-sm mt-3">
                    <i class="fas fa-plus me-1"></i> Crear el primero
                </a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaAnios">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Secciones</th>
                        <th>Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anios as $anio)
                    <tr>
                        <td class="text-muted">{{ $anio->id }}</td>
                        <td>
                            <span class="fw-semibold">{{ $anio->nombre }}</span>
                        </td>
                        <td>{{ $anio->fecha_inicio->format('d/m/Y') }}</td>
                        <td>{{ $anio->fecha_fin->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $anio->secciones()->count() }} secciones
                            </span>
                        </td>
                        <td>
                            @if($anio->estado === 'activo')
                                <span class="badge bg-success">
                                    <i class="fas fa-circle-check me-1"></i> Activo
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-lock me-1"></i> Cerrado
                                </span>
                            @endif
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">

                                <a href="{{ route('anios-lectivos.edit', $anio) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>

                                {{-- Activar (solo si está cerrado) --}}
                                @if($anio->estado === 'cerrado')
                                <form method="POST" action="{{ route('anios-lectivos.activar', $anio) }}">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-success"
                                            title="Activar año lectivo"
                                            onclick="confirmarActivar(this.closest('form'))">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                                @endif

                                {{-- Cerrar (solo si está activo) --}}
                                @if($anio->estado === 'activo')
                                <form method="POST" action="{{ route('anios-lectivos.cerrar', $anio) }}">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                            title="Cerrar año lectivo"
                                            onclick="confirmarCerrar(this.closest('form'))">
                                        <i class="fas fa-lock"></i>
                                    </button>
                                </form>
                                @endif

                                {{-- Eliminar (solo si no tiene datos) --}}
                                <form method="POST" action="{{ route('anios-lectivos.destroy', $anio) }}">
                                    @csrf
                                    @method('DELETE')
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
    // DataTable
    $('#tablaAnios').DataTable({
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: [6] }],
    });

    // Confirmación activar
    function confirmarActivar(form) {
        Swal.fire({
            title: '¿Activar este año lectivo?',
            html: 'El año lectivo actualmente activo será <strong>cerrado automáticamente</strong>.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, activar',
            cancelButtonText: 'Cancelar',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }

    // Confirmación cerrar
    function confirmarCerrar(form) {
        Swal.fire({
            title: '¿Cerrar el año lectivo activo?',
            html: 'El sistema quedará <strong>sin año lectivo activo</strong> hasta que actives otro.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cerrar',
            cancelButtonText: 'Cancelar',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    }
</script>
@endpush