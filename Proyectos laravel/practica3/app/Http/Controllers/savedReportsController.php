<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class savedReportsController extends Controller
{
    public function render ()
    {
        return view ('savedreports');
    }
}
