<!-- MODAL 3: Dialog Edit PR -->
<dialog id="edit_modal" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg mb-2 text-warning">Edit Catatan PR</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Perbarui PR.
        </p>

        <form method="POST" id="edit_form" action="">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Beban (kg):</span></label>
                    <input type="number" step="0.5" id="edit_weight" name="weight" class="input input-bordered w-full" required min="1" />
                </div>
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Repetisi:</span></label>
                    <input type="number" id="edit_reps" name="reps" class="input input-bordered w-full" required min="1" max="10" />
                </div>
            </div>

            <div class="form-control mb-3">
                <label class="label py-1"><span class="label-text font-semibold">Berat Badan Saat Angkatan (kg):</span></label>
                <input type="number" step="0.1" id="edit_bodyweight_at_lift" name="bodyweight_at_lift" class="input input-bordered w-full" required />
            </div>

            <div class="form-control mb-3">
                <label class="label py-1"><span class="label-text font-semibold">Tanggal Angkatan:</span></label>
                <input type="text" id="edit_achieved_at_picker" name="achieved_at" class="input input-bordered w-full bg-base-200" required />
            </div>

            <div class="form-control mb-5">
                <label class="label py-1"><span class="label-text font-semibold">Link YouTube Bukti:</span></label>
                <input type="url" id="edit_youtube_url" name="youtube_url" placeholder="https://youtube.com/watch?v=..." class="input input-bordered w-full" required />
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="edit_modal.close()">Batal</button>
                <button type="submit" class="btn btn-warning">Simpan</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>