<dialog id="log_modal" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg mb-2">Catat PR Baru</h3>
        <p class="text-xs text-base-content/60 mb-4">
            Estimasi 1RM akan dihitung otomatis di backend menggunakan Brzycki Formula.
        </p>

        <form method="POST" action="{{ route('records.store') }}">
            @csrf
            <div class="form-control mb-3">
                <label class="label py-1"><span class="label-text font-semibold">Pilih Gerakan:</span></label>
                <select name="exercise_id" class="select select-bordered w-full" required>
                    @foreach($exercises as $ex)
                        <option value="{{ $ex->id }}" {{ $currentExercise->id === $ex->id ? 'selected' : '' }}>
                            {{ $ex->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Beban (kg):</span></label>
                    <input type="number" step="0.5" name="weight" placeholder="Contoh: 75" class="input input-bordered w-full" required min="1" />
                </div>
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Repetisi (1-10):</span></label>
                    <input type="number" name="reps" placeholder="Contoh: 5" class="input input-bordered w-full" required min="1" max="10" />
                </div>
            </div>

            <div class="form-control mb-3">
                <label class="label py-1">
                    <span class="label-text font-semibold">Berat Badan Saat Angkatan (kg):</span>
                </label>
                <input type="number" step="0.1" name="bodyweight_at_lift" 
                    value="{{ Auth::user()->bodyweight ?? '' }}" 
                    class="input input-bordered w-full" 
                    required />
            </div>

            <div class="form-control mb-3">
                <label class="label py-1">
                    <span class="label-text font-semibold">Tanggal Angkatan:</span>
                </label>
                <input type="text" id="achieved_at_picker" name="achieved_at" 
                    class="input input-bordered w-full bg-base-200" 
                    placeholder="Pilih tanggal angkatan diraih..." required />
            </div>

            <div class="form-control mb-5">
                <label class="label py-1"><span class="label-text font-semibold">Link YouTube Bukti:</span></label>
                <input type="url" name="youtube_url" placeholder="https://youtube.com/watch?v=..." class="input input-bordered w-full" required />
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="log_modal.close()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Angkatan</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>