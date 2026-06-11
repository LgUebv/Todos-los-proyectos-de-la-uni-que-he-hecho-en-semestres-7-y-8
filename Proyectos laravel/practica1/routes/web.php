<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ejemploController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ejemplo', [App\Http\Controllers\ejemploController::class, 'index'])->name('ejemplo');
