<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SitioController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

// sitio público: cualquiera puede verlo, con o sin sesión
Route::get('/', [SitioController::class, 'home'])->name('inicio');
Route::get('reservar', [SitioController::class, 'reservar'])->name('reserva');
// como máximo 10 reservas por minuto desde la misma IP, para frenar el spam
Route::post('reservar', [SitioController::class, 'guardarReserva'])->middleware('throttle:10,1')->name('reserva.store');
Route::get('reservar/confirmado', [SitioController::class, 'confirmada'])->name('reserva.confirmada');

// solo para quien no inició sesión
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

// el panel de la barbería pide haber iniciado sesión
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // van antes del resource, por el mismo motivo que turnos/hoy
    Route::get('clientes/exportar', [ClienteController::class, 'exportar'])->name('clientes.exportar');
    Route::get('clientes/importar', [ClienteController::class, 'importarForm'])->name('clientes.importar');
    Route::post('clientes/importar', [ClienteController::class, 'importar'])->name('clientes.importar.store');
    Route::resource('clientes', ClienteController::class);

    // va antes del resource: si no, "hoy" se tomaría como el id de un turno (turnos/{turno})
    Route::get('turnos/hoy', [TurnoController::class, 'hoy'])->name('turnos.hoy');
    Route::patch('turnos/{turno}/cancelar', [TurnoController::class, 'cancelar'])->name('turnos.cancelar');
    Route::patch('turnos/{turno}/completar', [TurnoController::class, 'completar'])->name('turnos.completar');
    Route::patch('turnos/{turno}/ausente', [TurnoController::class, 'ausente'])->name('turnos.ausente');
    Route::resource('turnos', TurnoController::class);
});
