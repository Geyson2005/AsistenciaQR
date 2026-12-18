@extends('layouts.app')
@section('title', 'QR — ' . $alumno->apellidos . ', ' . $alumno->nombres)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
    <li class="breadcrumb-item"><a href="{{ route('alumnos.show', $alumno) }}">{{ $alumno->apellidos }}</a></li>
    <li class="breadcrumb-item active">Códigos QR</li>
@endsection

@section('page_header') @endsection
@section('page_title', 'Códigos QR del Alumno')
@section('page_subtitle', $alumno->apellidos . ', ' . $alumno->nombres . ' — ' . $alumno->codigo_alumno)

@section('page_actions')
    <a href="{{ route('alumnos.carnet.pdf', $alumno) }}" target="_blank" class="btn btn-azul btn-sm">
        <i class="fas fa-id-card me-1"></i> Imprimir Carnet
    </a>
    <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Volver al Perfil
    </a>
@endsection

@section('content')

@if(!$qr)
{{-- Sin QR generado --}}
<div class="card">
    <div class="card-body text-center py-5">
        <i class="fas fa-qrcode fa-3x text-muted mb-3 opacity-25"></i>
        <h5 class="fw-bold">Sin QR generado</h5>
        <p class="text-muted mb-4">Este alumno aún no tiene códigos QR generados.</p>
        <form method="POST" action="{{ route('alumnos.regenerar.qr', $alumno) }}">
            @csrf
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-qrcode me-2"></i> Generar QR Ahora
            </button>
        </form>
    </div>
</div>
@else

<div class="row g-4">

    {{-- ── QR DE ASISTENCIA ── --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header" style="background:var(--azul);color:#fff;">
                <i class="fas fa-camera me-2"></i>
                QR de Asistencia
                <small class="ms-2 opacity-75" style="font-size:.72rem;">(Para docentes)</small>
            </div>
            <div class="card-body p-4 text-center">

                {{-- Imagen QR --}}
                <div class="mb-3" style="background:#f8fafc;border-radius:12px;padding:16px;display:inline-block;border:2px solid #e5e7eb;">
                    @if($qr->qr_asistencia_path && Storage::disk('public')->exists($qr->qr_asistencia_path))
                        <img src="{{ asset('storage/'.$qr->qr_asistencia_path) }}"
                             style="width:220px;height:220px;object-fit:contain;"
                             id="qr-asistencia-img"
                             alt="QR Asistencia {{ $alumno->codigo_alumno }}">
                    @else
                        <div style="width:220px;height:220px;background:#f0f2f5;border-radius:8px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                            <i class="fas fa-qrcode fa-3x text-muted mb-2 opacity-30"></i>
                            <small class="text-muted">Imagen no disponible</small>
                        </div>
                    @endif
                </div>

                {{-- Info del token --}}
                <div class="mb-3 p-2 rounded-2" style="background:#f0f4ff;font-size:.72rem;">
                    <div class="text-muted mb-1">Token único:</div>
                    <code style="font-size:.68rem;word-break:break-all;color:var(--azul);">
                        {{ $qr->qr_codigo }}
                    </code>
                </div>

                {{-- URL --}}
                <div class="mb-4 p-2 rounded-2" style="background:#f0f4ff;font-size:.72rem;text-align:left;">
                    <div class="text-muted mb-1"><i class="fas fa-link me-1"></i>URL codificada:</div>
                    <span style="font-size:.68rem;word-break:break-all;color:#374151;">
                        {{ url('/asistencia/scan/'.$qr->qr_codigo) }}
                    </span>
                </div>

                {{-- Descripción --}}
                <p class="text-muted mb-4" style="font-size:.78rem;">
                    <i class="fas fa-circle-info me-1"></i>
                    El docente escanea este QR desde el sistema para registrar la asistencia del alumno.
                    Requiere que el docente esté autenticado.
                </p>

                {{-- Botones --}}
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('alumnos.carnet.pdf', $alumno) }}" target="_blank"
                       class="btn btn-azul btn-sm">
                        <i class="fas fa-id-card me-1"></i> Imprimir Carnet PDF
                    </a>
                    @if($qr->qr_asistencia_path)
                    <a href="{{ asset('storage/'.$qr->qr_asistencia_path) }}"
                       download="qr_asistencia_{{ $alumno->codigo_alumno }}.png"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-download me-1"></i> Descargar PNG
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- ── QR DE INCIDENCIAS (PADRES) ── --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header" style="background:#198754;color:#fff;">
                <i class="fas fa-mobile-screen me-2"></i>
                QR para Padres
                <small class="ms-2 opacity-75" style="font-size:.72rem;">(Acceso público)</small>
            </div>
            <div class="card-body p-4 text-center">

                {{-- Imagen QR --}}
                <div class="mb-3" style="background:#f8fafc;border-radius:12px;padding:16px;display:inline-block;border:2px solid #198754;">
                    @if($qr->qr_incidencias_path && Storage::disk('public')->exists($qr->qr_incidencias_path))
                        <img src="{{ asset('storage/'.$qr->qr_incidencias_path) }}"
                             style="width:220px;height:220px;object-fit:contain;"
                             id="qr-incidencias-img"
                             alt="QR Incidencias {{ $alumno->codigo_alumno }}">
                    @else
                        <div style="width:220px;height:220px;background:#f0fdf4;border-radius:8px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                            <i class="fas fa-qrcode fa-3x text-muted mb-2 opacity-30"></i>
                            <small class="text-muted">Imagen no disponible</small>
                        </div>
                    @endif
                </div>

                {{-- Token --}}
                <div class="mb-3 p-2 rounded-2" style="background:#f0fdf4;font-size:.72rem;">
                    <div class="text-muted mb-1">Token único:</div>
                    <code style="font-size:.68rem;word-break:break-all;color:#198754;">
                        {{ $qr->qr_incidencias_codigo }}
                    </code>
                </div>

                {{-- URL pública --}}
                <div class="mb-3 p-2 rounded-2" style="background:#f0fdf4;font-size:.72rem;text-align:left;">
                    <div class="text-muted mb-1"><i class="fas fa-link me-1"></i>URL pública para el padre:</div>
                    <span style="font-size:.68rem;word-break:break-all;color:#374151;">
                        {{ url('/incidencias/padre/'.$qr->qr_incidencias_codigo) }}
                    </span>
                    <button class="btn btn-xs btn-outline-secondary ms-1 py-0 px-1"
                            style="font-size:.65rem;"
                            onclick="copiarUrl('{{ url('/incidencias/padre/'.$qr->qr_incidencias_codigo) }}')"
                            title="Copiar URL">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>

                <p class="text-muted mb-4" style="font-size:.78rem;">
                    <i class="fas fa-circle-info me-1"></i>
                    El padre escanea este QR desde su celular para ver el seguimiento de su hijo.
                    No requiere login. Solo muestra incidencias marcadas como visibles.
                </p>

                {{-- Vista previa --}}
                <div class="mb-4">
                    <a href="{{ url('/incidencias/padre/'.$qr->qr_incidencias_codigo) }}"
                       target="_blank"
                       class="btn btn-outline-success btn-sm">
                        <i class="fas fa-eye me-1"></i> Ver página del padre
                    </a>
                </div>

                {{-- Botones --}}
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('alumnos.volante.pdf', $alumno) }}" target="_blank"
                       class="btn btn-sm" style="background:#198754;color:#fff;">
                        <i class="fas fa-print me-1"></i> Imprimir Volante PDF
                    </a>
                    @if($qr->qr_incidencias_path)
                    <a href="{{ asset('storage/'.$qr->qr_incidencias_path) }}"
                       download="qr_padres_{{ $alumno->codigo_alumno }}.png"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-download me-1"></i> Descargar PNG
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>

</div>

{{-- ── REGENERAR QR ── --}}
<div class="card mt-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h6 class="fw-bold mb-1">
                    <i class="fas fa-rotate me-2 text-warning"></i>Regenerar Códigos QR
                </h6>
                <p class="text-muted mb-0" style="font-size:.8rem;">
                    Si el QR fue extraviado o comprometido, puedes generar nuevos tokens.
                    <strong class="text-danger">Los QR anteriores dejarán de funcionar inmediatamente.</strong>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <form method="POST" action="{{ route('alumnos.regenerar.qr', $alumno) }}">
                    @csrf
                    <button type="button" class="btn btn-outline-warning"
                            onclick="Swal.fire({
                                title: '¿Regenerar QR?',
                                html: 'Se crearán <strong>nuevos códigos QR</strong>.<br>Los QR impresos anteriores dejarán de funcionar.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#f59e0b',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: 'Sí, regenerar',
                                cancelButtonText: 'Cancelar'
                            }).then(r => { if(r.isConfirmed) this.closest('form').submit() })">
                        <i class="fas fa-rotate me-1"></i> Regenerar QR
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── HISTORIAL / INFO ── --}}
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-circle-info me-2 text-azul"></i>Información de los QR
    </div>
    <div class="card-body p-0">
        <table class="table mb-0" style="font-size:.82rem;">
            <tbody>
                <tr>
                    <td class="fw-semibold text-muted" style="width:200px;">Alumno</td>
                    <td>{{ $alumno->apellidos }}, {{ $alumno->nombres }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold text-muted">Código</td>
                    <td>{{ $alumno->codigo_alumno }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold text-muted">QR generado el</td>
                    <td>{{ $qr->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold text-muted">Última actualización</td>
                    <td>{{ $qr->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold text-muted">Estado QR asistencia</td>
                    <td>
                        @if($qr->qr_asistencia_path && Storage::disk('public')->exists($qr->qr_asistencia_path))
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Imagen OK</span>
                        @else
                            <span class="badge bg-danger"><i class="fas fa-xmark me-1"></i>Sin imagen</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold text-muted">Estado QR incidencias</td>
                    <td>
                        @if($qr->qr_incidencias_path && Storage::disk('public')->exists($qr->qr_incidencias_path))
                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Imagen OK</span>
                        @else
                            <span class="badge bg-danger"><i class="fas fa-xmark me-1"></i>Sin imagen</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endif
@endsection

@push('scripts')
<script>
    function copiarUrl(url) {
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'URL copiada al portapapeles',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
            });
        });
    }
</script>
@endpush