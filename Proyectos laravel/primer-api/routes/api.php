<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\apiController;
use App\Http\Controllers\ProveedoresController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas publica para el controlador API
Route::apiResource('clientes', apiController::class);
Route::apiResource('proveedores', ProveedoresController::class);
