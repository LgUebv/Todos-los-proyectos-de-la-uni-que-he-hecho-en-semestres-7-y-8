<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehiculo;

class VehiculoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Vehiculo::create([
                'placa' => strtoupper(fake()->unique()->bothify('???-####')),
                'marca' => fake()->randomElement(['Mercedes Benz', 'Volvo', 'Scania', 'Irizar']),
                'modelo' => 'Bus Master',
                'anio' => fake()->numberBetween(2018, 2025),
                'color' => fake()->safeColorName(),
                'tipo' => fake()->randomElement(['Lujo', 'Economico']),
            ]);
        }
    }
}
