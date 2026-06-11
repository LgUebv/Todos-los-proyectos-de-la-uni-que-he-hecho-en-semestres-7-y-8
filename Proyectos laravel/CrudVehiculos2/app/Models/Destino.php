<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    protected $table = 'destinos';
    protected $fillable = [
        'nombre',
        'estado',
        'terminal',
        'tiempo_estimado',
    ];
}
