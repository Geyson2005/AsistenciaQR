{{-- ════════════════════════════════════════════════════
     resources/views/apoderados/create.blade.php
════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','Nuevo Apoderado')
@section('breadcrumb')
    @if($alumno)
        <li class="breadcrumb-item"><a href="{{ route('alumnos.index') }}">Alumnos</a></li>
        <li class="breadcrumb-item"><a href="{{ route('alumnos.show', $alumno) }}">{{ $alumno->apellidos }}</a></li>
    @endif
    <li class="breadcrumb-item active">Nuevo Apoderado</li>
@endsection
@section('page_header') @endsection
@section('page_title','Registrar Apoderado')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card">
    <div class="card-header"><i class="fas fa-user-plus me-2 text-azul"></i>Datos del Apoderado</div>
    <div class="card-body p-4">
        <form action="{{ route('apoderados.store') }}" method="POST">
        @csrf
        @if(request('redirect_alumno'))
            <input type="hidden" name="redirect_alumno" value="1">
        @endif
        @include('apoderados._form')
        <div class="d-flex gap-2 justify-content-end mt-4">
            @if($alumno)
                <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-outline-secondary">Cancelar</a>
            @else
                <a href="{{ route('apoderados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            @endif
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Guardar Apoderado
            </button>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection