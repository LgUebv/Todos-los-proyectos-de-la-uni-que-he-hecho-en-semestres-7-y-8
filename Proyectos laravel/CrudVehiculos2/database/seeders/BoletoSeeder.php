<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Boleto;

class BoletoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Boleto::create([
                'folio' => 'BOL-' . strtoupper(fake()->unique()->bothify('####??')),
                'nombre_pasajero' => fake()->name(),
                'asiento' => fake()->numberBetween(1, 40),
                'precio' => fake()->randomFloat(2, 200, 1500),
                'fecha_viaje' => fake()->date(),
            ]);
        }
    }
}
