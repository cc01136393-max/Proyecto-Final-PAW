@extends('layouts.app')
@section('title','Panel Préstamos')

@section('content')
@if (session('ok'))
<div class="alert alert-success">{{ session('ok') }}</div>
<script>
    setTimeout(function() {
        window.location.href = "{{route('prestamos.index')}}";
    }, 3000);
</script>
@endif

<div id="container">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-left:10%;margin-right:10%;">
        <h2>Panel Préstamos</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            &larr; Dashboard
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('prestamos.create') }}" class="btn btn-primary btn-sm">+ Nuevo Préstamo</a>
            @if(Auth::user()->rol === 'admin')
                <a href="{{ route(name: 'prestamos.export') }}" class="btn btn-success btn-sm">
                    Generar tabla de Excel 
                    <i class="fa-solid fa-file-excel"></i>
                </a>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" style="width:80%;margin:0 auto;">
            <thead class="table-light" style="vertical-align: middle; text-align: center;">
                <tr>
                    <th>ID</th>
                    <th>Libro</th>
                    <th>Usuario</th>
                    <th>Estado</th>
                    <th>Fecha<br>Préstamo</th>
                    <th>Fecha<br>Retorno</th>
                    <th>Fecha<br>Devolución<br>Máxima</th>
                    <th>Observación</th>
                    <th colspan="2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prestamos as $pr)
                <tr>
                    <td class="text-center">{{ $pr->idprestamo }}</td>
                    <td>{{ $pr->libro->titulo }}</td>
                    <td>{{ $pr->usuario->usuario}}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $pr->estado === 1 ? 'success' : 'danger' }}">
                            {{ $pr->estado == 1 ? 'Préstado' : 'Devuelto' }}
                        </span>
                    </td>
                    <td>{{ $pr->fecha_prestamo->format('Y-m-d') }}</td>
                    <td>{{ $pr->fecha_retorno ? $pr->fecha_retorno->format('Y-m-d') : '' }}</td>
                    <td>{{ optional($pr->fecha_devolucion_max)->format('Y-m-d') }}</td>
                    <td>{{ $pr->observacion }}</td>

                    @if(Auth::user()->rol === 'admin')
                        <td class="text-center">
                            <a href="{{ route('prestamos.edit', $pr) }}" class="btn btn-success btn-sm">Editar</a>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('prestamos.destroy', $pr) }}" method="POST" onsubmit="return confirm('¿Seguro/a de eliminar préstamo?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    @else
                        @if($pr->estado == 1)
                            <td colspan="2" class="text-center">
                                <form action="{{ route('prestamos.destroy', $pr) }}" method="POST" onsubmit="return confirm('¿Seguro/a de eliminar préstamo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        @else
                            <td colspan="2" class="text-center">
                                <button class="btn btn-secondary btn-sm" disabled>Eliminar</button>
                            </td>
                        @endif
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">
                        <div class="alert alert-danger mb-0">Sin registros</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $prestamos->links() }}
</div>
@endsection
