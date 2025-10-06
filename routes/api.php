<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

// Rutas PÚBLICAS
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API de Gestión de Usuarios funcionando correctamente',
        'timestamp' => now()
    ]);
});

// Rutas PROTEGIDAS
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/user', [AuthController::class, 'user']);
    
    Route::apiResource('users', UserController::class);
    
    Route::prefix('statistics')->group(function () {
        Route::get('/daily', [StatisticsController::class, 'daily']);
        Route::get('/weekly', [StatisticsController::class, 'weekly']);
        Route::get('/monthly', [StatisticsController::class, 'monthly']);
        Route::get('/summary', [StatisticsController::class, 'summary']);
    });
});