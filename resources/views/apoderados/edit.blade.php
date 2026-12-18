@extends('layouts.app')
@section('title','Editar Apoderado')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alumnos.show', $apoderado->alumno_id) }}">Alumno</a></li>
    <li class="breadcrumb-item active">Editar Apoderado</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Apoderado')
@section('page_subtitle', $apoderado->apellidos . ', ' . $apoderado->nombres)

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card">
    <div class="card-header"><i class="fas fa-pencil me-2 text-azul"></i>Editar Datos del Apoderado</div>
    <div class="card-body p-4">
        <form action="{{ route('apoderados.update', $apoderado) }}" method="POST">
        @csrf @method('PUT')
        @php $alumno = $apoderado->alumno; @endphp
        @include('apoderados._form')
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="{{ route('alumnos.show', $apoderado->alumno_id) }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Guardar Cambios
            </button>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection