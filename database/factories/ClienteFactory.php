<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    // Lista provisoria de nombres y apellidos argentinos
    private const NOMBRES = [
        'Lautaro', 'Thiago', 'Mateo', 'Benjamín', 'Bautista', 'Santino', 'Joaquín', 'Facundo',
        'Tomás', 'Agustín', 'Nicolás', 'Matías', 'Franco', 'Gonzalo', 'Ezequiel', 'Leandro',
        'Maximiliano', 'Julián', 'Lucas', 'Martín', 'Federico', 'Rodrigo', 'Pablo', 'Diego',
        'Sebastián', 'Hernán', 'Gastón', 'Emiliano', 'Valentín', 'Ignacio',
    ];

    private const APELLIDOS = [
        'González', 'Rodríguez', 'Gómez', 'Fernández', 'López', 'Díaz', 'Martínez', 'Pérez',
        'Romero', 'Sosa', 'Álvarez', 'Torres', 'Ruiz', 'Ramírez', 'Flores', 'Benítez',
        'Acosta', 'Medina', 'Herrera', 'Suárez', 'Aguirre', 'Giménez', 'Gutiérrez', 'Pereyra',
        'Molina', 'Castro', 'Ortiz', 'Silva', 'Rossi', 'Ferrari',
    ];

    private const DOMINIOS = ['gmail.com', 'hotmail.com', 'yahoo.com.ar', 'outlook.com'];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = fake()->randomElement(self::NOMBRES);
        $apellido = fake()->randomElement(self::APELLIDOS);

        // Email armado con el nombre, sin tildes, ej: lautaro.gomez94@gmail.com
        $email = Str::lower(Str::ascii($nombre . '.' . $apellido))
            . fake()->optional(0.5, '')->numberBetween(70, 99)
            . '@' . fake()->randomElement(self::DOMINIOS);

        return [
            'nombre' => $nombre . ' ' . $apellido,
            // Celular de Buenos Aires, ej: 11 15-4567-8901
            'telefono' => fake()->numerify('11 15-####-####'),
            'email' => fake()->boolean(70) ? $email : null,
        ];
    }
}
