<?php

use Illuminate\Support\Facades\Route;              // Clase de Laravel para definir rutas web
use App\Http\Controllers\AuthController;           // Controlador de autenticación (login, registro, logout)
use App\Http\Controllers\DashboardController;      // Controlador para mostrar el dashboard
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\PrestamosController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EditorialController;
use Illuminate\Support\Facades\Auth;               // Fachada de autenticación (no se usa directamente aquí)
use App\Http\Controllers\UsuarioController;        // Controlador para crud usuarios
use App\Models\Genero;

// Ruta principal: GET "/"
Route::get('/', function () {
    return view('welcome');                        // Muestra la vista "welcome.blade.php"
});

// Mostrar formulario de login: GET "/login"
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
// name('login') permite usar route('login') en enlaces y formularios

// Mostrar formulario de registro: GET "/register"
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');

// Procesar login: POST "/login"
Route::post('login', [AuthController::class, 'login']);

// Procesar registro: POST "/register"
Route::post('register', [AuthController::class, 'register']);

// Mostrar dashboard: GET "/dashboard"
// Protegida por middleware('auth') → solo accesible si el usuario está autenticado
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Cerrar sesión: POST "/logout"
// También protegida por middleware('auth')
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas del modulo de Usuarios (CRUD)
// =================================
Route::middleware('auth', 'admin')->group(function () {
    Route::resource('usuarios', UsuarioController::class)
        ->parameters(['usuarios' => 'usuario']);
    // binding por 'idsuario en el modelo'
});

Route::middleware('auth', 'admin')->group(function () {
    Route::resource('libros', LibroController::class)
        ->parameters(['libros' => 'libro']);
    // binding por 'idequipo en el modelo'
});
Route::middleware('auth', 'admin')->group(function () {
    Route::resource('generos', GeneroController::class)
        ->parameters(['generos' => 'genero']);
    // binding por 'idgenero en el modelo'
});
Route::middleware('auth', 'admin')->group(function () {
    Route::resource('ubicaciones', UbicacionController::class)
        ->parameters(['ubicaciones' => 'ubicacion']);
    // binding por 'idubicacion en el modelo'
});

Route::middleware('auth', 'admin')->group(function () {
    Route::resource('autores', AutorController::class)
        ->parameters(['autores' => 'autor']);
    // binding por 'idautor en el modelo'
});
Route::middleware('auth', 'admin')->group(function () {
    Route::resource('editoriales', EditorialController::class)
        ->parameters(['editoriales' => 'editorial']);
    // binding por 'ideditorial en el modelo'
});
/** 
Route::resource('libros', LibroController::class);
*/

/** Modulo Categorías */
Route::resource('generos', GeneroController::class)->parameters(['generos' => 'genero']);

/** Modulo Ubicaciones */
Route::resource('ubicaciones', UbicacionController::class)->parameters(['ubicaciones' => 'ubicacion']);



Route::middleware('auth')->group(function () {
    //Rutas del CRUD de prestamos
    /** Modulo Prestamos */
    Route::resource('prestamos', PrestamosController::class)
        ->parameters(['prestamos' => 'prestamo'])->except(['show']);
Route::get('prestamos/export', [PrestamosController::class, 'exportExcel'])
    ->name('prestamos.export')
    ->middleware('admin');
});

/** Modulo Libros */
Route::resource('libros', LibroController::class)->parameters(['libros' => 'libro']);

/** Modulo Autores*/
Route::resource('autores', AutorController::class)->parameters(['autores' => 'autor']);

/** Modulo Editoriales*/
Route::resource('editoriales', EditorialController::class)->parameters(['editoriales' => 'editorial']);
