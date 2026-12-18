@extends('layouts.app')
@section('title', $alumno->apellidos . ', ' . $alumno->nombres)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
    <li class="breadcrumb-item active">{{ $alumno->apellidos }}, {{ $alumno->nombres }}</li>
@endsection
@section('page_header') @endsection
@section('page_title', $alumno->apellidos . ', ' . $alumno->nombres)
@section('page_subtitle', 'Código: ' . $alumno->codigo_alumno . ' · ' . ($alumno->status === 'active' ? 'Activo' : 'Inactivo'))
@section('page_actions')
    <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-pencil me-1"></i> Editar
    </a>
    {{--}
    <a href="{{ route('alumnos.carnet.pdf', $alumno) }}" target="_blank" class="btn btn-azul btn-sm">
        <i class="fas fa-id-card me-1"></i> Imprimir Carnet
    </a>
    --}}
@endsection

@section('content')
<div class="row g-4">

    {{-- ── Columna izquierda: Datos personales ── --}}
    <div class="col-lg-4">

        {{-- Card: Datos personales --}}
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                {{-- Foto --}}
                @if($alumno->foto)
                    <img src="{{ asset('storage/'.$alumno->foto) }}"
                         style="width:110px;height:110px;border-radius:16px;object-fit:cover;border:3px solid #e5e7eb;margin-bottom:12px;">
                @else
                    <div style="width:110px;height:110px;border-radius:16px;background:var(--azul);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:2.2rem;color:#fff;font-weight:700;">
                        {{ strtoupper(substr($alumno->nombres,0,1).substr($alumno->apellidos,0,1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1" style="font-size:1rem;">
                    {{ $alumno->apellidos }},<br>{{ $alumno->nombres }}
                </h5>
                <span class="badge mb-2" style="background:var(--azul);font-size:.72rem;">
                    {{ $alumno->codigo_alumno }}
                </span>
                <br>
                @if($alumno->status === 'active')
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-secondary">Inactivo</span>
                @endif
            </div>

            <div class="card-body pt-0 px-4 pb-4" style="border-top:1px solid #f0f2f5;">
                <ul class="list-unstyled mb-0" style="font-size:.82rem;">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">DNI</span>
                        <span class="fw-semibold">{{ $alumno->dni ?? '—' }}</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Género</span>
                        <span class="fw-semibold">{{ $alumno->genero === 'M' ? '♂ Masculino' : '♀ Femenino' }}</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Fecha Nac.</span>
                        <span class="fw-semibold">
                            {{ $alumno->fecha_nacimiento ? $alumno->fecha_nacimiento->format('d/m/Y') : '—' }}
                        </span>
                    </li>
                    @if($alumno->fecha_nacimiento)
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Edad</span>
                        <span class="fw-semibold">{{ $alumno->fecha_nacimiento->age }} años</span>
                    </li>
                    @endif
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Teléfono</span>
                        <span class="fw-semibold">{{ $alumno->telefono_casa ?? '—' }}</span>
                    </li>
                    @if($alumno->direccion)
                    <li class="mb-2">
                        <span class="text-muted d-block">Dirección</span>
                        <span class="fw-semibold">{{ $alumno->direccion }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Card: Sección actual --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-school me-2 text-azul"></i>Sección Actual
            </div>
            <div class="card-body p-3">
                @if($matriculaActual)
                    <div class="text-center">
                        <div style="font-size:1.6rem;font-weight:700;color:var(--azul);">
                            {{ $matriculaActual->seccion->grado->nombre }}
                            "{{ $matriculaActual->seccion->nombre }}"
                        </div>
                        <div class="text-muted" style="font-size:.8rem;">
                            {{ ucfirst($matriculaActual->seccion->turno) }}
                            · {{ $matriculaActual->anioLectivo->nombre }}
                        </div>
                        @if($matriculaActual->seccion->docente)
                            <div class="mt-2" style="font-size:.78rem;">
                                <i class="fas fa-chalkboard-user me-1 text-azul"></i>
                                {{ $matriculaActual->seccion->docente->apellidos }},
                                {{ $matriculaActual->seccion->docente->nombres }}
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-muted text-center mb-2" style="font-size:.82rem;">
                        Sin matrícula en el año activo.
                    </p>
                    <a href="{{ route('matriculas.create', ['alumno_id' => $alumno->id]) }}"
                       class="btn btn-azul btn-sm w-100">
                        <i class="fas fa-plus me-1"></i> Matricular
                    </a>
                @endif
            </div>
        </div>

        {{-- Card: Estadística asistencia del mes --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2 text-azul"></i>
                Asistencia — {{ now()->isoFormat('MMMM YYYY') }}
            </div>
            <div class="card-body p-3">
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:#f0fdf4;">
                            <div class="fw-bold text-success">{{ $estadAsistencia['presente'] }}</div>
                            <div style="font-size:.7rem;color:#6b7280;">Presentes</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:#fffbeb;">
                            <div class="fw-bold text-warning">{{ $estadAsistencia['tardanza'] }}</div>
                            <div style="font-size:.7rem;color:#6b7280;">Tardanzas</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:#fef2f2;">
                            <div class="fw-bold text-danger">{{ $estadAsistencia['falta'] }}</div>
                            <div style="font-size:.7rem;color:#6b7280;">Faltas</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:#eff6ff;">
                            <div class="fw-bold text-primary">{{ $estadAsistencia['justificado'] }}</div>
                            <div style="font-size:.7rem;color:#6b7280;">Justificados</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <div class="fw-bold" style="font-size:1.4rem;color:var(--azul);">
                        {{ $estadAsistencia['pct'] }}%
                    </div>
                    <div style="font-size:.72rem;color:#6b7280;">Asistencia del mes</div>
                    <div class="progress mt-2" style="height:6px;">
                        <div class="progress-bar bg-success"
                             style="width:{{ $estadAsistencia['pct'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Columna derecha: Tabs con info completa ── --}}
    <div class="col-lg-8">

        <ul class="nav nav-tabs mb-3" id="alumnoTabs">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-qr">
                    <i class="fas fa-qrcode me-1"></i> QR Códigos
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-asistencias">
                    <i class="fas fa-clipboard-check me-1"></i> Asistencias
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-incidencias">
                    <i class="fas fa-triangle-exclamation me-1"></i> Incidencias
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-apoderados">
                    <i class="fas fa-users me-1"></i> Apoderados
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-matriculas">
                    <i class="fas fa-file-signature me-1"></i> Matrículas
                </button>
            </li>
        </ul>

        <div class="tab-content">

            {{-- TAB QR --}}
            <div class="tab-pane fade show active" id="tab-qr">
                <div class="card">
                    <div class="card-body p-4">
                        @if($qr)
                        <div class="row g-4">
                            {{-- QR Asistencia --}}
                            <div class="col-md-6 text-center">
                                <h6 class="fw-bold text-azul mb-3">
                                    <i class="fas fa-camera me-1"></i> QR de Asistencia
                                </h6>
                                @if($qr->qr_asistencia_path && Storage::disk('public')->exists($qr->qr_asistencia_path))
                                    <img src="{{ asset('storage/'.$qr->qr_asistencia_path) }}"
                                         style="width:180px;height:180px;border:2px solid #e5e7eb;border-radius:10px;padding:8px;">
                                @else
                                    <div style="width:180px;height:180px;background:#f0f2f5;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                        <i class="fas fa-qrcode fa-3x text-muted opacity-50"></i>
                                    </div>
                                @endif
                                
                                <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
                                    
                                    @if($qr->qr_asistencia_path)
                                    <a href="{{ route('alumnos.carnet.pdf', $alumno) }}" target="_blank"
                                       class="btn btn-sm btn-azul">
                                        <i class="fas fa-id-card me-1"></i> Imprimir Carnet
                                    </a>
                                    <a href="{{ asset('storage/'.$qr->qr_asistencia_path) }}" download
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-download me-1"></i> Descargar
                                    </a>
                                    
                                    @endif
                                </div>
                                <p class="text-muted mt-2 mb-0" style="font-size:.72rem;">
                                    Escaneado por el docente para registrar asistencia
                                </p>
                                
                            </div>

                            {{-- QR Incidencias --}}
                            <div class="col-md-6 text-center">
                                <h6 class="fw-bold text-success mb-3">
                                    <i class="fas fa-mobile-screen me-1"></i> QR para Padres
                                </h6>
                                @if($qr->qr_incidencias_path && Storage::disk('public')->exists($qr->qr_incidencias_path))
                                    <img src="{{ asset('storage/'.$qr->qr_incidencias_path) }}"
                                         style="width:180px;height:180px;border:2px solid #198754;border-radius:10px;padding:8px;">
                                @else
                                    <div style="width:180px;height:180px;background:#f0fdf4;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                        <i class="fas fa-qrcode fa-3x text-muted opacity-50"></i>
                                    </div>
                                @endif
                                
                                <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
                                    
                                    @if($qr->qr_incidencias_path)
                                    <a href="{{ route('alumnos.volante.pdf', $alumno) }}" target="_blank"
                                       class="btn btn-sm btn-success">
                                        <i class="fas fa-id-card me-1"></i> Imprimir Volante
                                    </a>
                                    <a href="{{ asset('storage/'.$qr->qr_incidencias_path) }}" download
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-download me-1"></i> Descargar
                                    </a>
                                    
                                    @endif
                                </div>
                                
                                <p class="text-muted mt-2 mb-0" style="font-size:.72rem;">
                                    
                                </p>
                            </div>
                        </div>

                        {{-- Regenerar QR --}}
                       
                        <div class="mt-4 pt-3 border-top text-center">
                            <form method="POST" action="{{ route('alumnos.regenerar.qr', $alumno) }}">
                                @csrf
                                <button type="button" class="btn btn-outline-warning btn-sm"
                                        onclick="Swal.fire({title:'¿Regenerar QR?',text:'Se generarán nuevos códigos QR. Los QR anteriores dejarán de funcionar.',icon:'warning',showCancelButton:true,confirmButtonColor:'#f59e0b',confirmButtonText:'Sí, regenerar',cancelButtonText:'Cancelar'}).then(r=>{if(r.isConfirmed)this.closest('form').submit()})">
                                    <i class="fas fa-rotate me-1"></i> Regenerar QR
                                </button>
                            </form>
                        </div>
                        

                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-qrcode fa-2x text-muted mb-3 opacity-25"></i>
                            <p class="text-muted mb-3">Este alumno no tiene QR generado.</p>
                            <form method="POST" action="{{ route('alumnos.regenerar.qr', $alumno) }}">
                                @csrf
                                <button type="submit" class="btn btn-azul">
                                    <i class="fas fa-qrcode me-1"></i> Generar QR
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB ASISTENCIAS --}}
            <div class="tab-pane fade" id="tab-asistencias">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-clipboard-check me-2 text-azul"></i>Últimas 10 Asistencias</span>
                        <a href="{{ route('asistencia.ver', ['alumno_id' => $alumno->id]) }}"
                           class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;">Ver todas</a>
                    </div>
                    <div class="card-body p-0">
                        @if($ultimasAsistencias->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-lg mb-2 opacity-25"></i>
                                <p class="mb-0" style="font-size:.82rem;">Sin asistencias registradas.</p>
                            </div>
                        @else
                        <table class="table table-hover mb-0" style="font-size:.82rem;">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Sección</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                    <th>Tipo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ultimasAsistencias as $a)
                                <tr>
                                    <td>{{ $a->fecha->format('d/m/Y') }}</td>
                                    <td>{{ $a->seccion->grado->nombre ?? '' }} "{{ $a->seccion->nombre }}"</td>
                                    <td>{{ $a->hora_registro ? \Carbon\Carbon::parse($a->hora_registro)->format('h:i A') : '—' }}</td>
                                    <td>
                                        @php $colores=['presente'=>'success','tardanza'=>'warning','falta'=>'danger','justificado'=>'info']; @endphp
                                        <span class="badge bg-{{ $colores[$a->estado] ?? 'secondary' }}">
                                            {{ ucfirst($a->estado) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $a->tipo_registro === 'qr' ? 'QR' : 'Manual' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB INCIDENCIAS --}}
            <div class="tab-pane fade" id="tab-incidencias">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-triangle-exclamation me-2 text-azul"></i>Últimas Incidencias</span>
                        <a href="{{ route('incidencias.create', ['alumno_id' => $alumno->id]) }}"
                           class="btn btn-sm btn-azul" style="font-size:.72rem;">
                            <i class="fas fa-plus me-1"></i> Nueva
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($ultimasIncidencias->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-lg mb-2 opacity-25"></i>
                                <p class="mb-0" style="font-size:.82rem;">Sin incidencias registradas.</p>
                            </div>
                        @else
                        @foreach($ultimasIncidencias as $inc)
                        @php
                            $gravColores=['leve'=>'#198754','moderado'=>'#f59e0b','grave'=>'#dc3545','logro'=>'#2b5fad'];
                            $color=$gravColores[$inc->nivel_gravedad]??'#6c757d';
                        @endphp
                        <div class="p-3 border-bottom" style="border-left:4px solid {{ $color }}!important;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="fw-semibold" style="font-size:.85rem;">{{ $inc->titulo }}</span>
                                    <span class="badge ms-2" style="background:{{ $color }};font-size:.65rem;">
                                        {{ ucfirst($inc->nivel_gravedad) }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $inc->fecha_incidencia->format('d/m/Y') }}</small>
                            </div>
                            <p class="text-muted mb-1 mt-1" style="font-size:.78rem;">
                                {{ Str::limit($inc->descripcion, 100) }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-chalkboard-user me-1"></i>
                                {{ $inc->docente->apellidos ?? '—' }} · {{ ucfirst($inc->tipo) }}
                            </small>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB APODERADOS --}}
            <div class="tab-pane fade" id="tab-apoderados">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-users me-2 text-azul"></i>Apoderados</span>
                        <a href="{{ route('apoderados.create', ['alumno_id' => $alumno->id, 'redirect_alumno' => 1]) }}"
                           class="btn btn-sm btn-azul" style="font-size:.72rem;">
                            <i class="fas fa-plus me-1"></i> Agregar
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($apoderados->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-user-slash fa-lg mb-2 opacity-25"></i>
                                <p class="mb-0" style="font-size:.82rem;">Sin apoderados registrados.</p>
                            </div>
                        @else
                        @foreach($apoderados as $ap)
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold" style="font-size:.85rem;">
                                    {{ $ap->apellidos }}, {{ $ap->nombres }}
                                    @if($ap->es_principal)
                                        <span class="badge bg-warning text-dark ms-1" style="font-size:.65rem;">Principal</span>
                                    @endif
                                </div>
                                <div style="font-size:.78rem;color:#6b7280;">
                                    <i class="fas fa-user-tie me-1"></i> {{ ucfirst($ap->parentesco) }}
                                    · <i class="fas fa-phone me-1"></i> {{ $ap->telefono }}
                                    @if($ap->email) · <i class="fas fa-envelope me-1"></i> {{ $ap->email }} @endif
                                    @if($ap->dni) · DNI: {{ $ap->dni }} @endif
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('apoderados.edit', $ap) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('apoderados.destroy', $ap) }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete(this.closest('form'))">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB MATRÍCULAS --}}
            <div class="tab-pane fade" id="tab-matriculas">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-file-signature me-2 text-azul"></i>Historial de Matrículas</span>
                        <a href="{{ route('matriculas.create', ['alumno_id' => $alumno->id]) }}"
                           class="btn btn-sm btn-azul" style="font-size:.72rem;">
                            <i class="fas fa-plus me-1"></i> Nueva Matrícula
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($historialMatriculas->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-lg mb-2 opacity-25"></i>
                                <p class="mb-0" style="font-size:.82rem;">Sin historial de matrículas.</p>
                            </div>
                        @else
                        <table class="table table-hover mb-0" style="font-size:.82rem;">
                            <thead>
                                <tr>
                                    <th>Año</th>
                                    <th>Sección</th>
                                    <th>F. Matrícula</th>
                                    <th>Estado</th>
                                    <th class="no-export">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($historialMatriculas as $mat)
                                <tr>
                                    <td>{{ $mat->anioLectivo->nombre }}</td>
                                    <td>{{ $mat->seccion->grado->nombre }} "{{ $mat->seccion->nombre }}"</td>
                                    <td>{{ $mat->fecha_matricula->format('d/m/Y') }}</td>
                                    <td>
                                        @php $mc=['activo'=>'success','retirado'=>'danger','trasladado'=>'warning']; @endphp
                                        <span class="badge bg-{{ $mc[$mat->estado] ?? 'secondary' }}">
                                            {{ ucfirst($mat->estado) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('matriculas.edit', $mat) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('matriculas.destroy', $mat) }}">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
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
                        @endif
                    </div>
                </div>
            </div>

        </div>{{-- end tab-content --}}
    </div>
</div>
@endsection