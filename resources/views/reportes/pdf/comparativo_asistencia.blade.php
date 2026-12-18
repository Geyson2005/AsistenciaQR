<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style>body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;margin:0;padding:14px;}table{width:100%;border-collapse:collapse;}th{background:#1a3a6b;color:#fff;padding:6px 8px;font-size:9px;}td{padding:5px 8px;border-bottom:1px solid #e5e7eb;text-align:center;}tr:nth-child(even){background:#f8fafc;}.barra{height:12px;background:#1a3a6b;border-radius:2px;display:inline-block;}.footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}</style></head><body>
@include('reportes.pdf._header',['titulo'=>'COMPARATIVO MENSUAL DE ASISTENCIA'])
<table>
    <thead><tr><th>Mes</th><th>Total Registros</th><th>% Asistencia</th><th style="width:200px;">Gráfico</th></tr></thead>
    <tbody>
    @foreach($datos as $d)
    <tr>
        <td style="text-align:left;font-weight:600;">{{ ucfirst($d['mes']) }}</td>
        <td>{{ $d['total'] }}</td>
        <td style="{{ $d['pct']<70?'color:#dc3545;':'color:#198754;' }}font-weight:bold;">{{ $d['pct'] }}%</td>
        <td style="text-align:left;"><span class="barra" style="width:{{ $d['pct'] }}px;background:{{ $d['pct']>=90?'#198754':($d['pct']>=75?'#f59e0b':'#dc3545') }};"></span></td>
    </tr>
    @endforeach
    </tbody>
</table>
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>