<?php
namespace App\Http\Controllers;
// Importamos las clases necesarias para trabajar con peticiones, autenticación y hashing
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1) Mostrar el formulario de login
    public function showLoginForm()
    {
        // Retorna la vista ubicada en resources/views/auth/login.blade.php
        return view('auth.login');
    }
    // 2) Mostrar el formulario de registro
    public function showRegisterForm()
    {
        // Retorna la vista ubicada en resources/views/auth/register.blade.php
        return view('auth.register');
    }
    // 3) Proceso de registro
    public function register(Request $request)
    {
        // Valida los datos enviados desde el formulario
        $data = $request->validate([
            'usuario' => 'required|string|unique:usuarios,usuario', // Obligatorio, string y único en la tabla usuarios
            'email'   => 'required|email|unique:usuarios,email',    // Obligatorio, formato email y único
            'clave'   => 'required|string|min:6|confirmed',         // Obligatorio, mínimo 6 caracteres y confirmado (clave_confirmation)
        ]);
        // Crea un nuevo usuario en la base de datos
        $user = Usuario::create([
            'usuario' => $data['usuario'],            // Nombre de usuario
            'email'   => $data['email'],              // Correo
            'clave'   => Hash::make($data['clave']),  // Hashea la contraseña para seguridad
            'rol'     => 'usuario',                   // Rol por defecto
            'estado'  => 1,                           // Activo por defecto
        ]);
        // Inicia sesión automáticamente después de registrarse
        Auth::login($user);

        // Redirige al dashboard
        return redirect('/dashboard');
    }
    // 4) Cierre de sesión
    public function logout(Request $request)
    {
        Auth::logout();                               // Cierra la sesión del usuario autenticado
        $request->session()->invalidate();            // Invalida la sesión para evitar reutilización
        $request->session()->regenerateToken();       // Regenera el token CSRF por seguridad
        return redirect('/login');                    // Redirige a la pantalla de login
    }
    // 5) Proceso de login
    public function login(Request $request)
    {
        // Valida que se hayan enviado el usuario/email y la contraseña
        $request->validate([
            'login'    => 'required|string', // Puede ser usuario o email
            'password' => 'required|string', // Contraseña
        ]);
        // Captura el valor del campo login
        $loginInput = $request->input('login');
        // Detecta si el valor ingresado es un email o un nombre de usuario
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL)? 'email': 'usuario';
        // Crea el arreglo de credenciales para autenticación
        $credentials = [
            $field    => $loginInput,              // Email o usuario según lo detectado
            'password'=> $request->input('password'), // Laravel verificará el hash usando getAuthPassword()
            'estado'  => 1,                        // Solo permite usuarios activos
        ];
        // Intenta autenticar al usuario con las credenciales
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();    // Previene ataques de fijación de sesión
            return redirect()->intended('/dashboard'); // Redirige a la página original o al dashboard
        }
        // Si las credenciales no son correctas, retorna al formulario con error
        return back()
            ->withErrors(['login' => 'Credenciales inválidas o usuario inactivo.'])
            ->onlyInput('login'); // Mantiene el campo login para que el usuario no tenga que escribirlo de nuevo
    }
}