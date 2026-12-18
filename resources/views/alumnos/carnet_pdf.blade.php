<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #fff;
        }
        .carnet {
            width: 380px;
            margin: 0 auto;
            border: 2px solid #1a3a6b;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background: #1a3a6b;
            color: #fff;
            padding: 12px 16px;
            text-align: center;
        }
        .header-logo {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            background: #fff;
            padding: 3px;
            margin-bottom: 6px;
        }
        .header-colegio {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .header-sub {
            font-size: 9px;
            opacity: 0.75;
            margin-top: 3px;
        }
        .header-anio {
            display: inline-block;
            margin-top: 6px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            padding: 2px 14px;
            font-size: 10px;
            font-weight: bold;
        }
        .body {
            padding: 14px 16px;
            border-bottom: 1px dashed #d1d5db;
            overflow: hidden;
        }
        .foto-alumno {
            width: 75px;
            height: 75px;
            border-radius: 8px;
            border: 2px solid #1a3a6b;
            float: left;
            margin-right: 12px;
        }
        .foto-placeholder {
            width: 75px;
            height: 75px;
            border-radius: 8px;
            background: #e2e8f0;
            border: 2px solid #1a3a6b;
            float: left;
            margin-right: 12px;
        }
        .codigo-badge {
            display: inline-block;
            background: #1a3a6b;
            color: #fff;
            font-size: 9px;
            font-weight: bold;
            padding: 2px 10px;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .alumno-nombre {
            font-size: 13px;
            font-weight: bold;
            color: #1a3a6b;
            line-height: 1.3;
            margin-bottom: 6px;
        }
        .alumno-detalle {
            font-size: 10px;
            color: #475569;
            line-height: 1.8;
        }
        .alumno-detalle strong { color: #1a3a6b; }
        .clearfix { clear: both; }
        .qr-section {
            padding: 14px 16px;
            text-align: center;
            background: #f8fafc;
        }
        .qr-titulo {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .qr-img {
            width: 180px;
            height: 180px;
            border: 2px solid #1a3a6b;
            border-radius: 8px;
            padding: 6px;
            background: #fff;
        }
        .qr-instruccion {
            font-size: 9px;
            color: #64748b;
            margin-top: 8px;
        }
        .footer {
            background: #1a3a6b;
            color: rgba(255,255,255,0.75);
            text-align: center;
            padding: 6px;
            font-size: 8px;
        }
    </style>
</head>
<body>

@php
    /**
     * Convierte cualquier archivo a base64 para DomPDF.
     * Base64 embebido SIEMPRE funciona en DomPDF sin importar el SO ni rutas.
     *
     * Se prueban múltiples rutas posibles en XAMPP Windows.
     */
    function archivoABase64(?string $relativePath, string $mime = 'image/png'): ?string
    {
        if (empty($relativePath)) return null;

        // Limpiar el path: sin barras al inicio, con slash normal
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');

        // Lista de rutas absolutas a intentar (cubre XAMPP Windows y Linux)
        $intentos = [
            // Usando realpath del storage
            realpath(storage_path('app/public')) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean),
            // Con storage_path directo
            storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean)),
            // Via public/storage (enlace simbólico)
            public_path('storage' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean)),
        ];

        foreach ($intentos as $ruta) {
            if ($ruta && file_exists($ruta) && is_file($ruta)) {
                $contenido = file_get_contents($ruta);
                if ($contenido !== false) {
                    return 'data:' . $mime . ';base64,' . base64_encode($contenido);
                }
            }
        }

        return null;
    }

    // Convertir todas las imágenes a base64
    $logoBase64 = archivoABase64($config->logo_path ?? null);
    $fotoBase64 = archivoABase64($alumno->foto ?? null);
    $qrBase64   = archivoABase64($qr?->qr_asistencia_path ?? null);
@endphp

<div class="carnet">

    {{-- HEADER --}}
    <div class="header">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="header-logo" alt="Logo"><br>
        @endif
        <div class="header-colegio">{{ $config->nombre_colegio }}</div>
        <div class="header-sub">Carnet de Identificación Escolar</div>
        @if($anioActivo)
            <div class="header-anio">Año Lectivo {{ $anioActivo->nombre }}</div>
        @endif
    </div>

    {{-- DATOS DEL ALUMNO --}}
    <div class="body">
        @if($fotoBase64)
            <img src="{{ $fotoBase64 }}" class="foto-alumno" alt="Foto">
        @else
            <div class="foto-placeholder"></div>
        @endif

        <div>
            <div style="font-size: 10px; font-weight: bold;">{{ $alumno->codigo_alumno }}</div><br>

            <div class="alumno-nombre">
                {{ $alumno->apellidos }}<br>{{ $alumno->nombres }}
            </div>
            <div class="alumno-detalle">
                @if($matriculaActual)
                    <strong>Grado:</strong>
                    {{ $matriculaActual->seccion->grado->nombre }}
                    "{{ $matriculaActual->seccion->nombre }}"<br>
                    <strong>Turno:</strong> {{ ucfirst($matriculaActual->seccion->turno) }}<br>
                    <strong>Nivel:</strong> {{ ucfirst($matriculaActual->seccion->grado->nivel) }}<br>
                @endif
                @if($alumno->genero)
                    <strong>Género:</strong>
                    {{ $alumno->genero === 'M' ? 'Masculino' : 'Femenino' }}<br>
                @endif
                @if($alumno->dni)
                    <strong>DNI:</strong> {{ $alumno->dni }}
                @endif
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    {{-- QR DE ASISTENCIA --}}
    <div class="qr-section">
        <div class="qr-titulo">Código QR de Asistencia</div>

        @if($qrBase64)
            <img src="{{ $qrBase64 }}" class="qr-img" alt="QR Asistencia">
        @else
            <div style="width:180px;height:180px;margin:0 auto;border:2px dashed #cbd5e1;border-radius:8px;background:#f8fafc;font-size:10px;color:#94a3b8;text-align:center;line-height:180px;">
                QR no disponible
            </div>
        @endif

        <div class="qr-instruccion">
            Presentar al docente para registrar asistencia
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        {{ $config->nombre_colegio }}
        @if($anioActivo) · Año Lectivo {{ $anioActivo->nombre }} @endif
        · Generado el {{ now()->format('d/m/Y') }}
    </div>

</div>
</body>
</html>