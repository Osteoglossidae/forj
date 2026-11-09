<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Memproses upload & update foto profil
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Maksimal 2MB
        ], [
            'avatar.required' => 'Silakan pilih file foto terlebih dahulu.',
            'avatar.image'    => 'File yang dipilih harus berupa gambar.',
            'avatar.mimes'    => 'Format gambar harus berupa JPEG, PNG, JPG, atau WEBP.',
            'avatar.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $user = Auth::user();

        // 1. Hapus foto lama dari storage jika sebelumnya sudah pernah upload
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        // 2. Simpan foto baru ke folder storage/app/public/avatars
        $path = $request->file('avatar')->store('avatars', 'public');

        // 3. Update path di database
        $user->update([
            'avatar_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    /**
     * Menghapus foto profil (kembali ke avatar inisial)
     */
    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->update([
            'avatar_path' => null,
        ]);

        return redirect()->back()->with('info', 'Foto profil berhasil dihapus.');
    }
}