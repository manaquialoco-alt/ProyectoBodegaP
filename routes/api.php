<?php

use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\MovimientoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ----- Productos (Mauricio) -----
Route::get('productos/stock-bajo', [ProductoApiController::class, 'stockBajo'])->name('api.productos.stock-bajo');
Route::apiResource('productos', ProductoApiController::class)
    ->names('api.productos')
    ->missing(fn () => response()->json(['mensaje' => 'Producto no encontrado'], 404));

// ----- Movimientos: entradas y salidas (Jose) -----
Route::get('movimientos', [MovimientoController::class, 'index'])->name('api.movimientos.index');
Route::post('movimientos', [MovimientoController::class, 'store'])->name('api.movimientos.store');
Route::get('movimientos/{movimiento}', [MovimientoController::class, 'show'])
    ->name('api.movimientos.show')
    ->missing(fn () => response()->json(['mensaje' => 'Movimiento no encontrado'], 404));