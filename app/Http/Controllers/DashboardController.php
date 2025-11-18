<?php
namespace App\Http\Controllers;
// Define el namespace, ubicando este controlador dentro de App\Http\Controllers

use Illuminate\Http\Request;
// Importa la clase Request, por si necesitas recibir datos de formularios o peticiones HTTP (aquí no se usa, pero está lista para usarse)

// Definición del controlador
class DashboardController extends Controller
{
    // Método principal que mostrará la vista del dashboard
    public function index()
    {
        // Retorna la vista ubicada en resources/views/dashboard.blade.php
        // Esta vista se mostrará cuando un usuario autenticado acceda a /dashboard
        return view('dashboard');
    }
}