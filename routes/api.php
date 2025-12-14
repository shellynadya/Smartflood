<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\LaporanApiController;

// Public API routes
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
    
    // Laporan API - menggunakan nama route berbeda untuk menghindari konflik
    Route::apiResource('laporan', LaporanApiController::class)->names([
        'index' => 'api.laporan.index',
        'show' => 'api.laporan.show',
        'store' => 'api.laporan.store',
        'update' => 'api.laporan.update',
        'destroy' => 'api.laporan.destroy',
    ]);
});

