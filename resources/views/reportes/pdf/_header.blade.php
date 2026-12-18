{{-- resources/views/reportes/pdf/_header.blade.php
     Variables: $config, $titulo, $subtitulo (opcional), $anioActivo
--}}
<table style="width:100%;border-bottom:2px solid #1a3a6b;margin-bottom:12px;padding-bottom:8px;">
    <tr>
        <td style="width:60%;">
            <span style="font-size:13px;font-weight:bold;color:#1a3a6b;text-transform:uppercase;">
                {{ $config->nombre_colegio }}
            </span><br>
            @if($config->direccion)
                <span style="font-size:9px;color:#6b7280;">{{ $config->direccion }}</span><br>
            @endif
            @if($config->telefono || $config->email)
                <span style="font-size:9px;color:#6b7280;">
                    {{ $config->telefono }} {{ $config->email ? '· '.$config->email : '' }}
                </span>
            @endif
        </td>
        <td style="width:40%;text-align:right;vertical-align:top;">
            <span style="font-size:14px;font-weight:bold;color:#1a3a6b;">
                {{ $titulo }}
            </span><br>
            @isset($subtitulo)
                <span style="font-size:10px;color:#374151;">{{ $subtitulo }}</span><br>
            @endisset
            @if($anioActivo)
                <span style="font-size:9px;color:#6b7280;">
                    Año Lectivo: {{ $anioActivo->nombre }}
                </span><br>
            @endif
            <span style="font-size:9px;color:#6b7280;">
                Generado: {{ now()->format('d/m/Y H:i') }}
                · Por: {{ auth()->user()?->name ?? 'Sistema' }}
            </span>
        </td>
    </tr>
</table>