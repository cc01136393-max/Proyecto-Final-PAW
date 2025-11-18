{{-- =========================================================
    1) Plantilla base y metadatos de la vista
    - Hereda layout principal.
    - Define el título de la página.
    ========================================================= --}}
@extends('layouts.app')
@section('title','Editorial')

{{-- =========================================================
    2) Contenido principal
    - Contenedor Bootstrap, título y barra de acciones.
    ========================================================= --}}
@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Panel Editorial</h1>

    {{-- Barra de acciones: volver al Dashboard / crear nueva Ubicacion --}}
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        {{-- Botón: volver al Dashboard (usa la ruta nombrada "dashboard") --}}
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            &larr; Dashboard
        </a>

        {{-- Botón: ir al formulario de creación (editoriales.create) - ms-auto empuja este botón a la derecha --}}
        <a href="{{ route('editoriales.create') }}" class="btn btn-primary btn-sm ms-auto">
            <i class="fa-solid fa-plus"></i> Nueva
        </a>
    </div>

    {{-- =====================================================
        3) Mensaje flash de éxito y redirección opcional
        - Si existe session('ok'), muestra alerta y redirige al índice tras 3 segundos (UX de confirmación).
        ===================================================== --}}
    @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
    <script>
        setTimeout(function() {
            window.location.href = "{{ route('editoriales.index') }}";
        }, 3000);
    </script>
    @endif

    {{-- =====================================================
        4) Rama con datos / sin datos
        - Si hay categorías, muestra tabla + paginación.
        - Si no, muestra alerta informativa.
        ===================================================== --}}
    @if($editoriales->count())
    {{-- -----------------------------------------------------
        4.1) Tabla responsive
        - Encabezados: ID, nombre, estado y acciones.
        - "align-middle" centra verticalmente las celdas.
        ----------------------------------------------------- --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Editorial</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>

                {{-- =============================================
                    5) Iteración de filas - Por cada categoría, imprime datos y acciones.
                    ============================================= --}}
                @foreach($editoriales as $c)
                <tr>
                    {{-- ID de la editorialr (ej. ideditorial INT PK) --}}
                    <td>{{ $c->ideditorial }}</td>

                    {{-- Nombre del editorial --}}
                    <td>{{ $c->editorial }}</td>

                    {{-- Estado con badge:
                        - Si estado === 1 → Activo, si no → Inactivo
                        - (int) fuerza conversión por si viene como string.
                        - Alternativa: $casts en el modelo. --}}
                    <td>
                        @if((int)$c->estado === 1)
                        <span class="badge text-bg-success">Activo</span>
                        @else
                        <span class="badge text-bg-danger">Inactivo</span>
                        @endif
                    </td>

                    {{-- Acciones a la derecha: ver / editar / eliminar --}}
                    <td class="text-end">
                        {{-- Ver detalle (editoriales.show) --}}
                        <a href="{{ route('editoriales.show', $c) }}" class="btn btn-outline-secondary btn-sm" title="Ver">
                            <i class="fa-regular fa-eye"></i>
                        </a>

                        {{-- Editar (editoriales.edit) --}}
                        <a href="{{ route('editoriales.edit', $c) }}" class="btn btn-warning btn-sm" title="Editar">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        {{-- Eliminar (editoriales.destroy)
                            - CSRF obligatorio.
                            - @method('DELETE') para emular verbo DELETE.
                            - confirm() para evitar borrado accidental. --}}
                        <form action="{{ route('editoriales.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este editorial?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" title="Eliminar">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    {{-- =====================================================
        6) Paginación
        - Muestra enlaces de paginación para $categorias.
        - Si usas Bootstrap 5: Paginator::useBootstrapFive()  en App\Providers\AppServiceProvider::boot().
        ===================================================== --}}
    {{ $editoriales->links() }}

    @else
    {{-- =====================================================
        7) Estado vacío (sin registros)
        - Mensaje informativo cuando no hay data.
        ===================================================== --}}
    <div class="alert alert-info">No hay editorial registrado.</div>
    @endif
</div>
@endsection