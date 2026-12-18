{{-- Partial compartido: alumnos/create y alumnos/edit --}}
<div class="row g-3">

    {{-- Código alumno (solo lectura en edición) --}}
    @isset($alumno)
    <div class="col-md-4">
        <label class="form-label fw-semibold">Código de Alumno</label>
        <input type="text" class="form-control bg-light"
               value="{{ $alumno->codigo_alumno }}" readonly>
        <div class="form-text">Generado automáticamente. No editable.</div>
    </div>
    @else
    <div class="col-md-4">
        <label class="form-label fw-semibold">Código de Alumno</label>
        <input type="text" class="form-control bg-light"
               value="{{ $codigoSugerido }}" readonly>
        
    </div>
    @endisset

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="dni">DNI</label>
        <input type="text" id="dni" name="dni" maxlength="8"
               class="form-control @error('dni') is-invalid @enderror"
               value="{{ old('dni', $alumno->dni ?? '') }}"
               >
        
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="genero">
            Género <span class="text-danger">*</span>
        </label>
        <select id="genero" name="genero"
                class="form-select @error('genero') is-invalid @enderror" required>
            <option value="">-- Seleccionar --</option>
            <option value="M" {{ old('genero', $alumno->genero ?? '') === 'M' ? 'selected':'' }}>♂ Masculino</option>
            <option value="F" {{ old('genero', $alumno->genero ?? '') === 'F' ? 'selected':'' }}>♀ Femenino</option>
        </select>
        @error('genero') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="apellidos">
            Apellidos <span class="text-danger">*</span>
        </label>
        <input type="text" id="apellidos" name="apellidos"
               class="form-control @error('apellidos') is-invalid @enderror"
               value="{{ old('apellidos', $alumno->apellidos ?? '') }}"
                required>
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="nombres">
            Nombres <span class="text-danger">*</span>
        </label>
        <input type="text" id="nombres" name="nombres"
               class="form-control @error('nombres') is-invalid @enderror"
               value="{{ old('nombres', $alumno->nombres ?? '') }}"
                required>
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="fecha_nacimiento">Fecha de Nacimiento</label>
        <input type="text" id="fecha_nacimiento" name="fecha_nacimiento"
               class="form-control @error('fecha_nacimiento') is-invalid @enderror"
               value="{{ old('fecha_nacimiento', isset($alumno) && $alumno->fecha_nacimiento ? $alumno->fecha_nacimiento->format('Y-m-d') : '') }}"
               >
        @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="telefono_casa">Teléfono Casa</label>
        <input type="text" id="telefono_casa" name="telefono_casa"
               class="form-control @error('telefono_casa') is-invalid @enderror"
               value="{{ old('telefono_casa', $alumno->telefono_casa ?? '') }}">
        @error('telefono_casa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold" for="status">Estado</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active"   {{ old('status', $alumno->status ?? 'active') === 'active'   ? 'selected':'' }}>✅ Activo</option>
            <option value="inactive" {{ old('status', $alumno->status ?? 'active') === 'inactive' ? 'selected':'' }}>❌ Inactivo</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold" for="direccion">Dirección</label>
        <textarea id="direccion" name="direccion" rows="2"
                  class="form-control @error('direccion') is-invalid @enderror"
                  >{{ old('direccion', $alumno->direccion ?? '') }}</textarea>
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

</div>

@push('scripts')
<script>
    flatpickr('#fecha_nacimiento', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        maxDate: 'today',
    });
</script>
@endpush