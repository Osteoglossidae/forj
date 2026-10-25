<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\PersonalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonalRecordController extends Controller
{
    // Simpan PR baru
    public function store(Request $request)
    {
        $user = Auth::user();

        // Validasi input form langsung di controller
        $validated = $request->validate([
            'exercise_id'        => 'required|exists:exercises,id',
            'weight'             => 'required|numeric|min:1|max:1000',
            'reps'               => 'required|integer|min:1|max:10',
            'bodyweight_at_lift' => 'required|numeric|min:20|max:300',
            'achieved_at'        => 'required|date|before_or_equal:today',
            'youtube_url'        => 'required|url|max:255',
        ]);

        // Gunakan berat badan dari profil jika tidak diisi saat angkatan
        $bodyweight = $validated['bodyweight_at_lift'] ?? $user->bodyweight;

        $user->personalRecords()->create([
            'exercise_id'        => $validated['exercise_id'],
            'weight'             => $validated['weight'],
            'reps'               => $validated['reps'],
            'bodyweight_at_lift' => $bodyweight,
            'youtube_url'        => $validated['youtube_url'],
            'achieved_at'        => $validated['achieved_at'],
            // calculated_1rm terhitung otomatis dari model PersonalRecord
        ]);

        $exercise = Exercise::find($validated['exercise_id']);

        return redirect()->route('leaderboard.show', ['slug' => $exercise->slug])
            ->with('success', 'PR Baru Berhasil Dicatat! 🔥');
    }

    // Hapus PR (hanya pemilik yang bisa menghapus)
    public function destroy(int $id)
    {
        $record = Auth::user()->personalRecords()->findOrFail($id);
        $exerciseSlug = $record->exercise->slug;
        
        $record->delete();

        return redirect()->route('leaderboard.show', ['slug' => $exerciseSlug])
            ->with('info', 'Catatan angkatan berhasil dihapus.');
    }
}