{{-- =========================================================
    1) PLANTILLA BASE Y TÍTULO
    - Hereda la plantilla principal de la app.
    - Define el título que mostrará el layout/base.
    ========================================================= --}}
@extends('layouts.app')
@section('title','Editar Editorial')

{{-- =========================================================
    2) CONTENIDO PRINCIPAL
    - Contenedor Bootstrap con margen superior.
    - Encabezado que muestra el ID de la categoría a editar.
    ========================================================= --}}
@section('content')
<div class="container mt-4">
    <h1 class="h4 mb-3">Editar Editorial #{{ $editorial->ideditorial }}</h1>

    {{-- =====================================================
        3) ERRORES DE VALIDACIÓN (GLOBALES)
        - Si hubo errores en la petición anterior, se listan aquí.
        - $errors->any(): ¿existen errores?
        - $errors->all(): arreglo de mensajes de error.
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
        4) FORMULARIO: ACTUALIZAR CATEGORÍA
        - action: ruta nombrada hacia update() de CategoriaController.
        - method="POST" + @method('PUT'): emula verbo HTTP PUT.
        - @csrf: token anti-CSRF obligatorio.
        - class="card card-body": se muestra en tarjeta Bootstrap.
        - Se incluye el partial 'categorias._form' que contiene los
            campos y los botones (Guardar/Actualizar, Cancelar).
        ===================================================== --}}
    <form action="{{ route('editoriales.update', $editorial) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')

        {{-- -------------------------------------------------
            4.1) CAMPOS DEL FORMULARIO (PARTIAL REUTILIZABLE)
            - El partial detecta modo edición con $edit = isset($categoria).
            - Repuebla valores con old(...) o con $categoria->propiedad.
            - IMPORTANTE: fuera de este include ya están @csrf y @method('PUT').
            ------------------------------------------------- --}}
        @include('editoriales._form')
    </form>
</div>
@endsection
