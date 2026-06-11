<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    protected $table = 'examenes';

    protected $fillable = [
        'materia',
        'periodo',
        'calificacion',
        'profesor',
        'observaciones',
    ];
}
