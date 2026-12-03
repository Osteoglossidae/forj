<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PersonalRecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressGalleryController;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPRController;

// Publik, gaperlu auth
Route::get('/', [LeaderboardController::class, 'index'])->name('home');
Route::get('/leaderboard/{slug}', [LeaderboardController::class, 'index'])->name('leaderboard.show');

// Buat guest, belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
    // Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Yang udah login dowang
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard User
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Update Profil User
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    //upload dan hapus pp
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    // CRUD PR
    Route::post('/records', [PersonalRecordController::class, 'store'])->name('records.store');
    Route::delete('/records/{id}', [PersonalRecordController::class, 'destroy'])->name('records.destroy');
    Route::put('/records/{id}', [PersonalRecordController::class, 'update'])->name('records.update');

    // Tambah Gerakan Custom Baru
    Route::post('/exercises', [ExerciseController::class, 'store'])->name('exercises.store');

    // Progress Gallery (Private)
    Route::get('/progress-gallery', [ProgressGalleryController::class, 'index'])->name('progress.index');
    Route::post('/progress-gallery', [ProgressGalleryController::class, 'store'])->name('progress.store');
    Route::delete('/progress-gallery/{id}', [ProgressGalleryController::class, 'destroy'])->name('progress.destroy');

    Route::post('/notifications/mark-as-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    })->name('notifications.markAsRead');

    // Panel Verifikasi PR (Khusus Admin)
    Route::get('/admin/verifications', [AdminPRController::class, 'index'])->name('admin.verifications.index');
    Route::post('/admin/verifications/{id}/approve', [AdminPRController::class, 'approve'])->name('admin.verifications.approve');
    Route::post('/admin/verifications/{id}/reject', [AdminPRController::class, 'reject'])->name('admin.verifications.reject');
});