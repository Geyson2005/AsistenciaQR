@extends('layouts.app')
@section('title','Editar Comunicado')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('comunicados.index') }}">Comunicados</a></li>
    <li class="breadcrumb-item"><a href="{{ route('comunicados.show', $comunicado) }}">Detalle</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection
@section('page_header') @endsection
@section('page_title','Editar Comunicado')
@section('page_subtitle', $comunicado->titulo)

@section('content')
<form action="{{ route('comunicados.update', $comunicado) }}" method="POST">
@csrf @method('PUT')
@include('comunicados._form')
</form>
@endsection