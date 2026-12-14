<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/pedidos', function () {
    return view('pedidos');
})->name('pedidos');

Route::get('/admin', function () {
    return view('admin');
})->name('admin');

Route::get('/ordenarProductos',
[ProductoController::class,'getProductos']);

Route::get('/generarPedido', [PedidoController::class,'getOrdenado']);
Route::get('/agregarProducto/{id}', [PedidoController::class,'agregarProducto']);
Route::get('/ordenadoMas/{id}', [PedidoController::class,'masCantidad']);
Route::get('/ordenadoMenos/{id}', [PedidoController::class,'menosCantidad']);