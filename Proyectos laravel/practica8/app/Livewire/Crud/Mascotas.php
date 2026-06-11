<?php

namespace App\Livewire\Crud;

use Livewire\Component;
use App\Models\Mascota;

class Mascotas extends Component
{
    public $search = '';
    public $datos = [];

    public function render()
    {
        return view('livewire.crud.mascotas')->layout('layouts.app');
    }

    public function Buscar()
    {
        $this->datos = Mascota::where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('raza', 'like', '%' . $this->search . '%')
            ->get();
    }
}
