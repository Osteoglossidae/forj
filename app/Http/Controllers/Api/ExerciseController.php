<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExerciseController extends Controller
{
    /**
     * List semua latihan (Latihan bawaan sistem + Latihan custom buatan user yang login)
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;

        $exercises = Exercise::where('is_custom', false)
            ->orWhere('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $exercises,
        ]);
    }

    /**
     * Tambah custom latihan baru
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['name']);

        // Cek apakah slug sudah ada
        if (Exercise::where('slug', $slug)->exists()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Latihan dengan nama ini sudah ada.',
            ], 422);
        }

        $exercise = Exercise::create([
            'name'      => $validated['name'],
            'slug'      => $slug,
            'user_id'   => $request->user()->id,
            'is_custom' => true,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Latihan custom berhasil ditambahkan!',
            'data'    => $exercise,
        ], 201);
    }
}