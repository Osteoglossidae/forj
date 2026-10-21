<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePersonalRecordRequest;
use App\Models\PersonalRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PersonalRecordController extends Controller
{
    /**
     * Menampilkan riwayat PR milik user yang sedang login
     */
    public function index(Request $request): JsonResponse
    {
        $records = $request->user()
            ->personalRecords()
            ->with('exercise:id,name,slug')
            ->orderBy('achieved_at', 'desc')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data'   => $records,
        ]);
    }

    /**
     * Menyimpan log angkatan / PR baru
     */
    public function store(StorePersonalRecordRequest $request): JsonResponse
    {
        $user = $request->user();

        // Jika bodyweight_at_lift tidak diinput, otomatis gunakan berat badan profil user saat ini
        $bodyweight = $request->input('bodyweight_at_lift', $user->bodyweight);

        $record = $user->personalRecords()->create([
            'exercise_id'        => $request->exercise_id,
            'weight'             => $request->weight,
            'reps'               => $request->reps,
            'bodyweight_at_lift' => $bodyweight,
            'youtube_url'        => $request->youtube_url,
            'achieved_at'        => $request->input('achieved_at', now()->toDateString()),
            // calculated_1rm dihitung otomatis oleh booted() di model PersonalRecord
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Personal record berhasil disimpan!',
            'data'    => $record->load('exercise:id,name,slug'),
        ], 201);
    }

    /**
     * Menghapus log PR (hanya bisa hapus milik sendiri)
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $record = $request->user()->personalRecords()->findOrFail($id);
        $record->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Catatan PR berhasil dihapus.',
        ]);
    }
}