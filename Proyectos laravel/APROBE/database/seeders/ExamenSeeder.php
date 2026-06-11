<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Examen;

class ExamenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Examen::create([
            'materia' => 'Matemáticas I',
            'periodo' => '2024-1',
            'calificacion' => 9.5,
            'profesor' => 'Ing. Isaac Newton',
            'observaciones' => 'Excelente desempeño en el examen final.',
        ]);

        Examen::create([
            'materia' => 'Programación Web',
            'periodo' => '2024-1',
            'calificacion' => 10.0,
            'profesor' => 'Lic. Ada Lovelace',
            'observaciones' => null,
        ]);
    }
}
