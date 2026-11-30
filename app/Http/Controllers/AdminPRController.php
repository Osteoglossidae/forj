<?php

namespace App\Http\Controllers;

use App\Models\PersonalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPRController extends Controller
{
    /**
     * Menampilkan daftar antrean PR yang berstatus 'pending'
     */
    public function index()
    {
        // Pastikan hanya admin yang bisa membuka halaman ini
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Administrator.');
        }

        $pendingPRs = PersonalRecord::with(['user', 'exercise'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('admin.verifications', compact('pendingPRs'));
    }

    /**
     * Menyetujui PR (Status -> Approved)
     */
    public function approve(int $id)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $record = PersonalRecord::findOrFail($id);
        $record->update(['status' => 'approved']);

        return back()->with('success', "Angkatan {$record->exercise->name} milik {$record->user->name} berhasil disetujui dan tayang di Leaderboard!");
    }

    /**
     * Menolak PR (Status -> Rejected)
     */
    public function reject(int $id)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $record = PersonalRecord::findOrFail($id);
        $record->update(['status' => 'rejected']);

        return back()->with('info', "Angkatan milik {$record->user->name} telah ditolak.");
    }
}