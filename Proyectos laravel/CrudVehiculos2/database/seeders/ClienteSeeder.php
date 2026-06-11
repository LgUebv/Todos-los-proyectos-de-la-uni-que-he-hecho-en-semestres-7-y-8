<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Cliente::create([
                'nombre' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'telefono' => fake()->phoneNumber(),
                'edad' => fake()->numberBetween(18, 70),
            ]);
        }
    }
}
