<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservaRequest;
use App\Models\Barbero;
use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * El sitio público: la home y la reserva online. No pide login.
 */
class SitioController extends Controller
{
    public function home()
    {
        $barberos = Barbero::orderBy('id')->get();

        return view('sitio.home', compact('barberos'));
    }

    /**
     * El formulario de reserva: calendario del mes, horarios, servicios y datos del cliente.
     */
    public function reservar(Request $request)
    {
        $hoy = today();
        $limite = today()->addDays(ReservaRequest::DIAS_ADELANTE);

        // el mes que se muestra (?mes=2026-12), entre el actual y el del límite
        $mes = rescue(fn () => Carbon::createFromFormat('Y-m', $request->query('mes', ''))->startOfMonth(), null, false)
            ?? $hoy->copy()->startOfMonth();
        $mes = $mes->max($hoy->copy()->startOfMonth())->min($limite->copy()->startOfMonth());

        // la grilla del calendario empieza el lunes y termina el domingo
        $desde = $mes->copy()->startOfWeek(Carbon::MONDAY);
        $hasta = $mes->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        // hoy solo se puede elegir si todavía no pasó el último horario del día
        $quedanHorariosHoy = now()->format('H:i') < last(Turno::HORARIOS);

        $dias = [];
        for ($dia = $desde->copy(); $dia->lte($hasta); $dia->addDay()) {
            $dias[] = [
                'fecha' => $dia->copy(),
                'del_mes' => $dia->month === $mes->month,
                'habilitado' => $dia->month === $mes->month && $dia->gte($hoy) && $dia->lte($limite) && Turno::abiertoEl($dia)
                    && ! ($dia->isToday() && ! $quedanHorariosHoy),
            ];
        }

        // el día elegido: el que vino del formulario o el primero habilitado del mes
        $elegido = old('fecha', $request->query('fecha'));
        if (! collect($dias)->contains(fn ($dia) => $dia['habilitado'] && $dia['fecha']->format('Y-m-d') === $elegido)) {
            $elegido = collect($dias)->first(fn ($dia) => $dia['habilitado'])['fecha']?->format('Y-m-d');
        }

        $barberos = Barbero::orderBy('id')->get();

        return view('sitio.reservar', [
            'mes' => $mes,
            'dias' => $dias,
            'elegido' => $elegido,
            'barberos' => $barberos,
            'anterior' => $mes->gt($hoy->copy()->startOfMonth()) ? $mes->copy()->subMonth() : null,
            'siguiente' => $mes->lt($limite->copy()->startOfMonth()) ? $mes->copy()->addMonth() : null,
            'ocupados' => $this->ocupados($mes, $barberos),
        ]);
    }

    /**
     * Para cada día del mes y cada barbero, los intervalos ocupados en minutos: ['2026-12-03' => [1 => [[600, 645]]]].
     * Con eso, el JavaScript de la página tacha los horarios que no están libres sin volver a pedir nada.
     */
    private function ocupados(Carbon $mes, $barberos)
    {
        $turnos = Turno::query()
            ->whereDate('fecha', '>=', $mes->copy()->startOfMonth())
            ->whereDate('fecha', '<=', $mes->copy()->endOfMonth())
            ->where('estado', '!=', 'cancelado')
            ->whereNotNull('barbero_id')
            ->get();

        $ocupados = [];
        foreach ($turnos as $turno) {
            $inicio = Turno::minutos($turno->horaCorta());
            $ocupados[$turno->fecha->format('Y-m-d')][$turno->barbero_id][] = [$inicio, $inicio + $turno->duracion()];
        }

        return $ocupados;
    }

    /**
     * Guarda la reserva. Si ya hay un cliente con ese WhatsApp, el turno queda a su nombre.
     */
    public function guardarReserva(ReservaRequest $request)
    {
        $datos = $request->validated();
        $duracion = Turno::SERVICIOS[$datos['servicio']]['duracion'];

        $barberoId = $datos['barbero_id'] ?? Barbero::primeroLibre($datos['fecha'], $datos['hora'], $duracion)->id;

        $cliente = Cliente::firstOrCreate(
            ['telefono' => trim($datos['whatsapp'])],
            ['nombre' => trim($datos['nombre'])]
        );

        $turno = Turno::create([
            'cliente_id' => $cliente->id,
            'barbero_id' => $barberoId,
            'fecha' => $datos['fecha'],
            'hora' => $datos['hora'],
            'servicio' => $datos['servicio'],
            'notas' => 'Reserva online',
        ]);

        return redirect()->route('reserva.confirmada')->with('reserva_id', $turno->id);
    }

    /**
     * La confirmación. Solo se ve justo después de reservar (el id viaja en la sesión).
     */
    public function confirmada()
    {
        $turno = Turno::with(['cliente', 'barbero'])->find(session('reserva_id'));

        if (! $turno) {
            return redirect()->route('reserva');
        }

        return view('sitio.confirmada', compact('turno'));
    }
}
