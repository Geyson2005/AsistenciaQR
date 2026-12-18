@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('page_header')
@endsection
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Resumen general del sistema — ' . now()->isoFormat('dddd, D [de] MMMM [de] YYYY'))

@section('content')

{{-- ── ALERTA: SIN AÑO LECTIVO ACTIVO ──────────────────────────────── --}}
@if(!$anioActivo)
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert" style="border-radius:12px;border-left:4px solid #f59e0b;">
    <i class="fas fa-triangle-exclamation fa-lg"></i>
    <div>
        <strong>Sin año lectivo activo.</strong>
        El sistema requiere un año lectivo activo para funcionar correctamente.
        <a href="{{ route('anios-lectivos.index') }}" class="alert-link ms-1">Configurar ahora →</a>
    </div>
</div>
@endif

{{-- ── STAT CARDS ───────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-azul">
            <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-value">{{ number_format($totalAlumnos) }}</div>
            <div class="stat-label">Alumnos activos matriculados</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-verde">
            <div class="stat-icon"><i class="fas fa-circle-check"></i></div>
            <div class="stat-value">{{ $asistenciaHoyPct }}%</div>
            <div class="stat-label">Asistencia registrada hoy</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-rojo">
            <div class="stat-icon"><i class="fas fa-triangle-exclamation"></i></div>
            <div class="stat-value">{{ $incidenciasMes }}</div>
            <div class="stat-label">Incidencias registradas este mes</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-naranja">
            <div class="stat-icon"><i class="fas fa-school"></i></div>
            <div class="stat-value">{{ $seccionesActivas }}</div>
            <div class="stat-label">Secciones activas este año</div>
        </div>
    </div>
</div>

{{--
AQUI VAN LOS GRÁFICOS
--}}
{{-- ── TABLAS ───────────────────────────────────────────────────────── --}}
<div class="row g-3">
    {{-- Últimas asistencias de hoy --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clock me-2 text-azul"></i>Últimas Asistencias — Hoy</span>
                <a href="{{ route('asistencia.ver') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;">
                    Ver todas
                </a>
            </div>
            <div class="card-body p-0">
                @if($ultimasAsistencias->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-lg mb-2 opacity-25"></i>
                        <p class="mb-0" style="font-size:.8rem;">No hay asistencias registradas hoy</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Alumno</th>
                                    <th>Sección</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ultimasAsistencias as $a)
                                <tr>
                                    <td>
                                        <div style="font-weight:500;font-size:.8rem;">
                                            {{ $a->alumno->apellidos }}, {{ $a->alumno->nombres }}
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $a->seccion->grado->nombre ?? '' }} "{{ $a->seccion->nombre }}"
                                        </small>
                                    </td>
                                    <td>
                                        <small>{{ $a->hora_registro ? \Carbon\Carbon::parse($a->hora_registro)->format('h:i A') : '—' }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $colores = [
                                                'presente'   => 'success',
                                                'tardanza'   => 'warning',
                                                'falta'      => 'danger',
                                                'justificado'=> 'info',
                                            ];
                                            $etiquetas = [
                                                'presente'   => '✅ Presente',
                                                'tardanza'   => '🟠 Tardanza',
                                                'falta'      => '❌ Falta',
                                                'justificado'=> '🔵 Justificado',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $colores[$a->estado] ?? 'secondary' }} badge-estado">
                                            {{ $etiquetas[$a->estado] ?? ucfirst($a->estado) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Últimas incidencias --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-triangle-exclamation me-2 text-azul"></i>Últimas Incidencias</span>
                <a href="{{ route('incidencias.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;">
                    Ver todas
                </a>
            </div>
            <div class="card-body p-0">
                @if($ultimasIncidencias->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-lg mb-2 opacity-25"></i>
                        <p class="mb-0" style="font-size:.8rem;">Sin incidencias recientes</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($ultimasIncidencias as $inc)
                        @php
                            $gravColores = [
                                'leve'     => '#198754',
                                'moderado' => '#f59e0b',
                                'grave'    => '#dc3545',
                                'logro'    => '#2b5fad',
                            ];
                            $color = $gravColores[$inc->nivel_gravedad] ?? '#6c757d';
                        @endphp
                        <a href="{{ route('incidencias.show', $inc) }}"
                           class="list-group-item list-group-item-action px-3 py-2"
                           style="border-left:3px solid {{ $color }}; font-size:.8rem;">
                            <div class="d-flex justify-content-between">
                                <strong>{{ Str::limit($inc->titulo, 35) }}</strong>
                                <small class="text-muted">{{ $inc->fecha_incidencia->format('d/m') }}</small>
                            </div>
                            <small class="text-muted">
                                {{ $inc->alumno->apellidos }}, {{ $inc->alumno->nombres }}
                            </small>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Datos para gráficos desde PHP ──────────────────────────────────────
const semanaData = @json($semana);
const incidenciasTipo = @json($incidenciasPorTipo);

// ── Gráfico de barras: Asistencia semanal ─────────────────────────────
const ctxSemana = document.getElementById('chartSemana');
if (ctxSemana && semanaData.length) {
    new Chart(ctxSemana, {
        type: 'bar',
        data: {
            labels: semanaData.map(d => d.dia),
            datasets: [
                {
                    label: 'Presentes',
                    data: semanaData.map(d => d.presentes),
                    backgroundColor: '#198754',
                    borderRadius: 6,
                },
                {
                    label: 'Tardanzas',
                    data: semanaData.map(d => d.tardanzas),
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                },
                {
                    label: 'Faltas',
                    data: semanaData.map(d => d.faltas),
                    backgroundColor: '#dc3545',
                    borderRadius: 6,
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { font: { family: 'Poppins', size: 11 }, boxWidth: 12 } },
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Poppins', size: 11 } } },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { family: 'Poppins', size: 11 } }
                }
            }
        }
    });
}

// ── Gráfico de dona: Tipos de incidencias ─────────────────────────────
const ctxInc = document.getElementById('chartIncidencias');
if (ctxInc && Object.keys(incidenciasTipo).length) {
    const etiquetas = {
        comportamiento: 'Comportamiento',
        academico:      'Académico',
        disciplina:     'Disciplina',
        logro:          'Logro',
        otro:           'Otro',
    };
    const colores = {
        comportamiento: '#f59e0b',
        academico:      '#2b5fad',
        disciplina:     '#dc3545',
        logro:          '#198754',
        otro:           '#6c757d',
    };
    const keys = Object.keys(incidenciasTipo);
    new Chart(ctxInc, {
        type: 'doughnut',
        data: {
            labels: keys.map(k => etiquetas[k] || k),
            datasets: [{
                data:            keys.map(k => incidenciasTipo[k]),
                backgroundColor: keys.map(k => colores[k] || '#6c757d'),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { family: 'Poppins', size: 11 }, boxWidth: 12, padding: 10 }
                }
            }
        }
    });
}
</script>
@endpush