<?php

namespace App\Livewire;

use Livewire\Component;
use App\Events\notificar;

class Solicitud extends Component
{
    public function enviar()
    {
        //hacer lo que tu quieras

        //notificar a canal
        notificar::broadcast();
    }

    public function render()
    {
        return view('livewire.solicitud')->layout('layouts.app');
    }
}
