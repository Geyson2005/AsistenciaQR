<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Asistencias') — {{ config('app.name') }}</title>

    {{-- Google Fonts: Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    {{-- Bootstrap 5.3.2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    {{-- Select2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    {{-- Flatpickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ─── Variables de color ─────────────────────────────────────── */
        :root {
            --azul:       #1a3a6b;
            --azul-claro: #2b5fad;
            --azul-hover: #153060;
            --sidebar-w:  265px;
            --topbar-h:   62px;
        }

        /* ─── Reset / Base ───────────────────────────────────────────── */
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            color: #2d3436;
            font-size: 0.875rem;
        }

        /* ─── SIDEBAR ────────────────────────────────────────────────── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--azul);
            overflow-y: auto;
            overflow-x: hidden;
            transition: width 0.25s ease;
            z-index: 1050;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.15) transparent;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 4px; }

        /* Logo/brand del sidebar */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
        }
        .sidebar-brand img { width: 38px; height: 38px; object-fit: contain; border-radius: 6px; }
        .sidebar-brand .brand-name {
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            line-height: 1.2;
            letter-spacing: .3px;
        }
        .sidebar-brand .brand-sub {
            color: rgba(255,255,255,.55);
            font-size: .68rem;
        }

        /* Grupo de menú */
        .nav-group-label {
            padding: 14px 20px 4px;
            font-size: .62rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.4);
        }

        /* Items del menú */
        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: rgba(255,255,255,.78);
            text-decoration: none;
            font-size: .82rem;
            font-weight: 400;
            border-left: 3px solid transparent;
            transition: all .18s ease;
        }
        .nav-item-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
            border-left-color: rgba(255,255,255,.4);
        }
        .nav-item-link.active {
            background: rgba(255,255,255,.13);
            color: #fff;
            font-weight: 600;
            border-left-color: #fff;
        }
        .nav-item-link .nav-icon {
            width: 18px;
            text-align: center;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .nav-item-link .nav-badge {
            margin-left: auto;
            background: rgba(255,255,255,.2);
            color: #fff;
            font-size: .6rem;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* Separador */
        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,.1);
            margin: 6px 0;
        }

        /* ─── TOPBAR ─────────────────────────────────────────────────── */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 24px;
            z-index: 1040;
            gap: 14px;
            transition: left .25s ease;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        /* Botón toggle sidebar (mobile) */
        #sidebarToggle {
            background: none;
            border: none;
            color: #6b7280;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background .15s;
        }
        #sidebarToggle:hover { background: #f3f4f6; color: var(--azul); }

        /* Año lectivo badge */
        .topbar-anio-badge {
            background: var(--azul);
            color: #fff;
            font-size: .72rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: .4px;
            white-space: nowrap;
        }
        .topbar-anio-badge.sin-anio {
            background: #dc3545;
        }

        /* Usuario topbar */
        .topbar-user .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #374151;
            font-size: .82rem;
            font-weight: 500;
        }
        .topbar-user .dropdown-toggle::after { display: none; }
        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--azul);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .78rem;
            flex-shrink: 0;
        }
        .user-name { font-weight: 600; line-height: 1.1; }
        .user-role {
            font-size: .68rem;
            color: #9ca3af;
            text-transform: capitalize;
        }

        /* ─── CONTENIDO PRINCIPAL ────────────────────────────────────── */
        #main-content {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
            transition: margin-left .25s ease;
        }
        .content-wrapper { padding: 24px; }

        /* Breadcrumb */
        .breadcrumb-wrapper {
            margin-bottom: 16px;
        }
        .breadcrumb {
            font-size: .78rem;
            margin: 0;
            padding: 0;
            background: none;
        }
        .breadcrumb-item + .breadcrumb-item::before { color: #9ca3af; }
        .breadcrumb-item a { color: var(--azul); text-decoration: none; }
        .breadcrumb-item.active { color: #6b7280; }

        /* Page header */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--azul);
            margin: 0;
        }
        .page-subtitle {
            font-size: .78rem;
            color: #6b7280;
            margin: 2px 0 0;
        }

        /* ─── CARDS ──────────────────────────────────────────────────── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f2f5;
            font-weight: 600;
            font-size: .85rem;
            padding: 14px 20px;
            border-radius: 12px 12px 0 0 !important;
        }

        /* Stat cards del dashboard */
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            right: -15px; bottom: -20px;
        }
        .stat-card .stat-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 12px;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-card .stat-label {
            font-size: .75rem;
            opacity: .85;
            margin-top: 4px;
        }
        .stat-card.bg-azul     { background: linear-gradient(135deg, #1a3a6b, #2b5fad); }
        .stat-card.bg-verde    { background: linear-gradient(135deg, #1a7a4a, #198754); }
        .stat-card.bg-rojo     { background: linear-gradient(135deg, #991b1b, #dc3545); }
        .stat-card.bg-naranja  { background: linear-gradient(135deg, #92400e, #f59e0b); }

        /* ─── TABLAS ─────────────────────────────────────────────────── */
        .table { font-size: .82rem; }
        .table thead th {
            background: var(--azul);
            color: #fff;
            font-weight: 600;
            font-size: .78rem;
            border: none;
            white-space: nowrap;
            padding: 10px 14px;
        }
        .table tbody td { padding: 9px 14px; vertical-align: middle; }
        .table-hover tbody tr:hover { background: #f0f4ff; }

        /* DataTables override */
        div.dataTables_wrapper div.dataTables_filter label { font-size: .8rem; }
        div.dataTables_wrapper div.dataTables_length label { font-size: .8rem; }
        div.dataTables_wrapper div.dataTables_info { font-size: .78rem; color: #6b7280; }

        /* ─── BADGES ─────────────────────────────────────────────────── */
        .badge-estado { font-size: .7rem; padding: 4px 8px; border-radius: 6px; font-weight: 600; }

        /* ─── MÓVIL ──────────────────────────────────────────────────── */
        @media (max-width: 991px) {
            #sidebar {
                width: 0;
                overflow: hidden;
            }
            #sidebar.show { width: var(--sidebar-w); }
            #topbar { left: 0; }
            #main-content { margin-left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed; inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 1045;
            }
            .sidebar-overlay.show { display: block; }
        }

        /* ─── UTILIDADES ─────────────────────────────────────────────── */
        .text-azul { color: var(--azul) !important; }
        .btn-azul { background: var(--azul); color: #fff; border: none; }
        .btn-azul:hover { background: var(--azul-hover); color: #fff; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ░░░ OVERLAY MOBILE ░░░ --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ░░░ SIDEBAR ░░░ --}}
<nav id="sidebar">
    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        @php $config = \App\Models\Configuracion::first(); @endphp
        @if($config && $config->logo_path)
            <img src="{{ asset('storage/' . $config->logo_path) }}" alt="Logo">
        @else
            <div style="width:38px;height:38px;background:rgba(255,255,255,.15);border-radius:6px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-school" style="color:#fff;font-size:1rem;"></i>
            </div>
        @endif
        <div>
            <div class="brand-name">{{ $config->nombre_colegio ?? config('app.name') }}</div>
            <div class="brand-sub">Sistema Escolar</div>
        </div>
    </a>

    
    {{-- PRINCIPAL --}}
    <div class="nav-group-label">Principal</div>
    <a href="{{ route('dashboard') }}"
       class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-home"></i></span>
        Dashboard
    </a>

    {{-- ASISTENCIA --}}
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Asistencia</div>
    <a href="{{ route('asistencia.registrar') }}"
       class="nav-item-link {{ request()->routeIs('asistencia.registrar') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-camera"></i></span>
        Registrar Asistencia
    </a>
    <a href="{{ route('asistencia.ver') }}"
       class="nav-item-link {{ request()->routeIs('asistencia.ver') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span>
        Ver Asistencias
    </a>
    <a href="{{ route('asistencia.manual') }}"
       class="nav-item-link {{ request()->routeIs('asistencia.manual') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-pencil-alt"></i></span>
        Asistencia Manual
    </a>

    {{-- INCIDENCIAS --}}
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Incidencias</div>
    <a href="{{ route('incidencias.create') }}"
       class="nav-item-link {{ request()->routeIs('incidencias.create') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-triangle-exclamation"></i></span>
        Registrar Incidencia
    </a>
    <a href="{{ route('incidencias.index') }}"
       class="nav-item-link {{ request()->routeIs('incidencias.index') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
        Ver Incidencias
    </a>

    {{-- ALUMNOS --}}
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Alumnos</div>
    <a href="{{ route('alumnos.index') }}"
       class="nav-item-link {{ request()->routeIs('alumnos.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-user-graduate"></i></span>
        Alumnos
    </a>
    <a href="{{ route('apoderados.index') }}"
       class="nav-item-link {{ request()->routeIs('apoderados.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-users"></i></span>
        Apoderados
    </a>
    <a href="{{ route('matriculas.index') }}"
       class="nav-item-link {{ request()->routeIs('matriculas.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-file-signature"></i></span>
        Matrículas
    </a>

    {{-- ACADÉMICO --}}
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Académico</div>
    <a href="{{ route('grados.index') }}"
       class="nav-item-link {{ request()->routeIs('grados.*') || request()->routeIs('secciones.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-school"></i></span>
        Grados
    </a>
    <a href="{{ route('secciones.index') }}"
       class="nav-item-link {{ request()->routeIs('grados.*') || request()->routeIs('secciones.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-layer-group"></i></span>
        Secciones
    </a>

    <a href="{{ route('horarios.index') }}"
       class="nav-item-link {{ request()->routeIs('horarios.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-calendar-days"></i></span>
        Horarios
    </a>
    <a href="{{ route('comunicados.index') }}"
       class="nav-item-link {{ request()->routeIs('comunicados.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-envelope"></i></span>
        Comunicados
    </a>

    {{-- GESTIÓN (solo admin) --}}
    @if(auth()->user()->role === 'admin')
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Gestión</div>
    <a href="{{ route('docentes.index') }}"
       class="nav-item-link {{ request()->routeIs('docentes.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-chalkboard-user"></i></span>
        Docentes
    </a>
    <a href="{{ route('usuarios.index') }}"
       class="nav-item-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-user-cog"></i></span>
        Usuarios
    </a>
    <a href="{{ route('anios-lectivos.index') }}"
       class="nav-item-link {{ request()->routeIs('anios-lectivos.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-calendar-check"></i></span>
        Años Lectivos
    </a>
    <a href="{{ route('configuracion.edit') }}"
       class="nav-item-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-gear"></i></span>
        Configuración
    </a>
    @endif

    {{-- REPORTES --}}
    <div class="sidebar-divider"></div>
    <div class="nav-group-label">Reportes</div>
    <a href="{{ route('reportes.index') }}"
       class="nav-item-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
        Reportes
    </a>

    <div style="height:24px;"></div>
</nav>

{{-- ░░░ TOPBAR ░░░ --}}
<header id="topbar">
    {{-- Toggle sidebar --}}
    <button id="sidebarToggle" title="Menú">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Año lectivo badge --}}
    @php
        $anioActivo = $anioActivo ?? \App\Models\AnioLectivo::where('estado','activo')->first();
    @endphp
    @if($anioActivo)
        <span class="topbar-anio-badge">
            <i class="fas fa-graduation-cap me-1"></i>
            {{ $anioActivo->nombre }} — Activo
        </span>
    @else
        <span class="topbar-anio-badge sin-anio">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Sin año activo
        </span>
    @endif

    {{-- Spacer --}}
    <div class="flex-grow-1"></div>

    {{-- Usuario dropdown --}}
    <div class="topbar-user dropdown">
        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="d-none d-md-block">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }}</div>
            </div>
            <i class="fas fa-chevron-down ms-1 d-none d-md-block" style="font-size:.65rem;color:#9ca3af;"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size:.82rem;min-width:180px;">
            
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-right-from-bracket me-2"></i> Cerrar Sesión
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>

{{-- ░░░ CONTENIDO PRINCIPAL ░░░ --}}
<main id="main-content">
    <div class="content-wrapper">

        {{-- Breadcrumb --}}
        @hasSection('breadcrumb')
        <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
                    </li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        @endif

        {{-- Page Header --}}
       {{-- Page Header --}}
<div class="page-header">
    <div>
        <h1 class="page-title">@yield('page_title')</h1>
        <p class="page-subtitle">@yield('page_subtitle')</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @yield('page_actions')
    </div>
</div>

        {{-- Alertas flash --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-circle-xmark"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="fas fa-triangle-exclamation"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Contenido de la página --}}
        @yield('content')
    </div>
</main>

{{-- ─── SCRIPTS ──────────────────────────────────────────────────────── --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // ── CSRF para AJAX ─────────────────────────────────────────────────
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ── Toggle sidebar mobile ──────────────────────────────────────────
    $('#sidebarToggle').on('click', function () {
        $('#sidebar').toggleClass('show');
        $('#sidebarOverlay').toggleClass('show');
    });
    $('#sidebarOverlay').on('click', function () {
        $('#sidebar').removeClass('show');
        $(this).removeClass('show');
    });

    // ── DataTables configuración global ───────────────────────────────
    $.extend(true, $.fn.dataTable.defaults, {
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
        },
        pageLength: 15,
        responsive: true,
        dom: "<'row mb-2'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'Bf>>" +
             "<'row'<'col-12'tr>>" +
             "<'row mt-2'<'col-sm-5'i><'col-sm-7 d-flex justify-content-end'p>>",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel me-1"></i> Excel',
                className: 'btn btn-sm btn-success',
                exportOptions: { columns: ':not(.no-export)' }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                className: 'btn btn-sm btn-danger',
                exportOptions: { columns: ':not(.no-export)' }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print me-1"></i> Imprimir',
                className: 'btn btn-sm btn-secondary',
                exportOptions: { columns: ':not(.no-export)' }
            }
        ]
    });

    // ── Flatpickr locale global ────────────────────────────────────────
    flatpickr.localize(flatpickr.l10ns.es);

    // ── SweetAlert2 config global ──────────────────────────────────────
    window.confirmDelete = function(form) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            borderRadius: '12px',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    };

    // ── Select2 inicialización global (clases .select2) ───────────────
    $(document).ready(function () {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
        });
    });
</script>

@stack('scripts')
</body>
</html>