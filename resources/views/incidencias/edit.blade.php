@extends('layouts.app')
@section('title','Editar Incidencia')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('incidencias.index') }}">Incidencias</a></li>
    <li class="breadcrumb-item"><a href="{{ route('incidencias.show', $incidencia) }}">Detalle</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Incidencia')
@section('page_subtitle', $incidencia->titulo)

@section('content')
<form action="{{ route('incidencias.update', $incidencia) }}" method="POST">
@csrf @method('PUT')
<div class="row g-4">

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-pencil me-2 text-azul"></i>Datos de la Incidencia
            </div>
            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alumno <span class="text-danger">*</span></label>
                    <select name="alumno_id"
                            class="form-select select2 @error('alumno_id') is-invalid @enderror"
                            required>
                        @foreach($alumnos as $a)
                            <option value="{{ $a->id }}"
                                {{ old('alumno_id', $incidencia->alumno_id) == $a->id ? 'selected':'' }}>
                                {{ $a->apellidos }}, {{ $a->nombres }} ({{ $a->codigo_alumno }})
                            </option>
                        @endforeach
                    </select>
                    @error('alumno_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Tipo --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        @php
                            $tipos = [
                                'comportamiento'=>['emoji'=>'😠','label'=>'Comportamiento'],
                                'academico'     =>['emoji'=>'📚','label'=>'Académico'],
                                'disciplina'    =>['emoji'=>'🚫','label'=>'Disciplina'],
                                'logro'         =>['emoji'=>'🌟','label'=>'Logro'],
                                'otro'          =>['emoji'=>'📌','label'=>'Otro'],
                            ];
                        @endphp
                        @foreach($tipos as $val => $t)
                        <div class="col">
                            <input type="radio" class="btn-check" name="tipo"
                                   id="tipo-{{ $val }}" value="{{ $val }}"
                                   {{ old('tipo', $incidencia->tipo) === $val ? 'checked':'' }}>
                            <label class="btn btn-outline-secondary w-100"
                                   for="tipo-{{ $val }}" style="font-size:.78rem;padding:8px 4px;">
                                <div style="font-size:1.2rem;">{{ $t['emoji'] }}</div>
                                {{ $t['label'] }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
                    <input type="text" name="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $incidencia->titulo) }}"
                           maxlength="200" required>
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
                    <textarea name="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              rows="4" required>{{ old('descripcion', $incidencia->descripcion) }}</textarea>
                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-sliders me-2 text-azul"></i>Detalles
            </div>
            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gravedad <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach(['leve'=>['success','🟢 Leve'],'moderado'=>['warning','🟡 Moderado'],'grave'=>['danger','🔴 Grave'],'logro'=>['primary','⭐ Logro']] as $val => [$color, $label])
                        <div>
                            <input type="radio" class="btn-check" name="nivel_gravedad"
                                   id="grav-e-{{ $val }}" value="{{ $val }}"
                                   {{ old('nivel_gravedad', $incidencia->nivel_gravedad) === $val ? 'checked':'' }}>
                            <label class="btn btn-outline-{{ $color }} btn-sm"
                                   for="grav-e-{{ $val }}" style="font-size:.75rem;">
                                {{ $label }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Fecha <span class="text-danger">*</span></label>
                    <input type="text" name="fecha_incidencia" id="fecha_edit"
                           class="form-control"
                           value="{{ old('fecha_incidencia', $incidencia->fecha_incidencia->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Hora</label>
                    <input type="text" name="hora_incidencia" id="hora_edit"
                           class="form-control"
                           value="{{ old('hora_incidencia', $incidencia->hora_incidencia ? \Carbon\Carbon::parse($incidencia->hora_incidencia)->format('H:i') : '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Sección</label>
                    <select name="seccion_id" class="form-select select2">
                        <option value="">-- Auto-detectada --</option>
                        @foreach($secciones as $s)
                            <option value="{{ $s->id }}"
                                {{ old('seccion_id', $incidencia->seccion_id) == $s->id ? 'selected':'' }}>
                                {{ $s->grado->nombre }} "{{ $s->nombre }}"
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox"
                           name="es_visible_padre" id="visible_edit" value="1"
                           {{ old('es_visible_padre', $incidencia->es_visible_padre) ? 'checked':'' }}>
                    <label class="form-check-label fw-semibold" for="visible_edit">
                        Visible para el padre
                    </label>
                </div>

            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('incidencias.show', $incidencia) }}"
               class="btn btn-outline-secondary flex-fill">Cancelar</a>
            <button type="submit" class="btn btn-azul flex-fill">
                <i class="fas fa-floppy-disk me-1"></i> Guardar
            </button>
        </div>
    </div>

</div>
</form>
@endsection

@push('scripts')
<script>
    flatpickr('#fecha_edit', { dateFormat:'Y-m-d', altInput:true, altFormat:'d/m/Y' });
    flatpickr('#hora_edit',  { enableTime:true, noCalendar:true, dateFormat:'H:i', time_24hr:true });
</script>
@endpush