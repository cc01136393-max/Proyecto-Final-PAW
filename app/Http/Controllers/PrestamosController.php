<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestamosController extends Controller
{
    public function index()
    {
        $query = Prestamo::with('libro', 'usuario');

        if (auth()->check() && auth()->user()->rol !== 'admin') {
            $query->where('idusuario', auth()->id());
        }

        $prestamos = $query->latest('idprestamo')->paginate(10);
        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $libros = Libro::where('estado', 1)
            ->orderBy('titulo')
            ->get(['idlibro', 'titulo']);

        $usuarios = Usuario::where('estado', 1)
            ->orderBy('usuario')
            ->get(['idusuario', 'usuario']);

        $selecteIdL = old('libro_id');
        $selecteIdU = old('usuario_id');

        return view('prestamos.create', compact('libros', 'usuarios', 'selecteIdL', 'selecteIdU'));
    }

    public function store(Request $request)
    {
        $isAdmin = auth()->check() && auth()->user()->rol === 'admin';

        $rules = [
            'libro_id'           => ['required', 'integer', 'exists:libros,idlibro'],
            'usuario_id'         => ['required', 'integer', 'exists:usuarios,idusuario'],
            'estado'             => ['required', 'in:activo,inactivo'],
            'fechaprestamo'      => ['required', 'date'],
            'observacion'        => ['nullable', 'string'],
            'fecha_devolucion_max' => ['nullable', 'date', 'after_or_equal:fechaprestamo'],
        ];

        if ($isAdmin) {
            $rules['fecharetorno'] = ['nullable', 'date', 'after_or_equal:fechaprestamo'];
        }

        $data = $request->validate($rules);

        $payload = [
            'idlibro'            => $data['libro_id'],
            'idusuario'          => $data['usuario_id'],
            'estado'             => $data['estado'] === 'activo' ? 1 : 2,
            'fecha_prestamo'     => $data['fechaprestamo'],
            'fecha_retorno'      => $data['fecharetorno'] ?? null,
            'fecha_devolucion_max' => $data['fecha_devolucion_max'] ?? null,
            'observacion'        => $data['observacion'] ?? null,
        ];

        Prestamo::create($payload);

        return redirect()->route('prestamos.index')->with('ok', 'Préstamo Registrado Correctamente...');
    }


    public function show(string $id) {}

    public function edit(Prestamo $prestamo)
    {
        $libros = Libro::where('estado', 1)
            ->orderBy('titulo')
            ->get(['idlibro', 'titulo']);

        $usuarios = Usuario::where('estado', 1)
            ->orderBy('usuario')
            ->get(['idusuario', 'usuario']);

        $selecteIdL = $prestamo->idlibro;
        $selecteIdU = $prestamo->idusuario;

        return view('prestamos.edit', compact('prestamo', 'libros', 'usuarios', 'selecteIdL', 'selecteIdU'));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $isAdmin = auth()->check() && auth()->user()->rol === 'admin';

        $rules = [
            'libro_id'           => ['required', 'integer', 'exists:libros,idlibro'],
            'usuario_id'         => ['required', 'integer', 'exists:usuarios,idusuario'],
            'fechaprestamo'      => ['required', 'date'],
            'observacion'        => ['nullable', 'string'],
            'fecha_devolucion_max' => ['nullable', 'date', 'after_or_equal:fechaprestamo'],
        ];

        if ($isAdmin) {
            $rules['estado']      = ['required', 'in:activo,inactivo'];
            $rules['fecharetorno'] = ['nullable', 'date', 'after_or_equal:fechaprestamo'];
        }

        $data = $request->validate($rules);

        $payload = [
            'idlibro'            => $data['libro_id'],
            'idusuario'          => $data['usuario_id'],
            'fecha_prestamo'     => $data['fechaprestamo'],
            'observacion'        => $data['observacion'] ?? null,
            'fecha_devolucion_max' => $data['fecha_devolucion_max'] ?? null,
        ];

        if ($isAdmin) {
            $payload['estado']        = $data['estado'] === 'activo' ? 1 : 2;
            $payload['fecha_retorno'] = $data['fecharetorno'] ?? null;
        }

        $prestamo->update($payload);

        return redirect()->route('prestamos.index')->with('ok', 'Préstamo actualizado correctamente...');
    }


    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();
        return redirect()->route('prestamos.index')->with('ok', 'Préstamo Eliminado Correctamente...');
    }

    // Funcion para generar Excel
    public function exportExcel()
    {
        // ! validacion de usuario
        if (Auth::user()->rol !== 'admin') {
            abort(403, 'No tienes permisos para exportar préstamos');
        }
        // creacion de consulta
        $prestamos = Prestamo::with(['libro', 'usuario'])->orderBy('fecha_prestamo', 'desc')->get();

        // 3 Asignar nombre al excel
        $filename = 'Prestamos_' . now()->format('Y-m-d') . '.xls';

        // 4 streamDowload
        return response()->streamDownload(
            function () use ($prestamos) {
                // BOM UTF-8
                echo "\xEF\xBB\xBF";
                // Meta Chartset
                echo '<meta http-equiv="Content-Type" content="text/html: charset=UTF-8" />';
                // Creamos tabla
                echo "<table>";
                // Encabezados
                echo "<tr style='vertical-align:middle;text-align:center;'>";
                echo "<th>N°</th>";
                echo "<th>Usuario</th>";
                echo "<th>Libro</th>";
                echo "<th>Fecha Préstamo</th>";
                echo "<th>Fecha Retorno</th>";
                echo "<th>Fecha Devolución max</th>";
                echo "<th>Estado</th>";
                echo "<th>Observación</th>";
                echo "</tr>";
                // Verificar si no tiene contenido la tabla
                if ($prestamos->isEmpty()) {
                    echo "<tr><td colspan='7' style='text-align:center;'><b>No se encontraron préstamos.</b></td></tr>";
                    echo "</table>";
                    return;
                }
                // Recorrer prestamos y pintar filas
                $i = 0;
                foreach ($prestamos as $pr) {
                    $i++;
                    $usuario = $pr->usuario->usuario ?? '';
                    $libro = $pr->Libro->titulo ?? '--';
                    $fechaPrestamo = $pr->fecha_prestamo->format('Y-m-d');
                    $fechaRetorno = $pr->fecha_retorno ? $pr->fecha_retorno->format('Y-m-d') : '--';
                    $fechaDevolucionMax = $pr->fecha_devolucion_max ? $pr->fecha_devolucion_max->format('Y-m-d') : '--';
                    $estadoTexto = $pr->estado == 1 ? 'En préstamo' : 'Finalizado';
                    $obs = htmlspecialchars((string)$pr->observacion, ENT_QUOTES, 'UTF-8');

                    // Fila
                    echo "<tr>";
                    echo "<td style='text-align:center;'>{$i}</td>";
                    echo "<td>{$usuario}</td>";
                    echo "<td>{$libro}</td>";
                    echo "<td style='text-align:center;'>{$fechaPrestamo}</td>";
                    echo "<td style='text-align:center;'>{$fechaRetorno}</td>";
                    echo "<td style='text-align:center;'>{$fechaDevolucionMax}</td>";
                    echo "<td style='text-align:center;'>{$estadoTexto}</td>";
                    echo "<td>{$obs}</td>";
                    echo "</tr>";
                }

                echo "</table>";
            },
            $filename,
            [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]
        );
    }
}
