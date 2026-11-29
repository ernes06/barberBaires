<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);

Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
Route::patch('turnos/{turno}/completar', [TurnoController::class, 'completar'])->name('turnos.completar');
Route::resource('turnos', TurnoController::class);
