<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;


class UsuarioController extends Controller

{
    private function saveFoto(?UploadedFile $file, string $destDir, string|int $id): void
    {
        if (!$file) return;
        if (!is_dir ($destDir)) {
            @mkdir ($destDir,0755, true);

    }
    foreach (['jpg','jpeg', 'png', 'webp'] AS $ext){
        $old = "{$destDir}/{$id}.{$ext}";
        if(is_file($old))@unlink($old);

    }
    $ext = strtolower($file->getClientOriginalExtension()?:'jpg');
    if (!in_array($ext,['jpg', 'jpeg', 'png','webp'])) $ext = 'jpeg';
    $file->move($destDir,"{$id}.{$ext}");
    
    }

     public function index(Request $request)
    {
        $q = $request->get('q');

        $usuarios = Usuario::when($q, function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('usuario', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('rol', 'like', "%{$q}%");
            });
        })
            ->orderBy('idusuario', 'desc')
            ->paginate(5)
            ->withQueryString();

            $agg = Usuario::selectRaw("
                COUNT(*) AS total, 
                SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) AS activos,

                SUM(CASE WHEN rol = 'admin' THEN 1 ELSE 0 END) AS
                admins,
                SUM(CASE WHEN rol = 'usuario' THEN 1 ELSE 0 END) AS usuarios

            ")->first();
            $total = (int) $agg->total;
            $activos = (int) $agg->activos;
            $inactivos = $total - $activos;
            $admins = (int) $agg->admins;
            $userRol = (int) $agg->usuarios;


        return view('users.index', compact('usuarios', 'q', 'total', 'activos','inactivos','admins','userRol'));
    }
    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'usuario' => ['required', 'string', 'max:255', 'unique:usuarios,usuario'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'rol' => ['required', 'string', 'max:50'],
            'estado' => ['required', 'in:0,1'],
            'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $u = new Usuario();
        $u->usuario = $data['usuario'];
        $u->email = $data['email'];
        $u->clave = Hash::make($data['password']);
        $u->rol = $data['rol'];
        $u->estado = (int) $data['estado'];
        $u->save();
        

        // $u = \App\Models\Usuario::create($data); // se genera idusuario

        // Guardar foto si viene
        $this->saveFoto($request->file('foto'), public_path('img/usuarios'), $u->idusuario);


        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado correctamente.');
    }
    public function edit(Usuario $usuario)
    {
        return view('users.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {

        $data = $request->validate([
            'usuario' => ['required', 'string', 'max:255', 'unique:usuarios,usuario,' . $usuario->idusuario . ',idusuario'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email,' . $usuario->idusuario . ',idusuario'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'rol' => ['required', 'string', 'max:50'],
            'estado' => ['required', 'in:0,1'],
        ]);

        $usuario->usuario = $data['usuario'];
        $usuario->email = $data['email'];


        if (!empty($data['password'])) {
            $usuario->clave = Hash::make($data['password']);
        }

        $usuario->rol = $data['rol'];
        $usuario->estado = (int) $data['estado'];
        $usuario->save();

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado.');
    }
}