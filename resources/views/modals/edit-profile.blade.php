<!-- Dialog Terpadu Edit Profil & Foto -->
<dialog id="edit_profile_modal" class="modal">
    <div class="modal-box max-w-md">
        <h3 class="font-bold text-lg mb-1">Edit Profil & Foto</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Kelola foto profil dan biodata mu.
        </p>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- BAGIAN 1: Foto Profil & Upload File -->
            <div class="flex flex-col items-center justify-center mb-5 p-4 bg-base-200/50 rounded-xl border border-base-200">
                <div class="avatar placeholder mb-3">
                    <div class="w-20 h-20 rounded-full ring-2 ring-primary ring-offset-base-100 ring-offset-2 overflow-hidden bg-neutral text-neutral-content">
                        @if(Auth::user()->avatar_path)
                            <img src="{{ str_starts_with(Auth::user()->avatar_path, 'http') ? Auth::user()->avatar_path : Storage::url(Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}" class="object-cover w-full h-full" />
                        @else
                            <span class="text-2xl font-black text-primary">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                        @endif
                    </div>
                </div>

                <div class="w-full">
                    <label class="label py-1 justify-center">
                        <span class="label-text-alt text-xs text-base-content/60">Pilih foto baru (Maks. 2MB):</span>
                    </label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" 
                           class="file-input file-input-bordered file-input-primary file-input-sm w-full" />
                </div>

                @if(Auth::user()->avatar_path)
                    <div class="form-control mt-2">
                        <label class="cursor-pointer label gap-2 py-0">
                            <input type="checkbox" name="remove_avatar" value="1" class="checkbox checkbox-xs checkbox-error" />
                            <span class="label-text text-xs text-error">Hapus foto profil saat ini</span>
                        </label>
                    </div>
                @endif
            </div>

            <!-- BAGIAN 2: Biodata Nama, Gender, Usia, Berat Badan -->
            <div class="form-control mb-3">
                <label class="label py-1"><span class="label-text font-semibold text-xs">Nama Lengkap</span></label>
                <input type="text" name="name" value="{{ Auth::user()->name }}" required class="input input-bordered input-sm w-full" />
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold text-xs">Gender</span></label>
                    <select name="gender" class="select select-bordered select-sm w-full">
                        <option value="">Pilih Gender</option>
                        <option value="male" {{ Auth::user()->gender === 'male' ? 'selected' : '' }}>Pria ♂️</option>
                        <option value="female" {{ Auth::user()->gender === 'female' ? 'selected' : '' }}>Wanita ♀️</option>
                    </select>
                </div>

                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold text-xs">Usia (Tahun)</span></label>
                    <input type="number" name="age" value="{{ Auth::user()->age }}" placeholder="misal: 22" class="input input-bordered input-sm w-full" />
                </div>
            </div>

            <div class="form-control mb-5">
                <label class="label py-1"><span class="label-text font-semibold text-xs">Berat Badan Saat Ini (kg)</span></label>
                <input type="number" step="0.1" name="bodyweight" value="{{ Auth::user()->bodyweight }}" placeholder="misal: 70.5" class="input input-bordered input-sm w-full" />
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost btn-sm" onclick="edit_profile_modal.close()">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>