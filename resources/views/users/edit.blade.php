{{-- resources/views/users/edit.blade.php --}}
@extends('layouts.app') {{-- Hereda el layout base --}}
@section('title','Editar usuario') {{-- Título que el layout usara en <title> --}}

@section('content') {{-- Inicio de la sección principal de contenido --}}
<div class="container mt-4"> {{-- Contenedor Bootstrap con margen superior --}}
    <h1 class="mb-3">Editar usuario</h1> {{-- Encabezado de la pagina --}}

    {{-- Si existen errrores de validacion, se muestran en una alerta --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li> {{ $error }}</li> {{-- Cada mensaje de error de la validacion --}}
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Formulario de edicion: envia a la ruta usuarios.update con el id del usuario --}}
    <form action="{{ route('usuarios.update', $usuario->idusuario) }}" method="POST" class="row g-3">
        @csrf {{-- Token CSRF para proteger el formulario --}}
        @method('PUT') {{-- Spoofing del metodo HTTP para hacer PUT/PATCH --}}

        {{-- Campo: Usuario (texto). old() prioriza lo ingresado si hubo error; de lo contrario, usa el valor actual del modelo --}}
        <div class="col-md-6">
            <label class="form-label">Usuario</label>
            <input type="text" name="usuario" value="{{ old('usuario', $usuario->usuario) }}" class="form-control" required>
        </div>

        {{-- Campo: Email (email HTML5). Misma Logica con old() para persistir valor tras validacion fallida --}}
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control" required>
        </div>

        {{-- Campo: Contraseña. Dejar vacio para no cambiar (el controlador solo actualiza si viene con valor) --}}
        <div class="col-md-6">
            <label class="form-label">Contraseña (dejar en blanco para no cambiar)</label>
            <input type="password" name="password" class="form-control">
        </div>

        {{-- Campo: Confirmacion de contraseña. Necesario si se envia una nueva (regla confirmed en el controlador) --}}
        <div class="col-md-6">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        {{-- Campo: Rol (select). Marca seleccionando el rol previo del usario o el ultimo ingresado (old) --}}
        <div class="col-md-6">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-select" required>
                <option value="usuario" {{ old('rol', $usuario->rol)=='usuario' ? 'selected' : '' }}>Usuario</option>
                <option value="admin" {{ old('rol', $usuario->rol)=='admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        {{-- Campo: Estado (select). Usa old('estado', $usuario->estado') para mantener seleccion; compara como string --}}
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="1" {{ old('estado', $usuario->estado)=='1' ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ old('estado', $usuario->estado)=='0' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        {{-- Acciones: volver al listado o enviar actualizacion --}}
        <div class="col-12 d-flex gap-2">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>
    </form>
</div>
@endsection {{-- Fin de la seccion de contenido --}}