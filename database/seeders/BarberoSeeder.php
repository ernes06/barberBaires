<?php

namespace Database\Seeders;

use App\Models\Barbero;
use Illuminate\Database\Seeder;

class BarberoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barbero::create(['nombre' => 'Lucas Ferreyra', 'especialidad' => 'Cortes clásicos y tijera']);
        Barbero::create(['nombre' => 'Tomás Acuña', 'especialidad' => 'Fades y diseños']);
        Barbero::create(['nombre' => 'Nico Pereyra', 'especialidad' => 'Barbas y navaja']);
    }
}
