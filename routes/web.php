<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// Inicio de sesión
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Solo usuarios con sesión iniciada
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/inventario');
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::resource('productos', ProductoController::class)->except('show');
});