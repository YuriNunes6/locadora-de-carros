<?php

use App\Http\Controllers\CarroController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

//Carros
Route::get('/', [CarroController::class, 'index'])->name('carros.index');

Route::get('/carros/create', [CarroController::class, 'create'])
    ->name('carros.create');

Route::post('/carros', [CarroController::class, 'store'])->name('carros.store');

Route::get('/carros/{carro}/edit', [CarroController::class, 'edit'])
    ->name('carros.edit');

Route::put('/carros/{carro}', [CarroController::class, 'update'])->name('carros.update');

Route::delete('/carros/{carro}', [CarroController::class, 'destroy'])->name('carros.destroy');

//Clientes
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

Route::get('/clientes/create', [ClienteController::class, 'create'])
    ->name('clientes.create');

Route::post('/clientes', [ClienteController::class, 'store'])
    ->name('clientes.store');

Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])
    ->name('clientes.edit');

Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])
    ->name('clientes.update');

Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])
    ->name('clientes.destroy');