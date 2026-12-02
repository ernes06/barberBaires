<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

// solo para quien no inició sesión
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

// todo lo demás pide haber iniciado sesión
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('inicio');
    })->name('inicio');

    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('clientes', ClienteController::class);

    // va antes del resource: si no, "hoy" se tomaría como el id de un turno (turnos/{turno})
    Route::get('turnos/hoy', [TurnoController::class, 'hoy'])->name('turnos.hoy');
    Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
    Route::patch('turnos/{turno}/completar', [TurnoController::class, 'completar'])->name('turnos.completar');
    Route::patch('turnos/{turno}/ausente', [TurnoController::class, 'ausente'])->name('turnos.ausente');
    Route::resource('turnos', TurnoController::class);
});
