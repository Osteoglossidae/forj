<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PersonalRecordController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // --- 1. Autentikasi Publik ---
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/forgot-password', [PasswordResetController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [PasswordResetController::class, 'resetPassword']);

    // --- 2. Publik Leaderboard ---
    Route::get('/leaderboard/{slug}', [LeaderboardController::class, 'show']);

    // --- 3. Endpoint Terproteksi (Wajib Login & Bawa Bearer Token) ---
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth Logout
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Profil User
        Route::get('/user/profile', [ProfileController::class, 'show']);
        Route::post('/user/profile', [ProfileController::class, 'update']);

        // Exercises (List latihan & Tambah Custom Latihan)
        Route::get('/exercises', [ExerciseController::class, 'index']);
        Route::post('/exercises', [ExerciseController::class, 'store']);

        // Log Personal Record (PR)
        Route::get('/records', [PersonalRecordController::class, 'index']);
        Route::post('/records', [PersonalRecordController::class, 'store']);
        Route::delete('/records/{id}', [PersonalRecordController::class, 'destroy']);
    });

});