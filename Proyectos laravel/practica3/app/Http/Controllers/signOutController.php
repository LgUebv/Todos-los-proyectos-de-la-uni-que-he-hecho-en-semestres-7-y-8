<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class signOutController extends Controller
{
    public function render ()
    {
        return view ('signout');
    }
}
