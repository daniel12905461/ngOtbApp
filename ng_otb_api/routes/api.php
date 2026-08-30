<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PersonaController;
use App\Http\Controllers\AsistenciaConfiguracionController;
use App\Http\Controllers\AsistenciaConfiguracionControlController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\ReunionControlController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\MultaController;

Route::apiResource('personas', PersonaController::class);
Route::apiResource('asistencia-configuracions', AsistenciaConfiguracionController::class);
Route::apiResource('asistencia-configuracion-controls', AsistenciaConfiguracionControlController::class);
Route::apiResource('reunions', ReunionController::class);
Route::apiResource('reunion-controls', ReunionControlController::class);
Route::apiResource('asistencias', AsistenciaController::class);
Route::apiResource('multas', MultaController::class);

// optional: small test route
Route::get('/status', function (Request $request) {
    return response()->json(['status' => 'ok']);
});
