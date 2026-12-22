<?php
use App\Http\Controllers\{AuthController, InventarioController, OrderController};
use Illuminate\Support\Facades\Route;

Route::get('librerias', [AuthController::class, 'librerias']);
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('registro', [AuthController::class, 'registro'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('productos', [InventarioController::class, 'productos']);
    Route::post('productos', [InventarioController::class, 'crearLibro']);
    Route::patch('productos/{id}/stock', [InventarioController::class, 'reponer'])->whereNumber('id');
    Route::get('pedidos', [OrderController::class, 'index']);
    Route::post('pedidos', [OrderController::class, 'store'])->middleware(['rol:cliente', 'idempotente']);
    Route::post('pedidos/{id}/pago', [OrderController::class, 'pagar'])->middleware('idempotente')->whereNumber('id');
    Route::match(['put', 'patch'], 'pedidos/{id}/estado', [OrderController::class, 'estado'])->whereNumber('id');
    Route::get('pedidos/{id}/factura', [OrderController::class, 'factura'])->whereNumber('id');
    Route::get('inventario/movimientos', [InventarioController::class, 'movimientos'])->middleware('rol:admin,bodega');
    Route::get('inventario/alertas', [InventarioController::class, 'alertas'])->middleware('rol:admin,bodega');
    Route::get('auditoria', [InventarioController::class, 'auditoria'])->middleware('rol:admin');
    Route::get('metricas', [InventarioController::class, 'metricas'])->middleware('rol:admin');
});
