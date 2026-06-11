<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class customersController extends Controller
{
    public function render ()
    {
        return view ('customers');
    }
}
