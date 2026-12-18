{{-- resources/views/apoderados/_form.blade.php --}}
<div class="row g-3">

    <div class="col-12">
        <label class="form-label fw-semibold">Alumno <span class="text-danger">*</span></label>
        <select name="alumno_id" class="form-select select2 @error('alumno_id') is-invalid @enderror" required>
            <option value="">-- Seleccionar alumno --</option>
            @foreach($alumnos as $a)
                <option value="{{ $a->id }}"
                    {{ old('alumno_id', $apoderado->alumno_id ?? $alumno?->id) == $a->id ? 'selected':'' }}>
                    {{ $a->apellidos }}, {{ $a->nombres }} ({{ $a->codigo_alumno }})
                </option>
            @endforeach
        </select>
        @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">DNI</label>
        <input type="text" name="dni" maxlength="8"
               class="form-control @error('dni') is-invalid @enderror"
               value="{{ old('dni', $apoderado->dni ?? '') }}"
               placeholder="12345678">
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Parentesco <span class="text-danger">*</span></label>
        <select name="parentesco" class="form-select @error('parentesco') is-invalid @enderror" required>
            <option value="">-- Seleccionar --</option>
            @foreach(['padre'=>'Padre','madre'=>'Madre','tutor'=>'Tutor/a','otro'=>'Otro'] as $val => $label)
                <option value="{{ $val }}"
                    {{ old('parentesco', $apoderado->parentesco ?? '') === $val ? 'selected':'' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('parentesco') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Teléfono <span class="text-danger">*</span></label>
        <input type="text" name="telefono"
               class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $apoderado->telefono ?? '') }}"
               placeholder="999 999 999" required>
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
        <input type="text" name="apellidos"
               class="form-control @error('apellidos') is-invalid @enderror"
               value="{{ old('apellidos', $apoderado->apellidos ?? '') }}"
               placeholder="Apellidos" required>
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Nombres <span class="text-danger">*</span></label>
        <input type="text" name="nombres"
               class="form-control @error('nombres') is-invalid @enderror"
               value="{{ old('nombres', $apoderado->nombres ?? '') }}"
               placeholder="Nombres" required>
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Correo Electrónico</label>
        <input type="email" name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $apoderado->email ?? '') }}"
               placeholder="correo@ejemplo.com">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="es_principal"
                   id="es_principal" value="1"
                   {{ old('es_principal', $apoderado->es_principal ?? true) ? 'checked':'' }}>
            <label class="form-check-label fw-semibold" for="es_principal">
                Apoderado principal
            </label>
            <div class="form-text">El principal recibe las notificaciones y comunicados.</div>
        </div>
    </div>

</div>