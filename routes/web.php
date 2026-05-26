<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController; // <-- NUEVA IMPORTACIÓN OBLIGATORIA

// Ruta de bienvenida por defecto
Route::get('/', function () {
    return view('welcome');
});

// --- RUTA MÁGICA PARA EL CRUD DE PRODUCTOS ---
Route::resource('productos', ProductoController::class);

// --- RUTA MÁGICA PARA EL CRUD DE CLIENTES ---
Route::resource('clientes', ClienteController::class);

// --- RUTA MÁGICA PARA EL CRUD DE PEDIDOS ---
// Esta línea le da vida a las vistas index y create que acabas de rellenar
Route::resource('pedidos', PedidoController::class);