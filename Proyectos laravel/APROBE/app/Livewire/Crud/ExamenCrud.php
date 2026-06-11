<?php

namespace App\Livewire\Crud;

use Livewire\Component;
use App\Models\Examen;

class ExamenCrud extends Component
{
    public $search = '';
    public $datos = [];

    public function render()
    {
        return view('livewire.crud.examen-crud')->layout('layouts.app');
    }

    public function Buscar()
    {
        $this->datos = Examen::where('materia', 'like', '%' . $this->search . '%')
        ->orwhere('periodo', 'like', '%' . $this->search . '%')
        ->orwhere('calificacion', 'like', '%' . $this->search . '%')
        ->orwhere('profesor', 'like', '%' . $this->search . '%')
        ->get();
    }
}
