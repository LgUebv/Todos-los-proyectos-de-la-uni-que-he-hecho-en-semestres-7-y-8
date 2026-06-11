<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class currentMonthController extends Controller
{
    public function render ()
    {
        return view ('currentmonth');
    }
}
