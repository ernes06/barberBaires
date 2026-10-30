<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);
Route::resource('turnos', TurnoController::class);
