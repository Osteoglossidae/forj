<!-- MODAL 2: Dialog Tambah Gerakan Custom Baru -->
<dialog id="exercise_modal" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg mb-2">➕ Tambah Gerakan Baru</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Punya variasi latihan sendiri? Tambahkan di sini dan buat leaderboard barumu!
        </p>

        <form method="POST" action="{{ route('exercises.store') }}">
            @csrf
            <div class="form-control mb-4">
                <label class="label py-1"><span class="label-text font-semibold">Nama Gerakan:</span></label>
                <input type="text" name="name" placeholder="misal: Incline Bench Press" class="input input-bordered w-full" required />
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="exercise_modal.close()">Batal</button>
                <button type="submit" class="btn btn-primary">Buat Gerakan</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>