{{-- ═══════════════════════════════════════════════════════════
     resources/views/secciones/_form.blade.php
     Formulario compartido entre create y edit
════════════════════════════════════════════════════════════ --}}
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="anio_lectivo_id">
            Año Lectivo <span class="text-danger">*</span>
        </label>
        <select id="anio_lectivo_id" name="anio_lectivo_id"
                class="form-select select2 @error('anio_lectivo_id') is-invalid @enderror" required>
            <option value="">-- Seleccionar año --</option>
            @foreach($anios as $a)
                <option value="{{ $a->id }}"
                    {{ old('anio_lectivo_id', $seccion->anio_lectivo_id ?? $anioActivo?->id) == $a->id ? 'selected' : '' }}>
                    {{ $a->nombre }} {{ $a->estado === 'activo' ? '(Activo)' : '' }}
                </option>
            @endforeach
        </select>
        @error('anio_lectivo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="grado_id">
            Grado <span class="text-danger">*</span>
        </label>
        <select id="grado_id" name="grado_id"
                class="form-select select2 @error('grado_id') is-invalid @enderror" required>
            <option value="">-- Seleccionar grado --</option>
            @foreach($grados as $g)
                <option value="{{ $g->id }}"
                    {{ old('grado_id', $seccion->grado_id ?? '') == $g->id ? 'selected' : '' }}>
                    {{ $g->nombre }} {{ ucfirst($g->nivel) }}
                </option>
            @endforeach
        </select>
        @error('grado_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="nombre">
            Nombre de la Sección <span class="text-danger">*</span>
        </label>
        <input type="text" id="nombre" name="nombre"
               class="form-control text-uppercase @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $seccion->nombre ?? '') }}"
              maxlength="10" required>
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="turno">
            Turno <span class="text-danger">*</span>
        </label>
        <select id="turno" name="turno"
                class="form-select @error('turno') is-invalid @enderror" required>
            <option value="">-- Seleccionar turno --</option>
            <option value="mañana"  {{ old('turno', $seccion->turno ?? '') === 'mañana'  ? 'selected' : '' }}>🌅 Mañana</option>
            <option value="tarde"   {{ old('turno', $seccion->turno ?? '') === 'tarde'   ? 'selected' : '' }}>☀️ Tarde</option>
            <option value="noche"   {{ old('turno', $seccion->turno ?? '') === 'noche'   ? 'selected' : '' }}>🌙 Noche</option>
        </select>
        @error('turno') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="docente_id">Docente Tutor</label>
        <select id="docente_id" name="docente_id"
                class="form-select select2 @error('docente_id') is-invalid @enderror">
            <option value="">-- Sin asignar --</option>
            @foreach($docentes as $d)
                <option value="{{ $d->id }}"
                    {{ old('docente_id', $seccion->docente_id ?? '') == $d->id ? 'selected' : '' }}>
                    {{ $d->apellidos }}, {{ $d->nombres }}
                </option>
            @endforeach
        </select>
        @error('docente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

</div>