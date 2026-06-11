<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class reportsController extends Controller
{
    public function render ()
    {
        return view ('reports');
    }
}
