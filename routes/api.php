<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::prefix('auth')->group(function () {
    // Public routes
    Route::post('/login', [AuthController::class, 'login']);

    // Protected routes dengan JWT
    Route::middleware('jwt.auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        // Route::post('/refresh', [AuthController::class, 'refresh']); // optional
        // Route::post('/logout', [AuthController::class, 'logout']); // optional
    });
});
