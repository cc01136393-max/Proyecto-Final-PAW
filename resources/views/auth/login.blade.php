{{-- Extiende la plantilla principal ubicada en resources/views/layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Define el título de la página que el layout consumirá con @yield --}}
@section('title', 'Login')

{{-- Inicia la sección 'content' que se inyectará en la plantilla padre --}}
@section('content')

{{-- Contenedor Bootstrap para centrar y dar márgenes al contenido --}}
<div class="container">
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="text-center">
                <img src="{{ asset('img/scb.png') }}" alt="Logo SCB" class="img-fluid" width="250px">
            </div>
            {{-- Título del formulario --}}
            <h2>Iniciar Sesión</h2>

            {{-- Formulario que envía datos con método POST a la ruta nombrada 'login' --}}
            <form method="POST" action="{{ route('login') }}">
                {{-- Directiva Blade para generar el campo oculto _token (protección CSRF) --}}
                @csrf

                {{-- Agrupa el campo de usuario/email --}}
                <div class="mb-3">
                    {{-- Etiqueta descriptiva para el campo --}}
                    <label>Usuario o Email</label>
                    {{-- Campo de texto para el nombre de usuario o correo; conserva el valor anterior con old() y es obligatorio --}}
                    <input
                        type="text"
                        name="login"
                        class="form-control"
                        value="{{ old('login') }}"
                        required>
                    {{-- Si hay error de validación para 'login', muestra el mensaje en rojo --}}
                    @error('login')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Agrupa el campo de contraseña --}}
                <div class="mb-3">
                    {{-- Etiqueta descriptiva para el campo --}}
                    <label>Clave</label>
                    {{-- Campo de contraseña; no muestra texto y es obligatorio --}}
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>
                    {{-- Si hay error de validación para 'password', muestra el mensaje en rojo --}}
                    @error('password')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Agrupa la casilla de 'Recuérdame' --}}
                <div class="mb-3 form-check">
                    {{-- Casilla de verificación para mantener la sesión activa --}}
                    <input
                        type="checkbox"
                        name="remember"
                        class="form-check-input"
                        id="remember">
                    {{-- Etiqueta ligada a la casilla anterior --}}
                    <label class="form-check-label" for="remember">Recuérdame</label>
                </div>

                {{-- Botón para enviar el formulario --}}
                <button type="submit" class="btn btn-primary">
                    Iniciar Sesión
                </button>
            </form>
        </div>
        <div class="col-md-4"></div>
    </div>
</div>


{{-- Finaliza la sección 'content' --}}
@endsection