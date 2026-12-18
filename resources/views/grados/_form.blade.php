{{-- Partial compartido entre create y edit de grados --}}
<div class="mb-3">
    <label class="form-label fw-semibold" for="nombre">
        Nombre del Grado <span class="text-danger">*</span>
    </label>
    <input type="text" id="nombre" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $grado->nombre ?? '') }}"
           placeholder="Ej: 1°, 2°, 3°..." required>
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold" for="nivel">
        Nivel <span class="text-danger">*</span>
    </label>
    <select id="nivel" name="nivel" class="form-select @error('nivel') is-invalid @enderror" required>
        <option value="">-- Seleccionar nivel --</option>
        <option value="primaria"
            {{ old('nivel', $grado->nivel ?? '') === 'primaria' ? 'selected' : '' }}>
            Primaria
        </option>
        <option value="secundaria"
            {{ old('nivel', $grado->nivel ?? '') === 'secundaria' ? 'selected' : '' }}>
            Secundaria
        </option>
    </select>
    @error('nivel') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold" for="orden">
        Orden <span class="text-danger">*</span>
    </label>
    <input type="number" id="orden" name="orden" min="1" max="20"
           class="form-control @error('orden') is-invalid @enderror"
           value="{{ old('orden', $grado->orden ?? 1) }}" required>
    <div class="form-text">Número de posición para ordenar en listados.</div>
    @error('orden') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>