<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorneoController;
use App\Http\Controllers\EquipoController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('torneos.index');
    })->name('dashboard');

    // Rutas de Torneos
    Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos.index');
    Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');

    // Rutas de Equipos
    Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
    Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
});

require __DIR__.'/auth.php';