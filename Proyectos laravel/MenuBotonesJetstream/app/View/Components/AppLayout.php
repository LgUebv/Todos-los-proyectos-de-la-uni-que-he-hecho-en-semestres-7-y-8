<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * me envia al archivo layout el cual tengo que cambiar el estilo del body completo.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
