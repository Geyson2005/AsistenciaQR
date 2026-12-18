@extends('layouts.app')
@section('title','Registrar Asistencia')

@section('breadcrumb')
    <li class="breadcrumb-item active">Registrar Asistencia</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Asistencia')
@section('page_subtitle','Escanea el QR del alumno o registra manualmente')

@section('page_actions')
    <a href="{{ route('asistencia.manual') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-pencil me-1"></i> Registro Manual
    </a>
    <a href="{{ route('asistencia.ver') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-list me-1"></i> Ver Asistencias
    </a>
@endsection

@section('content')

{{-- ── SELECTOR DE SECCIÓN Y FECHA ─────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-2 text-azul"></i>Configurar Registro
    </div>


    <div class="card-body p-3">
        <form method="GET" action="{{ route('asistencia.registrar') }}"
              class="row g-3 align-items-end" id="formSelector">
            <div class="col-md-5">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">
                    Sección <span class="text-danger">*</span>
                </label>
                <select name="seccion_id" id="seccion_id"
                        class="form-select select2" required>
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}"
                            {{ $seccionId == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}"
                            — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.82rem;">
                    Fecha
                </label>
                <input type="text" name="fecha" id="fecha_selector"
                       class="form-control"
                       value="{{ $fecha }}"
                       placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-azul flex-fill">
                    <i class="fas fa-play me-1"></i> Iniciar Registro
                </button>
            </div>
        </form>
    </div>
</div>

@if(!$anioActivo)
    <div class="alert alert-warning">
        <i class="fas fa-triangle-exclamation me-2"></i>
        No hay año lectivo activo. Configura uno en
        <a href="{{ route('anios-lectivos.index') }}">Años Lectivos</a>.
    </div>
@elseif(!$seccionId)
    <div class="text-center py-5 text-muted">
        <i class="fas fa-camera fa-3x mb-3 opacity-25"></i>
        <p class="mb-0">Selecciona una sección para iniciar el registro de asistencia.</p>
    </div>
@else

<div class="row g-4">

    {{-- ── COLUMNA IZQUIERDA: Escáner QR ── --}}
    <div class="col-lg-5">

        {{-- Card Escáner --}}
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fas fa-camera me-2 text-azul"></i>Escáner QR</span>
                <span class="badge bg-secondary" id="badge-camara">Cámara inactiva</span>
            </div>
            <div class="card-body p-3">

                {{-- Área del visor de cámara --}}
                <div id="qr-reader-wrapper"
                     style="position:relative;background:#000;border-radius:10px;overflow:hidden;min-height:240px;">
                    <div id="qr-reader" style="width:100%;"></div>
                    {{-- Overlay cuando está inactiva --}}
                    <div id="qr-overlay"
                         style="position:absolute;inset:0;background:#1a3a6b;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;"
                         onclick="activarCamara()">
                        <i class="fas fa-camera"
                           style="font-size:3rem;color:rgba(255,255,255,.4);margin-bottom:12px;"></i>
                        <span style="color:rgba(255,255,255,.7);font-size:.85rem;font-weight:600;">
                            Clic para activar cámara
                        </span>
                        <span style="color:rgba(255,255,255,.4);font-size:.75rem;margin-top:4px;">
                            Apunta el QR del alumno
                        </span>
                    </div>
                </div>

                {{-- Botones de control --}}
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-azul flex-fill" id="btn-activar"
                            onclick="activarCamara()">
                        <i class="fas fa-camera me-1"></i> Activar Cámara
                    </button>
                    <button class="btn btn-outline-danger d-none" id="btn-detener"
                            onclick="detenerCamara()">
                        <i class="fas fa-stop me-1"></i> Detener
                    </button>
                </div>

                {{-- Resultado del último escaneo --}}
                <div id="resultado-scan" class="mt-3" style="display:none;">
                    <div id="resultado-contenido" class="p-3 rounded-3 text-center">
                        {{-- Se llena con JS --}}
                    </div>
                </div>

                {{-- Info de configuración --}}
                <div class="mt-3 p-2 rounded-2" style="background:#f0f4ff;font-size:.75rem;">
                    <i class="fas fa-clock me-1 text-azul"></i>
                    <strong>Hora entrada:</strong> {{ \Carbon\Carbon::parse($config->hora_entrada)->format('h:i A') }}
                    &nbsp;|&nbsp;
                    <strong>Tolerancia:</strong> {{ $config->minutos_tolerancia }} min
                </div>

            </div>
        </div>

        {{-- Card: Botones de acción --}}
        @if($seccion)
        <div class="card">
            <div class="card-body p-3">
                
    <form action="{{ route('asistencia.cerrar') }}" method="POST" id="formCerrarAsistencia">
    @csrf
    <input type="hidden" name="seccion_id" value="{{ $seccionId }}">
    <input type="hidden" name="fecha" value="{{ $fecha }}">
    <button type="submit" class="btn btn-danger" style= "margin-left: 200px; margin-bottom: 10px;">
        <i class="fas fa-lock me-1"></i> Cerrar asistencia del día
    </button>
</form>

                <form method="POST" action="{{ route('asistencia.todos.presentes') }}">
                    @csrf
                    <input type="hidden" name="seccion_id" value="{{ $seccionId }}">
                    <input type="hidden" name="fecha" value="{{ $fecha }}">
                    <button type="button" class="btn btn-outline-success w-100 mb-2"
                            onclick="Swal.fire({
                                title: '¿Marcar todos presentes?',
                                text: 'Se marcará como PRESENTE a todos los alumnos que aún no tienen registro hoy.',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonColor: '#198754',
                                confirmButtonText: 'Sí, marcar todos',
                                cancelButtonText: 'Cancelar'
                            }).then(r => { if(r.isConfirmed) this.closest('form').submit() })">
                        <i class="fas fa-check-double me-1"></i>
                        Marcar Todos Presentes
                    </button>
                    
                </form>
                
                <a href="{{ route('asistencia.resumen.mensual', ['seccion_id' => $seccionId]) }}"
                   class="btn btn-outline-secondary w-100" style="font-size:.82rem;">
                    <i class="fas fa-calendar-days me-1"></i> Ver Resumen Mensual
                </a>
            </div>
        </div>
        @endif

    </div>

    {{-- ── COLUMNA DERECHA: Lista de asistencia ── --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>
                    <i class="fas fa-list-check me-2 text-azul"></i>
                    Lista del Día —
                    <strong>{{ \Carbon\Carbon::parse($fecha)->isoFormat('dddd D [de] MMMM') }}</strong>
                </span>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-success" id="count-presentes">
                        {{ $asistencias->where('estado','presente')->count() }} ✅
                    </span>
                    <span class="badge bg-warning text-dark" id="count-tardanzas">
                        {{ $asistencias->where('estado','tardanza')->count() }} 🟠
                    </span>
                    <span class="badge bg-danger" id="count-faltas">
                        {{ $asistencias->where('estado','falta')->count() }} ❌
                    </span>
                </div>
            </div>
            <div class="card-body p-0" style="max-height:520px;overflow-y:auto;">
                <table class="table table-hover mb-0" style="font-size:.82rem;">
                    <thead style="position:sticky;top:0;z-index:1;">
                        <tr>
                            <th style="width:36px;">#</th>
                            <th>Alumno</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Hora</th>
                            <th class="text-center">Tipo</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-asistencias">
                        @forelse($alumnos as $i => $alumno)
                        @php
                            $reg = $asistencias[$alumno->id] ?? null;
                            $colFila = match($reg?->estado) {
                                'presente'    => '',
                                'tardanza'    => 'table-warning',
                                'falta'       => 'table-danger',
                                'justificado' => 'table-info',
                                default       => 'table-secondary opacity-75',
                            };
                        @endphp
                        <tr class="{{ $colFila }}"
                            id="fila-alumno-{{ $alumno->id }}">
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($alumno->foto)
                                        <img src="{{ asset('storage/'.$alumno->foto) }}"
                                             style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                    @else
                                        <div style="width:28px;height:28px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.6rem;font-weight:700;flex-shrink:0;">
                                            {{ strtoupper(substr($alumno->nombres,0,1).substr($alumno->apellidos,0,1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $alumno->apellidos }}, {{ $alumno->nombres }}</div>
                                        <div style="font-size:.7rem;color:#9ca3af;">{{ $alumno->codigo_alumno }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center estado-celda" id="estado-{{ $alumno->id }}">
                                @if($reg)
                                    @php
                                        $badgeColor = ['presente'=>'success','tardanza'=>'warning','falta'=>'danger','justificado'=>'info'];
                                        $badgeTexto = ['presente'=>'✅ Presente','tardanza'=>'🟠 Tardanza','falta'=>'❌ Falta','justificado'=>'🔵 Justificado'];
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor[$reg->estado] }}">
                                        {{ $badgeTexto[$reg->estado] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Sin registro</span>
                                @endif
                            </td>
                            <td class="text-center hora-celda" id="hora-{{ $alumno->id }}">
                                {{ $reg ? \Carbon\Carbon::parse($reg->hora_registro)->format('h:i A') : '—' }}
                            </td>
                            <td class="text-center">
                                @if($reg)
                                    <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                        {{ $reg->tipo_registro === 'qr' ? 'QR' : 'Manual' }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No hay alumnos matriculados en esta sección.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endif

@endsection

@push('styles')
<style>
/* Animación de entrada del resultado del scan */
@keyframes slideIn {
    from { opacity:0; transform: translateY(-10px); }
    to   { opacity:1; transform: translateY(0); }
}
.scan-resultado {
    animation: slideIn .3s ease;
}

/* Highlight de fila cuando se registra */
@keyframes rowHighlight {
    0%   { background-color: #d1fae5; }
    100% { background-color: transparent; }
}
.fila-nueva {
    animation: rowHighlight 2s ease;
}

/* QR Reader override */
#qr-reader video { border-radius: 10px; }
#qr-reader__scan_region { border-radius: 10px; }
</style>
@endpush

@push('scripts')
{{-- html5-qrcode librería para escaneo desde cámara --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

<script>
// ── Variables globales ─────────────────────────────────────────────
const SECCION_ID  = "{{ $seccionId }}";
const FECHA       = "{{ $fecha }}";
const SCAN_URL    = "{{ route('asistencia.scan', ':codigo') }}".replace(':codigo', '');
const CSRF        = "{{ csrf_token() }}";

let html5QrCode = null;
let escaneando  = false;
let ultimoScan  = '';  // evitar escaneos duplicados rápidos

// Contadores en tiempo real
let countPresentes  = {{ $asistencias->where('estado','presente')->count() }};
let countTardanzas  = {{ $asistencias->where('estado','tardanza')->count() }};
let countFaltas     = {{ $asistencias->where('estado','falta')->count() }};

// ── Audio "beep" con Web Audio API ────────────────────────────────
function beep(tipo = 'ok') {
    try {
        const ctx  = new (window.AudioContext || window.webkitAudioContext)();
        const osc  = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);

        if (tipo === 'ok') {
            osc.frequency.value = 880;
            gain.gain.value     = 0.3;
            osc.start();
            setTimeout(() => osc.stop(), 120);
        } else if (tipo === 'tardanza') {
            osc.frequency.value = 660;
            gain.gain.value     = 0.3;
            osc.start();
            setTimeout(() => { osc.frequency.value = 550; }, 100);
            setTimeout(() => osc.stop(), 250);
        } else {
            // error
            osc.frequency.value = 200;
            gain.gain.value     = 0.3;
            osc.start();
            setTimeout(() => osc.stop(), 300);
        }
    } catch(e) {}
}

// ── Activar cámara ─────────────────────────────────────────────────
function activarCamara() {
    if (escaneando) return;
    if (!SECCION_ID) {
        Swal.fire('⚠️ Aviso', 'Debes seleccionar una sección primero.', 'warning');
        return;
    }

    // Ocultar overlay
    document.getElementById('qr-overlay').style.display = 'none';
    document.getElementById('btn-activar').classList.add('d-none');
    document.getElementById('btn-detener').classList.remove('d-none');
    document.getElementById('badge-camara').textContent  = '🟢 Cámara activa';
    document.getElementById('badge-camara').className    = 'badge bg-success';

    html5QrCode = new Html5Qrcode("qr-reader");

    const config = {
        fps: 10,
        qrbox: { width: 220, height: 220 },
        aspectRatio: 1.0,
    };

    html5QrCode.start(
        { facingMode: "environment" },  // cámara trasera
        config,
        onScanSuccess,
        onScanError
    ).then(() => {
        escaneando = true;
    }).catch(err => {
        console.error('Error activando cámara:', err);
        Swal.fire('Error', 'No se pudo acceder a la cámara. Verifica los permisos del navegador.', 'error');
        resetCamara();
    });
}

// ── Detener cámara ─────────────────────────────────────────────────
function detenerCamara() {
    if (html5QrCode && escaneando) {
        html5QrCode.stop().then(() => {
            html5QrCode.clear();
            resetCamara();
        }).catch(() => resetCamara());
    }
}

function resetCamara() {
    escaneando = false;
    document.getElementById('qr-overlay').style.display = 'flex';
    document.getElementById('btn-activar').classList.remove('d-none');
    document.getElementById('btn-detener').classList.add('d-none');
    document.getElementById('badge-camara').textContent = 'Cámara inactiva';
    document.getElementById('badge-camara').className  = 'badge bg-secondary';
}

// ── Callback: QR detectado exitosamente ───────────────────────────
function onScanSuccess(decodedText, decodedResult) {
    // Evitar procesar el mismo QR dos veces seguidas en menos de 3 segundos
    if (decodedText === ultimoScan) return;
    ultimoScan = decodedText;
    setTimeout(() => { ultimoScan = ''; }, 3000);

    // Extraer el token del QR (puede venir como URL completa o solo el token)
    let token = decodedText;
    const match = decodedText.match(/\/asistencia\/scan\/([^\/\s]+)/);
    if (match) token = match[1];

    // Llamar al endpoint de registro
    procesarQr(token);
}

function onScanError(errorMessage) {
    // Ignorar errores de "no QR encontrado" — es normal durante el escaneo
}

// ── Procesar QR escaneado vía AJAX ────────────────────────────────
function procesarQr(token) {
    $.ajax({
        url: SCAN_URL + token,
        method: 'GET',
        data: { seccion_id: SECCION_ID, fecha: FECHA },
        headers: { 'X-CSRF-TOKEN': CSRF },
        success: function(resp) {
            mostrarResultado(resp);

            if (resp.status === 'ok') {
                beep(resp.estado === 'tardanza' ? 'tardanza' : 'ok');
                actualizarFilaAlumno(resp);
            } else if (resp.status === 'duplicado') {
                beep('tardanza');
            } else {
                beep('error');
            }
        },
        error: function(xhr) {
            const resp = xhr.responseJSON || {};
            beep('error');
            mostrarResultado({
                status: 'error',
                mensaje: resp.mensaje || 'Error al procesar el QR.',
            });
        }
    });
}

// ── Mostrar resultado del escaneo ─────────────────────────────────
function mostrarResultado(resp) {
    const wrapper = document.getElementById('resultado-scan');
    const content = document.getElementById('resultado-contenido');

    wrapper.style.display = 'block';

    let bg, icono, texto;

    if (resp.status === 'ok' && resp.estado === 'presente') {
        bg    = '#d1fae5'; icono = '✅'; texto = resp.mensaje;
    } else if (resp.status === 'ok' && resp.estado === 'tardanza') {
        bg    = '#fef3c7'; icono = '🟠'; texto = resp.mensaje;
    } else if (resp.status === 'duplicado') {
        bg    = '#fef3c7'; icono = '⚠️'; texto = resp.mensaje;
    } else {
        bg    = '#fee2e2'; icono = '❌'; texto = resp.mensaje;
    }

    content.className = 'p-3 rounded-3 scan-resultado';
    content.style.background = bg;
    content.innerHTML = `
        <div style="font-size:1.8rem;">${icono}</div>
        <div class="fw-bold mt-1" style="font-size:.85rem;">${texto}</div>
        ${resp.hora ? `<div style="font-size:.75rem;color:#6b7280;">${resp.hora}</div>` : ''}
    `;

    // Ocultar después de 5 segundos
    setTimeout(() => {
        wrapper.style.display = 'none';
    }, 5000);
}

// ── Actualizar la fila del alumno en la tabla en tiempo real ───────
function actualizarFilaAlumno(resp) {
    const fila  = document.getElementById(`fila-alumno-${resp.alumno_id}`);
    const estado = document.getElementById(`estado-${resp.alumno_id}`);
    const hora   = document.getElementById(`hora-${resp.alumno_id}`);

    if (!fila) return;

    // Actualizar badges
    const badgeColor = resp.estado === 'presente' ? 'success' : 'warning';
    const badgeTexto = resp.estado === 'presente' ? '✅ Presente' : '🟠 Tardanza';

    estado.innerHTML = `<span class="badge bg-${badgeColor}">${badgeTexto}</span>`;
    hora.textContent = resp.hora;

    // Color de fila
    fila.className = resp.estado === 'presente' ? '' : 'table-warning';
    fila.classList.add('fila-nueva');

    // Actualizar contadores
    if (resp.estado === 'presente') {
        countPresentes++;
        document.getElementById('count-presentes').textContent = countPresentes + ' ✅';
    } else {
        countTardanzas++;
        document.getElementById('count-tardanzas').textContent = countTardanzas + ' 🟠';
    }
}

// ── Inicializar Flatpickr para fecha ──────────────────────────────
flatpickr('#fecha_selector', {
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'd/m/Y',
    defaultDate: FECHA,
});
</script>
@endpush