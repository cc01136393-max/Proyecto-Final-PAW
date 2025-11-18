@extends('layouts.app')
@section('title', 'Crear Usuario')
@section('content')


    <div class="container mt-4">
        <h1 class="mb-3">Crear Usuario</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST" class="row g-3" enctype="multipart/form-data">
            @csrf <div class="col-md-6">
                <label for="form-label">Usuario</label>
                <input type="text" name="usuario" value="{{ old('usuario') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="form-label">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="form-label">Rol</label>
                <select name="rol" class="form-select" required>
                    <option value="usuario" {{ old('rol') == 'usuario' ? 'selected' : '' }}>Usuario</option>
                    <option value="admin" {{ old('rol') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="form-label">Estado</label>
                <select name="estado" class="form-select" required>
                    <option value="1" {{ old('estado', 1) == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Fotografía</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
                <small class="text-muted">JPG/PNG/WebP, máx. 2 MB.</small>
            </div>
            <div class="col-12 d-flex gap-2">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
@endsection