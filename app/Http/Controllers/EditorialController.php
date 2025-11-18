<?php

namespace App\Http\Controllers;

use App\Models\Editorial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EditorialController extends Controller
{
    public function index()
    {
        $editoriales = Editorial::latest('ideditorial')->paginate(5);
        return view('editoriales.index', compact('editoriales'));
    }

    public function create()
    {
        return view('editoriales.create');
    }

    public function store(Request $request)
    {
        // 1) Validación
        $data = $request->validate([
            'editorial' => ['required', 'string', 'max:150', 'unique:editoriales,editorial'],
            'estado' => ['required','integer','in:0,1'],
        ]);

        // 2) Creación
        Editorial::create($data);

        // 3) Redirección
        return redirect()->route('editoriales.index')->with('ok', 'Editorial registrada correctamente.');
    }

            /**
     * Display the specified resource.
     */
    public function show(Editorial $editorial)
    {
        return view('editoriales.show', compact('editorial'));
    }

    public function edit(Editorial $editorial) // Route Model Binding
    {
        return view('editoriales.edit', compact('editorial'));
    }

    public function update(Request $request, Editorial $editorial)
    {
        $data = $request->validate([
            'editorial' => ['required', 'string', 'max:150', 'unique:editoriales,editorial,' . $editorial->ideditorial . ',ideditorial'],
            'estado' => ['required','integer','in:0,1'],
        ]);

        // 2) Actualización
        $editorial->update($data);

        // 3) Redirección
        return redirect()->route('editoriales.index')->with('ok', 'Editorial actualizada correctamente.');
    }

    public function destroy(Editorial $editorial)
    {
        //
        $editorial->delete();
        return redirect()->route('editoriales.index')->with('ok', 'Editorial Eliminado Correctamente...');
    }
}
