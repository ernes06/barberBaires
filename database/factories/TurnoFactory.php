<?php

namespace Database\Factories;

use App\Models\Barbero;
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
            'barbero_id' => Barbero::factory(),
            'fecha' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'hora' => fake()->randomElement(Turno::HORARIOS),
            'servicio' => fake()->randomElement(array_keys(Turno::SERVICIOS)),
            'estado' => 'pendiente',
            'notas' => fake()->optional(0.3)->randomElement(self::NOTAS),
        ];
    }

    public const NOTAS = [
        'Degradé bajo, arriba con tijera',
        'Viene con el hijo',
        'Quiere perfilado de barba con navaja',
        'Avisar por WhatsApp si hay demora',
        'Primera vez en la barbería',
        'Mismo corte que la última vez',
        'Cliente de Boca, no hablar de fútbol',
    ];

    public function pendiente(): static
    {
        return $this->state(fn () => ['estado' => 'pendiente']);
    }

    public function completado(): static
    {
        return $this->state(fn () => ['estado' => 'completado']);
    }

    public function ausente(): static
    {
        return $this->state(fn () => ['estado' => 'ausente']);
    }

    public function cancelado(): static
    {
        return $this->state(fn () => ['estado' => 'cancelado']);
    }
}
