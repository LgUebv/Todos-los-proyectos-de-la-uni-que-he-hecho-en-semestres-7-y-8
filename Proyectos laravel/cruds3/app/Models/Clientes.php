<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    protected $fillable=[
        "codigo",
        "nombre",
        "email",
        "limiteCredito"
    ];
}
