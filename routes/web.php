<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('inicio.index');
});

Route::view('/', 'inicio.index')->name('inicio');
Route::resources([
    'categorias' => CategoriaController::class,
    'marcas' => MarcaController::class,
    'productos' => ProductoController::class
]);
