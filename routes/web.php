<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PersonalRecordController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Publik, gaperlu auth
Route::get('/', [LeaderboardController::class, 'index'])->name('home');
Route::get('/leaderboard/{slug}', [LeaderboardController::class, 'index'])->name('leaderboard.show');

// Buat guest, belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Yang udah login dowang
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard User
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD PR
    Route::post('/records', [PersonalRecordController::class, 'store'])->name('records.store');
    Route::delete('/records/{id}', [PersonalRecordController::class, 'destroy'])->name('records.destroy');
    Route::put('/records/{id}', [PersonalRecordController::class, 'update'])->name('records.update');

    // Tambah Gerakan Custom Baru
    Route::post('/exercises', [ExerciseController::class, 'store'])->name('exercises.store');
});