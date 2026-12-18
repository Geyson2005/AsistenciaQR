@extends('layouts.app')
@section('title','Ver Asistencias')
@section('breadcrumb')
    <li class="breadcrumb-item active">Ver Asistencias</li>
@endsection
@section('page_header') @endsection
@section('page_title','Asistencias Registradas')
@section('page_subtitle','Historial completo de asistencias del año activo')
@section('page_actions')
    <a href="{{ route('asistencia.registrar') }}" class="btn btn-azul btn-sm">
        <i class="fas fa-camera me-1"></i> Registrar QR
    </a>
    <a href="{{ route('asistencia.manual') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-pencil me-1"></i> Manual
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('asistencia.ver') }}"
              class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Alumno</label>
                <select name="alumno_id" class="form-select form-select-sm select2">
                    <option value="">Todos los alumnos</option>
                    @foreach($alumnos as $a)
                        <option value="{{ $a->id }}"
                            {{ request('alumno_id') == $a->id ? 'selected':'' }}>
                            {{ $a->apellidos }}, {{ $a->nombres }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Sección</label>
                <select name="seccion_id" class="form-select form-select-sm select2">
                    <option value="">Todas</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}"
                            {{ request('seccion_id') == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}"
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Estado</label>
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="presente"    {{ request('estado')==='presente'    ? 'selected':'' }}>✅ Presente</option>
                    <option value="tardanza"    {{ request('estado')==='tardanza'    ? 'selected':'' }}>🟠 Tardanza</option>
                    <option value="falta"       {{ request('estado')==='falta'       ? 'selected':'' }}>❌ Falta</option>
                    <option value="justificado" {{ request('estado')==='justificado' ? 'selected':'' }}>🔵 Justificado</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Desde</label>
                <input type="text" name="fecha_desde" id="fecha_desde"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_desde') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Hasta</label>
                <input type="text" name="fecha_hasta" id="fecha_hasta"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_hasta') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-azul btn-sm flex-fill" title="Filtrar">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="{{ route('asistencia.ver') }}" class="btn btn-outline-secondary btn-sm" title="Limpiar">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-clipboard-list text-azul"></i>
        <span>Listado de Asistencias</span>
        <span class="badge bg-secondary ms-auto">{{ $asistencias->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($asistencias->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-3 opacity-25"></i>
                <p>No se encontraron asistencias con los filtros aplicados.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaAsistencias">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Sección</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Tipo</th>
                        <th>Docente</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asistencias as $a)
                    @php
                        $badgeColor = ['presente'=>'success','tardanza'=>'warning','falta'=>'danger','justificado'=>'info'];
                        $badgeTexto = ['presente'=>'✅ Presente','tardanza'=>'🟠 Tardanza','falta'=>'❌ Falta','justificado'=>'🔵 Justificado'];
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.82rem;">
                                {{ $a->alumno->apellidos }}, {{ $a->alumno->nombres }}
                            </div>
                            <div style="font-size:.7rem;color:#9ca3af;">
                                {{ $a->alumno->codigo_alumno }}
                            </div>
                        </td>
                        <td style="font-size:.8rem;">
                            {{ $a->seccion->grado->nombre }}
                            "{{ $a->seccion->nombre }}"
                        </td>
                        <td style="font-size:.8rem;">
                            {{ $a->fecha->format('d/m/Y') }}
                        </td>
                        <td style="font-size:.8rem;">
                            {{ \Carbon\Carbon::parse($a->hora_registro)->format('h:i A') }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $badgeColor[$a->estado] ?? 'secondary' }}">
                                {{ $badgeTexto[$a->estado] ?? ucfirst($a->estado) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border" style="font-size:.68rem;">
                                {{ $a->tipo_registro === 'qr' ? 'QR' : 'Manual' }}
                            </span>
                        </td>
                        <td style="font-size:.78rem;">
                            {{ $a->docente?->apellidos }}, {{ $a->docente?->nombres }}
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">

                                {{-- Editar estado --}}
                                <button class="btn btn-sm btn-outline-primary"
                                        title="Editar estado"
                                        onclick="editarAsistencia({{ $a->id }}, '{{ $a->estado }}', '{{ addslashes($a->observacion ?? '') }}')">
                                    <i class="fas fa-pencil"></i>
                                </button>

                                {{-- Justificar (solo si es falta) --}}
                                @if($a->estado === 'falta')
                                <button class="btn btn-sm btn-outline-info"
                                        title="Justificar falta"
                                        onclick="abrirJustificar({{ $a->id }})">
                                    <i class="fas fa-file-circle-check"></i>
                                </button>
                                @endif

                                {{-- Ver justificación si existe --}}
                                @if($a->justificacion)
                                <button class="btn btn-sm btn-outline-success"
                                        title="Ver justificación"
                                        onclick="verJustificacion('{{ addslashes($a->justificacion->motivo) }}', '{{ $a->justificacion->fecha_justificacion }}')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @endif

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

{{-- Modal: Editar Estado --}}
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Editar Asistencia</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditar" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado" id="edit-estado" class="form-select">
                            <option value="presente">✅ Presente</option>
                            <option value="tardanza">🟠 Tardanza</option>
                            <option value="falta">❌ Falta</option>
                            <option value="justificado">🔵 Justificado</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Observación</label>
                        <textarea name="observacion" id="edit-obs"
                                  class="form-control" rows="2"
                                  placeholder="Observación (opcional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-azul btn-sm">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Justificar Falta --}}
<div class="modal fade" id="modalJustificar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Justificar Falta</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formJustificar" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Motivo <span class="text-danger">*</span>
                        </label>
                        <textarea name="motivo" class="form-control" rows="3"
                                  placeholder="Describe el motivo de la inasistencia..."
                                  required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Fecha de Justificación
                        </label>
                        <input type="text" name="fecha_justificacion"
                               id="fecha_justif"
                               class="form-control"
                               value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">
                            Documento adjunto (opcional)
                        </label>
                        <input type="file" name="documento"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">PDF o imagen. Máx. 5 MB.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-azul btn-sm">
                        <i class="fas fa-file-circle-check me-1"></i> Justificar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // DataTables
    $('#tablaAsistencias').DataTable({
        order: [[2, 'desc'], [3, 'desc']],
    });

    // Flatpickr fechas de filtro
    flatpickr('#fecha_desde', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
    flatpickr('#fecha_hasta', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
    flatpickr('#fecha_justif', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });

    // Abrir modal editar
    function editarAsistencia(id, estado, obs) {
        document.getElementById('edit-estado').value = estado;
        document.getElementById('edit-obs').value    = obs;
        document.getElementById('formEditar').action = `/asistencia/${id}`;
        new bootstrap.Modal(document.getElementById('modalEditar')).show();
    }

    // Abrir modal justificar
    function abrirJustificar(id) {
        document.getElementById('formJustificar').action = `/asistencia/${id}/justificar`;
        new bootstrap.Modal(document.getElementById('modalJustificar')).show();
    }

    // Ver justificación existente
    function verJustificacion(motivo, fecha) {
        Swal.fire({
            title: 'Justificación registrada',
            html: `<div class="text-start">
                       <p><strong>Motivo:</strong><br>${motivo}</p>
                       <p class="mb-0"><strong>Fecha:</strong> ${fecha}</p>
                   </div>`,
            icon: 'info',
            confirmButtonColor: '#1a3a6b',
        });
    }
</script>
@endpush