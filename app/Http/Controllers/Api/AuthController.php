<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Register akun baru
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'confirmed', Password::defaults()],
            'bodyweight' => ['required', 'numeric', 'min:20', 'max:300'],
            'height'     => ['required', 'numeric', 'min:50', 'max:250'],
            'gender'     => ['required', 'in:male,female'],
            'age'        => ['required', 'integer', 'min:10', 'max:100'],
        ]);

        $user = User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'bodyweight' => $validated['bodyweight'],
            'height'     => $validated['height'],
            'gender'     => $validated['gender'],
            'age'        => $validated['age'],
        ]);

        // Buat Sanctum API Token
        $token = $user->createToken('forj_auth_token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi berhasil!',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    /**
     * Login & dapatkan token
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $token = $user->createToken('forj_auth_token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil!',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    /**
     * Logout (hapus token saat ini)
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Berhasil logout, token dicabut.',
        ]);
    }
}