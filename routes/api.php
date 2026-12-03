<?php
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EtapaProductivaController;
use App\Http\Controllers\Api\FincaController;
use App\Http\Controllers\Api\LoteController;
use App\Http\Controllers\Api\SeccionController;
use App\Http\Controllers\Api\UnidadProductivaController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:auth-login');
});

// Rutas protegidas (requieren token)
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    Route::middleware(['throttle:reportes', 'permission:reportes.ver'])
    ->prefix('reportes')
    ->group(function () {
        Route::get('fincas/{id}/resumen', [ReporteController::class, 'resumenFinca'])->whereNumber('id');
        Route::get('areas-por-finca', [ReporteController::class, 'areasPorFinca']);
        Route::get('areas-por-lote/{id}', [ReporteController::class, 'areasPorLote'])->whereNumber('id');
        Route::get('areas-por-seccion/{id}', [ReporteController::class, 'areasPorSeccion'])->whereNumber('id');

        Route::get('totales/preparadas', [ReporteController::class, 'totalPreparadas']);
        Route::get('totales/sembradas', [ReporteController::class, 'totalSembradas']);
        Route::get('totales/sin-preparar', [ReporteController::class, 'totalSinPreparar']);
        Route::get('totales/disponibles', [ReporteController::class, 'totalDisponibles']);

        Route::get('secciones-por-etapa', [ReporteController::class, 'seccionesPorEtapa']);
        Route::get('produccion-por-etapa', [ReporteController::class, 'produccionPorEtapa']);
    });


    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('cambiar-password', [AuthController::class, 'cambiarPassword']);
    });

    // Gestión de usuarios (solo admin)
    Route::middleware('role:admin')->prefix('usuarios')->group(function () {
        Route::get('/', [UsuarioController::class, 'index']);
        Route::get('/{usuario}', [UsuarioController::class, 'show']);
        Route::post('/', [UsuarioController::class, 'store']);
        Route::put('/{usuario}', [UsuarioController::class, 'update']);
        Route::patch('/{usuario}/rol', [UsuarioController::class, 'cambiarRol']);
        Route::delete('/{usuario}', [UsuarioController::class, 'destroy']);
    });

    // Fincas (RF-01)
    Route::middleware('permission:fincas.gestionar')->prefix('fincas')->group(function () {
        Route::get('/', [FincaController::class, 'index']);
        Route::post('/', [FincaController::class, 'store']);
        Route::get('/{id}', [FincaController::class, 'show']);
        Route::put('/{id}', [FincaController::class, 'update']);
        Route::delete('/{id}', [FincaController::class, 'destroy']);
    });

    // Lotes (RF-02)
    Route::middleware('permission:lotes.gestionar')->group(function () {
        Route::get('fincas/{id}/lotes', [LoteController::class, 'porFinca']);
        Route::post('fincas/{id}/lotes', [LoteController::class, 'storePorFinca']);

        Route::prefix('lotes')->group(function () {
            Route::get('/', [LoteController::class, 'index']);
            Route::get('/{id}', [LoteController::class, 'show']);
            Route::put('/{id}', [LoteController::class, 'update']);
            Route::delete('/{id}', [LoteController::class, 'destroy']);
            Route::get('/{id}/secciones', [LoteController::class, 'secciones']);
        });
    });

    // Secciones (RF-03) - Integrante 3
    Route::middleware('permission:secciones.gestionar')->group(function () {
        Route::apiResource('secciones', SeccionController::class)->parameters(['secciones' => 'seccion']);
    });

    // Áreas (RF-04) - Integrante 3
    Route::middleware('permission:areas.gestionar')->group(function () {
        Route::get('secciones/{seccion}/areas', [AreaController::class, 'show']);
        Route::patch('secciones/{seccion}/areas', [AreaController::class, 'update']);
    });

    // Etapas productivas (RF-05) - Integrante 4
    Route::middleware('permission:etapas.gestionar')->prefix('etapas-productivas')->group(function () {
        Route::get('/', [EtapaProductivaController::class, 'index']);
        Route::post('/', [EtapaProductivaController::class, 'store']);
        Route::put('/{id}', [EtapaProductivaController::class, 'update']);
        Route::get('/{id}/secciones', [EtapaProductivaController::class, 'secciones']);
    });

    // Unidades productivas (RF-05) - Integrante 4
    Route::middleware('permission:unidades.gestionar')->prefix('unidades-productivas')->group(function () {
        Route::post('/', [UnidadProductivaController::class, 'store']);
        Route::get('/{id}', [UnidadProductivaController::class, 'show']);
        Route::patch('/{id}/etapa', [UnidadProductivaController::class, 'cambiarEtapa']);
        Route::get('/{id}/historial', [UnidadProductivaController::class, 'historial']);
        Route::get('/{id}/etapa-actual', [UnidadProductivaController::class, 'etapaActual']);
    });
});




