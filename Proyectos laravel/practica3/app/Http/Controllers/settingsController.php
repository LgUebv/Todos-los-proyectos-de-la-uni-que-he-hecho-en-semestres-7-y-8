<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class settingsController extends Controller
{
    public function render ()
    {
        return view ('settings');
    }
}
