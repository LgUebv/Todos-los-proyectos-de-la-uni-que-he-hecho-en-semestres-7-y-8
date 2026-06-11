<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class Panel extends Component
{
    public $valor = 0;
    #[On('echo:Actualizar,notificar')]

    public function Mostrar()
    {
        $this->valor++;
    }
    public function mount()
    {
        $this->Mostrar();
    }
    public function render()
    {
        return view('livewire.panel')->layout('layouts.app');
    }
}
