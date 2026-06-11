<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $fillable = [
        'nombre',
        'fecha_nacimiento',
        'propietario',
        'raza',
        'color',
        'num_registro'
    ];
}
