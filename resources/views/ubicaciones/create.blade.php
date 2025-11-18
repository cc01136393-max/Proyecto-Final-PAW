{{-- =========================================================
    1) PLANTILLA BASE Y TÍTULO
    - Extiende el layout principal.
    - Define el título de la pestaña/encabezado para la vista.
    ========================================================= --}}
@extends('layouts.app')
@section('title','Nueva Ubicaciones')

{{-- =========================================================
    2) CONTENIDO PRINCIPAL
    - Contenedor Bootstrap con margen superior.
    - Título de la página.
    ========================================================= --}}
@section('content')
<div class="container mt-4">
    <h1 class="h4 mb-3">Nueva Ubicaciones</h1>

    {{-- =====================================================
        3) BLOQUE DE ERRORES DE VALIDACIÓN (GLOBALES)
        - Si existieron errores en el request anterior, se listan aquí.
        - $errors->any() verifica si hay errores.
        - $errors->all() devuelve un array con todos los mensajes.
        ===================================================== --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- =====================================================
        4) FORMULARIO: CREAR CATEGORÍA
        - action: ruta nombrada hacia store() del CategoriaController.
        - method="POST": crea un nuevo registro.
        - @csrf: token anti-CSRF obligatorio en formularios POST.
        - class="card card-body": tarjeta Bootstrap para presentar el form.
        - Se incluye el partial 'categorias._form' con los campos,
            que reutilizamos también en la vista de edición.
        ===================================================== --}}
    <form action="{{ route('ubicaciones.store') }}" method="POST" class="card card-body">
        @csrf

        {{-- -------------------------------------------------
            4.1) CAMPOS DEL FORMULARIO (PARTIAL)
            - El partial debe contener los inputs/selects y los
                botones de acción (Guardar/Cancelar).
            - En modo "create" el partial NO tiene @method('PUT').
                (Ese se usa solo en la vista de edición).
            ------------------------------------------------- --}}
        @include('ubicaciones._form')
    </form>
</div>
@endsection