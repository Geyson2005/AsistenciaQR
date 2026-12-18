{{-- resources/views/grados/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nuevo Grado')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('grados.index') }}">Grados</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page_header') @endsection
@section('page_title', 'Nuevo Grado')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-5">
<div class="card">
    <div class="card-header"><i class="fas fa-plus me-2 text-azul"></i>Datos del Grado</div>
    <div class="card-body p-4">
        <form action="{{ route('grados.store') }}" method="POST">
        @csrf
        @include('grados._form')
        <div class="d-flex gap-2 justify-content-end mt-3">
            <a href="{{ route('grados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-azul">
                <i class="fas fa-floppy-disk me-1"></i> Guardar
            </button>
        </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection