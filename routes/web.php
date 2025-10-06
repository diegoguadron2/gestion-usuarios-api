<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatisticsController;

Route::get('/', function () {
    return view('welcome');
});

// =============================================================================
// RUTAS PÚBLICAS (FUERA del middleware)
// =============================================================================
Route::post('/api/register', [AuthController::class, 'register']);
Route::post('/api/login', [AuthController::class, 'login']);
Route::get('/api/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API de Gestión de Usuarios funcionando correctamente',
        'timestamp' => now()
    ]);
});

// =============================================================================
// RUTAS PROTEGIDAS (DENTRO del middleware)
// =============================================================================
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('api')->group(function () {
        // Autenticación
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/user', [AuthController::class, 'user']);
        
        // Gestión de usuarios (CRUD)
        Route::apiResource('users', UserController::class);
        
        // Estadísticas
        Route::prefix('statistics')->group(function () {
            Route::get('/daily', [StatisticsController::class, 'daily']);
            Route::get('/weekly', [StatisticsController::class, 'weekly']);
            Route::get('/monthly', [StatisticsController::class, 'monthly']);
            Route::get('/summary', [StatisticsController::class, 'summary']);
        });
    });
});