<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);

// va antes del resource: si no, "hoy" se tomaría como el id de un turno (turnos/{turno})
Route::get('turnos/hoy', [TurnoController::class, 'hoy'])->name('turnos.hoy');
Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
Route::patch('turnos/{turno}/completar', [TurnoController::class, 'completar'])->name('turnos.completar');
Route::resource('turnos', TurnoController::class);
