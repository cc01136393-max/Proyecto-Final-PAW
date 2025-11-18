@php
$edit = isset($prestamo);
$hasId = $edit && $prestamo->getKey();
$isAdmin = auth()->check() && auth()->user()->rol === 'admin';

// Lógica de fechas mejorada
$fechaPrestamoDefault = $edit ? ($prestamo->fecha_prestamo ? $prestamo->fecha_prestamo->format('Y-m-d') : '') : now()->format('Y-m-d');
$fechaRetornoDefault = $edit ? ($prestamo->fecha_retorno ? $prestamo->fecha_retorno->format('Y-m-d') : '') : '';
$fechaDevolucionMaxDefault = $edit ? ($prestamo->fecha_devolucion_max ? $prestamo->fecha_devolucion_max->format('Y-m-d') : '') : '';
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Libro</label>
        <select name="libro_id" class="form-select" required>
            <option value="" @if(!$edit) selected @endif disabled>Seleccione Libro</option>
            @foreach ($libros as $l)
            <option value="{{ $l->idlibro }}" {{ (string) old('libro_id', $selecteIdL) === (string) $l->idlibro ? 'selected' : ''}}>
                {{ $l->titulo }}
            </option>
            @endforeach
        </select>
        @error('libro_id')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    @if($isAdmin)
    <div class="col-md-6">
        <label class="form-label">Usuario</label>
        <select name="usuario_id" class="form-select" required>
            <option value="" @if(!$edit) selected @endif disabled>Seleccione usuario</option>
            @foreach ($usuarios as $us)
            <option value="{{ $us->idusuario }}" {{ (string) old('usuario_id', $selecteIdU) === (string) $us->idusuario ? 'selected' : ''}}>
                {{ $us->usuario }}
            </option>
            @endforeach
        </select>
        @error('usuario_id')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    @else
    <div class="col-md-6">
        <label class="form-label">Usuario</label>
        <input type="text" class="form-control" value="{{ auth()->user()->usuario }}" disabled>
        <input type="hidden" name="usuario_id" value="{{ auth()->id() }}">
    </div>
    @endif

    <div class="col-md-6">
        <label class="form-label">Fecha de Préstamo</label>
        <input type="date" name="fechaprestamo" class="form-control" required
            value="{{ old('fechaprestamo', $fechaPrestamoDefault) }}">
        @error('fechaprestamo')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    @if($isAdmin)
    <div class="col-md-6">
        <label class="form-label">Fecha de Retorno</label>
        <input type="date" name="fecharetorno" class="form-control"
            value="{{ old('fecharetorno', $fechaRetornoDefault) }}">
        @error('fecharetorno')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    @endif

    @if($isAdmin)
    <div class="col-md-6">
        <label class="form-label">Fecha de Devolución Máxima</label>
        <input type="date" name="fecha_devolucion_max" class="form-control"
            min="{{ old('fechaprestamo', $fechaPrestamoDefault) }}"
            value="{{ old('fecha_devolucion_max', $fechaDevolucionMaxDefault) }}">
        @error('fecha_devolucion_max')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    @endif

    @if($isAdmin)
    <div class="col-md-6">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
            @foreach (['activo' => 'Préstado', 'inactivo' => 'Devuelto'] as $val => $txt)
            <option value="{{ $val }}" @selected(old('estado', $edit ? ($prestamo->estado == 1 ? 'activo' : 'inactivo') : 'activo') === $val)>
                {{ $txt }}
            </option>
            @endforeach
        </select>
    </div>
    @else
    @if(!$edit)
    <input type="hidden" name="estado" value="activo">
    @endif
    @endif

    <div class="col-md-12">
        <label class="form-label">Observación</label>
        <textarea name="observacion" class="form-control" rows="3">{{ old('observacion', $edit ? $prestamo->observacion : '') }}</textarea>
        @error('observacion')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    @if($isAdmin || !$edit)
    <button class="btn btn-primary">{{ $edit ? 'Actualizar' : 'Guardar' }}</button>
    @endif
    <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">Cancelar</a>
</div>