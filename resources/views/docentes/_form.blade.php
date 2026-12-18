{{-- ══════════════════════════════════════════════
     resources/views/docentes/_form.blade.php
══════════════════════════════════════════════ --}}
<div class="row g-3">

    <div class="col-md-4">
        <label class="form-label fw-semibold">DNI <span class="text-danger">*</span></label>
        <input type="text" name="dni" maxlength="8"
               class="form-control @error('dni') is-invalid @enderror"
               value="{{ old('dni', $docente->dni ?? '') }}"
               placeholder="12345678" required>
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
        <input type="text" name="apellidos"
               class="form-control @error('apellidos') is-invalid @enderror"
               value="{{ old('apellidos', $docente->apellidos ?? '') }}"
               placeholder="Apellidos" required>
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
        <input type="text" name="nombres"
               class="form-control @error('nombres') is-invalid @enderror"
               value="{{ old('nombres', $docente->nombres ?? '') }}"
               placeholder="Nombres" required>
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Especialidad</label>
        <input type="text" name="especialidad"
               class="form-control"
               value="{{ old('especialidad', $docente->especialidad ?? '') }}"
               placeholder="Ej: Matemática, Comunicación...">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Teléfono</label>
        <input type="text" name="telefono"
               class="form-control"
               value="{{ old('telefono', $docente->telefono ?? '') }}"
               placeholder="999 999 999">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Correo Personal</label>
        <input type="email" name="email_personal"
               class="form-control"
               value="{{ old('email_personal', $docente->email_personal ?? '') }}"
               placeholder="docente@ejemplo.com">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Estado</label>
        <select name="status" class="form-select">
            <option value="active"   {{ old('status', $docente->status ?? 'active') === 'active'   ? 'selected':'' }}>✅ Activo</option>
            <option value="inactive" {{ old('status', $docente->status ?? 'active') === 'inactive' ? 'selected':'' }}>❌ Inactivo</option>
        </select>
    </div>

</div>