<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Turno;
use Illuminate\Database\Seeder;

class TurnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Entre 1 y 4 turnos por cliente: los pasados quedan completados o cancelados,
        // los de hoy en adelante quedan pendientes
        Cliente::all()->each(function (Cliente $cliente) {
            Turno::factory(fake()->numberBetween(1, 4))
                ->for($cliente)
                ->create()
                ->each(function (Turno $turno) {
                    if ($turno->fecha->isPast() && ! $turno->fecha->isToday()) {
                        $turno->update(['estado' => fake()->randomElement(['completado', 'completado', 'cancelado'])]);
                    }
                });
        });
    }
}
