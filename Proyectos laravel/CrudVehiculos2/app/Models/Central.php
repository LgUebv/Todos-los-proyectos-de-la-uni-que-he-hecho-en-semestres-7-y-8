<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Central extends Model
{
    protected $table = 'centrals';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
    ];

}
