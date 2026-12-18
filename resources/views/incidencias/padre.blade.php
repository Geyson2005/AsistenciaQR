<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Seguimiento Escolar — {{ $alumno->nombres }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        :root { --verde: #198754; --azul: #1a3a6b; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            font-size: .875rem;
            padding-bottom: 40px;
        }

        /* Header institucional */
        .inst-header {
            background: linear-gradient(135deg, var(--azul), #2b5fad);
            color: #fff;
            padding: 20px 16px 16px;
            text-align: center;
        }
        .inst-logo {
            width: 56px; height: 56px;
            border-radius: 12px;
            background: #fff;
            padding: 6px;
            object-fit: contain;
            margin-bottom: 8px;
        }
        .inst-nombre {
            font-size: .95rem;
            font-weight: 700;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .inst-sub {
            font-size: .72rem;
            opacity: .75;
            margin-top: 3px;
        }

        /* Card del alumno */
        .alumno-card {
            background: #fff;
            margin: 0 12px;
            border-radius: 16px;
            padding: 16px;
            margin-top: -20px;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .alumno-foto {
            width: 64px; height: 64px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--azul);
            flex-shrink: 0;
        }
        .alumno-foto-placeholder {
            width: 64px; height: 64px;
            border-radius: 12px;
            background: var(--azul);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.4rem; font-weight: 700;
            flex-shrink: 0;
        }
        .alumno-nombre {
            font-size: .95rem;
            font-weight: 700;
            color: var(--azul);
            line-height: 1.2;
        }
        .alumno-seccion {
            font-size: .75rem;
            color: #6b7280;
            margin-top: 3px;
        }

        /* Sección de contenido */
        .content { padding: 16px 12px 0; }

        /* Cards resumen */
        .resumen-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        .resumen-item {
            background: #fff;
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .resumen-valor {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
        }
        .resumen-label {
            font-size: .65rem;
            color: #9ca3af;
            margin-top: 3px;
        }

        /* Sección título */
        .seccion-titulo {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ca3af;
            margin-bottom: 10px;
        }

        /* Card de incidencia */
        .inc-card {
            background: #fff;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            border-left: 4px solid #e5e7eb;
        }
        .inc-card.leve     { border-left-color: #198754; }
        .inc-card.moderado { border-left-color: #f59e0b; }
        .inc-card.grave    { border-left-color: #dc3545; }
        .inc-card.logro    { border-left-color: #2b5fad; }

        .inc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .inc-tipo {
            font-size: .68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #9ca3af;
        }
        .inc-fecha {
            font-size: .7rem;
            color: #9ca3af;
        }
        .inc-titulo {
            font-size: .88rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .inc-descripcion {
            font-size: .78rem;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 6px;
        }
        .inc-docente {
            font-size: .7rem;
            color: #9ca3af;
        }
        .inc-badge {
            font-size: .62rem;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }
        .inc-badge.leve     { background: #d1fae5; color: #065f46; }
        .inc-badge.moderado { background: #fef3c7; color: #92400e; }
        .inc-badge.grave    { background: #fee2e2; color: #991b1b; }
        .inc-badge.logro    { background: #dbeafe; color: #1e40af; }

        /* Comunicados */
        .com-card {
            background: #fff;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .com-titulo {
            font-size: .88rem;
            font-weight: 600;
            color: var(--azul);
            margin-bottom: 4px;
        }
        .com-contenido {
            font-size: .78rem;
            color: #6b7280;
            line-height: 1.5;
        }
        .badge-nuevo {
            background: #dc3545;
            color: #fff;
            font-size: .6rem;
            padding: 2px 7px;
            border-radius: 10px;
            font-weight: 600;
            vertical-align: middle;
        }

        /* Paginación */
        .paginacion { text-align: center; margin-top: 16px; }
        .paginacion .page-link {
            font-size: .78rem;
            color: var(--azul);
            border-radius: 8px;
            margin: 0 2px;
        }

        /* Sin datos */
        .sin-datos {
            text-align: center;
            padding: 32px 16px;
            color: #9ca3af;
        }
        .sin-datos i { font-size: 2rem; opacity: .25; margin-bottom: 10px; }

        /* Footer */
        .page-footer {
            text-align: center;
            margin-top: 24px;
            padding: 0 16px;
            font-size: .7rem;
            color: #9ca3af;
        }
    </style>
</head>
<body>

{{-- HEADER INSTITUCIONAL --}}
<div class="inst-header">
    @if($config->logo_path)
        <img src="{{ asset('storage/'.$config->logo_path) }}"
             class="inst-logo" alt="Logo">
        <br>
    @endif
    <div class="inst-nombre">{{ $config->nombre_colegio }}</div>
    <div class="inst-sub">
        Seguimiento Escolar
        @if($anioActivo) · {{ $anioActivo->nombre }} @endif
    </div>
</div>

{{-- CARD ALUMNO --}}
<div class="alumno-card">
    @if($alumno->foto)
        <img src="{{ asset('storage/'.$alumno->foto) }}"
             class="alumno-foto" alt="Foto alumno">
    @else
        <div class="alumno-foto-placeholder">
            {{ strtoupper(substr($alumno->nombres,0,1).substr($alumno->apellidos,0,1)) }}
        </div>
    @endif
    <div>
        <div class="alumno-nombre">
            {{ $alumno->apellidos }},<br>{{ $alumno->nombres }}
        </div>
        <div class="alumno-seccion">
            @if($matriculaActual)
                {{ $matriculaActual->seccion->grado->nombre }}
                "{{ $matriculaActual->seccion->nombre }}"
                · {{ ucfirst($matriculaActual->seccion->grado->nivel) }}
                · {{ ucfirst($matriculaActual->seccion->turno) }}
            @else
                Sin matrícula activa
            @endif
        </div>
    </div>
</div>

{{-- CONTENIDO --}}
<div class="content">

    {{-- RESUMEN DEL AÑO --}}
    <div class="resumen-grid mt-3">
        <div class="resumen-item">
            <div class="resumen-valor" style="color:#1a3a6b;">
                {{ $resumen['total'] }}
            </div>
            <div class="resumen-label">Incidencias</div>
        </div>
        <div class="resumen-item">
            <div class="resumen-valor" style="color:#198754;">
                {{ $resumen['logros'] }}
            </div>
            <div class="resumen-label">Logros</div>
        </div>
        <div class="resumen-item">
            <div class="resumen-valor" style="color:#dc3545;">
                {{ $resumen['graves'] }}
            </div>
            <div class="resumen-label">Graves</div>
        </div>
    </div>

    {{-- COMUNICADOS --}}
    @if($comunicados->isNotEmpty())
    <div class="seccion-titulo">
        <i class="fas fa-envelope me-1"></i> Comunicados
    </div>
    @foreach($comunicados as $com)
    <div class="com-card">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <div class="com-titulo">
                {{ $com->titulo }}
                @if($com->esNuevo())
                    <span class="badge-nuevo">NUEVO</span>
                @endif
            </div>
            <small style="font-size:.68rem;color:#9ca3af;white-space:nowrap;margin-left:8px;">
                {{ $com->fecha_publicacion->format('d/m/Y') }}
            </small>
        </div>
        <div class="com-contenido">{{ Str::limit($com->contenido, 120) }}</div>
    </div>
    @endforeach
    @endif

    {{-- INCIDENCIAS --}}
    <div class="seccion-titulo mt-3">
        <i class="fas fa-clipboard-list me-1"></i>
        Historial de Incidencias
    </div>

    @if($incidencias->isEmpty())
        <div class="sin-datos">
            <i class="fas fa-inbox d-block"></i>
            Sin incidencias registradas para este período.
        </div>
    @else
        @foreach($incidencias as $inc)
        <div class="inc-card {{ $inc->nivel_gravedad }}">
            <div class="inc-header">
                <div>
                    <span class="inc-tipo">
                        @php
                            $iconos = ['comportamiento'=>'😠','academico'=>'📚','disciplina'=>'🚫','logro'=>'🌟','otro'=>'📌'];
                        @endphp
                        {{ $iconos[$inc->tipo] ?? '📌' }} {{ ucfirst($inc->tipo) }}
                    </span>
                </div>
                <span class="inc-fecha">
                    {{ $inc->fecha_incidencia->format('d/m/Y') }}
                </span>
            </div>
            <div class="inc-titulo">{{ $inc->titulo }}</div>
            <div class="inc-descripcion">{{ $inc->descripcion }}</div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="inc-docente">
                    <i class="fas fa-chalkboard-user me-1"></i>
                    {{ $inc->docente?->apellidos }}
                </div>
                <span class="inc-badge {{ $inc->nivel_gravedad }}">
                    {{ ucfirst($inc->nivel_gravedad) }}
                </span>
            </div>
        </div>
        @endforeach

        {{-- Paginación --}}
        @if($incidencias->hasPages())
        <div class="paginacion">
            {{ $incidencias->links() }}
        </div>
        @endif
    @endif

</div>

{{-- FOOTER --}}
<div class="page-footer">
    <p class="mb-0">
        {{ $config->nombre_colegio }}
        @if($config->telefono) · {{ $config->telefono }} @endif
    </p>
    <p class="mb-0">Esta página es personal y privada.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>