<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use PhpParser\Node\Expr\FuncCall;

class PokemonController extends Controller
{
    public function index()
    {
        $pokemons = [];

        for($i = 1; $i <= 20; $i++) {
            $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$i}");
            $pokemon = $response->json();
            $pokemons[] = [
                'name' => $pokemon['name'],
                'image' => $pokemon['sprites']['other']['official-artwork']['front_default'],
                'types' => array_map(function($type) {
                    return $type['type']['name'];
                }, $pokemon['types']),
                'height' => $pokemon['height'],
                'weight' => $pokemon['weight'],
            ];
        }
        return view('pokemon.index', compact ('pokemons'));
    }
}
