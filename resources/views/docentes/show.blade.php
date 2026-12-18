@extends('layouts.app')
@section('title', $docente->apellidos . ', ' . $docente->nombres)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('docentes.index') }}">Docentes</a></li>
    <li class="breadcrumb-item active">{{ $docente->apellidos }}</li>
@endsection
@section('page_header') @endsection
@section('page_title', $docente->apellidos . ', ' . $docente->nombres)
@section('page_subtitle', $docente->especialidad ?? 'Docente')
@section('page_actions')
    <a href="{{ route('docentes.edit', $docente) }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-pencil me-1"></i> Editar
    </a>
    <a href="{{ route('docentes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
@endsection

@section('content')
<div class="row g-4">

    {{-- Columna izquierda --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                @if($docente->foto)
                    <img src="{{ asset('storage/'.$docente->foto) }}"
                         style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--azul);margin-bottom:12px;">
                @else
                    <div style="width:110px;height:110px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;font-weight:700;margin:0 auto 12px;">
                        {{ strtoupper(substr($docente->nombres,0,1).substr($docente->apellidos,0,1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-0" style="font-size:1rem;">
                    {{ $docente->apellidos }},<br>{{ $docente->nombres }}
                </h5>
                @if($docente->especialidad)
                    <div class="text-muted mt-1" style="font-size:.8rem;">{{ $docente->especialidad }}</div>
                @endif
                <div class="mt-2">
                    @if($docente->status === 'active')
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </div>
            </div>
            <div class="card-body pt-0 px-4 pb-4" style="border-top:1px solid #f0f2f5;">
                <ul class="list-unstyled mb-0" style="font-size:.82rem;">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">DNI</span>
                        <span class="fw-semibold">{{ $docente->dni }}</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Teléfono</span>
                        <span class="fw-semibold">{{ $docente->telefono ?? '—' }}</span>
                    </li>
                    @if($docente->email_personal)
                    <li class="mb-2">
                        <span class="text-muted d-block">Email personal</span>
                        <span class="fw-semibold" style="font-size:.78rem;">{{ $docente->email_personal }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Usuario del sistema --}}
        @if($docente->user)
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-cog me-2 text-azul"></i>Usuario del Sistema
            </div>
            <div class="card-body p-3" style="font-size:.82rem;">
                <div class="fw-semibold">{{ $docente->user->name }}</div>
                <div class="text-muted" style="font-size:.78rem;">{{ $docente->user->email }}</div>
                <div class="mt-2 d-flex gap-1">
                    <span class="badge {{ $docente->user->status === 'active' ? 'bg-success':'bg-secondary' }}">
                        {{ $docente->user->status === 'active' ? 'Activo':'Inactivo' }}
                    </span>
                    <span class="badge bg-light text-dark border">{{ ucfirst($docente->user->role) }}</span>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Columna derecha --}}
    <div class="col-lg-8">

        {{-- Secciones como tutor --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-school me-2 text-azul"></i>
                Secciones como Tutor
            </div>
            <div class="card-body p-0">
                @if($seccionesComoTutor->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-school opacity-25 mb-2"></i>
                        <p class="mb-0" style="font-size:.82rem;">Sin secciones asignadas como tutor.</p>
                    </div>
                @else
                    <table class="table table-hover mb-0" style="font-size:.82rem;">
                        <thead>
                            <tr>
                                <th>Año</th>
                                <th>Grado</th>
                                <th>Sección</th>
                                <th>Turno</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($seccionesComoTutor as $sec)
                            <tr>
                                <td>
                                    <span class="badge {{ $sec->anioLectivo->estado === 'activo' ? 'bg-success':'bg-secondary' }}">
                                        {{ $sec->anioLectivo->nombre }}
                                    </span>
                                </td>
                                <td>{{ $sec->grado->nombre }} {{ ucfirst($sec->grado->nivel) }}</td>
                                <td class="fw-semibold">"{{ $sec->nombre }}"</td>
                                <td>{{ ucfirst($sec->turno) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection