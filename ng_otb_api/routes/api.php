<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\GestionController;
use App\Http\Controllers\ReunionConfiguracionController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\ReunionControlController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CategoriaMovimientoController;
use App\Http\Controllers\MultaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\MovimientoController;

// CRUD resources
Route::apiResource('personas', PersonaController::class);
Route::apiResource('socios', SocioController::class);
Route::apiResource('gestiones', GestionController::class);
Route::apiResource('reunion-configuraciones', ReunionConfiguracionController::class);
Route::apiResource('reuniones', ReunionController::class);
Route::apiResource('reunion-controles', ReunionControlController::class);
Route::apiResource('asistencias', AsistenciaController::class);
Route::apiResource('categorias-movimiento', CategoriaMovimientoController::class);
Route::apiResource('multas', MultaController::class);
Route::apiResource('pagos', PagoController::class);
Route::apiResource('movimientos', MovimientoController::class);

// Reportes financieros (ejemplos básicos)
Route::get('reportes/ingresos-por-mes/{gestion?}', [MovimientoController::class, 'ingresosPorMes']);
Route::get('reportes/egresos-por-mes/{gestion?}', [MovimientoController::class, 'egresosPorMes']);
Route::get('reportes/saldo-por-mes/{gestion?}', [MovimientoController::class, 'saldoPorMes']);
Route::get('reportes/ingresos-por-categoria/{gestion?}', [MovimientoController::class, 'ingresosPorCategoria']);
Route::get('reportes/egresos-por-categoria/{gestion?}', [MovimientoController::class, 'egresosPorCategoria']);
Route::get('reportes/multas-generadas/{gestion?}', [MultaController::class, 'multasGeneradas']);
Route::get('reportes/multas-cobradas/{gestion?}', [MultaController::class, 'multasCobradas']);
Route::get('reportes/multas-pendientes/{gestion?}', [MultaController::class, 'multasPendientes']);

// Health check
Route::get('/health', function (Request $request) {
    return response()->json(['ok' => true]);
});
