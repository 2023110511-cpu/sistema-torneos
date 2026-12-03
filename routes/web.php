<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorneoController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PartidoController;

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

    Route::get('/partidos', [PartidoController::class, 'index'])->name('partidos.index');
    Route::post('/partidos', [PartidoController::class, 'store'])->name('partidos.store');
    Route::put('/partidos/{partido}', [PartidoController::class, 'update'])->name('partidos.update');
});

require __DIR__.'/auth.php';