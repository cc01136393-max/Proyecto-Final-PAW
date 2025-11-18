<?php

namespace App\Http\Controllers;
use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::latest('idautor')->paginate(5);
        return view('autores.index', compact('autores'));
    }

    public function create()
    {
        return view('autores.create');
    }

    public function store(Request $request)
    {
        // 1) Validación
        $data = $request->validate([
            'autor' => ['required', 'string', 'max:150', 'unique:autores,autor'],
            'estado' => ['required','integer','in:0,1'],
        ]);

         // 2) Creación
        Autor::create($data);

        // 3) Redirección
        return redirect()->route('autores.index')->with('ok', 'Autor registrado correctamente.');
    }


        /**
     * Display the specified resource.
     */
    public function show(Autor $autor)
    {
        return view('autores.show', compact('autor'));
    }

    public function edit(Autor $autor)
    {
        return view('autores.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor)
    {
        $data = $request->validate([
            'autor' => ['required', 'string', 'max:150', 'unique:autores,autor,' . $autor->idautor . ',idautor'],
            'estado' => ['required','integer','in:0,1'],
        ]);

        // 2) Actualización
        $autor->update($data);

        // 3) Redirección
        return redirect()->route('autores.index')->with('ok', 'Autor actualizado correctamente.');
    }

    public function destroy(Autor $autor)
    {
        if ($autor->libros()->exists()) {
            return redirect()->route('autores.index')
                ->withErrors('No se puede eliminar el autor, tiene libros asociados.');
        }

        $autor->delete();
        return redirect()->route('autores.index')->with('ok', 'Autor eliminado correctamente.');
    }
}
