{{-- Extiende la plantilla base ubicada en resources/views/layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Define el título de la página que el layout consumirá con @yield --}}
@section('title', 'Registro de Usuario')

{{-- Inicia la sección 'content' donde se inyectará el contenido principal --}}
@section('content')
{{-- Contenedor de Bootstrap para centrar y dar márgenes al formulario --}}
<div class="container">
    {{-- Título de la página --}}
    <h2>Registro de Usuario</h2>

    {{-- Formulario que envía datos mediante POST a la ruta nombrada 'register' --}}
    <form method="POST" action="{{ route('register') }}">
        {{-- Token CSRF para proteger contra ataques de tipo cross-site request forgery --}}
        @csrf

        {{-- Campo para el nombre de usuario --}}
        <div class="mb-3">
            {{-- Etiqueta descriptiva --}}
            <label>Usuario</label>
            {{-- Input de texto que conserva el valor anterior con old() y es obligatorio --}}
            <input
                type="text"
                name="usuario"
                class="form-control"
                value="{{ old('usuario') }}"
                required>
            {{-- Muestra mensaje de error si la validación de 'usuario' falla --}}
            @error('usuario')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo para el correo electrónico --}}
        <div class="mb-3">
            {{-- Etiqueta descriptiva --}}
            <label>Email</label>
            {{-- Input de tipo email que conserva el valor anterior con old() y es obligatorio --}}
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required>
            {{-- Muestra mensaje de error si la validación de 'email' falla --}}
            @error('email')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo para la contraseña --}}
        <div class="mb-3">
            {{-- Etiqueta descriptiva --}}
            <label>Clave</label>
            {{-- Input de tipo password; no muestra texto y es obligatorio --}}
            <input
                type="password"
                name="clave"
                class="form-control"
                required>
            {{-- Muestra mensaje de error si la validación de 'clave' falla --}}
            @error('clave')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo para confirmar la contraseña --}}
        <div class="mb-3">
            {{-- Etiqueta descriptiva --}}
            <label>Confirmar Clave</label>
            {{-- Input de tipo password para la confirmación; es obligatorio --}}
            <input
                type="password"
                name="clave_confirmation"
                class="form-control"
                required>
        </div>

        {{-- Botón para enviar el formulario y registrarse --}}
        <button type="submit" class="btn btn-success">
            Registrarse
        </button>
    </form>
</div>
{{-- Finaliza la sección 'content' --}}
@endsection