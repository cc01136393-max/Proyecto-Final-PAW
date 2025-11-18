{{-- =========================================================
    1) CONTEXTO DEL FORMULARIO
    - La variable $edit indica si el formulario está en modo edición.
    - Se considera "edición" cuando existe la variable $categoria
        (por ejemplo, en create no existe; en edit sí).
    ========================================================= --}}
@php
$edit = isset($ubicacion);
@endphp

{{-- =========================================================
    2) CUERPO DEL FORMULARIO (GRID BOOTSTRAP)
    - Usamos .row.g-3 para separar los campos con un gutter uniforme.
    - Cada .col-* define el ancho del campo en pantallas medianas+.
    ========================================================= --}}
<div class="row g-3">

    {{-- -----------------------------------------------------
        2.1) CAMPO: UBICACION (texto)
        - name="categoria" debe coincidir con el atributo en el modelo
            y con la regla de validación en el controlador.
        - maxlength="50" empata con VARCHAR(50) en la BD (consistencia).
        - value="{{ old('categoria', $edit ? $categoria->categoria : '') }}"
            repuebla el campo con el valor anterior si falló la validación
            (old), o con el valor del registro cuando se edita, o vacío en create.
        - required: obliga a completarlo antes de enviar.
        ----------------------------------------------------- --}}
    <div class="col-md-8">
        <label class="form-label">Ubicacion</label>
        <input
            type="text"
            name="ubicacion"
            class="form-control"
            required
            maxlength="50"
            value="{{ old('ubicacion', $edit ? $ubicacion->ubicacion : '') }}"
            {{-- Sugerencia opcional: autofocus en create --}}
            @if(!$edit) autofocus @endif
        >

        {{-- (Opcional) Mostrar error de validación bajo el campo
        @error('ubicacion')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
        --}}
    </div>

    {{-- -----------------------------------------------------
        2.2) CAMPO: ESTADO (select)
        - name="estado" debe coincidir con el atributo en el modelo.
        - required: obliga a seleccionarlo.
        - @selected(...) marca la opción según el valor actual:
            * old('estado', ...) para repoblar tras error de validación.
            * si es edición, toma $categoria->estado.
            * si es creación, por defecto 1 (Activo).
        - Nota: si en el modelo casteas 'estado' a integer/boolean,
            evitas problemas de comparación entre "1"/1.
        ----------------------------------------------------- --}}
    <div class="col-md-4">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select" required>
            <option value="1" @selected(old('estado', $edit ? $ubicacion->estado : 1) == 1)>Activo</option>
            <option value="0" @selected(old('estado', $edit ? $ubicacion->estado : 1) == 0)>Inactivo</option>
        </select>

        {{-- (Opcional) Mostrar error de validación bajo el campo
        @error('estado')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
        --}}
    </div>

    {{-- -----------------------------------------------------
        2.3) ACCIONES DEL FORMULARIO
        - Botón "Cancelar": regresa al índice de categorías.
        - Botón "Guardar/Actualizar": cambia el texto según $edit.
        - justify-content-end: alinea los botones a la derecha.
        - gap-2: separación horizontal entre botones.
        ----------------------------------------------------- --}}
    <div class="col-12 d-flex gap-2 justify-content-end">
        <a href="{{ route('ubicaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>

        <button type="submit" class="btn btn-primary">
            {{ $edit ? 'Actualizar' : 'Guardar' }}
        </button>
    </div>
</div>
