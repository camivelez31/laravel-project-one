<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\ClienteController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('clientes', ClienteController::class);
Route::resource('mascotas', MascotaController::class);
// 👉 OJO: por el momento SIN ->middleware('permission:mascotas.index')
