<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Genero;
use App\Models\Ubicacion;
use App\Models\Autor;
use App\Models\Editorial;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class LibroController extends Controller
{

    private function saveFoto(?UploadedFile $file, string $destDir, string|int $id): void
    {
        if (!$file)
            return;
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);

        }
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $old = "{$destDir}/{$id}.{$ext}";
            if (is_file($old))
                @unlink($old);

        }
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
            $ext = 'jpeg';
        $file->move($destDir, "{$id}.{$ext}");

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libros = Libro::latest('idlibro')->paginate(10);
        return view('libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $generos = Genero::where('estado', 1)
            ->orderBy('genero')
            ->get(['idgenero', 'genero']);


        $ubicaciones = Ubicacion::where('estado', 1)
            ->orderBy('ubicacion')
            ->get(['idubicacion', 'ubicacion']);

        $autores = Autor::where('estado', 1)
            ->orderBy('autor')
            ->get(['idautor', 'autor']);

        $editoriales = Editorial::where('estado', 1)
            ->orderBy('editorial')
            ->get(['ideditorial', 'editorial']);

        $selecteIdG = old('genero_id');
        $selecteIdU = old('ubicacion_id');
        $selecteIdA = old('autor_id');
        $selecteIdE = old('editorial_id');


        return view('libros.create', compact('generos', 'ubicaciones', 'autores', 'editoriales', 'selecteIdG', 'selecteIdU', 'selecteIdA', 'selecteIdE'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            'genero_id' => ['required', 'integer', 'exists:generos,idgenero'],
            'ubicacion_id' => ['required', 'integer', 'exists:ubicaciones,idubicacion'],
            'autor_id' => ['required', 'integer', 'exists:autores,idautor'],
            'editorial_id' => ['required', 'integer', 'exists:editoriales,ideditorial'],
            'isbn' => ['required', 'string', 'max:50'],
            'anio' => ['required', 'integer'],
            'ejemplares_total' => ['required', 'integer', 'min:1'],
            'ejemplares_disponibles' => ['required', 'integer', 'min:0'],
            'detalle' => ['nullable', 'string'],
            'estado' => ['required', 'in:vigente,dado_de_baja'],
            'disponibilidad' => ['required', 'in:disponible,en_uso,reservado'],
            'fecharegistro' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,png,jpeg,webp', 'max:6500'],
        ]);

        $generoNombre = Genero::where('idgenero', $data['genero_id'])->value('genero');
        $ubicacionNombre = Ubicacion::where('idubicacion', $data['ubicacion_id'])->value('ubicacion');
        $autorNombre = Autor::where('idautor', $data['autor_id'])->value('autor');
        $editorialNombre = Editorial::where('ideditorial', $data['editorial_id'])->value('editorial');

        $payload = [
            'titulo' => $data['titulo'],
            'genero' => $generoNombre,
            'ubicacion' => $ubicacionNombre,
            'autor' => $autorNombre,
            'editorial' => $editorialNombre,
            'isbn' => $data['isbn'],
            'anio' => $data['anio'],
            'ejemplares_total' => $data['ejemplares_total'],
            'ejemplares_disponibles' => $data['ejemplares_disponibles'],
            'detalle' => $data['detalle'] ?? null,
            'estado' => $data['estado'],
            'disponibilidad' => $data['disponibilidad'],
            'fecharegistro' => $data['fecharegistro'],
        ];
        // 2) Creacion de libros
        $l = Libro::create($payload);
        // 3) guardar imagen
        $this->saveFoto($request->file('foto'), public_path('img/libros'), $l->idlibro);
        // 4) Redireccionar 
        return redirect()->route('libros.index')->with('ok', 'Libro Registrado Correctamente...');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {

        $generos = Genero::where('estado', 1)
            ->orderBy('genero')
            ->get(['idgenero', 'genero']);

        $ubicaciones = Ubicacion::where('estado', 1)
            ->orderBy('ubicacion')
            ->get(['idubicacion', 'ubicacion']);

        $autores = Autor::where('estado', 1)
            ->orderBy('autor')
            ->get(['idautor', 'autor']);

        $editoriales = Editorial::where('estado', 1)
            ->orderBy('editorial')
            ->get(['ideditorial', 'editorial']);


        $selecteIdG = Genero::where('genero', $libro->genero)->value('idgenero');
        $selecteIdU = Ubicacion::where('ubicacion', $libro->ubicacion)->value('idubicacion');
        $selecteIdA = Autor::where('autor', $libro->autor)->value('idautor');
        $selecteIdE = Editorial::where('editorial', $libro->editorial)->value('ideditorial');


        return view('libros.edit', compact('libro', 'generos', 'ubicaciones', 'autores', 'editoriales', 'selecteIdG', 'selecteIdU', 'selecteIdA', 'selecteIdE'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            'genero_id' => ['required', 'integer', 'exists:generos,idgenero'],
            'ubicacion_id' => ['required', 'integer', 'exists:ubicaciones,idubicacion'],
            'autor_id' => ['required', 'integer', 'exists:autores,idautor'],
            'editorial_id' => ['required', 'integer', 'exists:editoriales,ideditorial'],
            'isbn' => ['required', 'string', 'max:50'],
            'anio' => ['required', 'integer'],
            'ejemplares_total' => ['required', 'integer', 'min:1'],
            'ejemplares_disponibles' => ['required', 'integer', 'min:0'],
            'detalle' => ['nullable', 'string'],
            'estado' => ['required', 'in:vigente,dado_de_baja'],
            'disponibilidad' => ['required', 'in:disponible,en_uso,reservado'],
            'fecharegistro' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $generoNombre = Genero::where('idgenero', $data['genero_id'])->value('genero');
        $ubicacionNombre = Ubicacion::where('idubicacion', $data['ubicacion_id'])->value('ubicacion');
        $autorNombre = Autor::where('idautor', $data['autor_id'])->value('autor');
        $editorialNombre = Editorial::where('ideditorial', $data['editorial_id'])->value('editorial');


        $payload = [
            'titulo' => $data['titulo'],
            'genero' => $generoNombre,
            'ubicacion' => $ubicacionNombre,
            'autor' => $autorNombre,
            'editorial' => $editorialNombre,
            'isbn' => $data['isbn'],
            'anio' => $data['anio'],
            'ejemplares_total' => $data['ejemplares_total'],
            'ejemplares_disponibles' => $data['ejemplares_disponibles'],
            'detalle' => $data['detalle'] ?? null,
            'estado' => $data['estado'],
            'disponibilidad' => $data['disponibilidad'],
            'fecharegistro' => $data['fecharegistro'],
        ];


        $libro->update($payload);

        $this->saveFoto($request->file('foto'), public_path('img/libros'), $libro->idlibro);

        return redirect()->route('libros.index')->with('ok', 'Libro actualizado correctamente...');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        //
        $libro->delete();
        return redirect()->route('libros.index')->with('ok', 'Libro Eliminado Correctamente...');
    }
}