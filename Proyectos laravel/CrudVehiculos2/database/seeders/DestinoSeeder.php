<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Destino;

class DestinoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Destino::create([
                'nombre' => fake()->city(),
                'estado' => fake()->state(),
                'terminal' => 'Central ' . fake()->city(),
                'tiempo_estimado' => fake()->numberBetween(1, 10),
            ]);
        }
    }
}
