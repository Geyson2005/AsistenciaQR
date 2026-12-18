<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; }
        .volante { width: 360px; margin: 0 auto; border: 2px solid #198754; border-radius: 10px; overflow: hidden; }
        .header { background: #198754; color: #fff; padding: 14px 16px; text-align: center; }
        .header-logo { width: 48px; height: 48px; border-radius: 6px; background: #fff; padding: 3px; margin-bottom: 6px; }
        .header-colegio { font-size: 12px; font-weight: bold; text-transform: uppercase; line-height: 1.3; }
        .header-sub { font-size: 9px; opacity: 0.8; margin-top: 3px; }
        .mensaje { padding: 11px 16px; border-bottom: 1px dashed #d1fae5; background: #f0fdf4; }
        .mensaje-titulo { font-size: 10px; font-weight: bold; color: #198754; margin-bottom: 4px; }
        .mensaje-texto { font-size: 9px; color: #374151; line-height: 1.6; }
        .alumno-section { padding: 12px 16px; border-bottom: 1px dashed #e5e7eb; overflow: hidden; }
        .foto-alumno { width: 60px; height: 60px; border-radius: 8px; border: 2px solid #198754; float: left; margin-right: 12px; }
        .foto-placeholder { width: 60px; height: 60px; border-radius: 8px; background: #e2e8f0; border: 2px solid #198754; float: left; margin-right: 12px; }
        .alumno-nombre { font-size: 13px; font-weight: bold; color: #198754; line-height: 1.3; }
        .alumno-detalle { font-size: 10px; color: #475569; margin-top: 4px; line-height: 1.7; }
        .clearfix { clear: both; }
        .qr-section { padding: 14px 16px; text-align: center; background: #fff; }
        .qr-titulo { font-size: 10px; font-weight: bold; color: #198754; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.8px; }
        .qr-img { width: 175px; height: 175px; border: 2px solid #198754; border-radius: 8px; padding: 6px; background: #fff; }
        .qr-url { font-size: 8px; color: #64748b; word-break: break-all; margin-top: 8px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 4px 8px; text-align: left; }
        .privacidad { background: #f0fdf4; border-top: 1px dashed #d1fae5; padding: 7px 14px; font-size: 8px; color: #64748b; text-align: center; }
        .footer { background: #198754; color: rgba(255,255,255,0.8); text-align: center; padding: 6px; font-size: 8px; }
    </style>
</head>
<body>
<div class="volante">

    <div class="header">
        @if(!empty($logoBase64))
            <img src="{{ $logoBase64 }}" class="header-logo" alt="Logo"><br>
        @endif
        <div class="header-colegio">{{ $config->nombre_colegio }}</div>
        <div class="header-sub">
            Seguimiento Escolar para Familias
            @if($anioActivo) · Año {{ $anioActivo->nombre }} @endif
        </div>
    </div>

    <div class="mensaje">
        <div class="mensaje-titulo">Estimado padre/madre de familia:</div>
        <div class="mensaje-texto">
            Escanee el código QR con su celular para acceder al seguimiento escolar
            de su hijo(a). Podrá ver incidencias, logros y comunicados en tiempo real.
        </div>
    </div>

    <div class="alumno-section">
        @if(!empty($fotoBase64))
            <img src="{{ $fotoBase64 }}" class="foto-alumno" alt="Foto">
        @else
            <div class="foto-placeholder"></div>
        @endif
        <div>
            <div class="alumno-nombre">{{ $alumno->apellidos }},<br>{{ $alumno->nombres }}</div>
            <div class="alumno-detalle">
                @if($matriculaActual)
                    {{ $matriculaActual->seccion->grado->nombre }} "{{ $matriculaActual->seccion->nombre }}"
                    — {{ ucfirst($matriculaActual->seccion->turno) }}<br>
                @endif
                Año Lectivo: {{ $anioActivo?->nombre ?? '—' }}
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="qr-section">
        <div class="qr-titulo">Escanear con su celular</div>
        @if(!empty($qrBase64))
            <img src="{{ $qrBase64 }}" class="qr-img" alt="QR Seguimiento">
        @else
            <div style="width:175px;height:175px;margin:0 auto;border:2px dashed #cbd5e1;border-radius:8px;background:#f8fafc;font-size:10px;color:#94a3b8;text-align:center;line-height:175px;">
                QR no disponible
            </div>
        @endif
        @if($qr)
            <div class="qr-url">
                <strong>O ingrese a:</strong><br>
                {{ url('/incidencias/padre/' . $qr->qr_incidencias_codigo) }}
            </div>
        @endif
    </div>

    <div class="privacidad">
        Este código es personal y privado. No lo comparta con terceros.
    </div>

    <div class="footer">
        {{ $config->nombre_colegio }}
        @if($config->telefono) · {{ $config->telefono }} @endif
        @if($config->email) · {{ $config->email }} @endif
        · Emitido: {{ now()->format('d/m/Y') }}
    </div>

</div>
</body>
</html>