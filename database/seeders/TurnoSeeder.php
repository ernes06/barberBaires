<?php

namespace Database\Seeders;

use App\Models\Barbero;
use App\Models\Cliente;
use App\Models\Turno;
use Database\Factories\TurnoFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TurnoSeeder extends Seeder
{
    // los servicios más pedidos aparecen más veces, así salen más seguido
    private const SERVICIOS_SORTEO = [
        'corte', 'corte', 'corte', 'corte', 'fade', 'fade', 'fade', 'corte_barba', 'corte_barba', 'corte_barba',
        'barba', 'barba', 'fade_diseno', 'cejas',
    ];

    /**
     * Arma una agenda creíble: de los últimos 60 días a las próximas 3 semanas,
     * solo los días que abre la barbería, entre 2 y 4 turnos por barbero y por día,
     * sin superposiciones. Los turnos pasados quedan atendidos, ausentes o cancelados;
     * los que vienen, pendientes.
     */
    public function run(): void
    {
        $barberos = Barbero::all();
        $clientes = Cliente::all()->shuffle();

        // 6 clientes que dejaron de venir (solo tienen turnos viejos) y 4 que empezaron a venir este mes
        $inactivos = $clientes->take(6);
        $nuevos = $clientes->slice(6, 4);
        $regulares = $clientes->slice(10);

        $dia = today()->subDays(60);
        while ($dia->lte(today()->addDays(21))) {
            if (Turno::abiertoEl($dia)) {
                $delDia = $dia->gte(today()->startOfMonth()) ? $regulares->merge($nuevos) : $regulares;
                foreach ($barberos as $barbero) {
                    $this->agenda($dia, $barbero, $delDia, fake()->numberBetween(2, 4));
                }
            }
            $dia = $dia->copy()->addDay();
        }

        foreach ($inactivos as $cliente) {
            $dia = today()->subDays(fake()->numberBetween(100, 200));
            while (! Turno::abiertoEl($dia)) {
                $dia = $dia->copy()->subDay();
            }
            $this->agenda($dia, $barberos->random(), collect([$cliente]), 1);
        }

        // cada cliente se dio de alta poco antes de su primer turno (los nuevos, este mes)
        Cliente::all()->each(function (Cliente $cliente) use ($nuevos) {
            $primero = Carbon::parse($cliente->turnos()->min('fecha') ?? today());
            $alta = $nuevos->contains('id', $cliente->id)
                ? today()->startOfMonth()
                : $primero->subDays(fake()->numberBetween(0, 20));
            $cliente->forceFill(['created_at' => $alta])->save();
        });
    }

    /**
     * Carga $cantidad turnos para un barbero en un día, uno detrás del otro con huecos al azar.
     */
    private function agenda(Carbon $dia, Barbero $barbero, $clientes, int $cantidad): void
    {
        $cursor = Turno::minutos(Turno::APERTURA);
        $cierre = Turno::minutos(Turno::CIERRE);

        for ($i = 0; $i < $cantidad; $i++) {
            // un hueco al azar y redondeo a la media hora siguiente
            $cursor = (int) ceil(($cursor + fake()->randomElement([0, 30, 30, 60, 90, 120])) / 30) * 30;
            $servicio = fake()->randomElement(self::SERVICIOS_SORTEO);
            $duracion = Turno::SERVICIOS[$servicio]['duracion'];

            if ($cursor + $duracion > $cierre || Turno::ocupado($dia, Turno::horaDesdeMinutos($cursor), $duracion, $barbero->id)) {
                break;
            }

            Turno::create([
                'cliente_id' => $clientes->random()->id,
                'barbero_id' => $barbero->id,
                'fecha' => $dia->format('Y-m-d'),
                'hora' => Turno::horaDesdeMinutos($cursor),
                'servicio' => $servicio,
                'estado' => $this->estado($dia, $cursor),
                'notas' => fake()->optional(0.2)->randomElement(TurnoFactory::NOTAS),
            ]);

            $cursor += $duracion;
        }
    }

    private function estado(Carbon $dia, int $minutos): string
    {
        $yaPaso = $dia->isBefore(today())
            || ($dia->isToday() && $minutos < Turno::minutos(now()->format('H:i')));

        if ($yaPaso) {
            return fake()->randomElement(array_merge(array_fill(0, 8, 'completado'), ['ausente', 'cancelado']));
        }

        return fake()->boolean(95) ? 'pendiente' : 'cancelado';
    }
}
