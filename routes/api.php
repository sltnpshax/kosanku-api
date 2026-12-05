<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KamarController;
use App\Http\Controllers\Api\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});


Route::apiResource('kamars', KamarController::class)->only(['index', 'show']);

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::get('kamar/tersedia', [KamarController::class,'tersedia']);
    Route::apiResource('kamars', KamarController::class)->except(['index', 'show']);
    Route::patch('kamars/{kamar}/status', [KamarController::class, 'updateStatus']);

    Route::apiResource('penghunis', PenghuniController::class);
});
