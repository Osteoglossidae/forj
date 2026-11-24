<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    /**
     * Mengarahkan pengguna ke halaman login Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menangani callback data yang dikembalikan oleh Google
     */
        public function handleGoogleCallback()
    {
        try {
            // KUNCI PERBAIKAN: Tambahkan ->stateless() di sini
            $googleUser = Socialite::driver('google')->stateless()->user();

            // 1. Cek apakah user sudah pernah login dengan Google ID ini
            $user = User::where('google_id', $googleUser->getId())->first();

            if ($user) {
                Auth::login($user);
                return redirect()->intended('/')->with('success', 'Selamat datang kembali, ' . $user->name . '! 🔥');
            }

            // 2. Cek apakah email sudah terdaftar sebelumnya
            $existingUser = User::where('email', $googleUser->getEmail())->first();

            if ($existingUser) {
                $existingUser->update([
                    'google_id' => $googleUser->getId(),
                ]);

                Auth::login($existingUser);
                return redirect()->intended('/')->with('success', 'Akun Google berhasil ditautkan! Selamat datang, ' . $existingUser->name . ' 🔥');
            }

            // 3. Jika pengguna baru
            $newUser = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'password'          => null,
                'role'              => 'user',
                'email_verified_at' => now(),
            ]);

            // Kirim Welcome Email (Queue)
            SendWelcomeEmail::dispatch($newUser);

            // Kirim Notifikasi ke Admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new UserBaruNotification($newUser));
            }

            Auth::login($newUser);

            return redirect()->intended('/')->with('success', 'Pendaftaran berhasil dengan Google! Selamat datang di Forj 🏋️');

        } catch (\Throwable $e) {
            // Catat error sebenarnya ke file storage/logs/laravel.log agar mudah dipantau
            \Illuminate\Support\Facades\Log::error('Google Login Error: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Gagal melakukan login dengan Google: ' . ($e->getMessage() ?: 'Sesi autentikasi kedaluwarsa, silakan coba lagi.'),
            ]);
        }
    }
}