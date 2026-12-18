@extends('layouts.app')
@section('title', 'Comunicado — ' . $comunicado->titulo)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('comunicados.index') }}">Comunicados</a></li>
    <li class="breadcrumb-item active">Detalle</li>
@endsection
@section('page_header') @endsection
@section('page_title','Detalle del Comunicado')
@section('page_actions')
    <a href="{{ route('comunicados.edit', $comunicado) }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-pencil me-1"></i> Editar
    </a>
    <a href="{{ route('comunicados.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span>
            <i class="fas fa-envelope me-2 text-azul"></i>
            {{ $comunicado->titulo }}
            @if($comunicado->esNuevo())
                <span class="badge bg-danger ms-1" style="font-size:.62rem;">NUEVO</span>
            @endif
        </span>
        @if($comunicado->activo)
            <span class="badge bg-success" style="font-size:.72rem;">✅ Activo</span>
        @else
            <span class="badge bg-secondary" style="font-size:.72rem;">❌ Inactivo</span>
        @endif
    </div>
    <div class="card-body p-4">

        {{-- Meta información --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#f0f4ff;">
                    <div class="fw-semibold text-azul mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">
                        Dirigido a
                    </div>
                    <div style="font-size:.85rem;font-weight:600;">
                        {{ $comunicado->destinatarioDescripcion() }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#f0fdf4;">
                    <div class="fw-semibold text-success mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">
                        Fecha de Publicación
                    </div>
                    <div style="font-size:.85rem;font-weight:600;">
                        {{ $comunicado->fecha_publicacion->isoFormat('D [de] MMMM [de] YYYY') }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3" style="background:#f8fafc;">
                    <div class="fw-semibold text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">
                        Autor
                    </div>
                    <div style="font-size:.85rem;font-weight:600;">
                        {{ $comunicado->autor?->name ?? '—' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenido --}}
        <div class="p-4 rounded-3" style="background:#f8fafc;border:1px solid #e5e7eb;">
            <div class="fw-semibold text-muted mb-3"
                 style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">
                Contenido del Comunicado
            </div>
            <div style="font-size:.88rem;line-height:1.8;white-space:pre-line;color:#374151;">
                {{ $comunicado->contenido }}
            </div>
        </div>

    </div>
    <div class="card-footer d-flex gap-2 justify-content-end">
        {{-- Toggle activo --}}
        <form method="POST"
              action="{{ route('comunicados.toggle.activo', $comunicado) }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="fas {{ $comunicado->activo ? 'fa-eye-slash' : 'fa-eye' }} me-1"></i>
                {{ $comunicado->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>

        {{-- Eliminar --}}
        <form method="POST" action="{{ route('comunicados.destroy', $comunicado) }}">
            @csrf @method('DELETE')
            <button type="button" class="btn btn-sm btn-outline-danger"
                    onclick="confirmDelete(this.closest('form'))">
                <i class="fas fa-trash me-1"></i> Eliminar
            </button>
        </form>
    </div>
</div>

</div>
</div>
@endsection