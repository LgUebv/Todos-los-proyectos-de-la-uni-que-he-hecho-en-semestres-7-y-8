<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\OptionUno;
use App\Livewire\OptionDos;
use App\Livewire\OptionTres;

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
});

Route::get('/uno', OptionUno::class)->name('uno');
Route::get('/dos', OptionDos::class)->name('dos');
Route::get('/tres', OptionTres::class)->name('tres');
