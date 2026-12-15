<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EntityController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {

    // Authentication
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Activities
        Route::get('/activities', [ActivityController::class, 'index']);
        Route::post('/activities', [ActivityController::class, 'store']);
        Route::patch('/activities/{id}', [ActivityController::class, 'update']);

        // Entities
        Route::get('/entities', [EntityController::class, 'index']);

    });

});