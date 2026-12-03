<?php

namespace App\Http\Controllers;

use App\Models\ProgressGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProgressGalleryController extends Controller
{
    /**
     * Menampilkan galeri foto progres pribadi milik user
     */
    public function index()
    {
        $user = Auth::user();

        $photos = $user->progressGalleries()
            ->orderBy('logged_at', 'desc')
            ->paginate(12);

        return view('progress.index', compact('photos', 'user'));
    }

    /**
     * Menyimpan foto progres dan berat badan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image'      => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],// maks 2MB
            'bodyweight' => ['required', 'numeric', 'min:20', 'max:300'],
            'phase'      => ['required', 'in:bulking,cutting,maintenance'],
            'logged_at'  => ['required', 'date', 'before_or_equal:today'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ], [
            'image.required'      => 'Foto fisik wajib diunggah.',
            'image.max'      => 'Ukuran foto maksimal adalah 2MB.',
            'bodyweight.required' => 'Berat badan saat foto diambil wajib diisi.',
            'logged_at.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ]);

        $user = Auth::user();

        // 1. Simpan foto ke folder storage/app/public/progress
        // bawah in untuk lokal publik
        // $path = $request->file('image')->store('progress', 'public');
        $path = $request->file('image')->store('progress');
        if (!$path) {
            return redirect()->back()->with('error', 'Gagal mengunggah foto progres ke penyimpanan cloud.');
        }

        // 2. Simpan record galeri
        $user->progressGalleries()->create([
            'image_path' => $path,
            'bodyweight' => $validated['bodyweight'],
            'phase'      => $validated['phase'],
            'notes'      => $validated['notes'],
            'logged_at'  => $validated['logged_at'],
        ]);

        // 3. Otomatis sinkronkan berat badan terbaru ke profil user
        $user->update([
            'bodyweight' => $validated['bodyweight'],
        ]);

        return redirect()->route('progress.index')
            ->with('success', 'Foto progres dan berat badan berhasil dicatat! Data grafik diperbarui 📸');
    }

    /**
     * Menghapus foto progres
     */
    public function destroy(int $id)
    {
        $user = Auth::user();
        $photo = $user->progressGalleries()->findOrFail($id);

        // Hapus file fisik dari storage aktif (Supabase S3 / Lokal)
        if ($photo->image_path && !str_starts_with($photo->image_path, 'http')) {
            Storage::delete($photo->image_path);
        }

        $photo->delete();

        return redirect()->route('progress.index')
            ->with('info', 'Foto progres berhasil dihapus.');
    }
}