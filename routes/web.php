<?php

use App\Http\Controllers\Web\LeaderboardWebController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama langsung ke leaderboard latihan pertama
Route::get('/', [LeaderboardWebController::class, 'index'])->name('home');

// Halaman Leaderboard per gerakan slug
Route::get('/leaderboard/{slug}', [LeaderboardWebController::class, 'index'])->name('leaderboard.show');