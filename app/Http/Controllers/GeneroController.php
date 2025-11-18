<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GeneroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //LISTADO PAGINADO
        $generos = Genero::orderBy('idgenero', 'desc')->paginate(5);
        return view('generos.index', compact('generos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('generos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'genero' => ['required','string','max:50','unique:generos,genero'],
        'estado' => ['required','integer','in:0,1'],
        ],[
            'genero.required' => 'El genero es obligatorio.',
            'genero.max'      => 'El genero no debe exceder 50 caracteres.',
            'genero.unique'   => 'Ya existe un genero con ese nombre.',
            'estado.required'    => 'El estado es obligatorio.',
            'estado.in'          => 'El estado debe ser 0 (inactivo) o 1 (activo).',
        ]);

        Genero::create($data);

        return redirect()->route('generos.index')->with('ok','Genero creado correctamente.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Genero $genero)
    {
        return view('generos.show', compact('genero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genero $genero)
    {
        return view('generos.edit', compact('genero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genero $genero)
    {
        $data = $request->validate([
        'genero' => ['required','string','max:50', Rule::unique('generos','genero')->ignore($genero->idgenero,'idgenero'),
        ],
        'estado' => ['required','integer','in:0,1'],
    ],[
            'genero.required' => 'El genero es obligatorio.',
            'genero.max'      => 'El genero no debe exceder 50 caracteres.',
            'genero.unique'   => 'Ya existe un genero con ese nombre.',
            'estado.required'    => 'El estado es obligatorio.',
            'estado.in'          => 'El estado debe ser 0 (inactivo) o 1 (activo).',
        ]);

        $genero->update($data);

        return redirect()->route('generos.index')->with('ok','Genero actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genero $genero)
    {
        $genero->delete();

        return redirect()->route('generos.index')->with('ok', 'Genero eliminado correctamente.');
    }
}
