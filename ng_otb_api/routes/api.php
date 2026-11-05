<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\GestionController;
use App\Http\Controllers\TarifaAguaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\AsignacionCargoController;
use App\Http\Controllers\AccionAguaController;
use App\Http\Controllers\AccionTitularidadController;
use App\Http\Controllers\MedidorController;
use App\Http\Controllers\TipoActividadController;
use App\Http\Controllers\ConfiguracionActividadController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\ActividadControlController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\TipoMultaController;
use App\Http\Controllers\MultaController;
use App\Http\Controllers\MultaDetalleController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PagoDetalleController;
use App\Http\Controllers\LecturaAguaController;
use App\Http\Controllers\CargoAguaController;
use App\Http\Controllers\CategoriaIngresoController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\CategoriaEgresoController;
use App\Http\Controllers\EgresoController;

// CRUD resources
Route::apiResource('personas', PersonaController::class);

Route::get('socios/buscar', [SocioController::class, 'buscar']);
Route::post('socios/{socio}/dar-baja', [SocioController::class, 'darBaja']);
Route::post('socios/{socio}/reactivar', [SocioController::class, 'reactivar']);
Route::get('socios/{socio}/ficha', [SocioController::class, 'ficha']);
Route::apiResource('socios', SocioController::class);

Route::apiResource('gestiones', GestionController::class);
Route::apiResource('users', UserController::class);
Route::apiResource('roles', RolController::class);
Route::apiResource('permisos', PermisoController::class);
Route::apiResource('cargos', CargoController::class);
Route::apiResource('asignacion-cargos', AsignacionCargoController::class);
Route::apiResource('tarifas-agua', TarifaAguaController::class);

Route::get('acciones-agua/buscar', [AccionAguaController::class, 'buscar']);
Route::get('acciones-agua/{accionAgua}/ficha', [AccionAguaController::class, 'ficha']);
Route::post('acciones-agua/{accionAgua}/activar', [AccionAguaController::class, 'activar']);
Route::post('acciones-agua/{accionAgua}/desactivar', [AccionAguaController::class, 'desactivar']);
Route::apiResource('acciones-agua', AccionAguaController::class);

Route::post('acciones-titularidades/transferir', [AccionTitularidadController::class, 'transferir']);
Route::get('acciones-titularidades/historial/{accionAgua}', [AccionTitularidadController::class, 'historial']);
Route::apiResource('acciones-titularidades', AccionTitularidadController::class);
Route::apiResource('medidores', MedidorController::class);
Route::apiResource('tipos-actividad', TipoActividadController::class);
Route::apiResource('configuraciones-actividad', ConfiguracionActividadController::class);
Route::apiResource('actividades', ActividadController::class);
Route::apiResource('actividad-controles', ActividadControlController::class);
Route::apiResource('asistencias', AsistenciaController::class);
Route::apiResource('tipos-multa', TipoMultaController::class);
Route::apiResource('multas', MultaController::class);
Route::apiResource('multa-detalles', MultaDetalleController::class);
Route::apiResource('pagos', PagoController::class);
Route::apiResource('pago-detalles', PagoDetalleController::class);
Route::apiResource('lecturas-agua', LecturaAguaController::class);
Route::apiResource('cargos-agua', CargoAguaController::class);
Route::apiResource('categorias-ingreso', CategoriaIngresoController::class);
Route::apiResource('ingresos', IngresoController::class);
Route::apiResource('categorias-egreso', CategoriaEgresoController::class);
Route::apiResource('egresos', EgresoController::class);

// Auth
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Health check
Route::get('/health', function (Request $request) {
    return response()->json(['ok' => true]);
});
