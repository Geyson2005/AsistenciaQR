@extends('layouts.app')

@section('title', 'Configuración del Colegio')

@section('breadcrumb')
    <li class="breadcrumb-item active">Configuración</li>
@endsection

@section('page_header') @endsection
@section('page_title', 'Configuración del Colegio')
@section('page_subtitle', 'Datos institucionales y parámetros del sistema')

@section('content')

<form action="{{ route('configuracion.update') }}" method="POST" enctype="multipart/form-data">
@csrf
@method('POST')

<div class="row g-4">

    {{-- ── Columna izquierda: Datos del colegio ── --}}
    <div class="col-lg-8">

        {{-- Card: Datos institucionales --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-school me-2 text-azul"></i>Datos Institucionales
            </div>
            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="nombre_colegio">
                            Nombre del Colegio <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nombre_colegio" name="nombre_colegio"
                               class="form-control @error('nombre_colegio') is-invalid @enderror"
                               value="{{ old('nombre_colegio', $config->nombre_colegio) }}"
                               placeholder="Ej: I.E. Nuestra Señora de Fátima" required>
                        @error('nombre_colegio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="ruc">RUC</label>
                        <input type="text" id="ruc" name="ruc"
                               class="form-control @error('ruc') is-invalid @enderror"
                               value="{{ old('ruc', $config->ruc) }}"
                               placeholder="20000000000" maxlength="11">
                        @error('ruc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono"
                               class="form-control @error('telefono') is-invalid @enderror"
                               value="{{ old('telefono', $config->telefono) }}"
                               placeholder="073-000000">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $config->email) }}"
                               placeholder="colegio@ejemplo.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold" for="direccion">Dirección</label>
                        <textarea id="direccion" name="direccion" rows="2"
                                  class="form-control @error('direccion') is-invalid @enderror"
                                  placeholder="Av. Principal 123, Distrito, Provincia">{{ old('direccion', $config->direccion) }}</textarea>
                        @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Card: Parámetros de asistencia --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clock me-2 text-azul"></i>Parámetros de Asistencia
            </div>
            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="hora_entrada">
                            Hora Oficial de Entrada <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="hora_entrada" name="hora_entrada"
                               class="form-control @error('hora_entrada') is-invalid @enderror"
                               value="{{ old('hora_entrada', $config->hora_entrada) }}"
                               placeholder="07:30">
                        <div class="form-text">Hora a partir de la cual se registra la asistencia.</div>
                        @error('hora_entrada')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="minutos_tolerancia">
                            Minutos de Tolerancia <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" id="minutos_tolerancia" name="minutos_tolerancia"
                                   class="form-control @error('minutos_tolerancia') is-invalid @enderror"
                                   value="{{ old('minutos_tolerancia', $config->minutos_tolerancia) }}"
                                   min="0" max="120">
                            <span class="input-group-text">min</span>
                        </div>
                        <div class="form-text">
                            Tras este tiempo después de la hora de entrada, se registra
                            <span class="text-warning fw-semibold">tardanza</span>.
                        </div>
                        @error('minutos_tolerancia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Previsualización de regla --}}
                
            </div>
        </div>

    </div>

    {{-- ── Columna derecha: Logo ── --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-image me-2 text-azul"></i>Logo del Colegio
            </div>
            <div class="card-body p-4 text-center">

                {{-- Previsualización actual --}}
                <div id="logo-preview-wrapper" class="mb-3">
                    @if($config->logo_path)
                        <img id="logo-preview"
                             src="{{ asset('storage/' . $config->logo_path) }}"
                             alt="Logo actual"
                             style="max-width:160px;max-height:160px;object-fit:contain;border-radius:10px;border:2px solid #e5e7eb;">
                    @else
                        <div id="logo-placeholder"
                             style="width:160px;height:160px;background:#f0f2f5;border-radius:10px;border:2px dashed #d1d5db;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto;">
                            <i class="fas fa-school fa-2x text-muted mb-2"></i>
                            <small class="text-muted">Sin logo</small>
                        </div>
                        <img id="logo-preview" style="display:none;max-width:160px;max-height:160px;object-fit:contain;border-radius:10px;border:2px solid #e5e7eb;">
                    @endif
                </div>

                <label for="logo" class="btn btn-outline-secondary btn-sm mb-2 w-100">
                    <i class="fas fa-upload me-1"></i> Seleccionar imagen
                </label>
                <input type="file" id="logo" name="logo" class="d-none" accept="image/*">
                <div class="form-text mb-3">JPG, PNG o WEBP. Máx. 2 MB.</div>

                @if($config->logo_path)
                    <div class="form-check text-start">
                        <input class="form-check-input" type="checkbox"
                               name="eliminar_logo" id="eliminar_logo" value="1">
                        <label class="form-check-label text-danger" for="eliminar_logo" style="font-size:.78rem;">
                            <i class="fas fa-trash me-1"></i> Eliminar logo actual
                        </label>
                    </div>
                @endif

            </div>
        </div>

        
    </div>

</div>

{{-- Botones --}}
<div class="d-flex gap-2 justify-content-end mt-2 mb-4">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-xmark me-1"></i> Cancelar
    </a>
    <button type="submit" class="btn btn-azul px-4">
        <i class="fas fa-floppy-disk me-1"></i> Guardar Configuración
    </button>
</div>

</form>
@endsection

@push('scripts')
<script>
    // ── Previsualización del logo ──────────────────────────────────────
    document.getElementById('logo').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('logo-preview');
            const placeholder = document.getElementById('logo-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    // ── Previsualización de la regla de tardanza ───────────────────────
    function actualizarPreview() {
        const horaVal = document.getElementById('hora_entrada').value;
        const minsVal = parseInt(document.getElementById('minutos_tolerancia').value) || 0;

        if (!horaVal) { document.getElementById('preview_limite').textContent = '--:--'; return; }

        // Parsear hora en formato HH:MM (Flatpickr puede dar HH:MM)
        const partes = horaVal.split(':');
        if (partes.length < 2) return;

        const totalMins = parseInt(partes[0]) * 60 + parseInt(partes[1]) + minsVal;
        const hh = String(Math.floor(totalMins / 60) % 24).padStart(2, '0');
        const mm = String(totalMins % 60).padStart(2, '0');
        document.getElementById('preview_limite').textContent = `${hh}:${mm}`;
    }

    // ── Flatpickr para hora de entrada ────────────────────────────────
    flatpickr('#hora_entrada', {
        enableTime: true,
        noCalendar: true,
        dateFormat: 'H:i',
        time_24hr: true,
        onChange: actualizarPreview,
    });

    document.getElementById('minutos_tolerancia')
        .addEventListener('input', actualizarPreview);

    // Calcular al cargar
    actualizarPreview();
</script>
@endpush