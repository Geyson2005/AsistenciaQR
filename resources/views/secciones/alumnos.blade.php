@extends('layouts.app')

@section('title', 'Alumnos de la Sección')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('secciones.index') }}">Secciones</a></li>
    <li class="breadcrumb-item active">Alumnos</li>
@endsection
@section('page_header') @endsection
@section('page_title', 'Alumnos de la Sección')
@section('page_subtitle', 'Listado de alumnos matriculados en la sección')
@section('page_actions')
    <a href="{{ route('secciones.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Volver a Secciones
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-users text-azul"></i>
        <span>Listado de Alumnos</span>
        <span class="badge bg-secondary ms-auto">{{ $matriculas->count() }} alumnos</span>
    </div>
    <div class="card-body p-0">
        @if($matriculas->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-3 opacity-25"></i>
                <p class="mb-0">No hay alumnos matriculados en esta sección.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaAlumnos">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Apellidos</th>
                        <th>Nombres</th>
                        <th>Género</th>
                        <th>Fecha Nacimiento</th>
                        <th>Estado</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matriculas as $matricula)
                        <tr>
                            <td>{{ $matricula->alumno->dni }}</td>
                            <td>{{ $matricula->alumno->apellidos }}</td>
                            <td>{{ $matricula->alumno->nombres }}</td>
                            <td>{{ $matricula->alumno->genero === 'M' ? 'Masculino' : 'Femenino' }}</td>
                            <td>{{ $matricula->alumno->fecha_nacimiento?->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $matricula->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($matricula->estado) }}
                                </span>
                            </td>
                            <td class="no-export text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('alumnos.show', $matricula->alumno) }}"
                                       class="btn btn-sm btn-outline-info" title="Ver perfil">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    <a href="{{ route('alumnos.edit', $matricula->alumno) }}"
                                       class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="fas fa-pencil"></i>
                                    </a>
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
    $('#tablaAlumnos').DataTable({ order: [[1,'asc']] });
</script>
@endpush