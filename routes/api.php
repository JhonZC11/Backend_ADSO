<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OperarioController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ProveedorController;
use App\Http\Controllers\Api\MovimientoController;
use App\Http\Controllers\Api\ProcesoController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\RevisionInventarioController;
use App\Http\Controllers\Api\CajaController;
use App\Http\Controllers\Api\LiquidacionNominaController;

Route::get('/status', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'time' => now(),
    ]);
});

// routes/api.php OPERARIOS
Route::apiResource('operarios', OperarioController::class);
Route::post('/operarios', [OperarioController::class, 'store']);
Route::put('/operarios/{id}', [OperarioController::class, 'update']);
Route::delete('/operarios/{id}', [OperarioController::class, 'destroy']);

// routes/api.php PRODUCTOS
Route::apiResource('productos', ProductoController::class);
Route::post('/productos', [ProductoController::class, 'store']);
Route::put('/productos/{id}', [ProductoController::class, 'update']);
Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);


Route::get('/revisiones-inventario', [RevisionInventarioController::class, 'index']);
Route::post('/revisiones-inventario', [RevisionInventarioController::class, 'store']);

// routes/api.php PROVEEDORES
Route::apiResource('proveedores', ProveedorController::class);
Route::post('/proveedores', [ProveedorController::class, 'store']);
Route::put('/proveedores/{id}', [ProveedorController::class, 'update']);
Route::delete('/proveedores/{id}', [ProveedorController::class, 'destroy']);

// routes/api.php MOVIMIENTOS
Route::apiResource('movimientos', MovimientoController::class);
Route::post('/movimientos',[MovimientoController::class, 'store']);
Route::put('/movimientos/{id}',[MovimientoController::class, 'update']);
Route::delete('/movimientos/{id}',[MovimientoController::class, 'destroy']);

// routes/api.php PROCESOS
Route::apiResource('procesos', ProcesoController::class);
Route::post('/procesos', [ProcesoController::class, 'store']);


// routes/api.php VENTAS
Route::apiResource('ventas', VentaController::class);
Route::post('/ventas', [VentaController::class, 'store']);

//routes/api.php USUARIOS
Route::apiResource('users', UsuarioController::class);

// routes/api.php CLIENTES
Route::apiResource('clientes', ClienteController::class);
Route::post('/clientes', [ClienteController::class, 'store']);




Route::get('/cajas', [CajaController::class, 'index']);
Route::get('/cajas/estado/{fecha}', [CajaController::class, 'estado']);
Route::post('/cajas', [CajaController::class, 'store']);
Route::post('/cajas/{id}/cerrar', [CajaController::class, 'cerrar']);





Route::get('/nomina/pendientes', [LiquidacionNominaController::class, 'pendientes']);
Route::get('/nomina/liquidaciones', [LiquidacionNominaController::class, 'index']);
Route::get('/nomina/liquidaciones/{id}', [LiquidacionNominaController::class, 'show']);
Route::post('/nomina/liquidaciones', [LiquidacionNominaController::class, 'store']);
Route::post('/nomina/liquidaciones/{id}/pagar', [LiquidacionNominaController::class, 'pagar']);
Route::delete('/nomina/liquidaciones/{id}', [LiquidacionNominaController::class, 'destroy']);