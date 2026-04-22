<?php

use Illuminate\Support\Facades\Route;
use Interfaces\Api\V1\Auth\AuthController;
use Interfaces\Api\V1\Users\UserController;
use Interfaces\Api\V1\Officers\OfficerController;
use Interfaces\Api\V1\Reports\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes — Sistema Institucional Policial
|--------------------------------------------------------------------------
|
| Todas las rutas usan prefijo: /api/v1
| Autenticación: Laravel Sanctum (tokens en MySQL)
| Formato de respuesta: JSON estandarizado
|
*/

Route::prefix('v1')->group(function () {

    // =========================================================
    // AUTH — Rutas públicas (sin autenticación)
    // =========================================================
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
    });

    // =========================================================
    // RUTAS PROTEGIDAS — Requieren token Sanctum válido
    // =========================================================
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me',     [AuthController::class, 'me']);
        });

        // -------------------------------------------------------
        // USUARIOS — Solo admins pueden crear/editar/desactivar
        // -------------------------------------------------------
        Route::prefix('users')->group(function () {
            Route::get('roles', [UserController::class, 'roles']); // antes del {id}
            Route::get('/',     [UserController::class, 'index']);
            Route::get('{id}',  [UserController::class, 'show']);

            // Solo admin
            Route::middleware('role:admin')->group(function () {
                Route::post('/',        [UserController::class, 'store']);
                Route::put('{id}',      [UserController::class, 'update']);
                Route::delete('{id}',   [UserController::class, 'destroy']);
            });
        });

        // -------------------------------------------------------
        // OFICIALES
        // -------------------------------------------------------
        Route::prefix('officers')->group(function () {
            Route::get('units',              [OfficerController::class, 'units']);
            Route::get('ranks',              [OfficerController::class, 'ranks']);
            Route::get('by-unit/{unitCode}', [OfficerController::class, 'byUnit']);
            Route::get('/',                  [OfficerController::class, 'index']);
            Route::get('{id}',               [OfficerController::class, 'show']);

            // Solo supervisores/admins
            Route::middleware('role:admin,supervisor')->group(function () {
                Route::put('{id}/assign',  [OfficerController::class, 'assignUnit']);
                Route::put('{id}/promote', [OfficerController::class, 'promote']);
            });
        });

        // -------------------------------------------------------
        // REPORTES / PARTES
        // -------------------------------------------------------
        Route::prefix('reports')->group(function () {
            Route::get('dashboard', [ReportController::class, 'dashboard']);
            Route::get('types',     [ReportController::class, 'types']);
            Route::get('/',         [ReportController::class, 'index']);
            Route::post('/',        [ReportController::class, 'store']);
            Route::get('{id}',      [ReportController::class, 'show']);

            // Solo supervisores/admins
            Route::middleware('role:admin,supervisor')->group(function () {
                Route::put('{id}/approve', [ReportController::class, 'approve']);
                Route::put('{id}/close',   [ReportController::class, 'close']);
            });
        });
    });
});
