{{-- ════════════════════════════════════════════════════
     resources/views/secciones/create.blade.php
════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title','Nueva Sección')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('secciones.index') }}">Secciones</a></li>
    <li class="breadcrumb-item active">Nueva</li>
@endsection
@section('page_header') @endsection
@section('page_title','Nueva Sección')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card">
    <div class="card-header"><i class="fas fa-plus me-2 text-azul"></i>Datos de la Sección</div>
    <div class="card-body p-4">
        <form action="{{ route('secciones.store') }}" method="POST">
        @csrf
        @include('secciones._form')
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="{{ route('secciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul px-4">
                <i class="fas fa-floppy-disk me-1"></i> Crear Sección
            </button>
        </div>
        </form>
    </div>
</div>
</div></div>
@endsection