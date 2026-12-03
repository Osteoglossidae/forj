<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Jobs\SendWelcomeEmail;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses data login (cek email & password)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman form registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pembuatan akun baru
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'confirmed', Password::defaults()],
            'bodyweight' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'gender'     => ['nullable', 'in:male,female'],
            'age'        => ['nullable', 'integer', 'min:10', 'max:100'],
            'avatar'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Maksimal 2MB
        ], [
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus berupa JPEG, PNG, JPG, atau WEBP.',
            'avatar.max'   => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        // Simpan pp ke disk aktif (Supabase S3 di Vercel / lokal di laptop)
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars');
        }

        $user = User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'avatar_path' => $avatarPath,
            'bodyweight' => $validated['bodyweight'],
            'gender'     => $validated['gender'],
            'age'        => $validated['age'],
        ]);

        // Otomatis login setelah berhasil mendaftar
        Auth::login($user);

        return redirect('/')->with('success', 'Akun berhasil dibuat! Selamat datang di Forj, ' . $user->name . '!');
    }

    // Memproses keluar akun (logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Kamu telah berhasil keluar.');
    }
}