<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PersonalRecordController;
use Illuminate\Support\Facades\Route;

// 1. Leaderboard Publik (Bisa diakses siapa saja)
Route::get('/', [LeaderboardController::class, 'index'])->name('home');
Route::get('/leaderboard/{slug}', [LeaderboardController::class, 'index'])->name('leaderboard.show');

// 2. Auth: Hanya untuk Guest (User yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 3. Auth: Hanya untuk User yang sudah Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Catat PR & Hapus PR
    Route::post('/records', [PersonalRecordController::class, 'store'])->name('records.store');
    Route::delete('/records/{id}', [PersonalRecordController::class, 'destroy'])->name('records.destroy');

    // Tambah Gerakan Custom Baru
    Route::post('/exercises', [ExerciseController::class, 'store'])->name('exercises.store');
});