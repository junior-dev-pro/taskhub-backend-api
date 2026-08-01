<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/ping', fn () => ['ok' => true]);
Route::apiResource('users', UserController::class);
