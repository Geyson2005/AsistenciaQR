@extends('layouts.app')
@section('title','Nuevo Comunicado')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('comunicados.index') }}">Comunicados</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection
@section('page_header') @endsection
@section('page_title','Nuevo Comunicado')
@section('page_subtitle','Crea y publica un aviso para la comunidad escolar')

@section('content')
<form action="{{ route('comunicados.store') }}" method="POST">
@csrf
@include('comunicados._form')
</form>
@endsection