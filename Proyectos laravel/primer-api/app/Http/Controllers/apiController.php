<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\clientes;

class apiController extends Controller
{
    public function index() // mostrar todos los registros de get
    {
        $rs = clientes::all();
        return response()->json($rs, 200);
    }

    public function store(Request $request)
    {
        $rs = clientes::create($request->all()); //incluir todos los atributos
        return response()->json($rs, 201);
    }
}
