{{-- incidencias_estadistica.blade.php --}}
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style>body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:10px;margin:0;padding:14px;}table{width:100%;border-collapse:collapse;margin-bottom:16px;}th{background:#1a3a6b;color:#fff;padding:6px 8px;font-size:9px;}td{padding:5px 8px;border-bottom:1px solid #e5e7eb;}h4{color:#1a3a6b;margin:12px 0 6px;font-size:11px;}.footer{position:fixed;bottom:0;width:100%;text-align:center;font-size:8px;color:#9ca3af;}</style></head><body>
@include('reportes.pdf._header',['titulo'=>'ESTADÍSTICA DE INCIDENCIAS','subtitulo'=>'Del '.date('d/m/Y',strtotime($fechaDesde)).' al '.date('d/m/Y',strtotime($fechaHasta))])
<div style="display:flex;gap:20px;">
<div style="flex:1;"><h4>Por Tipo</h4><table><thead><tr><th>Tipo</th><th>Total</th></tr></thead><tbody>@foreach($porTipo as $tipo=>$total)<tr><td>{{ ucfirst($tipo) }}</td><td style="text-align:center;font-weight:bold;">{{ $total }}</td></tr>@endforeach</tbody></table></div>
<div style="flex:1;"><h4>Por Gravedad</h4><table><thead><tr><th>Gravedad</th><th>Total</th></tr></thead><tbody>@foreach($porGravedad as $grav=>$total)<tr><td>{{ ucfirst($grav) }}</td><td style="text-align:center;font-weight:bold;">{{ $total }}</td></tr>@endforeach</tbody></table></div>
<div style="flex:1;"><h4>Por Mes</h4><table><thead><tr><th>Mes</th><th>Total</th></tr></thead><tbody>@foreach($porMes as $mes=>$total)<tr><td>{{ \Carbon\Carbon::create()->month($mes)->isoFormat('MMMM') }}</td><td style="text-align:center;font-weight:bold;">{{ $total }}</td></tr>@endforeach</tbody></table></div>
</div>
<div class="footer">{{ $config->nombre_colegio }} — Pág. <span class="pagenum"></span></div>
</body></html>