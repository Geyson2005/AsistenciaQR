@extends('layouts.app')
@section('title','Incidencias')
@section('breadcrumb')
    <li class="breadcrumb-item active">Incidencias</li>
@endsection
@section('page_header') @endsection
@section('page_title','Incidencias')
@section('page_subtitle','Registro de comportamiento, disciplina, académico y logros')
@section('page_actions')
    <a href="{{ route('incidencias.create') }}" class="btn btn-azul">
        <i class="fas fa-plus me-1"></i> Nueva Incidencia
    </a>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('incidencias.index') }}"
              class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Alumno</label>
                <select name="alumno_id" class="form-select form-select-sm select2">
                    <option value="">Todos los alumnos</option>
                    @foreach($alumnos as $a)
                        <option value="{{ $a->id }}"
                            {{ request('alumno_id') == $a->id ? 'selected':'' }}>
                            {{ $a->apellidos }}, {{ $a->nombres }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Tipo</label>
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="comportamiento" {{ request('tipo')==='comportamiento' ? 'selected':'' }}>😠 Comportamiento</option>
                    <option value="academico"      {{ request('tipo')==='academico'      ? 'selected':'' }}>📚 Académico</option>
                    <option value="disciplina"     {{ request('tipo')==='disciplina'     ? 'selected':'' }}>🚫 Disciplina</option>
                    <option value="logro"          {{ request('tipo')==='logro'          ? 'selected':'' }}>🌟 Logro</option>
                    <option value="otro"           {{ request('tipo')==='otro'           ? 'selected':'' }}>📌 Otro</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Gravedad</label>
                <select name="nivel_gravedad" class="form-select form-select-sm">
                    <option value="">Todas</option>
                    <option value="leve"     {{ request('nivel_gravedad')==='leve'     ? 'selected':'' }}>🟢 Leve</option>
                    <option value="moderado" {{ request('nivel_gravedad')==='moderado' ? 'selected':'' }}>🟡 Moderado</option>
                    <option value="grave"    {{ request('nivel_gravedad')==='grave'    ? 'selected':'' }}>🔴 Grave</option>
                    <option value="logro"    {{ request('nivel_gravedad')==='logro'    ? 'selected':'' }}>⭐ Logro</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Desde</label>
                <input type="text" name="fecha_desde" id="f_desde"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_desde') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Hasta</label>
                <input type="text" name="fecha_hasta" id="f_hasta"
                       class="form-control form-control-sm"
                       value="{{ request('fecha_hasta') }}" placeholder="dd/mm/aaaa">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-azul btn-sm flex-fill" title="Filtrar">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="{{ route('incidencias.index') }}"
                   class="btn btn-outline-secondary btn-sm" title="Limpiar">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-triangle-exclamation text-azul"></i>
        <span>Listado de Incidencias</span>
        <span class="badge bg-secondary ms-auto">{{ $incidencias->count() }} registros</span>
    </div>
    <div class="card-body p-0">
        @if($incidencias->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron incidencias con los filtros aplicados.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaIncidencias">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Sección</th>
                        <th class="text-center">Tipo</th>
                        <th>Título</th>
                        <th class="text-center">Gravedad</th>
                        <th>Fecha</th>
                        <th>Docente</th>
                        <th class="text-center">Visible Padre</th>
                        <th class="no-export text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($incidencias as $inc)
                    @php
                        $gravColores = [
                            'leve'    => 'success',
                            'moderado'=> 'warning',
                            'grave'   => 'danger',
                            'logro'   => 'primary',
                        ];
                        $tipoIconos = [
                            'comportamiento'=> '',
                            'academico'     => '',
                            'disciplina'    => '',
                            'logro'         => '',
                            'otro'          => '',
                        ];
                        $gravBorder = [
                            'leve'    => '#198754',
                            'moderado'=> '#f59e0b',
                            'grave'   => '#dc3545',
                            'logro'   => '#2b5fad',
                        ];
                    @endphp
                    <tr style="border-left:3px solid {{ $gravBorder[$inc->nivel_gravedad] ?? '#6c757d' }};">
                        <td>
                            <a href="{{ route('alumnos.show', $inc->alumno) }}"
                               class="text-decoration-none fw-semibold"
                               style="font-size:.82rem;color:var(--azul);">
                                {{ $inc->alumno->apellidos }}, {{ $inc->alumno->nombres }}
                            </a>
                            <div style="font-size:.7rem;color:#9ca3af;">
                                {{ $inc->alumno->codigo_alumno }}
                            </div>
                        </td>
                        <td style="font-size:.8rem;">
                            @if($inc->seccion)
                                {{ $inc->seccion->grado->nombre }} "{{ $inc->seccion->nombre }}"
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span title="{{ ucfirst($inc->tipo) }}" style="font-size:1.1rem;">
                                {{ $tipoIconos[$inc->tipo] ?? '📌' }}
                            </span>
                            <div style="font-size:.68rem;color:#6b7280;">{{ ucfirst($inc->tipo) }}</div>
                        </td>
                        <td style="font-size:.82rem;max-width:200px;">
                            <div class="fw-semibold">{{ Str::limit($inc->titulo, 40) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af;">
                                {{ Str::limit($inc->descripcion, 50) }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $gravColores[$inc->nivel_gravedad] ?? 'secondary' }}">
                                {{ ucfirst($inc->nivel_gravedad) }}
                            </span>
                        </td>
                        <td style="font-size:.8rem;">
                            {{ $inc->fecha_incidencia->format('d/m/Y') }}
                            @if($inc->hora_incidencia)
                                <div style="font-size:.7rem;color:#9ca3af;">
                                    {{ \Carbon\Carbon::parse($inc->hora_incidencia)->format('h:i A') }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size:.78rem;">
                            {{ $inc->docente?->apellidos }}, {{ $inc->docente?->nombres }}
                        </td>
                        <td class="text-center">
                            <form method="POST"
                                  action="{{ route('incidencias.toggle.visibilidad', $inc) }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-xs border-0 bg-transparent"
                                        title="{{ $inc->es_visible_padre ? 'Visible para padre — clic para ocultar' : 'Oculto para padre — clic para mostrar' }}">
                                    @if($inc->es_visible_padre)
                                        <i class="fas fa-eye text-success fa-lg"></i>
                                    @else
                                        <i class="fas fa-eye-slash text-muted fa-lg"></i>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="no-export text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('incidencias.show', $inc) }}"
                                   class="btn btn-sm btn-outline-info" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('incidencias.edit', $inc) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('incidencias.destroy', $inc) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Eliminar"
                                            onclick="confirmDelete(this.closest('form'))">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('#tablaIncidencias').DataTable({
        order: [[5, 'desc']],
    });
    flatpickr('#f_desde', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
    flatpickr('#f_hasta', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
</script>
@endpush