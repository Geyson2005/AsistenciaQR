@extends('layouts.app')
@section('title','R12 — Comparativo Mensual de Asistencia')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reportes.index') }}">Reportes</a></li>
    <li class="breadcrumb-item active">Comparativo Mensual</li>
@endsection
@section('page_title','Comparativo Mensual de Asistencia')
@section('page_subtitle','Evolución de la asistencia mes a mes')
@section('page_actions')
    @if(!empty($comparativo))
    <a href="{{ route('reportes.comparativo.asistencia.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger">
        <i class="fas fa-file-pdf me-1"></i> PDF
    </a>
    <a href="{{ route('reportes.comparativo.asistencia.excel', request()->all()) }}" class="btn btn-sm btn-success">
        <i class="fas fa-file-excel me-1"></i> Excel
    </a>
    @endif
@endsection

@section('content')
@if(!empty($comparativo))
<div class="card">
    <div class="card-body">
        <canvas id="graficoComparativo"></canvas>
    </div>
</div>
<table class="table table-bordered mt-3">
    <thead>
        <tr><th>Mes</th><th>Asistencia (%)</th></tr>
    </thead>
    <tbody>
        @foreach($comparativo as $mes=>$pct)
        <tr>
            <td>{{ $mes }}</td>
            <td>{{ $pct }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <div class="alert alert-info">No se encontraron datos para el comparativo mensual.</div>
@endif
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('graficoComparativo'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($comparativo ?? [])) !!},
            datasets: [{
                label: 'Asistencia (%)',
                data: {!! json_encode(array_values($comparativo ?? [])) !!},
                borderColor: 'rgba(33,150,243,1)',
                backgroundColor: 'rgba(33,150,243,0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: { beginAtZero:true, max:100 }
            }
        }
    });
</script>
@endpush