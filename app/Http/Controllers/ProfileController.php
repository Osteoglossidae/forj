<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'gender'        => ['nullable', 'in:male,female'],
            'age'           => ['nullable', 'integer', 'min:10', 'max:100'],
            'bodyweight'    => ['nullable', 'numeric', 'min:20', 'max:300'],
            'avatar'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Maks. 2MB
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'avatar.image'  => 'File harus berupa gambar.',
            'avatar.max'    => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $updateData = [
            'name'       => $validated['name'],
            'gender'     => $validated['gender'] ?? null,
            'age'        => $validated['age'] ?? null,
            'bodyweight' => $validated['bodyweight'] ?? null,
        ];

        // 1. Jika user mencentang hapus foto
        if ($request->boolean('remove_avatar')) {
            $this->deleteStoredAvatar($user->avatar_path);
            $updateData['avatar_path'] = null;
        }

        // 2. Jika user mengunggah foto baru
        if ($request->hasFile('avatar')) {
            $this->deleteStoredAvatar($user->avatar_path);

            $path = $request->file('avatar')->store('avatars');
            if (!$path) {
                return redirect()->back()->with('error', 'Gagal mengunggah foto ke penyimpanan cloud.');
            }

            $updateData['avatar_path'] = $path;
        }

        $user->update($updateData);

        return redirect()->back()->with('success', 'Profil dan foto berhasil diperbarui!');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Maks. 2MB
        ], [
            'avatar.required' => 'Pilih file foto terlebih dahulu.',
            'avatar.image'    => 'File harus berupa gambar.',
            'avatar.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $user = Auth::user();
        $this->deleteStoredAvatar($user->avatar_path);

        $path = $request->file('avatar')->store('avatars');
        if (!$path) {
            return redirect()->back()->with('error', 'Gagal mengunggah foto ke penyimpanan cloud.');
        }

        $user->update(['avatar_path' => $path]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function deleteAvatar()
    {
        $user = Auth::user();
        $this->deleteStoredAvatar($user->avatar_path);

        $user->update(['avatar_path' => null]);

        return redirect()->back()->with('success', 'Foto profil berhasil dihapus!');
    }

    private function deleteStoredAvatar(?string $path): void
    {
        if ($path && !str_starts_with($path, 'http')) {
            Storage::delete($path);
        }
    }
}