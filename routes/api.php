<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRentalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// API documentation route

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Books - Public read access
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

        // Book Rentals
        Route::get('/rentals/my', [BookRentalController::class, 'myRentals']);
        Route::post('/rentals', [BookRentalController::class, 'store']);
        Route::get('/rentals/{id}', [BookRentalController::class, 'show']);
        Route::get('/rentals/{id}/progress', [BookRentalController::class, 'progress']);
        Route::post('/rentals/{id}/return', [BookRentalController::class, 'return']);
        Route::post('/rentals/{id}/extend', [BookRentalController::class, 'extend']);

        // Admin only routes
        Route::middleware('admin')->group(function () {
            // Books management
            Route::post('/books', [BookController::class, 'store']);
            Route::put('/books/{id}', [BookController::class, 'update']);
            Route::delete('/books/{id}', [BookController::class, 'destroy']);

            // Users management
            Route::get('/users', [UserController::class, 'index']);
            Route::post('/users', [UserController::class, 'store']);
            Route::get('/users/{id}', [UserController::class, 'show']);
            Route::put('/users/{id}', [UserController::class, 'update']);
            Route::delete('/users/{id}', [UserController::class, 'destroy']);

            // All rentals (admin view)
            Route::get('/rentals', [BookRentalController::class, 'index']);
        });
    });
});
