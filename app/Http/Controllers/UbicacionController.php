<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UbicacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //LISTADO PAGINADO
        $ubicaciones = Ubicacion::orderBy('idubicacion', 'desc')->paginate(5);
        return view('ubicaciones.index', compact('ubicaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ubicaciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
      'ubicacion' => ['required','string','max:50','unique:ubicaciones,ubicacion'],
      'estado' => ['required','integer','in:0,1'],
        ],[
            'ubicacion.required' => 'La ubicacion es obligatoria.',
            'ubicacion.max'      => 'La ubicacion no debe exceder 50 caracteres.',
            'ubicacion.unique'   => 'Ya existe una ubicacion con ese nombre.',
            'estado.required'    => 'El estado es obligatorio.',
            'estado.in'          => 'El estado debe ser 0 (inactivo) o 1 (activo).',
        ]);

        Ubicacion::create($data);

        return redirect()->route('ubicaciones.index')->with('ok','Ubicacion creada correctamente.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Ubicacion $ubicacion)
    {
        return view('ubicaciones.show', compact('ubicacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ubicacion $ubicacion)
    {
        return view('ubicaciones.edit', compact('ubicacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ubicacion $ubicacion)
    {
        $data = $request->validate([
        'ubicacion' => ['required','string','max:50', Rule::unique('ubicaciones','ubicacion')->ignore($ubicacion->idubicacion,'idubicacion'),
        ],
        'estado' => ['required','integer','in:0,1'],
    ],[
            'ubicacion.required' => 'La ubicacion es obligatoria.',
            'ubicacion.max'      => 'La ubicacon no debe exceder 50 caracteres.',
            'ubicacion.unique'   => 'Ya existe una ubicacion con ese nombre.',
            'estado.required'    => 'El estado es obligatorio.',
            'estado.in'          => 'El estado debe ser 0 (inactivo) o 1 (activo).',
        ]);

        $ubicacion->update($data);

        return redirect()->route('ubicaciones.index')->with('ok','Ubicacion actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ubicacion $ubicacion)
    {
        $ubicacion->delete();

        return redirect()->route('ubicaciones.index')->with('ok', 'Ubicacion eliminada correctamente.');
    }
}
