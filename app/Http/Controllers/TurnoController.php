<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTurnoRequest;
use App\Http\Requests\UpdateTurnoRequest;
use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $turnos = Turno::query()->with('cliente')->orderBy('fecha')->orderBy('hora')->get();
        return view('turnos.index', compact('turnos'));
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
