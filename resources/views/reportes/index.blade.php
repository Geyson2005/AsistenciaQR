@extends('layouts.app')
@section('title','Reportes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Reportes</li>
@endsection
@section('page_header') @endsection
@section('page_title','Centro de Reportes')
@section('page_subtitle','Genera reportes en PDF y Excel de asistencia e incidencias')

@section('content')

@if(!$anioActivo)
    <div class="alert alert-warning">
        <i class="fas fa-triangle-exclamation me-2"></i>
        No hay año lectivo activo. Los reportes requieren un año lectivo activo.
    </div>
@endif

{{-- ── REPORTES DE ASISTENCIA ─────────────────────────────────── --}}
<h6 class="fw-bold text-azul mb-3 mt-2">
    <i class="fas fa-clipboard-check me-2"></i>Reportes de Asistencia
</h6>
<div class="row g-3 mb-4">

    @php
    $reportesAsistencia = [
        ['titulo'=>'Asistencia Diaria','sub'=>'Lista completa de una sección por fecha','icono'=>'fa-calendar-day','color'=>'#1a3a6b','ruta'=>'asistencia.diaria'],
        ['titulo'=>'Kardex de Alumno','sub'=>'Asistencia mensual individual (grilla)','icono'=>'fa-user-clock','color'=>'#2b5fad','ruta'=>'asistencia.alumno'],
        ['titulo'=>'Asistencia Mensual Sección','sub'=>'Grilla completa por sección y mes','icono'=>'fa-table-cells','color'=>'#0891b2','ruta'=>'asistencia.seccion.mensual'],
        ['titulo'=>'Asistencia por Período','sub'=>'Resumen por alumno en rango de fechas','icono'=>'fa-chart-simple','color'=>'#0369a1','ruta'=>'asistencia.periodo'],
        ['titulo'=>'Faltas Frecuentes','sub'=>'Alumnos con más de N faltas + apoderado','icono'=>'fa-user-xmark','color'=>'#dc3545','ruta'=>'faltas.frecuentes'],
    ];
    @endphp

    @foreach($reportesAsistencia as $r)
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm" style="border-left:4px solid {{ $r['color'] }}!important;transition:transform .15s;">
            <div class="card-body p-3">
                <div class="d-flex align-items-start gap-3">
                    <div style="width:42px;height:42px;background:{{ $r['color'] }}18;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas {{ $r['icono'] }}" style="color:{{ $r['color'] }};font-size:1rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:.88rem;color:#1e293b;">{{ $r['titulo'] }}</div>
                        <div style="font-size:.75rem;color:#9ca3af;">{{ $r['sub'] }}</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('reportes.'.$r['ruta']) }}"
                   class="btn btn-sm w-100"
                   style="background:{{ $r['color'] }};color:#fff;font-size:.78rem;">
                    <i class="fas fa-arrow-right me-1"></i> Abrir Reporte
                </a>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- ── REPORTES DE INCIDENCIAS ─────────────────────────────────── --}}
<h6 class="fw-bold text-azul mb-3 mt-2">
    <i class="fas fa-triangle-exclamation me-2"></i>Reportes de Incidencias
</h6>
<div class="row g-3 mb-4">

    @php
    $reportesIncidencias = [
        ['titulo'=>'Incidencias por Alumno','sub'=>'Historial completo de un alumno','icono'=>'fa-user-shield','color'=>'#f59e0b','ruta'=>'incidencias.alumno'],
        ['titulo'=>'Incidencias por Sección','sub'=>'Lista filtrable por sección y período','icono'=>'fa-layer-group','color'=>'#ef4444','ruta'=>'incidencias.seccion'],
        ['titulo'=>'Estadística de Incidencias','sub'=>'Totales por tipo y gravedad con gráficos','icono'=>'fa-chart-pie','color'=>'#8b5cf6','ruta'=>'incidencias.estadistica'],
        ['titulo'=>'Ranking de Incidencias','sub'=>'Top 20 alumnos con más incidencias','icono'=>'fa-ranking-star','color'=>'#dc2626','ruta'=>'incidencias.ranking'],
    ];
    @endphp

    @foreach($reportesIncidencias as $r)
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm" style="border-left:4px solid {{ $r['color'] }}!important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-start gap-3">
                    <div style="width:42px;height:42px;background:{{ $r['color'] }}18;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas {{ $r['icono'] }}" style="color:{{ $r['color'] }};font-size:1rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:.88rem;color:#1e293b;">{{ $r['titulo'] }}</div>
                        <div style="font-size:.75rem;color:#9ca3af;">{{ $r['sub'] }}</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                <a href="{{ route('reportes.'.$r['ruta']) }}"
                   class="btn btn-sm w-100"
                   style="background:{{ $r['color'] }};color:#fff;font-size:.78rem;">
                    <i class="fas fa-arrow-right me-1"></i> Abrir Reporte
                </a>
            </div>
        </div>
    </div>
    @endforeach

</div>


@endsection