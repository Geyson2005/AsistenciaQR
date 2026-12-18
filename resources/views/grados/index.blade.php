@extends('layouts.app')
@section('title', 'Grados')

@section('breadcrumb')
    <li class="breadcrumb-item active">Grados</li>
@endsection
@section('page_header') @endsection
@section('page_title', 'Grados Académicos')
@section('page_subtitle', 'Gestión de grados de primaria y secundaria')
@section('page_actions')
    <a href="{{ route('secciones.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-layer-group me-1"></i> Ver Secciones
    </a>

@endsection

@section('content')
<div class="row g-4">

    {{-- Primaria --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="badge bg-primary">Primaria</span>
                <span class="fw-semibold">Educación Primaria</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Grado</th>
                            <th class="text-center">Secciones</th>
                            <th class="text-center no-export">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grados->where('nivel','primaria') as $grado)
                        <tr>
                            <td class="fw-semibold">{{ $grado->nombre }} Primaria</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $grado->secciones_count }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('grados.edit', $grado) }}"
                                       class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="fas fa-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('grados.destroy', $grado) }}">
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
                            <td colspan="3" class="text-center text-muted py-3">
                                Sin grados de primaria registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Secundaria --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="badge bg-success">Secundaria</span>
                <span class="fw-semibold">Educación Secundaria</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Grado</th>
                            <th class="text-center">Secciones</th>
                            <th class="text-center no-export">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grados->where('nivel','secundaria') as $grado)
                        <tr>
                            <td class="fw-semibold">{{ $grado->nombre }} Secundaria</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $grado->secciones_count }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('grados.edit', $grado) }}"
                                       class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="fas fa-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('grados.destroy', $grado) }}">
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
                            <td colspan="3" class="text-center text-muted py-3">
                                Sin grados de secundaria registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection