<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class clientes extends Model
{
    protected $table = 'clientes';
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'razonsocial',
        'email',
    ];
}
