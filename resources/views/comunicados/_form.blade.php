{{-- Partial: comunicados/_form.blade.php
     Variables necesarias: $secciones, $grados, $alumnos
     Variable opcional:    $comunicado (para edición)
--}}

<div class="row g-4">

    {{-- ── Columna principal ── --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-envelope me-2 text-azul"></i>Contenido del Comunicado
            </div>
            <div class="card-body p-4">

                {{-- Título --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="titulo">
                        Título <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="titulo" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $comunicado->titulo ?? '') }}"
                           placeholder="Ej: Reunión de padres de familia — Marzo 2026"
                           maxlength="200" required>
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Contenido --}}
                <div class="mb-2">
                    <label class="form-label fw-semibold" for="contenido">
                        Contenido <span class="text-danger">*</span>
                    </label>
                    <textarea id="contenido" name="contenido"
                              class="form-control @error('contenido') is-invalid @enderror"
                              rows="8"
                              placeholder="Escribe el contenido del comunicado..."
                              required>{{ old('contenido', $comunicado->contenido ?? '') }}</textarea>
                    @error('contenido') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">
                        Puedes usar saltos de línea para dar formato al texto.
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── Columna lateral ── --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-sliders me-2 text-azul"></i>Configuración
            </div>
            <div class="card-body p-4">

                {{-- Fecha de publicación --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="fecha_pub">
                        Fecha de Publicación <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="fecha_pub" name="fecha_publicacion"
                           class="form-control @error('fecha_publicacion') is-invalid @enderror"
                           value="{{ old('fecha_publicacion', isset($comunicado) ? $comunicado->fecha_publicacion->format('Y-m-d') : now()->format('Y-m-d')) }}"
                           required>
                    @error('fecha_publicacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Estado activo --}}
                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               name="activo" id="activo" value="1"
                               {{ old('activo', $comunicado->activo ?? true) ? 'checked':'' }}>
                        <label class="form-check-label fw-semibold" for="activo">
                            Publicar inmediatamente
                        </label>
                    </div>
                    <div class="form-text">
                        Si está inactivo, no será visible en la página del padre.
                    </div>
                </div>

                {{-- Dirigido a --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="dirigido_a">
                        Dirigido a <span class="text-danger">*</span>
                    </label>
                    <select id="dirigido_a" name="dirigido_a"
                            class="form-select @error('dirigido_a') is-invalid @enderror"
                            onchange="actualizarDestinatario(this.value)"
                            required>
                        <option value="">-- Seleccionar --</option>
                        <option value="todos"
                            {{ old('dirigido_a', $comunicado->dirigido_a ?? '') === 'todos' ? 'selected':'' }}>
                            📢 Todos
                        </option>
                        <option value="seccion"
                            {{ old('dirigido_a', $comunicado->dirigido_a ?? '') === 'seccion' ? 'selected':'' }}>
                            🏫 Por Sección
                        </option>
                        <option value="grado"
                            {{ old('dirigido_a', $comunicado->dirigido_a ?? '') === 'grado' ? 'selected':'' }}>
                            📚 Por Grado
                        </option>
                        <option value="alumno_especifico"
                            {{ old('dirigido_a', $comunicado->dirigido_a ?? '') === 'alumno_especifico' ? 'selected':'' }}>
                            👤 Alumno específico
                        </option>
                    </select>
                    @error('dirigido_a')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Select Sección --}}
                <div id="campo-seccion" class="mb-3" style="display:none;">
                    <label class="form-label fw-semibold">
                        Sección <span class="text-danger">*</span>
                    </label>
                    <select name="seccion_id"
                            class="form-select select2 @error('seccion_id') is-invalid @enderror">
                        <option value="">-- Seleccionar sección --</option>
                        @foreach($secciones as $s)
                            <option value="{{ $s->id }}"
                                {{ old('seccion_id', $comunicado->seccion_id ?? '') == $s->id ? 'selected':'' }}>
                                {{ $s->grado->nombre }} "{{ $s->nombre }}"
                                — {{ ucfirst($s->turno) }}
                            </option>
                        @endforeach
                    </select>
                    @error('seccion_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Select Grado --}}
                <div id="campo-grado" class="mb-3" style="display:none;">
                    <label class="form-label fw-semibold">
                        Grado <span class="text-danger">*</span>
                    </label>
                    <select name="grado_id"
                            class="form-select select2 @error('grado_id') is-invalid @enderror">
                        <option value="">-- Seleccionar grado --</option>
                        @foreach($grados as $g)
                            <option value="{{ $g->id }}"
                                {{ old('grado_id', $comunicado->grado_id ?? '') == $g->id ? 'selected':'' }}>
                                {{ $g->nombre }} {{ ucfirst($g->nivel) }}
                            </option>
                        @endforeach
                    </select>
                    @error('grado_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Select Alumno --}}
                <div id="campo-alumno" class="mb-3" style="display:none;">
                    <label class="form-label fw-semibold">
                        Alumno <span class="text-danger">*</span>
                    </label>
                    <select name="alumno_id"
                            class="form-select select2 @error('alumno_id') is-invalid @enderror">
                        <option value="">-- Buscar alumno --</option>
                        @foreach($alumnos as $a)
                            <option value="{{ $a->id }}"
                                {{ old('alumno_id', $comunicado->alumno_id ?? '') == $a->id ? 'selected':'' }}>
                                {{ $a->apellidos }}, {{ $a->nombres }}
                                ({{ $a->codigo_alumno }})
                            </option>
                        @endforeach
                    </select>
                    @error('alumno_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Botones --}}
        <div class="d-flex gap-2">
            <a href="{{ route('comunicados.index') }}"
               class="btn btn-outline-secondary flex-fill">
                Cancelar
            </a>
            <button type="submit" class="btn btn-azul flex-fill">
                <i class="fas fa-floppy-disk me-1"></i>
                {{ isset($comunicado) ? 'Guardar Cambios' : 'Publicar' }}
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script>
    // ── Flatpickr para fecha ──────────────────────────────────────
    flatpickr('#fecha_pub', {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
    });

    // ── Mostrar/ocultar campo según destinatario ──────────────────
    function actualizarDestinatario(valor) {
        document.getElementById('campo-seccion').style.display = valor === 'seccion'           ? '' : 'none';
        document.getElementById('campo-grado')  .style.display = valor === 'grado'             ? '' : 'none';
        document.getElementById('campo-alumno') .style.display = valor === 'alumno_especifico' ? '' : 'none';
    }

    // Inicializar al cargar (para el caso de edición con valor ya seleccionado)
    $(document).ready(function () {
        const val = document.getElementById('dirigido_a').value;
        if (val) actualizarDestinatario(val);
    });
</script>
@endpush