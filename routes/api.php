<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BikeController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\StatsController;

// Public API Routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/bikes', [BikeController::class, 'index']);
Route::post('/contacts', [ContactController::class, 'store']);

// Protected API Routes (requires Sanctum bearer token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Bikes CRUD
    Route::post('/bikes', [BikeController::class, 'store']);
    Route::put('/bikes/{bike}', [BikeController::class, 'update']);
    Route::delete('/bikes/{bike}', [BikeController::class, 'destroy']);

    // Contacts inbox
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy']);

    // Admin dashboard stats
    Route::get('/stats', [StatsController::class, 'index']);
});