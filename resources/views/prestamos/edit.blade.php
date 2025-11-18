@extends('layouts.app')
@section('title', 'Editar Préstamo')

@section('content')
<div class="container mt-4">
    <h1 class="h3 mb-3">Editar Préstamo #{{ $prestamo->idprestamo }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('prestamos.update', $prestamo) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('prestamos._form')
    </form>
</div>
@endsection
