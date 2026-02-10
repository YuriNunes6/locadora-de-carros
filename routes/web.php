<?php

use App\Http\Controllers\AluguelController;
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

//Alugueis
Route::get('/alugueis', [AluguelController::class, 'index'])->name('alugueis.index');

Route::get('/alugueis/create', [AluguelController::class, 'create'])
    ->name('alugueis.create');

Route::post('/alugueis', [AluguelController::class, 'store'])
    ->name('alugueis.store');

Route::get('/alugueis/{aluguel}/edit', [AluguelController::class, 'edit'])
    ->name('alugueis.edit');

Route::put('/alugueis/{aluguel}', [AluguelController::class, 'update'])
    ->name('alugueis.update');

Route::delete('/alugueis/{aluguel}', [AluguelController::class, 'destroy'])
    ->name('alugueis.destroy');