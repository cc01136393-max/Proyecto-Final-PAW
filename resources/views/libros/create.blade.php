@extends('layouts.app')
@section('title','Nuevo Libro')

@section('content')
<div class="container mt-4">
    <h1 class="h3 md-3">Registrar Libro</h1>
    @if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() AS $e)
<li>{{$e}}</li>
        @endforeach
    </ul>
</div>
    @endif 
    <form action="{{route('libros.store')}}" method="post"  enctype="multipart/form-data">
    @csrf 
    @include('libros._form')
    </form>
</div>
@endsection 