<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');


use App\Http\Controllers\ClienteController;

Route::resource('clientes', ClienteController::class);
