<?php

use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::post('productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::patch('productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])->name('productos.estado');

    Route::get('movimientos', [MovimientoController::class, 'index'])->name('movimientos.index');
    Route::post('productos/{producto}/entrada', [MovimientoController::class, 'entrada'])->name('movimientos.entrada');
    Route::post('productos/{producto}/salida', [MovimientoController::class, 'salida'])->name('movimientos.salida');
    Route::post('movimientos/{movimiento}/revertir', [MovimientoController::class, 'revertir'])->name('movimientos.revertir');
});

require __DIR__.'/settings.php';