<?php

use App\Http\Controllers\AudioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PaymentController;

// Prefix all routes with "api"
Route::prefix('api')->group(function () {
    Route::get('/check-db', function () {
            return DB::connection()->getDatabaseName();
        });

    // ------------------- AUTH ROUTES -------------------
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // ------------------- PASSWORD RESET -------------------
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);
    Route::post('/login-with-token', [PasswordResetController::class, 'loginWithToken']);

    // ------------------- PUBLIC ROUTES -------------------
    Route::get('/blogs', [BlogController::class, 'index']);
    Route::get('/blog/{id}', [BlogController::class, 'show']);
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

    // ------------------- PROTECTED ROUTES -------------------
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/update-profile', [AuthController::class, 'updateProfile']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);


        // Blogs and Events
        Route::post('/blogs', [BlogController::class, 'store']);
    Route::post('/events', [EventController::class, 'store']);
        Route::put('/blog/{id}', [BlogController::class, 'update']);
    Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/blog/{id}', [BlogController::class, 'destroy']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);

        //Payment Gateway
    Route::post('/pay', [PaymentController::class, 'initialize']);

        // Audio Management
        Route::get('/audio/upload-url', [AudioController::class, 'getUploadUrl']);
        Route::post('/audio', [AudioController::class, 'store']);
        Route::get('/audio', [AudioController::class, 'index']);
        Route::get('/audio/{id}', [AudioController::class, 'show']);
        Route::put('/audio/{id}', [AudioController::class, 'update']);
        Route::delete('/audio/{id}', [AudioController::class, 'destroy']);




    });

});
