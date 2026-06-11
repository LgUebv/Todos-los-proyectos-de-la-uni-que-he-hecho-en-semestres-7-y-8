<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class integrationsController extends Controller
{
    public function render ()
    {
        return view ('integrations');
    }
}
