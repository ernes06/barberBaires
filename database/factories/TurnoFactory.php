<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Turno>
 */
class TurnoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'fecha' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            // Turnos cada 30 minutos entre las 9:00 y las 19:30
            'hora' => sprintf('%02d:%s', fake()->numberBetween(9, 19), fake()->randomElement(['00', '30'])),
            'servicio' => fake()->randomElement(['corte', 'barba', 'corte_barba', 'color']),
            'estado' => 'pendiente',
            'notas' => fake()->optional(0.3)->randomElement([
                'Degradé bajo, arriba con tijera',
                'Viene con el hijo',
                'Quiere perfilado de barba con navaja',
                'Avisar por WhatsApp si hay demora',
                'Primera vez en la barbería',
                'Mismo corte que la última vez',
                'Cliente de Boca, no hablar de fútbol',
            ]),
        ];
    }

    public function pendiente(): static
    {
        return $this->state(fn () => ['estado' => 'pendiente']);
    }

    public function completado(): static
    {
        return $this->state(fn () => ['estado' => 'completado']);
    }

    public function cancelado(): static
    {
        return $this->state(fn () => ['estado' => 'cancelado']);
    }
}
