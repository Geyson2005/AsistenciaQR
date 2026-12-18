@extends('layouts.app')
@section('title','Resumen Mensual')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('asistencia.ver') }}">Asistencias</a></li>
    <li class="breadcrumb-item active">Resumen Mensual</li>
@endsection
@section('page_header') @endsection
@section('page_title','Resumen Mensual de Asistencia')
@section('page_subtitle','Vista grilla por sección y mes')
@section('page_actions')
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-print me-1"></i> Imprimir
    </button>
@endsection

@section('content')

{{-- Filtros --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('asistencia.resumen.mensual') }}"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Sección</label>
                <select name="seccion_id" class="form-select select2">
                    <option value="">-- Seleccionar sección --</option>
                    @foreach($secciones as $s)
                        <option value="{{ $s->id }}" {{ $seccionId == $s->id ? 'selected':'' }}>
                            {{ $s->grado->nombre }} "{{ $s->nombre }}" — {{ ucfirst($s->turno) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Mes</label>
                <select name="mes" class="form-select form-select-sm">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $mes == $m ? 'selected':'' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold mb-1" style="font-size:.78rem;">Año</label>
                <select name="anio" class="form-select form-select-sm">
                    @foreach(range(date('Y'), date('Y')-2, -1) as $y)
                        <option value="{{ $y }}" {{ $anio == $y ? 'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-azul btn-sm flex-fill">
                    <i class="fas fa-filter me-1"></i> Ver
                </button>
                <a href="{{ route('asistencia.resumen.mensual') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-xmark"></i>
                </a>
            </div>
        </form>
    </div>
</div>

@if(!$seccionId)
    <div class="text-center py-5 text-muted">
        <i class="fas fa-calendar fa-3x mb-3 opacity-25"></i>
        <p>Selecciona una sección para ver el resumen mensual.</p>
    </div>
@elseif(empty($grilla))
    <div class="alert alert-info">
        <i class="fas fa-circle-info me-2"></i>
        No hay alumnos matriculados en la sección seleccionada o no hay registros para este mes.
    </div>
@else

@php
    // Nombres de días para las columnas
    $nombresDias = [];
    foreach ($diasMes as $dia) {
        $nombresDias[$dia] = \Carbon\Carbon::parse($dia)->isoFormat('D');
    }

    // Colores por estado
    $colores = [
        'presente'    => ['bg' => '#d1fae5', 'color' => '#065f46', 'letra' => 'P'],
        'tardanza'    => ['bg' => '#fef3c7', 'color' => '#92400e', 'letra' => 'T'],
        'falta'       => ['bg' => '#fee2e2', 'color' => '#991b1b', 'letra' => 'F'],
        'justificado' => ['bg' => '#dbeafe', 'color' => '#1e40af', 'letra' => 'J'],
        null          => ['bg' => '#f3f4f6', 'color' => '#9ca3af', 'letra' => '—'],
    ];
@endphp

<div class="card">
    <div class="card-header">
        <i class="fas fa-calendar-days me-2 text-azul"></i>
        @if($seccion)
            {{ $seccion->grado->nombre }} "{{ $seccion->nombre }}"
            — {{ \Carbon\Carbon::create()->month($mes)->isoFormat('MMMM') }} {{ $anio }}
        @endif
    </div>
    <div class="card-body p-0">

        {{-- Leyenda --}}
        <div class="p-3 border-bottom d-flex gap-3 flex-wrap" style="font-size:.75rem;">
            <span><span style="background:#d1fae5;padding:2px 8px;border-radius:4px;font-weight:600;color:#065f46;">P</span> Presente</span>
            <span><span style="background:#fef3c7;padding:2px 8px;border-radius:4px;font-weight:600;color:#92400e;">T</span> Tardanza</span>
            <span><span style="background:#fee2e2;padding:2px 8px;border-radius:4px;font-weight:600;color:#991b1b;">F</span> Falta</span>
            <span><span style="background:#dbeafe;padding:2px 8px;border-radius:4px;font-weight:600;color:#1e40af;">J</span> Justificado</span>
            <span><span style="background:#f3f4f6;padding:2px 8px;border-radius:4px;font-weight:600;color:#9ca3af;">—</span> Sin registro</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered mb-0"
                   style="font-size:.72rem;min-width:900px;">
                <thead>
                    <tr>
                        <th style="min-width:160px;background:var(--azul);color:#fff;position:sticky;left:0;z-index:2;">
                            Alumno
                        </th>
                        @foreach($diasMes as $dia)
                        @php
                            $carbonDia = \Carbon\Carbon::parse($dia);
                            $esSabado  = $carbonDia->isSaturday();
                        @endphp
                        <th class="text-center"
                            style="min-width:32px;width:32px;background:var(--azul);color:#fff;
                                   {{ $esSabado ? 'opacity:.6' : '' }}">
                            <div>{{ $carbonDia->isoFormat('ddd') }}</div>
                            <div>{{ $carbonDia->day }}</div>
                        </th>
                        @endforeach
                        {{-- Totales --}}
                        <th class="text-center" style="background:#0f2a54;color:#fff;min-width:35px;">P</th>
                        <th class="text-center" style="background:#7c5c0a;color:#fff;min-width:35px;">T</th>
                        <th class="text-center" style="background:#7f1d1d;color:#fff;min-width:35px;">F</th>
                        <th class="text-center" style="background:#1e3a8a;color:#fff;min-width:35px;">J</th>
                        <th class="text-center" style="background:#065f46;color:#fff;min-width:45px;">%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grilla as $fila)
                    @php
                        $totalPresentes   = collect($fila['dias'])->filter(fn($e) => $e === 'presente')->count();
                        $totalTardanzas   = collect($fila['dias'])->filter(fn($e) => $e === 'tardanza')->count();
                        $totalFaltas      = collect($fila['dias'])->filter(fn($e) => $e === 'falta')->count();
                        $totalJustificados= collect($fila['dias'])->filter(fn($e) => $e === 'justificado')->count();
                        $totalDias        = count(array_filter($fila['dias'], fn($e) => $e !== null));
                        $pct = $totalDias > 0
                            ? round((($totalPresentes + $totalTardanzas) / $totalDias) * 100)
                            : 0;
                    @endphp
                    <tr>
                        <td style="position:sticky;left:0;background:#fff;z-index:1;font-weight:600;">
                            {{ $fila['alumno']->apellidos }}, {{ $fila['alumno']->nombres }}
                        </td>
                        @foreach($diasMes as $dia)
                        @php
                            $est  = $fila['dias'][$dia] ?? null;
                            $info = $colores[$est] ?? $colores[null];
                        @endphp
                        <td class="text-center"
                            style="background:{{ $info['bg'] }};color:{{ $info['color'] }};font-weight:700;padding:4px 2px;">
                            {{ $info['letra'] }}
                        </td>
                        @endforeach
                        {{-- Totales del alumno --}}
                        <td class="text-center fw-bold" style="background:#f0fdf4;color:#065f46;">{{ $totalPresentes }}</td>
                        <td class="text-center fw-bold" style="background:#fffbeb;color:#92400e;">{{ $totalTardanzas }}</td>
                        <td class="text-center fw-bold" style="background:#fef2f2;color:#991b1b;">{{ $totalFaltas }}</td>
                        <td class="text-center fw-bold" style="background:#eff6ff;color:#1e40af;">{{ $totalJustificados }}</td>
                        <td class="text-center fw-bold"
                            style="background:{{ $pct >= 90 ? '#d1fae5' : ($pct >= 75 ? '#fef3c7' : '#fee2e2') }};
                                   color:{{ $pct >= 90 ? '#065f46' : ($pct >= 75 ? '#92400e' : '#991b1b') }};">
                            {{ $pct }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endif
@endsection

@push('styles')
<style>
@media print {
    #sidebar, #topbar, .page-actions, .btn, form, .breadcrumb-wrapper { display: none !important; }
    #main-content { margin-left: 0 !important; padding-top: 0 !important; }
    .card { box-shadow: none !important; }
    .table-responsive { overflow: visible !important; }
}
</style>
@endpush