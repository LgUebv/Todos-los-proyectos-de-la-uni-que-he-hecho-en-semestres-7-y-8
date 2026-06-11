<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\MostrarPersonas;
use App\Livewire\CrearPersonas;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/MostrarPersonas', MostrarPersonas::class)->name('MostrarPersonas');

    Route::get('/CrearPersonas', CrearPersonas::class)->name('CrearPersonas');
});
