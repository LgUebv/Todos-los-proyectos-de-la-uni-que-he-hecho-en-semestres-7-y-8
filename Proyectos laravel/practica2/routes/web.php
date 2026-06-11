<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\alumnosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/alumnos', [App\Http\Controllers\alumnosController::class, 'render'])->name('alumnos');
Route::get('/maestros', [App\Http\Controllers\maestrosController::class, 'render'])->name('maestros');
Route::get('/administrativos', [App\Http\Controllers\administrativosController::class, 'render'])->name('administrativos');
