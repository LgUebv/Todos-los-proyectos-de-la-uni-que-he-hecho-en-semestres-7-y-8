<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mascota;

class MascotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mascotas = [
            ['nombre' => 'Firulais', 'fecha_nacimiento' => '2020-05-10', 'propietario' => 'Juan Perez', 'raza' => 'Chihuahua', 'color' => 'Café', 'num_registro' => 'REG001'],
            ['nombre' => 'Luna', 'fecha_nacimiento' => '2021-02-15', 'propietario' => 'Maria Lopez', 'raza' => 'Husky', 'color' => 'Gris/Blanco', 'num_registro' => 'REG002'],
            ['nombre' => 'Max', 'fecha_nacimiento' => '2019-11-20', 'propietario' => 'Carlos Ruiz', 'raza' => 'Golden Retriever', 'color' => 'Dorado', 'num_registro' => 'REG003'],
            ['nombre' => 'Bella', 'fecha_nacimiento' => '2022-01-05', 'propietario' => 'Ana Garcia', 'raza' => 'Poodle', 'color' => 'Blanco', 'num_registro' => 'REG004'],
            ['nombre' => 'Rocky', 'fecha_nacimiento' => '2018-08-30', 'propietario' => 'Pedro Soto', 'raza' => 'Pitbull', 'color' => 'Atigrado', 'num_registro' => 'REG005'],
            ['nombre' => 'Mora', 'fecha_nacimiento' => '2023-03-12', 'propietario' => 'Laura Meza', 'raza' => 'Schnauzer', 'color' => 'Sal y Pimienta', 'num_registro' => 'REG006'],
            ['nombre' => 'Toby', 'fecha_nacimiento' => '2020-10-10', 'propietario' => 'Roberto Diaz', 'raza' => 'Beagle', 'color' => 'Tricolor', 'num_registro' => 'REG007'],
            ['nombre' => 'Kira', 'fecha_nacimiento' => '2021-07-22', 'propietario' => 'Elena Cruz', 'raza' => 'Pastor Alemán', 'color' => 'Negro/Fuego', 'num_registro' => 'REG008'],
            ['nombre' => 'Coco', 'fecha_nacimiento' => '2022-12-01', 'propietario' => 'Miguel Angel', 'raza' => 'Pug', 'color' => 'Arena', 'num_registro' => 'REG009'],
            ['nombre' => 'Simba', 'fecha_nacimiento' => '2019-04-18', 'propietario' => 'Sofia Lara', 'raza' => 'Mestizo', 'color' => 'Negro', 'num_registro' => 'REG010'],
        ];

        foreach ($mascotas as $mascota) {
            Mascota::create($mascota);
        }
    }
}
