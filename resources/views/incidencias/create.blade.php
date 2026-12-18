@extends('layouts.app')
@section('title','Nueva Incidencia')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('incidencias.index') }}">Incidencias</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Incidencia')
@section('page_subtitle','Registra comportamiento, disciplina, logros u otras observaciones')

@section('content')

<form action="{{ route('incidencias.store') }}" method="POST" id="formIncidencia">
@csrf
<div class="row g-4">

    {{-- ── Columna principal ── --}}
    <div class="col-lg-8">

        {{-- Card: Selección de alumno --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user-graduate me-2 text-azul"></i>Alumno
            </div>
            <div class="card-body p-4">

                {{-- Preview del alumno seleccionado --}}
                <div id="alumno-preview" class="mb-3"
                     style="{{ $alumnoPreseleccionado ? '' : 'display:none;' }}">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                         style="background:#f0f4ff;border:1px solid #c7d7f5;">
                        <div id="preview-foto">
                            @if($alumnoPreseleccionado?->foto)
                                <img src="{{ asset('storage/'.$alumnoPreseleccionado->foto) }}"
                                     style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:2px solid #1a3a6b;">
                            @else
                                <div style="width:50px;height:50px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;font-weight:700;">
                                    {{ $alumnoPreseleccionado ? strtoupper(substr($alumnoPreseleccionado->nombres,0,1).substr($alumnoPreseleccionado->apellidos,0,1)) : '' }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <div class="fw-bold text-azul" id="preview-nombre">
                                {{ $alumnoPreseleccionado ? $alumnoPreseleccionado->apellidos.', '.$alumnoPreseleccionado->nombres : '' }}
                            </div>
                            <div style="font-size:.78rem;color:#6b7280;" id="preview-codigo">
                                {{ $alumnoPreseleccionado?->codigo_alumno }}
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-auto"
                                onclick="limpiarAlumno()">
                            <i class="fas fa-xmark"></i> Cambiar
                        </button>
                    </div>
                </div>

                {{-- Select alumno + escáner QR --}}
                <div id="alumno-selector">
                    <div class="row g-2 align-items-end">
                        <div class="col">
                            <label class="form-label fw-semibold">
                                Buscar alumno <span class="text-danger">*</span>
                            </label>
                            <select name="alumno_id" id="alumno_id"
                                    class="form-select select2 @error('alumno_id') is-invalid @enderror"
                                    {{ $alumnoPreseleccionado ? 'style=display:none' : '' }}>
                                <option value="">-- Buscar por nombre o código --</option>
                                @foreach($alumnos as $a)
                                    <option value="{{ $a->id }}"
                                        {{ old('alumno_id', $alumnoPreseleccionado?->id) == $a->id ? 'selected':'' }}>
                                        {{ $a->apellidos }}, {{ $a->nombres }}
                                        ({{ $a->codigo_alumno }})
                                    </option>
                                @endforeach
                            </select>
                            @if($alumnoPreseleccionado)
                                <input type="hidden" name="alumno_id"
                                       id="alumno_id_hidden"
                                       value="{{ $alumnoPreseleccionado->id }}">
                            @endif
                            @error('alumno_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                    </div>

                    {{-- Mini escáner QR --}}
                    <div id="escaner-wrapper" style="display:none;margin-top:12px;">
                        <div style="background:#1a3a6b;border-radius:10px;overflow:hidden;position:relative;max-width:300px;">
                            <div id="qr-incidencia" style="width:100%;"></div>
                            <div id="escaner-overlay"
                                 style="position:absolute;inset:0;background:#1a3a6b;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;"
                                 onclick="iniciarEscaner()">
                                <i class="fas fa-qrcode" style="font-size:2rem;color:rgba(255,255,255,.4);margin-bottom:8px;"></i>
                                <span style="color:rgba(255,255,255,.7);font-size:.8rem;">Clic para activar cámara</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2"
                                onclick="cerrarEscaner()">
                            <i class="fas fa-xmark me-1"></i> Cerrar escáner
                        </button>
                    </div>
                </div>

            </div>
        </div>

        {{-- Card: Tipo de incidencia --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-tag me-2 text-azul"></i>Tipo de Incidencia
            </div>
            <div class="card-body p-4">

                {{-- Radio buttons visuales para tipo --}}
                <div class="row g-2 mb-4">
                    @php
                        $tipos = [
                            'comportamiento' => ['emoji'=>'','label'=>'Comportamiento','color'=>'#f59e0b'],
                            'academico'      => ['emoji'=>'','label'=>'Académico',     'color'=>'#2b5fad'],
                            'disciplina'     => ['emoji'=>'','label'=>'Disciplina',    'color'=>'#dc3545'],
                            'logro'          => ['emoji'=>'','label'=>'Logro',         'color'=>'#198754'],
                            'otro'           => ['emoji'=>'','label'=>'Otro',          'color'=>'#6c757d'],
                        ];
                    @endphp
                    @foreach($tipos as $val => $t)
                    <div class="col">
                        <input type="radio" class="btn-check" name="tipo"
                               id="tipo-{{ $val }}" value="{{ $val }}"
                               {{ old('tipo') === $val ? 'checked' : ($val === 'comportamiento' && !old('tipo') ? 'checked' : '') }}>
                        <label class="btn btn-outline-secondary w-100 tipo-btn"
                               for="tipo-{{ $val }}"
                               style="font-size:.8rem;padding:10px 4px;">
                            <div style="font-size:1.4rem;margin-bottom:3px;">{{ $t['emoji'] }}</div>
                            {{ $t['label'] }}
                        </label>
                    </div>
                    @endforeach
                </div>

                {{-- Título --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Título <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo') }}"
                           maxlength="200" required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Descripción --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Descripción detallada <span class="text-danger">*</span>
                    </label>
                    <textarea name="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              rows="4"
                              placeholder="Describe con detalle lo ocurrido..."
                              required>{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

    </div>

    {{-- ── Columna lateral ── --}}
    <div class="col-lg-4">

        {{-- Card: Detalles --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-sliders me-2 text-azul"></i>Detalles
            </div>
            <div class="card-body p-4">

                {{-- Nivel de gravedad --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Nivel de Gravedad <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex gap-2 flex-wrap">
                        @php
                            $gravedad = [
                                'leve'    => ['color'=>'success','label'=>'Leve'],
                                'moderado'=> ['color'=>'warning','label'=>'Moderado'],
                                'grave'   => ['color'=>'danger', 'label'=>'Grave'],
                                'logro'   => ['color'=>'primary','label'=>'Logro'],
                            ];
                        @endphp
                        @foreach($gravedad as $val => $g)
                        <div>
                            <input type="radio" class="btn-check" name="nivel_gravedad"
                                   id="grav-{{ $val }}" value="{{ $val }}"
                                   {{ old('nivel_gravedad', 'leve') === $val ? 'checked':'' }}>
                            <label class="btn btn-outline-{{ $g['color'] }} btn-sm"
                                   for="grav-{{ $val }}"
                                   style="font-size:.75rem;">
                                {{ $g['label'] }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('nivel_gravedad')
                        <div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Fecha --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Fecha <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="fecha_incidencia" id="fecha_inc"
                           class="form-control @error('fecha_incidencia') is-invalid @enderror"
                           value="{{ old('fecha_incidencia', now()->format('Y-m-d')) }}"
                           required>
                    @error('fecha_incidencia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Hora --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Hora (opcional)</label>
                    <input type="text" name="hora_incidencia" id="hora_inc"
                           class="form-control"
                           value="{{ old('hora_incidencia') }}"
                           placeholder="HH:MM">
                </div>

                {{-- Sección --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sección (opcional)</label>
                    <select name="seccion_id"
                            class="form-select select2">
                        <option value="">-- Auto-detectada --</option>
                        @foreach($secciones as $s)
                            <option value="{{ $s->id }}"
                                {{ old('seccion_id') == $s->id ? 'selected':'' }}>
                                {{ $s->grado->nombre }} "{{ $s->nombre }}"
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Se asigna automáticamente según la matrícula del alumno.</div>
                </div>

                {{-- Visible para padre --}}
                <div class="mb-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               name="es_visible_padre" id="es_visible_padre"
                               value="1"
                               {{ old('es_visible_padre', '1') == '1' ? 'checked':'' }}>
                        <label class="form-check-label fw-semibold" for="es_visible_padre">
                            Visible para el padre
                        </label>
                    </div>
                    <div class="form-text">
                        Si está activo, el padre podrá ver esta incidencia escaneando su QR.
                    </div>
                </div>

            </div>
        </div>

        {{-- Botones --}}
        <div class="d-flex gap-2">
            <a href="{{ route('incidencias.index') }}" class="btn btn-outline-secondary flex-fill">
                Cancelar
            </a>
            <button type="submit" class="btn btn-azul flex-fill">
                <i class="fas fa-floppy-disk me-1"></i> Registrar
            </button>
        </div>

    </div>
</div>
</form>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

<script>
let qrScanner   = null;
let escanerActivo = false;
const CSRF = "{{ csrf_token() }}";
const URL_BUSCAR_QR = "{{ route('incidencias.buscar.qr') }}";

// ── Toggle escáner ────────────────────────────────────────────────
function toggleEscaner() {
    const w = document.getElementById('escaner-wrapper');
    if (w.style.display === 'none') {
        w.style.display = 'block';
    } else {
        cerrarEscaner();
    }
}

function cerrarEscaner() {
    document.getElementById('escaner-wrapper').style.display = 'none';
    detenerEscaner();
}

// ── Iniciar escáner ───────────────────────────────────────────────
function iniciarEscaner() {
    if (escanerActivo) return;
    document.getElementById('escaner-overlay').style.display = 'none';

    qrScanner = new Html5Qrcode("qr-incidencia");
    qrScanner.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 200, height: 200 } },
        onQrDetectado,
        () => {}
    ).then(() => {
        escanerActivo = true;
    }).catch(err => {
        Swal.fire('Error', 'No se pudo acceder a la cámara.', 'error');
    });
}

function detenerEscaner() {
    if (qrScanner && escanerActivo) {
        qrScanner.stop().then(() => {
            qrScanner.clear();
            escanerActivo = false;
        }).catch(() => { escanerActivo = false; });
    }
}

// ── QR detectado → buscar alumno ──────────────────────────────────
function onQrDetectado(decodedText) {
    detenerEscaner();
    cerrarEscaner();

    // Extraer token
    let token = decodedText;
    const match = decodedText.match(/\/(?:asistencia\/scan|incidencias\/padre)\/([^\/\s]+)/);
    if (match) token = match[1];

    $.ajax({
        url: URL_BUSCAR_QR,
        method: 'POST',
        data: { _token: CSRF, token: token },
        success: function(resp) {
            if (resp.status === 'ok') {
                seleccionarAlumno(resp.alumno_id, resp.nombre, resp.codigo, resp.foto_url);
            } else {
                Swal.fire('QR no válido', resp.mensaje, 'warning');
            }
        },
        error: function() {
            Swal.fire('Error', 'No se pudo procesar el QR.', 'error');
        }
    });
}

// ── Seleccionar alumno (por QR o por select) ──────────────────────
function seleccionarAlumno(id, nombre, codigo, fotoUrl) {
    // Actualizar preview
    document.getElementById('preview-nombre').textContent = nombre;
    document.getElementById('preview-codigo').textContent = codigo;
    document.getElementById('alumno-preview').style.display = 'block';

    // Foto
    const fotoDiv = document.getElementById('preview-foto');
    if (fotoUrl) {
        fotoDiv.innerHTML = `<img src="${fotoUrl}" style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:2px solid #1a3a6b;">`;
    } else {
        const iniciales = nombre.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
        fotoDiv.innerHTML = `<div style="width:50px;height:50px;border-radius:50%;background:var(--azul);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;font-weight:700;">${iniciales}</div>`;
    }

    // Actualizar hidden input o select
    let hidden = document.getElementById('alumno_id_hidden');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'alumno_id';
        hidden.id   = 'alumno_id_hidden';
        document.getElementById('formIncidencia').appendChild(hidden);
    }
    hidden.value = id;

    // Ocultar select original
    const sel = document.getElementById('alumno_id');
    if (sel) {
        sel.removeAttribute('name');
        sel.style.display = 'none';
    }
}

function limpiarAlumno() {
    document.getElementById('alumno-preview').style.display = 'none';
    const hidden = document.getElementById('alumno_id_hidden');
    if (hidden) hidden.remove();
    const sel = document.getElementById('alumno_id');
    if (sel) {
        sel.name = 'alumno_id';
        sel.style.display = '';
        $(sel).val(null).trigger('change');
    }
}

// ── Cuando se selecciona alumno desde el select ───────────────────
$('#alumno_id').on('select2:select', function(e) {
    const data = e.params.data;
    if (data.id) {
        const texto = data.text;
        seleccionarAlumno(data.id, texto, '', null);
    }
});

// ── Flatpickr ────────────────────────────────────────────────────
flatpickr('#fecha_inc', {
    dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', defaultDate: 'today'
});
flatpickr('#hora_inc', {
    enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true
});
</script>
@endpush