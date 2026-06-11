<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    protected $table = 'boletos';
    protected $fillable = [
        'folio',
        'nombre_pasajero',
        'asiento',
        'precio',
        'fecha_viaje',
    ];
}
