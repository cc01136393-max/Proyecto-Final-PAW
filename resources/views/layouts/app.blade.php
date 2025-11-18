<!DOCTYPE html> <!-- Define el tipo de documento como HTML5 -->
<html lang="es"> <!-- Etiqueta raíz del documento, con atributo de idioma español -->
<head>
    <meta charset="UTF-8"> <!-- Define la codificación de caracteres del documento (UTF‑8) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Hace que la página sea responsiva, ajustando el ancho al dispositivo y estableciendo zoom inicial en 1 -->

    <title>@yield('title', config('app.name', 'CRUD'))</title>
    <!--
        Establece el título de la pestaña del navegador.
        Utiliza la función Blade `config()` para obtener el nombre de la aplicación desde config/app.php;
        si no está definido, mostrará “Laravel” como valor por defecto.
    -->

    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Estilo CSS -->
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
    <!--
        Enlaza la hoja de estilos de Bootstrap.
        `asset('css/bootstrap.min.css')` genera la URL correcta según la configuración de tu proyecto Laravel.
    -->

    <style>
        /* --- Paginación: normaliza tamaño de iconos y evita desbordes --- */
        nav[role="navigation"] svg,
        .pagination .page-link svg,
        .pagination .page-link i {
            width: 1rem !important;
            /* ~16px */
            height: 1rem !important;
            font-size: 0.875rem !important;
            /* para <i> FA */
            vertical-align: -0.125em;
            /* alinea mejor con el texto */
        }

        .pagination .page-link {
            padding: .25rem .5rem;
            /* compacta el botón */
            line-height: 1.2;
            font-size: .875rem;
            /* ~14px */
        }

        .pagination {
            flex-wrap: wrap;
            /* si hay muchas páginas, que salte de línea */
            gap: .25rem;
            /* separa un poco los botones */
        }

        /* Si usas Font Awesome inline SVG (v6) y se agranda fuera de control */
        .page-link .svg-inline--fa {
            width: 1em;
            height: 1em;
            font-size: .875rem;
        }
    </style>
</head>
<body>
    <div id="app">
        @yield('content')
        <!--
            Directiva de Blade para incluir el contenido de cada vista hija.
            En las plantillas que extiendan esta, todo lo que definas dentro de
            `@section('content') ... @endsection` se insertará aquí.
        -->
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <!--
        Incluye el script de JavaScript de Bootstrap (que ya incluye Popper.js).
        Nuevamente, `asset()` se encarga de calcular la ruta correcta.
    -->
    <!-- FontAweson JS -->
    <script src="{{ asset('fontaweson/fontawesome.js') }}"></script>
</body>
</html>