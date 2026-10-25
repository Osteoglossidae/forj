@extends('layouts.app')

@section('content')

    <!-- Header & Tabs Gerakan -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-3">
            <h1 class="text-3xl font-extrabold tracking-tight">
                {{ $currentExercise->name }}
            </h1>
            @auth
                <button onclick="exercise_modal.showModal()" class="btn btn-xs btn-outline md:hidden">
                    + Tambah Gerakan Baru
                </button>
            @endauth
        </div>
        
        <!-- Tabs Navigasi Antar Gerakan -->
        <div class="tabs tabs-boxed bg-base-100 p-2 overflow-x-auto whitespace-nowrap flex-nowrap border border-base-200">
            @foreach($exercises as $ex)
                <a href="{{ route('leaderboard.show', ['slug' => $ex->slug]) }}" 
                   class="tab {{ $currentExercise->id === $ex->id ? 'tab-active font-bold text-primary-content' : '' }}">
                    {{ $ex->name }}
                    @if($ex->is_custom)
                        <span class="badge badge-xs ml-1 badge-outline">custom</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    <!-- Filter & Sorting Card -->
    <div class="card bg-base-100 shadow-md mb-6 border border-base-200">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('leaderboard.show', ['slug' => $currentExercise->slug]) }}" 
                class="grid grid-cols-2 md:grid-cols-4 gap-3 items-end">
                
                <!-- Sort Ranking Mode -->
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Urutkan:</span></label>
                    <select name="sort_by" class="select select-bordered select-sm w-full" onchange="this.form.submit()">
                        <option value="absolute" {{ $sortBy === 'absolute' ? 'selected' : '' }}>Absolute Strength (1RM)</option>
                        <option value="ratio" {{ $sortBy === 'ratio' ? 'selected' : '' }}>Bodyweight Ratio (x BB)</option>
                    </select>
                </div>

                <!-- Filter Weight Class -->
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Kelas Berat Badan:</span></label>
                    <select name="weight_class" class="select select-bordered select-sm w-full" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        <option value="u55" {{ $weightClass === 'u55' ? 'selected' : '' }}>≤ 55 kg</option>
                        <option value="u60" {{ $weightClass === 'u60' ? 'selected' : '' }}>55.1 - 60 kg</option>
                        <option value="u65" {{ $weightClass === 'u65' ? 'selected' : '' }}>60.1 - 65 kg</option>
                        <option value="u70" {{ $weightClass === 'u70' ? 'selected' : '' }}>65.1 - 70 kg</option>
                        <option value="u75" {{ $weightClass === 'u75' ? 'selected' : '' }}>70.1 - 75 kg</option>
                        <option value="u80" {{ $weightClass === 'u80' ? 'selected' : '' }}>75.1 - 80 kg</option>
                        <option value="u85" {{ $weightClass === 'u85' ? 'selected' : '' }}>80.1 - 85 kg</option>
                        <option value="85plus" {{ $weightClass === '85plus' ? 'selected' : '' }}>85+ kg</option>
                    </select>
                </div>

                <!-- Filter Gender -->
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Gender:</span></label>
                    <select name="gender" class="select select-bordered select-sm w-full" onchange="this.form.submit()">
                        <option value="">Semua Gender</option>
                        <option value="male" {{ $gender === 'male' ? 'selected' : '' }}>Pria</option>
                        <option value="female" {{ $gender === 'female' ? 'selected' : '' }}>Wanita</option>
                    </select>
                </div>

                <!-- Tombol Reset Filter -->
                <div class="form-control">
                    <a href="{{ route('leaderboard.show', ['slug' => $currentExercise->slug]) }}" class="btn btn-outline btn-sm w-full">
                        Reset Filter
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- Leaderboard Table -->
    <div class="card bg-base-100 shadow-xl overflow-hidden border border-base-200">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-base-200 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="w-16 text-center">Rank</th>
                        <th>Nama</th>
                        <th class="text-right">Est. 1RM</th>
                        <th class="text-right">Angkatan</th>
                        <th class="text-right">Berat Badan</th>
                        <th class="text-right">Rasio BB</th>
                        <th class="text-center">Doksli</th>
                        <th class="text-center w-16">Tanggal</th>
                        <th class="text-center w-16">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaderboard as $index => $row)
                        @php
                            $rank = ($leaderboard->currentPage() - 1) * $leaderboard->perPage() + ($index + 1);
                        @endphp
                        <tr class="hover">
                            <!-- Kolom Ranking dengan Medali -->
                            <td class="text-center font-bold">
                                @if($rank == 1)
                                    <div class="badge badge-warning font-black gap-1 text-black">1</div>
                                @elseif($rank == 2)
                                    <div class="badge bg-[#C0C0C0] text-black border-none font-bold gap-1">2</div>
                                @elseif($rank == 3)
                                    <div class="badge bg-[#CD7F32] text-black border-none font-bold gap-1">3</div>
                                @else
                                    <span class="text-base-content/60">{{ $rank }}</span>
                                @endif
                            </td>

                            <!-- Info Lifter -->
                            <td>
                                <div class="font-bold text-base flex items-center gap-2">
                                    {{ $row->user_name }}
                                    @if(Auth::id() === $row->user_id)
                                        <span class="badge badge-xs badge-primary">Kamu</span>
                                    @endif
                                </div>
                                <div class="text-xs text-base-content/50 capitalize">
                                    {{ $row->gender ?? 'Lifter' }} • {{ $row->age ? $row->age . ' thn' : '-' }}
                                </div>
                            </td>

                            <!-- 1RM -->
                            <td class="text-right font-black text-lg text-primary whitespace-nowrap">
                                {{ number_format($row->calculated_1rm, 1) }} <span class="text-xs font-normal text-base-content/60">kg</span>
                            </td>

                            <!-- Beban x Reps -->
                            <td class="text-right font-medium whitespace-nowrap">
                                {{ number_format($row->weight, 1) }} kg <span class="text-xs text-base-content/60">× {{ $row->reps }}</span>
                            </td>

                            <!-- Berat Badan saat Angkatan -->
                            <td class="text-right">
                                {{ $row->bodyweight_at_lift ? number_format($row->bodyweight_at_lift, 1) . ' kg' : '-' }}
                            </td>

                            <!-- Rasio BB -->
                            <td class="text-right font-bold {{ $sortBy === 'ratio' ? 'text-accent' : '' }}">
                                {{ $row->bw_ratio ? $row->bw_ratio . 'x' : '-' }}
                            </td>

                            <!-- Link YouTube -->
                            <td class="text-center">
                                <a href="{{ $row->youtube_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-error text-white">
                                    Tonton
                                </a>
                            </td>

                            <!-- Tanggal Angkatan -->
                            <td class="text-left whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($row->achieved_at)->format('d M Y') }}
                            </td>    

                            <!-- Tombol Hapus (Hanya untuk pemilik angkatan) -->
                            <td class="text-center">
                                @if(Auth::id() === $row->user_id)
                                    <form method="POST" action="{{ route('records.destroy', $row->record_id) }}" onsubmit="return confirm('Yakin ingin menghapus catatan angkatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-xs text-error hover:bg-error/20" title="Hapus PR">
                                            ✕
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-10 text-base-content/50">
                                Belum ada angkatan yang tercatat untuk gerakan ini. Jadilah yang pertama! 🏆
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leaderboard->hasPages())
            <div class="p-4 border-t border-base-200 flex justify-center">
                {{ $leaderboard->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: Dialog Input PR Baru -->
    <dialog id="log_modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg mb-2">⚡ Catat Personal Record (PR) Baru</h3>
            <p class="text-xs text-base-content/60 mb-4">
                Estimasi 1RM akan dihitung otomatis di backend menggunakan Epley Formula.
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
                        <label class="label py-1"><span class="label-text font-semibold">Repetisi:</span></label>
                        <input type="number" name="reps" placeholder="Contoh: 5" class="input input-bordered w-full" required min="1" max="10" />
                    </div>
                </div>

                <div class="form-control mb-3">
                    <label class="label py-1">
                        <span class="label-text font-semibold">Berat Badan Saat Angkatan (kg):</span>
                    </label>
                    <input type="number" step="0.1" name="bodyweight_at_lift" 
                        value="{{ Auth::user()->bodyweight ?? '' }}" 
                        class="input input-bordered w-full" />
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
                    <input type="text" name="name" placeholder="misal: Bulgarian Split Squat" class="input input-bordered w-full" required />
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

<style>
    /* 1. Memastikan kalender muncul di atas modal dialog */
    .flatpickr-calendar {
        z-index: 999999 !important;
    }
    /* 2. Warna tanggal yang DIPILIH (Selected Date) menjadi #7480FF */
    .flatpickr-day.selected, 
    .flatpickr-day.startRange, 
    .flatpickr-day.endRange, 
    .flatpickr-day.selected.prevMonthDay, 
    .flatpickr-day.selected.nextMonthDay, 
    .flatpickr-day.selected:focus, 
    .flatpickr-day.selected:hover {
        background: #7480FF !important;
        border-color: #7480FF !important;
        color: #ffffff !important;
        font-weight: bold;
    }
    /* 3. Efek saat kursor diarahkan ke tanggal lain (Hover) */
    .flatpickr-day:hover {
        background: rgba(116, 128, 255, 0.2) !important;
        border-color: rgba(116, 128, 255, 0.5) !important;
    }
    /* 4. Garis pembatas tanggal HARI INI */
    .flatpickr-day.today {
        border-color: #7480FF !important;
    }
    .flatpickr-day.today:hover {
        background: #7480FF !important;
        color: #ffffff !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#achieved_at_picker", {
            locale: "id",
            defaultDate: "today",
            maxDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d F Y",
            disableMobile: "true",
            static: true // KUNCI: Menempelkan kalender tepat di bawah input di dalam modal
        });
    });
</script>
@endsection