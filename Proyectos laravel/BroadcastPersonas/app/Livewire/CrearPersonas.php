<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Events\TeHablan;

class CrearPersonas extends Component
{
    public $nombre;
    public $edad;

    public function crearPersona()
    {
        $persona = Persona::create([
            'nombre' => $this->nombre,
            'edad' => $this->edad,
        ]);

        // Emitir el evento para notificar a los clientes
        event(new TeHablan());

        // Limpiar los campos después de crear la persona
        $this->nombre = '';
        $this->edad = '';
    }

    public function render()
    {
        return view('livewire.crear-personas')->layout('layouts.app');
    }
}
