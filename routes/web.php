<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorneoController;
use App\Http\Controllers\EquipoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos.index');
Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');
Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');