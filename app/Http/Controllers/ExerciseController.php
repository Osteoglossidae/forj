<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ExerciseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $slug = Str::slug($validated['name']);

        if (Exercise::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Latihan dengan nama tersebut sudah ada!']);
        }

        $exercise = Exercise::create([
            'name'      => $validated['name'],
            'slug'      => $slug,
            'user_id'   => Auth::id(),
            'is_custom' => true,
        ]);

        return redirect()->route('leaderboard.show', ['slug' => $exercise->slug])
            ->with('success', 'Gerakan baru "' . $exercise->name . '" berhasil ditambahkan! 🏆');
    }
}