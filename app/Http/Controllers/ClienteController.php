<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $pestana = $request->query('pestana') === 'frecuentes' ? 'frecuentes' : 'todos';

        $clientes = Cliente::query()
            ->with('proximoTurno')
            ->withCount(['turnos as visitas' => function ($query) {
                $query->where('estado', 'completado');
            }])
            ->when($pestana === 'frecuentes', function ($query) {
                $query->frecuentes();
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
            'nuevos_del_mes' => Cliente::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('clientes.index', compact('clientes', 'pestana', 'totales'));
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
        return redirect()->route('clientes.index')->with('success','¡Cliente creado correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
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
        return redirect()->route('clientes.show', $cliente)->with('success','¡Cliente actualizado correctamente!');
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
