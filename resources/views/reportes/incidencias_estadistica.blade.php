@extends('layouts.app')
@section('title','R10 — Estadística de Incidencias')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Estadística de Incidencias</li>
@endsection
@section('page_title','Estadística de Incidencias')
@section('page_subtitle','Totales por tipo y gravedad con gráficos')
@section('page_actions')
    @if(!empty($estadisticas))
    <a href="{{ route('reportes.incidencias.estadistica.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.incidencias.estadistica.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
@if(!empty($estadisticas))
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header">Por Tipo</div>
            <div class="card-body">
                <ul>
                    @foreach($estadisticas['tipos'] as $tipo=>$total)
                        <li>{{ ucfirst($tipo) }}: {{ $total }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header">Por Gravedad</div>
            <div class="card-body">
                <ul>
                    @foreach($estadisticas['nivel_gravedad'] as $nivel=>$total)
                        <li>{{ ucfirst($nivel) }}: {{ $total }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <canvas id="graficoIncidencias"></canvas>
    </div>
</div>
@else
    <div class="alert alert-info">No se encontraron datos de incidencias para mostrar estadísticas.</div>
@endif
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('graficoIncidencias'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($estadisticas['tipos'] ?? [])) !!},
            datasets: [{
                label: 'Incidencias',
                data: {!! json_encode(array_values($estadisticas['tipos'] ?? [])) !!},
                backgroundColor: 'rgba(147, 0, 0, 0.6)'
            }]
        }
    });
</script>
@endpush