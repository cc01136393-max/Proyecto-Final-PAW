@extends('layouts.app')
@section('title','Editar Libro')

@section('content')
<div class="container mt-4">
    <h1 class="h3 md-3">Editar Libro #{{$libro->idlibro}}</h1>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() AS $e)
            <li>{{$e}}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('libros.update', $libro)}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('libros._form')
    </form>
</div>
@endsection