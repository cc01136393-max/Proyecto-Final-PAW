{{-- =========================================================
    1) PLANTILLA BASE Y TÍTULO
    - Hereda el layout principal.
    - Define el título de la pestaña para esta vista.
    ========================================================= --}}
@extends('layouts.app')
@section('title','Detalle Editorial')

{{-- =========================================================
    2) CONTENIDO PRINCIPAL
    - Contenedor Bootstrap con margen superior.
    - Encabezado con el ID y botón para volver al índice.
    ========================================================= --}}
@section('content')
<div class="container mt-4">
    <div class="d-flex align-items-center mb-3">
        {{-- Título con el identificador del editorial--}}
        <h1 class="h4 mb-0">Editorial #{{ $editorial->ideditorial }}</h1>

        {{-- Botón Volver al listado de categorías (rutas resource) --}}
        <a href="{{ route('editoriales.index') }}" class="btn btn-outline-secondary btn-sm ms-auto" title="Volver al listado">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </div>

    {{-- =====================================================
        3) TARJETA DE DETALLE
        - Muestra campos relevantes de la entidad.
        - Usa badges para representar el estado visualmente.
        ===================================================== --}}
    <div class="card">
        <div class="card-body">
            {{-- Nombre de la editorial --}}
            <p><b>Nombre:</b> {{ $editorial->editorial }}</p>

            {{-- Estado (badge verde/gris)
                NOTA: Si 'estado' pudiera venir como string ("1"/"0"),
                o castea en el modelo: protected $casts = ['estado' => 'integer'];
                o usa (int)$autor->estado para comparación confiable. --}}
            <p><b>Estado:</b>
                @if($editorial->estado === 1)
                    <span class="badge text-bg-success">Activo</span>
                @else
                    <span class="badge text-bg-secondary">Inactivo</span>
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
