<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use Livewire\Attributes\On;

class MostrarPersonas extends Component
{
    #[On('echo:oda,TeHablan')]
    public function actualizarPersonas()
    {
        // Lógica para actualizar la lista de personas
    }

    // no jala poner el Chismoso (#[On) aqui, por temas del livewire, debe de ir sobre funciones perzonalizadas, no sobre el render
    // como truco que me dio gemini, cualquier funcion que se ejecute desde el front,
    // vuelve a ejecutar el render "por si cambio algo", por ende se actualiza
    public function render()
    {
        return view('livewire.mostrar-personas', [
            'personas' => Persona::all()
        ])->layout('layouts.app');
    }
}
