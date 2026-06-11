<?php

namespace App\Livewire;

use Livewire\Component;

class Contador extends Component
{
    public $veces = 0;

    public $valor1 = 0;
    public $valor2 = 0;
    public $resultado = 0;

    //variables para calcular el area de un pentagono regular
    public $apotema = 0;
    public $lado = 0;
    public $area = 0;

    public function render()
    {
        return view('livewire.contador');
    }

    public function contar()
    {
        $this->veces++;
    }

    public function sumar()
    {
        $this->resultado = $this->valor1 + $this->valor2;
    }

    public function calcularArea()
    {
        $this->area = ((5 * $this->lado) * $this->apotema) / 2;
    }
}
