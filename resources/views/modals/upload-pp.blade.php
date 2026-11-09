<!-- Modal Upload Foto Profil -->
<dialog id="avatar_modal" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg mb-2">Ganti Foto Profil</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Upload foto terbaikmu. Format JPEG, PNG, atau WEBP (maks. 2MB).
        </p>

        <!-- Form Upload (Wajib enctype="multipart/form-data") -->
        <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-control mb-4">
                <label class="label py-1"><span class="label-text font-semibold">Pilih File Foto:</span></label>
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" required
                       class="file-input file-input-bordered file-input-primary w-full" />
            </div>

            <div class="modal-action justify-between">
                <div>
                    @if($user->avatar_path)
                        <!-- Tombol Hapus Foto Jika Sudah Ada -->
                        <button type="button" 
                                onclick="if(confirm('Yakin ingin menghapus foto profil?')) { document.getElementById('delete_avatar_form').submit(); }" 
                                class="btn btn-error btn-outline btn-sm">
                            Hapus Foto
                        </button>
                    @endif
                </div>

                <div class="flex gap-2">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="avatar_modal.close()">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Upload & Simpan</button>
                </div>
            </div>
        </form>

        <!-- Form Tersembunyi untuk Hapus Foto -->
        @if($user->avatar_path)
            <form id="delete_avatar_form" method="POST" action="{{ route('profile.avatar.delete') }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>