@extends('layouts.app')
@section('title','Asistencia Manual')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('asistencia.registrar') }}">Asistencia</a></li>
    <li class="breadcrumb-item active">Registro Manual</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registro Manual de Asistencia')
@section('page_subtitle','Para cuando el alumno no tiene QR o hay problemas con la cámara')
@section('page_actions')
    <a href="{{ route('asistencia.registrar') }}" class="btn btn-azul btn-sm">
        <i class="fas fa-camera me-1"></i> Escáner QR
    </a>
@endsection

@section('content')

{{-- Selector sección y fecha --}}
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-2 text-azul"></i>Seleccionar Sección
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('asistencia.manual') }}"
              class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">Sección</label>
                <select name="seccion_id" class="form-select select2">
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}" {{ $seccionId == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">Fecha</label>
                <input type="text" name="fecha" id="fecha_manual"
                       class="form-control" value="{{ $fecha }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-azul w-100">
                    <i class="fas fa-search me-1"></i> Buscar
                </button>
            </div>
        </form>
    </div>
</div>

@if(!$seccionId)
    <div class="text-center py-5 text-muted">
        <i class="fas fa-pencil fa-3x mb-3 opacity-25"></i>
        <p>Selecciona una sección para registrar asistencia manual.</p>
    </div>
@elseif($alumnos->isEmpty())
    <div class="alert alert-warning">
        No hay alumnos matriculados en la sección seleccionada.
    </div>
@else

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span>
            <i class="fas fa-pencil me-2 text-azul"></i>
            Registro Manual —
            <strong>{{ \Carbon\Carbon::parse($fecha)->isoFormat('D [de] MMMM [de] YYYY') }}</strong>
        </span>
        <span class="badge bg-secondary">{{ $alumnos->count() }} alumnos</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.83rem;">
                <thead>
                    <tr>
                        <th style="width:36px;">#</th>
                        <th>Alumno</th>
                        <th>Código</th>
                        <th class="text-center" style="width:180px;">Estado</th>
                        <th>Observación</th>
                        <th class="text-center no-export" style="width:90px;">Guardar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alumnos as $i => $alumno)
                    <tr id="fila-m-{{ $alumno->id }}">
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($alumno->foto)
                                    <img src="{{ asset('storage/'.$alumno->foto) }}"
                                         style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                                @else
                                    <div style="width:28px;height:28px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.6rem;font-weight:700;">
                                        {{ strtoupper(substr($alumno->nombres,0,1).substr($alumno->apellidos,0,1)) }}
                                    </div>
                                @endif
                                <span class="fw-semibold">{{ $alumno->apellidos }}, {{ $alumno->nombres }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary" style="font-size:.7rem;">
                                {{ $alumno->codigo_alumno }}
                            </span>
                        </td>
                        <td class="text-center">
                            <select class="form-select form-select-sm select-estado"
                                    id="estado-{{ $alumno->id }}"
                                    style="font-size:.78rem;">
                                <option value="presente">✅ Presente</option>
                                <option value="tardanza">🟠 Tardanza</option>
                                <option value="falta">❌ Falta</option>
                                <option value="justificado">🔵 Justificado</option>
                            </select>
                        </td>
                        <td>
                            <input type="text"
                                   class="form-control form-control-sm"
                                   id="obs-{{ $alumno->id }}"
                                   placeholder="Observación (opcional)"
                                   style="font-size:.78rem;">
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-azul btn-guardar"
                                    data-alumno="{{ $alumno->id }}"
                                    onclick="guardarManual({{ $alumno->id }})">
                                <i class="fas fa-floppy-disk"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            <i class="fas fa-circle-info me-1"></i>
            Guarda cada alumno individualmente o usa el botón de abajo para guardar todos.
        </small>
        <button class="btn btn-azul" onclick="guardarTodos()">
            <i class="fas fa-floppy-disk me-1"></i> Guardar Todos
        </button>
    </div>
</div>

@endif
@endsection

@push('scripts')
<script>
const SECCION_ID = "{{ $seccionId }}";
const FECHA      = "{{ $fecha }}";
const CSRF       = "{{ csrf_token() }}";
const URL_GUARDAR = "{{ route('asistencia.guardar') }}";

function guardarManual(alumnoId) {
    const estado = document.getElementById(`estado-${alumnoId}`).value;
    const obs    = document.getElementById(`obs-${alumnoId}`).value;
    const btn    = document.querySelector(`button[data-alumno="${alumnoId}"]`);

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    $.ajax({
        url:    URL_GUARDAR,
        method: 'POST',
        data: {
            _token:      CSRF,
            alumno_id:   alumnoId,
            seccion_id:  SECCION_ID,
            fecha:       FECHA,
            estado:      estado,
            observacion: obs,
        },
        success: function(resp) {
            if (resp.status === 'ok') {
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.className = 'btn btn-sm btn-success btn-guardar';
                const fila = document.getElementById(`fila-m-${alumnoId}`);
                fila.style.opacity = '.6';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Asistencia guardada',
                    showConfirmButton: false,
                    timer: 1500,
                });
            } else if (resp.status === 'duplicado') {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-floppy-disk"></i>';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Ya registrado hoy',
                    showConfirmButton: false,
                    timer: 2000,
                });
            }
        },
        error: function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-floppy-disk"></i>';
            Swal.fire('Error', 'No se pudo guardar la asistencia.', 'error');
        }
    });
}

function guardarTodos() {
    const botones = document.querySelectorAll('.btn-guardar');
    botones.forEach(btn => {
        if (btn.className.includes('btn-azul')) {
            const alumnoId = btn.dataset.alumno;
            guardarManual(alumnoId);
        }
    });
}

flatpickr('#fecha_manual', {
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'd/m/Y',
    defaultDate: FECHA,
});
</script>
@endpush