<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Empleado::create([
                'nombre' => fake()->name(),
                'puesto' => fake()->randomElement(['Chofer', 'Vendedor', 'Mecanico']),
                'email' => fake()->unique()->safeEmail(),
                'telefono' => fake()->phoneNumber(),
                'fecha_ingreso' => fake()->date(),
            ]);
        }
    }
}
