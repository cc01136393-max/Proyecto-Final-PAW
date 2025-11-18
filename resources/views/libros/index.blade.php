@extends('layouts.app')
@section('title', 'Panel Libros')

@section('content')
@if (session('ok'))
<div class="alert alert-success text-center">{{ session('ok') }}</div>
<script>
    setTimeout(function() {
        window.location.href = "{{ route('libros.index') }}";
    }, 3000);
</script>
@endif

<div id="container">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-left:10%;margin-right:10%;">
        <h2>Panel Libros</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                &larr; Dashboard
            </a>
            <a href="{{ route('libros.create') }}" class="btn btn-primary btn-sm">+ Nuevo Libro</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" style="width:90%;margin:0 auto;">
            <thead class="table-light text-center align-middle">
                <tr>
                    <th>N°</th>
                    <th colspan="2">Libro</th>
                    <th>Género</th>
                    <th>Ubicación</th>
                    <th>Autor</th>
                    <th>Editorial</th>
                    <th>Año</th>
                    <th>Ejemplares<br>Totales</th>
                    <th>Ejemplares<br>Disponibles</th>
                    <th>Estado</th>
                    <th>Disponibilidad</th>
                    <th>Fecha<br>Registro</th>
                    <th colspan="2">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($libros as $lib)
                <tr>
                    <td class="text-center">{{ $lib->idlibro }}</td>
                    <td>{{ $lib->titulo }}</td>
                    <td>
                        <img src="{{ $lib->foto_url }}" alt="FotoLibro" style="width:40px;object-fit:cover;border-radius:8px;">
                    </td>
                    <td>{{ $lib->genero }}</td>
                    <td>{{ $lib->ubicacion }}</td>
                    <td>{{ $lib->autor }}</td>
                    <td>{{ $lib->editorial }}</td>

                    <td class="text-center">{{ $lib->anio }}</td>
                    <td class="text-center">{{ $lib->ejemplares_total }}</td>
                    <td class="text-center">{{ $lib->ejemplares_disponibles }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $lib->estado === 'activo' ? 'success' : 'danger' }}">
                            {{ ucfirst($lib->estado) }}
                        </span>
                    </td>

                    <td>{{ str_replace('_', ' ', ucfirst($lib->disponibilidad)) }}</td>
                    <td>{{ $lib->fecharegistro }}</td>
                    <td class="text-center">
                        <a href="{{ route('libros.edit', $lib) }}" class="btn btn-success btn-sm">Editar</a>
                    <td class="text-center">
                        <form action="{{ route('libros.destroy', $lib) }}" method="POST" onsubmit="return confirm('¿Seguro/a de eliminar este libro?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="14" class="text-center">
                        <div class="alert alert-danger mb-0">Sin registros</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación (si usas ->paginate()) --}}
    {{ $libros->links() }}
</div>
@endsection