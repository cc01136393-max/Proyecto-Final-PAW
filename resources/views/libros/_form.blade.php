@php
    $edit = isset($libro);
    $hasId = $edit && $libro->getKey(); // !empty ($libro->idlibro)
@endphp

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Título</label>
        <input 
            type="text" 
            name="titulo" 
            class="form-control" 
            required 
            maxlength="120"
            value="{{ old('titulo', $edit ? $libro->titulo : '') }}"
            @if(!$edit) autofocus @endif
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Género</label>
        <select name="genero_id" class="form-select" required>
            <option value="" disabled selected>Seleccione un género</option>
            @foreach ($generos as $ge)
                <option value="{{ $ge->idgenero }}" 
                    {{ (string) old('genero_id', $selecteIdG) === (string) $ge->idgenero ? 'selected' : '' }}>
                    {{ $ge->genero }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Ubicación</label>
        <select name="ubicacion_id" class="form-select" required>
            <option value="" disabled selected>Seleccione una ubicación</option>
            @foreach ($ubicaciones as $ub)
                <option value="{{ $ub->idubicacion }}" 
                    {{ (string) old('ubicacion_id', $selecteIdU) === (string) $ub->idubicacion ? 'selected' : '' }}>
                    {{ $ub->ubicacion }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Autor</label>
        <select name="autor_id" class="form-select" required>
            <option value="" disabled selected>Seleccione un autor</option>
            @foreach ($autores as $a)
                <option value="{{ $a->idautor }}" 
                    {{ (string) old('autor_id', $selecteIdA) === (string) $a->idautor ? 'selected' : '' }}>
                    {{ $a->autor }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Editorial</label>
        <select name="editorial_id" class="form-select" required>
            <option value="" disabled selected>Seleccione una editorial</option>
            @foreach ($editoriales as $e)
                <option value="{{ $e->ideditorial }}" 
                    {{ (string) old('editorial_id', $selecteIdE) === (string) $e->ideditorial ? 'selected' : '' }}>
                    {{ $e->editorial }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">ISBN</label>
        <input 
            type="text" 
            name="isbn" 
            class="form-control" 
            required 
            maxlength="50"
            value="{{ old('isbn', $edit ? $libro->isbn : '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Año de publicación</label>
        <input 
            type="number" 
            name="anio" 
            class="form-control" 
            min="1000" max="{{ date('Y') + 1 }}" 
            required
            value="{{ old('anio', $edit ? $libro->anio : date('Y')) }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Ejemplares Totales</label>
        <input 
            type="number" 
            name="ejemplares_total" 
            class="form-control" 
            min="1" 
            required
            value="{{ old('ejemplares_total', $edit ? $libro->ejemplares_total : 1) }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Ejemplares Disponibles</label>
        <input 
            type="number" 
            name="ejemplares_disponibles" 
            class="form-control" 
            min="0"
            required
            value="{{ old('ejemplares_disponibles', $edit ? $libro->ejemplares_disponibles : 1) }}">
    </div>

    <div class="col-md-8">
        <label class="form-label">Detalle</label>
        <textarea name="detalle" class="form-control" rows="3">{{ old('detalle', $edit ? $libro->detalle : '') }}</textarea>
    </div>

    <div class="{{ $hasId ? 'col-md-4' : 'col-md-4' }}">
        <label class="form-label">Fotografía</label>
        <input type="file" name="foto" accept="image/*" class="form-control">
    </div>

    @if ($hasId)
        <div class="col-md-4">
            <label class="form-label">Imagen Actual</label>
            <br>
            <img src="{{ $libro->foto_url }}" 
                alt="FotoLibro" 
                style="width:100px;height:100px;object-fit:cover;border-radius:8px;">
        </div>
    @endif

    <div class="col-md-4">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
            <option value="vigente" @selected(old('estado', $edit ? $libro->estado : 'vigente') === 'activo')>Vigente</option>
            <option value="dado_de_baja" @selected(old('estado', $edit ? $libro->estado : 'Vigente') === 'dado_de_baja')>Dado de Baja</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Disponibilidad</label>
        <select name="disponibilidad" class="form-select" required>
            <option value="disponible" @selected(old('disponibilidad', $edit ? $libro->disponibilidad : 'disponible') === 'disponible')>Disponible</option>
            <option value="en_uso" @selected(old('disponibilidad', $edit ? $libro->disponibilidad : 'disponible') === 'en_uso')>En uso</option>
            <option value="reservado" @selected(old('disponibilidad', $edit ? $libro->disponibilidad : 'disponible') === 'reservado')>Reservado</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Fecha de Registro</label>
        <input 
            type="date" 
            name="fecharegistro" 
            class="form-control" 
            required
            value="{{ old('fecharegistro', $edit ? $libro->fecharegistro : now()->format('Y-m-d')) }}">
    </div>
</div>

<div class="mt-3 d-flex gap-2 justify-content-end">
    <a href="{{ route('libros.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">
        {{ $edit ? 'Actualizar' : 'Guardar' }}
    </button>
</div>
