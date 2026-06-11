<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class MostrarApi extends Component
{
    //declarar variable de datos para extraer la conecion de la API
    public $datos = [];

    public function mount()
    {
        //realizar la conexion a la API y extraer los datos
        $response = Http::get('http://127.0.0.1:8000/api/proveedores');
        $this->datos = $response->json();
    }


    public function render()
    {
        return view('livewire.mostrar-api')->layout('layouts.app');
    }
}
