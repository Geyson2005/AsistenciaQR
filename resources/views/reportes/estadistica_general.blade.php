@extends('layouts.app')
@section('title','R11 — Estadística General')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Estadística General</li>
@endsection

@section('page_title','Estadística General')
@section('page_subtitle','Resumen completo del año lectivo activo')

@section('page_actions')
    <a href="{{ route('reportes.estadistica.general.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.estadistica.general.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
@endsection

@section('content')
@if(!empty($resumen))
    <!-- Tarjetas resumen -->
    <div class="row g-3 mb-4">
        <div class="col">
            <div class="card text-center border-success">
                <div class="card-body py-3">
                    <i class="fas fa-user-graduate fa-2x text-success mb-2"></i>
                    <div style="font-size:1.6rem;font-weight:700;">{{ $resumen['alumnos'] }}</div>
                    <div style="font-size:.85rem;color:#6c757d;">Alumnos</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card text-center border-primary">
                <div class="card-body py-3">
                    <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                    <div style="font-size:1.6rem;font-weight:700;">{{ $resumen['asistencia'] }}%</div>
                    <div style="font-size:.85rem;color:#6c757d;">Asistencia</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card text-center border-danger">
                <div class="card-body py-3">
                    <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                    <div style="font-size:1.6rem;font-weight:700;">{{ $resumen['incidencias'] }}</div>
                    <div style="font-size:.85rem;color:#6c757d;">Incidencias</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico general -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <div style="max-width:300px; margin:0 auto;">
                <canvas id="graficoGeneral"></canvas>
            </div>
            <div class="mt-3 text-muted text-center">
                <small>
                    Año lectivo activo: {{ $anioActivo->nombre }} — 
                    Total alumnos: {{ $resumen['alumnos'] }}, 
                    Asistencia promedio: {{ $resumen['asistencia'] }}%, 
                    Incidencias: {{ $resumen['incidencias'] }}
                </small>
            </div>
        </div>
    </div>

    <!-- Distribución por género -->
    <div class="card mb-4">
        <div class="card-header">Distribución por Género</div>
        <div class="card-body">
            <ul>
                @foreach($porGenero as $genero=>$total)
                    <li>{{ ucfirst($genero) }}: {{ $total }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Distribución por grado -->
    <div class="card mb-4">
        <div class="card-header">Distribución por Grado</div>
        <div class="card-body">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Grado</th>
                        <th>Nivel</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($porGrado as $fila)
                        <tr>
                            <td>{{ $fila->nombre }}</td>
                            <td>{{ $fila->nivel }}</td>
                            <td>{{ $fila->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Incidencias por tipo -->
    <div class="card mb-4">
        <div class="card-header">Incidencias por Tipo</div>
        <div class="card-body">
            <ul>
                @foreach($incidenciasMes as $tipo=>$total)
                    <li>{{ ucfirst($tipo) }}: {{ $total }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@else
    <div class="alert alert-info">No se encontraron datos para la estadística general.</div>
@endif
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('graficoGeneral'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($resumen ?? [])) !!},
            datasets: [{
                data: {!! json_encode(array_values($resumen ?? [])) !!},
                backgroundColor: ['#4caf50','#2196f3','#f44336']
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush