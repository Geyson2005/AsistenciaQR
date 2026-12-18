@extends('layouts.app')
@section('title','Importar Alumnos')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
    <li class="breadcrumb-item active">Importar desde Excel</li>
@endsection
@section('page_header') @endsection
@section('page_title','Importar Alumnos desde Excel')
@section('page_subtitle','Carga masiva de alumnos, apoderados y matrículas')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-excel me-2 text-success"></i>Subir Archivo Excel
            </div>
            <div class="card-body p-4">
                <form action="{{ route('alumnos.importar') }}" method="POST"
                      enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Archivo Excel <span class="text-danger">*</span></label>
                    <input type="file" name="archivo" id="archivo"
                           class="form-control @error('archivo') is-invalid @enderror"
                           accept=".xlsx,.xls" required>
                    <div class="form-text">Solo archivos .xlsx o .xls. Máx. 5 MB.</div>
                    @error('archivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="p-3 rounded-3 mb-4" style="background:#fffbeb;border:1px solid #fcd34d;">
                    <div class="fw-semibold mb-1" style="font-size:.82rem;">
                        <i class="fas fa-triangle-exclamation me-1 text-warning"></i>
                        Importante antes de importar:
                    </div>
                    <ul class="mb-0 ps-3" style="font-size:.78rem;">
                        <li>Usa la plantilla descargable para el formato correcto.</li>
                        <li>El sistema creará alumno + apoderado + matrícula automáticamente.</li>
                        <li>Los QR se generan para cada alumno nuevo.</li>
                        <li>Alumnos con DNI duplicado serán omitidos.</li>
                        <li>El grado y sección deben existir previamente en el sistema.</li>
                    </ul>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-azul px-4">
                        <i class="fas fa-upload me-1"></i> Importar Alumnos
                    </button>
                    <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-2 text-azul"></i>Formato del Excel
            </div>
            <div class="card-body p-3">
                <p style="font-size:.78rem;" class="text-muted mb-2">
                    El archivo debe tener estas columnas en el orden indicado:
                </p>
                <div class="table-responsive">
                    <table class="table table-sm mb-0" style="font-size:.75rem;">
                        <thead style="background:var(--azul);color:#fff;">
                            <tr>
                                <th>#</th>
                                <th>Columna</th>
                                <th>Requerido</th>
                                <th>Ejemplo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $cols = [
                                ['DNI Alumno','No','12345678'],
                                ['Nombres','Sí','Juan Carlos'],
                                ['Apellidos','Sí','García López'],
                                ['Fecha Nacimiento','No','15/03/2010'],
                                ['Género (M/F)','Sí','M'],
                                ['Grado (ej: 3°)','Sí','3°'],
                                ['Nivel (primaria/secundaria)','Sí','secundaria'],
                                ['Sección','Sí','A'],
                                ['DNI Apoderado','No','87654321'],
                                ['Nombres Apoderado','Sí','María'],
                                ['Apellidos Apoderado','Sí','López'],
                                ['Parentesco','Sí','madre'],
                                ['Teléfono Apoderado','Sí','999888777'],
                            ];
                            @endphp
                            @foreach($cols as $i => $col)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $col[0] }}</td>
                                <td>
                                    @if($col[1] === 'Sí')
                                        <span class="badge bg-danger" style="font-size:.62rem;">Sí</span>
                                    @else
                                        <span class="badge bg-secondary" style="font-size:.62rem;">No</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $col[2] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Descarga de plantilla --}}
        <div class="card">
            <div class="card-body p-3 text-center">
                <i class="fas fa-file-excel fa-2x text-success mb-2"></i>
                <p class="mb-2" style="font-size:.82rem;">
                    Descarga la plantilla Excel con el formato correcto y datos de ejemplo.
                </p>
                <a href="{{ route('alumnos.importar.plantilla') }}"
                   class="btn btn-outline-success btn-sm">
                    <i class="fas fa-download me-1"></i> Descargar Plantilla
                </a>
            </div>
        </div>
    </div>
</div>
@endsection