<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Barbero;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $pestana = in_array($request->query('pestana'), ['frecuentes', 'inactivos']) ? $request->query('pestana') : 'todos';
        $barberoId = $request->query('barbero_id');

        $clientes = Cliente::query()
            ->with('ultimoTurno.barbero')
            ->withCount(['turnos as visitas' => function ($query) {
                $query->where('estado', 'completado');
            }])
            ->withExists(['turnos as activo' => fn ($query) => Cliente::turnosRecientes($query)])
            ->when($pestana === 'frecuentes', fn ($query) => $query->frecuentes())
            ->when($pestana === 'inactivos', fn ($query) => $query->inactivos())
            // los clientes que se atendieron alguna vez con ese barbero
            ->when($barberoId, function ($query, $barberoId) {
                $query->whereHas('turnos', fn ($query) => $query->where('barbero_id', $barberoId));
            })
            ->when($buscar, function ($query, $buscar) {
                // entre paréntesis, para que los orWhere no se mezclen con otras condiciones
                $query->where(function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        // números de la cabecera y de las pestañas (sin contar la búsqueda)
        $totales = [
            'todos' => Cliente::count(),
            'frecuentes' => Cliente::query()->frecuentes()->count(),
            'inactivos' => Cliente::query()->inactivos()->count(),
            'nuevos_del_mes' => Cliente::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
        $barberos = Barbero::orderBy('id')->get();

        return view('clientes.index', compact('clientes', 'pestana', 'totales', 'barberos'));
    }

    /**
     * Descarga todos los clientes en un CSV que abre Excel.
     */
    public function exportar()
    {
        $nombre = 'clientes-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $salida = fopen('php://output', 'w');
            // BOM para que Excel reconozca los acentos, y ";" porque es el separador de Excel en castellano
            fwrite($salida, "\xEF\xBB\xBF");
            fputcsv($salida, ['nombre', 'telefono', 'email', 'visitas', 'cliente desde'], ';');

            Cliente::query()
                ->withCount(['turnos as visitas' => fn ($query) => $query->where('estado', 'completado')])
                ->orderBy('nombre')
                ->each(function (Cliente $cliente) use ($salida) {
                    fputcsv($salida, [
                        $this->celdaSegura($cliente->nombre),
                        $this->celdaSegura($cliente->telefono),
                        $this->celdaSegura($cliente->email),
                        $cliente->visitas,
                        $cliente->created_at->format('d/m/Y'),
                    ], ';');
                });

            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Evita la inyección de fórmulas: Excel ejecuta como fórmula una celda que empieza con
     * =, +, -, @, tabulación o salto de línea. Con un ' adelante, Excel la muestra como texto.
     * Importa porque cualquiera puede cargar un nombre desde la reserva online.
     */
    private function celdaSegura($valor)
    {
        $valor = (string) $valor;

        return preg_match('/^[=+\-@\t\r]/', $valor) ? "'".$valor : $valor;
    }

    /**
     * Formulario para importar clientes desde un CSV.
     */
    public function importarForm()
    {
        return view('clientes.importar');
    }

    /**
     * Importa clientes desde un CSV con las columnas nombre, telefono y email (en ese orden).
     * Cada fila se valida con las mismas reglas que el alta; las que no pasan se informan y se saltean.
     */
    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => ['required', 'file', 'mimes:csv,txt', 'max:1024'],
        ], [
            'archivo.required' => 'Elegí un archivo.',
            'archivo.mimes' => 'El archivo tiene que ser un CSV.',
            'archivo.max' => 'El archivo no puede pesar más de 1 MB.',
        ]);

        $lineas = file($request->file('archivo')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $lineas[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lineas[0] ?? ''); // BOM de Excel
        $separador = substr_count($lineas[0], ';') > substr_count($lineas[0], ',') ? ';' : ',';

        // si la primera fila son los títulos, se saltea
        if (str_contains(mb_strtolower($lineas[0]), 'nombre')) {
            array_shift($lineas);
        }

        $reglas = (new StoreClienteRequest)->rules();
        $mensajes = (new StoreClienteRequest)->messages();
        $importados = 0;
        $errores = [];

        foreach ($lineas as $numero => $linea) {
            $columnas = array_map('trim', str_getcsv($linea, $separador));
            $datos = [
                'nombre' => $columnas[0] ?? null,
                'telefono' => $columnas[1] ?? null,
                'email' => ($columnas[2] ?? '') !== '' ? $columnas[2] : null,
            ];

            $validador = Validator::make($datos, $reglas, $mensajes);
            if ($validador->fails()) {
                $errores[] = 'Fila '.($numero + 1).' ('.($datos['nombre'] ?: 'sin nombre').'): '.$validador->errors()->first();

                continue;
            }

            Cliente::create($validador->validated());
            $importados++;
        }

        $redireccion = redirect()->route('clientes.index')
            ->with('success', $importados === 1 ? 'Se importó 1 cliente.' : "Se importaron {$importados} clientes.");

        return $errores ? $redireccion->with('errores_importacion', $errores) : $redireccion;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClienteRequest $request)
    {
        Cliente::create($request->validated());

        return redirect()->route('clientes.index')->with('success', '¡Cliente creado correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load('turnos.barbero');

        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)->with('success', '¡Cliente actualizado correctamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        if ($cliente->turnos()->exists()) {
            return back()->with('error', 'No se puede eliminar un cliente con turnos registrados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
