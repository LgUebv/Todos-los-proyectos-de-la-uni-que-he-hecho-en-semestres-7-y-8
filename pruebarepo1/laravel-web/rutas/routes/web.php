<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductosController;

Route::get('/', function () {
    return view('informacion');
});

// Route::get('/', function () {
//     return "Hola desde contacto";
// });

Route::get('/curso/{curso}/{categoria}', function ($curso, $categoria) {
    return "Bienvenido al curso: " . $curso . "de la categoria " . $categoria;
});

// es posible agregar parametros donde dependiendo que se ingrese en la url se muestre un mensaje u otro


// PROTEGER CON EXPRESION REGULAR
Route::get('/producto/{id}', function ($id) {
    return "Mostrando producto con ID: " . $id;
})->where('id', '[0-9]+'); // Solo acepta numeros

Route::get('/reportes/{mes}', function ($mes) {
    return "Mostrando reportes del mes: " . $mes;
})->where('mes', '[0-9]{2}'); // Solo acepta numeros de dos cifras


// HELPERS
Route::get('/clientes/{id}', function ($id) {
    return "Mostrando el cliente con ID: " . $id;
})->whereNumber('id'); // Solo acepta numeros

Route::get('/ventas/{codigo}', function ($codigo) {
    return "Mostrando la venta con codigo: " . $codigo;
})->whereAlpha('codigo'); // Solo acepta alfabeticos

Route::get('/categorias/{nombre}', function ($nombre) {
    return "Mostrando la categoria: " . $nombre;
})->whereAlphaNumeric('nombre'); // Solo acepta alfanumericos


Route::get('/saludo', function () {
    return view('saludo');
});

Route::get('/usuario/{nombre}', function ($nombre) {
    return view('usuario',['nombre' => $nombre]);
});

Route::get('/usuarios', function() {
    $usuarios =['pedro', 'maria', 'nestor', 'toño'];


    return view('usuarios', ['lista' => $usuarios, 'producto' => $producto]);
});

Route::get('/principal', function() {
    return view('welcome');
})->name('nicio');

Route::get('Redirigir', function() {
    return redirect()->route('Inicio');
});

Route::get('/productos', [ProductosController::class, 'index']);
