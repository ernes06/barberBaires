<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTurnoRequest;
use App\Http\Requests\UpdateTurnoRequest;
use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'cuando' => ['nullable', Rule::in(['proximos', 'pasados', 'todos'])],
            'fecha' => ['nullable', 'date'],
            'estado' => ['nullable', Rule::in(array_keys(Turno::ESTADOS))],
        ]);
        $cuando = $filtros['cuando'] ?? 'proximos';

        $query = Turno::query()->with('cliente');

        // una fecha puntual tiene prioridad sobre "cuándo"
        if (! empty($filtros['fecha'])) {
            $query->whereDate('fecha', $filtros['fecha']);
        } elseif ($cuando === 'proximos') {
            $query->whereDate('fecha', '>=', today());
        } elseif ($cuando === 'pasados') {
            $query->whereDate('fecha', '<', today());
        }

        if (! empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }

        // los próximos, del más cercano al más lejano; los pasados, del más reciente al más viejo
        $orden = ($cuando === 'proximos' || ! empty($filtros['fecha'])) ? 'asc' : 'desc';
        $turnos = $query->orderBy('fecha', $orden)->orderBy('hora', $orden)->paginate(15)->withQueryString();

        return view('turnos.index', compact('turnos', 'cuando'));
    }

    /**
     * Los turnos de hoy, por hora.
     */
    public function hoy()
    {
        $turnos = Turno::query()->with('cliente')->whereDate('fecha', today())->orderBy('hora')->get();
        $cantidades = $turnos->countBy('estado');

        return view('turnos.hoy', compact('turnos', 'cantidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $clientes = Cliente::query()->orderBy('nombre')->get();

        // si viene desde el detalle de un cliente, ese cliente queda elegido
        $turno = new Turno(['cliente_id' => $request->query('cliente_id')]);

        return view('turnos.create', compact('clientes', 'turno'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTurnoRequest $request)
    {
        $turno = Turno::create($request->validated());
        return redirect()->route('turnos.show', $turno)->with('success', '¡Turno creado correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Turno $turno)
    {
        return view('turnos.show', compact('turno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return back()->with('error', 'Solo se pueden editar turnos pendientes.');
        }

        $clientes = Cliente::query()->orderBy('nombre')->get();
        return view('turnos.edit', compact('turno', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTurnoRequest $request, Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return redirect()->route('turnos.show', $turno)->with('error', 'Solo se pueden editar turnos pendientes.');
        }

        $turno->update($request->validated());
        return redirect()->route('turnos.show', $turno)->with('success', '¡Turno actualizado correctamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turno $turno)
    {
        $turno->delete();
        return redirect()->route('turnos.index')->with('success', 'Turno eliminado correctamente.');
    }

    /**
     * Marca el turno como cancelado.
     */
    public function cancelar(Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return back()->with('error', 'Solo se pueden cancelar turnos pendientes.');
        }

        $turno->cancelar();
        return back()->with('success', 'Turno cancelado.');
    }

    /**
     * Marca el turno como completado.
     */
    public function completar(Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return back()->with('error', 'Solo se pueden completar turnos pendientes.');
        }

        $turno->completar();
        return back()->with('success', 'Turno completado.');
    }
}
