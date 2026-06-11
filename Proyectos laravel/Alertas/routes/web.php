<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Panel;
use App\Livewire\Solicitud;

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

    Route::get('/panel',Panel::class)->name('panel');

    Route::get('/solicitud', Solicitud::class)->name('solicitud');
});
