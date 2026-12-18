@extends('layouts.app')
@section('title', 'Incidencia — ' . $incidencia->titulo)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('incidencias.index') }}">Incidencias</a></li>
    <li class="breadcrumb-item active">Detalle</li>
@endsection
@section('page_header') @endsection
@section('page_title', 'Detalle de Incidencia')
@section('page_actions')
    <a href="{{ route('incidencias.edit', $incidencia) }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-pencil me-1"></i> Editar
    </a>
    <a href="{{ route('incidencias.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
@endsection

@section('content')
@php
    $gravBorder = ['leve'=>'#198754','moderado'=>'#f59e0b','grave'=>'#dc3545','logro'=>'#2b5fad'];
    $gravColor  = ['leve'=>'success','moderado'=>'warning','grave'=>'danger','logro'=>'primary'];
    $tipoIconos = ['comportamiento'=>'😠','academico'=>'📚','disciplina'=>'🚫','logro'=>'🌟','otro'=>'📌'];
    $border = $gravBorder[$incidencia->nivel_gravedad] ?? '#6c757d';
@endphp

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card" style="border-left: 5px solid {{ $border }};">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span style="font-size:1.3rem;">
            {{ $tipoIconos[$incidencia->tipo] ?? '📌' }}
        </span>
        <span class="badge bg-{{ $gravColor[$incidencia->nivel_gravedad] ?? 'secondary' }} ms-2">
            {{ ucfirst($incidencia->nivel_gravedad) }}
        </span>
        <span class="ms-auto">
            @if($incidencia->es_visible_padre)
                <span class="badge bg-success" style="font-size:.7rem;">
                    <i class="fas fa-eye me-1"></i>Visible al padre
                </span>
            @else
                <span class="badge bg-secondary" style="font-size:.7rem;">
                    <i class="fas fa-eye-slash me-1"></i>Oculto al padre
                </span>
            @endif
        </span>
    </div>
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1" style="color:var(--azul);">{{ $incidencia->titulo }}</h5>
        <div class="mb-4" style="font-size:.8rem;color:#6b7280;">
            <span class="badge bg-light text-dark border me-1">
                {{ ucfirst($incidencia->tipo) }}
            </span>
            {{ $incidencia->fecha_incidencia->format('d/m/Y') }}
            @if($incidencia->hora_incidencia)
                · {{ \Carbon\Carbon::parse($incidencia->hora_incidencia)->format('h:i A') }}
            @endif
        </div>

        {{-- Descripción --}}
        <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e5e7eb;">
            <div class="fw-semibold text-muted mb-2" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">
                Descripción
            </div>
            <p class="mb-0" style="font-size:.88rem;line-height:1.7;">
                {{ $incidencia->descripcion }}
            </p>
        </div>

        {{-- Datos de referencia --}}
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#f0f4ff;">
                    <div class="fw-semibold text-azul mb-2" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">
                        Alumno
                    </div>
                    <a href="{{ route('alumnos.show', $incidencia->alumno) }}"
                       class="text-decoration-none">
                        <div class="d-flex align-items-center gap-2">
                            @if($incidencia->alumno->foto)
                                <img src="{{ asset('storage/'.$incidencia->alumno->foto) }}"
                                     style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #1a3a6b;">
                            @else
                                <div style="width:36px;height:36px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem;font-weight:700;">
                                    {{ strtoupper(substr($incidencia->alumno->nombres,0,1).substr($incidencia->alumno->apellidos,0,1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold" style="font-size:.85rem;color:var(--azul);">
                                    {{ $incidencia->alumno->apellidos }}, {{ $incidencia->alumno->nombres }}
                                </div>
                                <div style="font-size:.72rem;color:#6b7280;">
                                    {{ $incidencia->alumno->codigo_alumno }}
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3" style="background:#f0fdf4;">
                    <div class="fw-semibold text-success mb-2" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">
                        Registrado por
                    </div>
                    <div style="font-size:.85rem;font-weight:600;">
                        {{ $incidencia->docente?->apellidos }}, {{ $incidencia->docente?->nombres }}
                    </div>
                    @if($incidencia->seccion)
                        <div style="font-size:.75rem;color:#6b7280;" class="mt-1">
                            Sección: {{ $incidencia->seccion->grado->nombre }} "{{ $incidencia->seccion->nombre }}"
                        </div>
                    @endif
                    <div style="font-size:.72rem;color:#9ca3af;" class="mt-1">
                        {{ $incidencia->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="card-footer d-flex gap-2 justify-content-end">
        <form method="POST"
              action="{{ route('incidencias.toggle.visibilidad', $incidencia) }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="fas {{ $incidencia->es_visible_padre ? 'fa-eye-slash' : 'fa-eye' }} me-1"></i>
                {{ $incidencia->es_visible_padre ? 'Ocultar al padre' : 'Mostrar al padre' }}
            </button>
        </form>
        <form method="POST" action="{{ route('incidencias.destroy', $incidencia) }}">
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