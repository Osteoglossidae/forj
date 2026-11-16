<!-- Dialog Upload Foto Progres Fisik Baru -->
<dialog id="upload_progress_modal" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg mb-2">Tambah Foto Progres Fisik</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Data berat badan ini akan otomatis terhubung ke grafik bodyweight di Dashboard.
        </p>

        <form method="POST" action="{{ route('progress.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-control mb-3">
                <label class="label py-1">
                    <span class="label-text font-semibold">Pilih Foto Fisik:</span>
                    <span class="label-text-alt text-xs text-base-content/50">Maks. 2MB</span>
                </label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" required
                       class="file-input file-input-bordered file-input-primary w-full" />
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Berat Badan (kg):</span></label>
                    <input type="number" step="0.1" name="bodyweight" value="{{ $user->bodyweight }}" required placeholder="misal: 72.5" class="input input-bordered w-full" />
                </div>
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Fase Latihan:</span></label>
                    <select name="phase" class="select select-bordered w-full" required>
                        <option value="maintenance">Maintenance</option>
                        <option value="bulking">Bulking</option>
                        <option value="cutting">Cutting</option>
                    </select>
                </div>
            </div>

            <!-- Input Tanggal Menggunakan Flatpickr -->
            <div class="form-control mb-3">
                <label class="label py-1">
                    <span class="label-text font-semibold">Tanggal Pengambilan Foto:</span>
                </label>
                <input type="text" id="progress_logged_at_picker" name="logged_at" 
                       class="input input-bordered w-full bg-base-200" 
                       placeholder="Pilih tanggal..." required />
            </div>

            <div class="form-control mb-5">
                <label class="label py-1"><span class="label-text font-semibold">Catatan Singkat (Opsional):</span></label>
                <textarea name="notes" placeholder="misal: Akhir minggu ke-4 cutting, definisi bahu mulai terlihat..." class="textarea textarea-bordered w-full" rows="2"></textarea>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="upload_progress_modal.close()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Progres</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>