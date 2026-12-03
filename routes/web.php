<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\ConsultaController;

Route::get('/', [ConsultaController::class, 'index'])->name('dashboard');

Route::resource('clientes', ClienteController::class)->only(['index', 'store']);
Route::resource('proveedores', ProveedorController::class)->only(['index', 'store']);
Route::resource('articulos', ArticuloController::class)->only(['index', 'store']);
Route::post('articulos/{id}/stock', [ArticuloController::class, 'actualizarStock'])->name('articulos.stock');

Route::resource('facturas', FacturaController::class)->only(['index', 'create', 'store']);
Route::resource('devoluciones', DevolucionController::class)->only(['index', 'store']);
Route::get('consultas', [ConsultaController::class, 'index'])->name('consultas.index');