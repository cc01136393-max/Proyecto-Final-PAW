{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Usuarios')
@section('content')
    <div class="container mt-4">
        <h1 class="mb-3">Usuarios</h1>

        {{-- Mensajes flash -- la alerta de boostrap esta bien fea XD
        @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
        <script>
            setTimeout(function () {
                window.location.href = "{{route('usuarios.index')}}";
            }, 3000);
        </script>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        --}}

        <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
            {{-- Botón: volver al Dashboard --}}
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                &larr; Dashboard
            </a>

            {{-- Búsqueda (ocupa el centro y se adapta) --}}
            <form method="GET" class="d-flex flex-grow-1" action="{{ route('usuarios.index') }}" style="min-width:260px;">
                <input type="text" name="q" value="{{ $q }}" class="form-control me-2"
                    placeholder="Buscar por usuario, email o rol">
                <button class="btn btn-outline-secondary" type="submit">Buscar</button>
            </form>

            {{-- Crear usuario (lado derecho) --}}
            <a href="{{ route('usuarios.create') }}" class="btn btn-primary">+ Nuevo usuario</a>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th colspan="2">Usuario</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($usuarios as $u)
                                <tr>
                                    <td>{{ $u->idusuario }}</td>
                                    <td>{{ $u->usuario }}</td>
                                    <td>
                                        <img src="{{ $u->foto_url }}" alt="Foto"
                                            style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                                    </td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        @if ($u->rol == 'admin')
                                            <span class="badge bg-primary text-white">{{ $u->rol }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">{{ $u->rol }}</span>
                                        @endif

                                    </td>
                                    <td>
                                        @if ($u->estado)
                                            <span class="badge text-bg-success">Activo <i
                                                    class="fa-solid fa-circle-check"></i></span>
                                        @else
                                            <span class="badge text-bg-secondary">Inactivo <i
                                                    class="fa-solid fa-circle-xmark"></i></span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('usuarios.edit', $u->idusuario) }}" class="btn btn-sm btn-warning">
                                            <i class="fa-solid fa-user-pen"></i>
                                        </a>
                                        <form action="{{ route('usuarios.destroy', $u->idusuario) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('¿Eliminar este usuario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa-solid fa-user-xmark"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay usuarios</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $usuarios->links('pagination::bootstrap-5') }} {{-- Paginación Bootstrap 5 --}}
            </div>
            <div class="col-md-4">
                <div class="card" style="margin-bottom: 10px;margin-top:20px;">
                    <div class="card-header">
                        <b>Activos | Inactivos</b>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge text-bg-success">
                                <i class="fa-solid fa-circle-check fa-2x"></i> Activos
                            </span>
                            <span class="fs-4">{{$activos}}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-secondary">
                                <i class="fa-solid fa-circle-xmark fa-2x"></i> Inactivos
                            </span>
                            <span class="fs-4">{{$inactivos}}</span>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="card" style="margin-bottom: 20px;">
                    <div class="card-header">
                        <b>Admin | Usuario</b>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge text-bg-primary">
                                <i class="fa-solid fa-user-shield"></i> Admin
                            </span>
                            <span class="fs-4">{{$admins}}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge text-bg-warning">
                                <i class="fa-solid fa-user"></i> Usuario
                            </span>
                            <span class="fs-4">{{$userRol}}</span>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="card" style="margin-bottom: 10px;">
                    <div class="card-header">
                        <b>Total Usuarios</b>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="">
                                <i class="fa-solid fa-users fa-2x mb-2"></i>
                            </span>
                            <span class="fs-4">{{ $total}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reemplace la alerta por SweetAlert2  ejjsjsj-->
        <script>
            @if (session('ok'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: "{{ session('ok') }}",
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Error de validación',
                    html: "<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>"
                });
            @endif
        </script>


    </div>
@endsection