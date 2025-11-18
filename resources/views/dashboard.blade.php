@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<style>
    .btnColor {
        width: 100%;
        max-width: 180px;
        /* opcional, para que no se hagan enormes */
        height: 60px;
        margin-top: 5px;
        margin-bottom: 5px;
        background-color: #180f67ff;
        color: white;
        font-weight: bold;
        font-size: 16px;

        display: flex;
        align-items: center;
        /* centra vertical */
        justify-content: center;
        /* centra horizontal */
        text-align: center;
    }


    .btnColor:hover {
        background-color: #0d7281ff;
        color: white;
    }
</style>
<div class="container mt-4">
    <div class="row align-items-center mb-3">
        <!-- Izquierda: título -->
        <div class="col-md-4 text-start">
            <h1 class="mb-0">Dashboard</h1>
        </div>

        <!-- Centro: logo -->
        <div class="col-md-4 text-center">
            <img src="{{ asset('img/scb.png') }}" alt="Logo SCB" class="img-fluid" width="250px">
        </div>

        <!-- Derecha: botón salir -->
        <div class="col-md-4 text-end">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>

    <p class="lead">Bienvenido/a, has iniciado sesión correctamente.</p>

    <hr>
    <div class="container-fluid my-4">
        <div class="row justify-content-center text-center gy-3">

            {{-- Columna 1: Gestión de personas --}}
            <div class="col-md-4 d-flex flex-column align-items-center">
                @auth
                @if(auth()->user()->rol == 'admin')
                <a class="btn btnColor w-75 mb-2" href="{{ route('usuarios.index') }}">
                    <i class="fa-solid fa-users me-2"></i>
                    <b>Usuarios</b>
                </a>

                <a class="btn btnColor w-75 mb-2" href="{{ route('autores.index') }}">
                    <i class="fa-solid fa-user-pen me-2"></i>
                    <b>Autores</b>
                </a>
                @endif
                @endauth
            </div>

            {{-- Columna 2: Catálogo de la biblioteca --}}
            <div class="col-md-4 d-flex flex-column align-items-center">
                @auth
                @if(auth()->user()->rol == 'admin')
                <a class="btn btnColor w-75 mb-2" href="{{ route('libros.index') }}">
                    <i class="fa-solid fa-book me-2"></i>
                    <b>Libros</b>
                </a>

                <a class="btn btnColor w-75 mb-2" href="{{ route('generos.index') }}">
                    <i class="fa-solid fa-tags me-2"></i>
                    <b>Géneros</b>
                </a>

                <a class="btn btnColor w-75 mb-2" href="{{ route('editoriales.index') }}">
                    <i class="fa-solid fa-building-columns me-2"></i>
                    <b>Editoriales</b>
                </a>

                <a class="btn btnColor w-75 mb-2" href="{{ route('ubicaciones.index') }}">
                    <i class="fa-solid fa-location-dot me-2"></i>
                    <b>Ubicaciones</b>
                </a>
                @endif
                @endauth
            </div>

            {{-- Columna 3: Préstamos --}}
            <div class="col-md-4 d-flex flex-column align-items-center">
                <a class="btn btnColor w-75 mb-2" href="{{ route('prestamos.index') }}">
                    <i class="fa-solid fa-handshake me-2"></i>
                    <b>Préstamos</b>
                </a>
            </div>

        </div>
    </div>
</div>
{{-- Footer fijo al final --}}
<footer class="bg-dark text-white text-center py-2 fixed-bottom">
    <small>
        © {{ date('Y') }} createcomic. 
        Este sistema está protegido por derechos de autor. 
        Prohibida su reproducción total o parcial sin autorización expresa.
    </small>
</footer>

@endsection