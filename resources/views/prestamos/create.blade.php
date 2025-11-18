@extends('layouts.app')
@section('title','Nuevo Préstamo')

@section('content')
<div class="container mt-4">
    <h1 class="h3 md-3">Registrar Préstamo</h1>
    @if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() AS $e)
<li>{{$e}}</li>
        @endforeach
    </ul>
</div>
    @endif 
    <form action="{{route('prestamos.store')}}" method="post"  enctype="multipart/form-data">
    @csrf 
    @include('prestamos._form')
    </form>
</div>
@endsection 