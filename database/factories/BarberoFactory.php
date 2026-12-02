<?php

namespace Database\Factories;

use App\Models\Barbero;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barbero>
 */
class BarberoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstNameMale().' '.fake()->lastName(),
            'especialidad' => fake()->randomElement(['Cortes clásicos y tijera', 'Fades y diseños', 'Barbas y navaja']),
        ];
    }
}
