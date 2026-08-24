<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get('/ping', fn () => ['ok' => true]);
Route::prefix('auth')->group(function () {
    // Public route'lar (token gerekmez)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
    // Korumalı route'lar (token gerekir)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });
});
Route::apiResource('users', UserController::class);

