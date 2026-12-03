<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTurnoRequest;
use App\Http\Requests\UpdateTurnoRequest;
use App\Models\Barbero;
use App\Models\Cliente;
use App\Models\Turno;
use App\Support\Fecha;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class TurnoController extends Controller
{
    // períodos del filtro "Fecha" del listado
    public const PERIODOS = [
        'hoy' => 'Hoy',
        'semana' => 'Esta semana',
        'proximos' => 'Próximos',
        'pasados' => 'Pasados',
        'todos' => 'Todos',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'periodo' => ['nullable', Rule::in(array_keys(self::PERIODOS))],
            'barbero_id' => ['nullable', 'exists:barberos,id'],
            'estado' => ['nullable', Rule::in(array_keys(Turno::ESTADOS))],
        ]);
        $periodo = $filtros['periodo'] ?? 'semana';

        $query = Turno::query()->with(['cliente', 'barbero']);

        match ($periodo) {
            'hoy' => $query->whereDate('fecha', today()),
            'semana' => $query->whereDate('fecha', '>=', today())->whereDate('fecha', '<=', today()->addDays(6)),
            'proximos' => $query->whereDate('fecha', '>=', today()),
            'pasados' => $query->whereDate('fecha', '<', today()),
            'todos' => null,
        };

        if (! empty($filtros['buscar'])) {
            $query->whereHas('cliente', function ($query) use ($filtros) {
                $query->where('nombre', 'like', "%{$filtros['buscar']}%");
            });
        }

        if (! empty($filtros['barbero_id'])) {
            $query->where('barbero_id', $filtros['barbero_id']);
        }

        if (! empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }

        // lo que viene, del más cercano al más lejano; lo que pasó, del más reciente al más viejo
        $orden = in_array($periodo, ['pasados', 'todos']) ? 'desc' : 'asc';
        $turnos = $query->orderBy('fecha', $orden)->orderBy('hora', $orden)->paginate(15)->withQueryString();

        $barberos = Barbero::orderBy('id')->get();
        $titulo = $this->tituloPeriodo($periodo);

        return view('turnos.index', compact('turnos', 'periodo', 'barberos', 'titulo'));
    }

    /**
     * El texto chico arriba del título del listado: "Semana del 2 al 8 de diciembre".
     */
    private function tituloPeriodo(string $periodo)
    {
        $hoy = today();
        $finDeSemana = today()->addDays(6);

        return match ($periodo) {
            'hoy' => 'Hoy, '.Fecha::larga($hoy),
            'semana' => $hoy->month === $finDeSemana->month
                ? 'Semana del '.$hoy->day.' al '.$finDeSemana->translatedFormat('j \d\e F')
                : 'Semana del '.$hoy->translatedFormat('j \d\e F').' al '.$finDeSemana->translatedFormat('j \d\e F'),
            'proximos' => 'Próximos turnos',
            'pasados' => 'Turnos pasados',
            'todos' => 'Todos los turnos',
        };
    }

    /**
     * La agenda de un día, en una columna por barbero. Por defecto, hoy.
     */
    public function hoy(Request $request)
    {
        $filtros = $request->validate([
            'fecha' => ['nullable', 'date'],
            'estado' => ['nullable', Rule::in(['pendiente', 'completado', 'ausente'])],
        ]);
        $fecha = isset($filtros['fecha']) ? Carbon::parse($filtros['fecha'])->startOfDay() : today();
        $estado = $filtros['estado'] ?? null;

        $turnos = Turno::query()->with('cliente')->whereDate('fecha', $fecha)->orderBy('hora')->get();

        $columnas = Barbero::orderBy('id')->get()->map(fn (Barbero $barbero) => [
            'titulo' => $barbero->nombreCorto(),
            'turnos' => $turnos->where('barbero_id', $barbero->id)->values(),
        ]);

        // turnos viejos, de antes de que hubiera barberos
        if ($turnos->whereNull('barbero_id')->isNotEmpty()) {
            $columnas->push(['titulo' => 'Sin barbero', 'turnos' => $turnos->whereNull('barbero_id')->values()]);
        }

        $columnas = $columnas->map(fn ($columna) => $columna + ['libres' => $this->libres($columna['turnos'], $fecha)]);

        $resumen = [
            'turnos' => $turnos->where('estado', '!=', 'cancelado')->count(),
            'atendidos' => $turnos->where('estado', 'completado')->count(),
            'libres' => $columnas->sum(fn ($columna) => count($columna['libres'])),
        ];

        // el día abierto anterior y el siguiente, para las flechas
        $anterior = $fecha->copy()->subDay();
        while (! Turno::abiertoEl($anterior)) {
            $anterior->subDay();
        }
        $siguiente = $fecha->copy()->addDay();
        while (! Turno::abiertoEl($siguiente)) {
            $siguiente->addDay();
        }

        return view('turnos.hoy', compact('fecha', 'estado', 'columnas', 'resumen', 'anterior', 'siguiente'));
    }

    /**
     * Los huecos de la agenda de un barbero: los horarios libres entre su primer turno
     * y el final del último (si es hoy, solo los que todavía no pasaron).
     */
    private function libres($turnos, Carbon $fecha)
    {
        $activos = $turnos->where('estado', '!=', 'cancelado');
        if ($activos->isEmpty()) {
            return [];
        }

        $intervalos = $activos->map(fn (Turno $turno) => [
            Turno::minutos($turno->horaCorta()),
            Turno::minutos($turno->horaCorta()) + $turno->duracion(),
        ]);
        $desde = $intervalos->min(fn ($intervalo) => $intervalo[0]);
        $hasta = $intervalos->max(fn ($intervalo) => $intervalo[1]);
        $ahora = $fecha->isToday() ? Turno::minutos(now()->format('H:i')) : 0;

        return collect(Turno::HORARIOS)
            ->filter(function ($hora) use ($intervalos, $desde, $hasta, $ahora) {
                $inicio = Turno::minutos($hora);

                return $inicio >= $desde && $inicio + 30 <= $hasta && $inicio > $ahora
                    && ! $intervalos->contains(fn ($intervalo) => $inicio < $intervalo[1] && $intervalo[0] < $inicio + 30);
            })
            ->values()
            ->all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $clientes = Cliente::query()->orderBy('nombre')->get();
        $barberos = Barbero::orderBy('id')->get();

        // puede venir con datos elegidos: desde el detalle de un cliente, desde Hoy, etc.
        $turno = new Turno($request->only(['cliente_id', 'barbero_id', 'fecha', 'hora']));

        return view('turnos.create', compact('clientes', 'barberos', 'turno'));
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
        $barberos = Barbero::orderBy('id')->get();

        return view('turnos.edit', compact('turno', 'clientes', 'barberos'));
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
     * Marca el turno como atendido.
     */
    public function completar(Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return back()->with('error', 'Solo se pueden marcar como atendidos los turnos pendientes.');
        }

        $turno->completar();

        return back()->with('success', 'Turno de '.$turno->cliente->nombre.' marcado como atendido.');
    }

    /**
     * Marca que el cliente no vino.
     */
    public function ausente(Turno $turno)
    {
        if (! $turno->estaPendiente()) {
            return back()->with('error', 'Solo se pueden marcar como ausentes los turnos pendientes.');
        }

        $turno->marcarAusente();

        return back()->with('success', 'Turno de '.$turno->cliente->nombre.' marcado como ausente.');
    }
}
