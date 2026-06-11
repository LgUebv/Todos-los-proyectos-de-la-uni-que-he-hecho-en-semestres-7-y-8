<?php

namespace App\Livewire;

use Livewire\Component;

class Convertidor extends Component
{
    public function render()
    {
        return view('livewire.convertidor');
    }

    // mi logica del convertidor

    // VARIABLES
    public $cantidad = 0;
    public $resultado = 0;
    public $tipo = 'cm_mts'; // MODO DEFAULT

    // En Livewire 3, este método detecta cambios automáticamente
    public function updated($propertyName)
    {
        $this->convertir();
    }

    public function convertir()
    {
        // Si no es un número, el resultado es 0
        if (!is_numeric($this->cantidad)) {
            $this->resultado = 0;
            return;
        }

        // La lógica de las conversiones
        $this->resultado = match ($this->tipo) {
            'cm_mts' => $this->cantidad / 100,
            'lt_gal' => $this->cantidad * 0.264172,
            'yd_mts' => $this->cantidad * 0.9144,
            'in_cm'  => $this->cantidad * 2.54,
            'oz_ml'  => $this->cantidad * 29.5735,
            default  => 0,
        };
    }
}
