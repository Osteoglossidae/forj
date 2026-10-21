@extends('layouts.app')

@section('content')

    <!-- Header Gerakan & Tabs -->
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold tracking-tight mb-3">
            🏋️ {{ $currentExercise->name }}
        </h1>
        
        <!-- Tabs Navigasi Antar Gerakan -->
        <div class="tabs tabs-boxed bg-base-100 p-2 overflow-x-auto whitespace-nowrap flex-nowrap">
            @foreach($exercises as $ex)
                <a href="{{ route('leaderboard.show', ['slug' => $ex->slug]) }}" 
                   class="tab {{ $currentExercise->id === $ex->id ? 'tab-active font-bold' : '' }}">
                    {{ $ex->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Filter & Sorting Card -->
    <div class="card bg-base-100 shadow-md mb-6 border border-base-200">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('leaderboard.show', ['slug' => $currentExercise->slug]) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                
                <!-- Sort Ranking Mode -->
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Urutkan Berdasarkan:</span></label>
                    <select name="sort_by" class="select select-bordered select-sm w-full" onchange="this.form.submit()">
                        <option value="absolute" {{ $sortBy === 'absolute' ? 'selected' : '' }}>Absolute Strength (1RM Tertinggi)</option>
                        <option value="ratio" {{ $sortBy === 'ratio' ? 'selected' : '' }}>Bodyweight Ratio (x Berat Badan)</option>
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

                <!-- Filter Weight Class -->
                <div class="form-control">
                    <label class="label py-1"><span class="label-text font-semibold">Kelas Berat Badan:</span></label>
                    <select name="weight_class" class="select select-bordered select-sm w-full" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        <option value="u59" {{ $weightClass === 'u59' ? 'selected' : '' }}>-59 kg</option>
                        <option value="u66" {{ $weightClass === 'u66' ? 'selected' : '' }}>-66 kg</option>
                        <option value="u74" {{ $weightClass === 'u74' ? 'selected' : '' }}>-74 kg</option>
                        <option value="u83" {{ $weightClass === 'u83' ? 'selected' : '' }}>-83 kg</option>
                        <option value="u93" {{ $weightClass === 'u93' ? 'selected' : '' }}>-93 kg</option>
                        <option value="u105" {{ $weightClass === 'u105' ? 'selected' : '' }}>-105 kg</option>
                        <option value="105plus" {{ $weightClass === '105plus' ? 'selected' : '' }}>105+ kg</option>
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
                        <th>Lifter</th>
                        <th class="text-right">Est. 1RM</th>
                        <th class="text-right">Angkatan Terbaik</th>
                        <th class="text-right">Berat Badan</th>
                        <th class="text-right">Rasio BB</th>
                        <th class="text-center">Doksli</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaderboard as $index => $row)
                        @php
                            $rank = ($leaderboard->currentPage() - 1) * $leaderboard->perPage() + ($index + 1);
                        @endphp
                        <tr class="hover">
                            <!-- Kolom Ranking dengan Badge -->
                            <td class="text-center font-bold">
                                @if($rank == 1)
                                    <div class="badge badge-warning font-black gap-1 text-black">1</div>
                                @elseif($rank == 2)
                                    <div class="badge badge-ghost font-bold gap-1">2</div>
                                @elseif($rank == 3)
                                    <div class="badge badge-accent font-bold gap-1 text-black">3</div>
                                @else
                                    <span class="text-base-content/60">#{{ $rank }}</span>
                                @endif
                            </td>

                            <!-- Nama & Info Lifter -->
                            <td>
                                <div class="font-bold text-base">{{ $row->user_name }}</div>
                                <div class="text-xs text-base-content/50 capitalize">
                                    {{ $row->gender ?? 'Lifter' }} • {{ $row->age ? $row->age . ' thn' : '-' }}
                                </div>
                            </td>

                            <!-- 1RM Hasil Hitung -->
                            <td class="text-right font-black text-lg text-primary">
                                {{ number_format($row->calculated_1rm, 1) }} <span class="text-xs font-normal text-base-content/60">kg</span>
                            </td>

                            <!-- Beban x Reps Asli -->
                            <td class="text-right font-medium">
                                {{ number_format($row->weight, 1) }} kg <span class="text-xs text-base-content/60">× {{ $row->reps }} reps</span>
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
                                @if($row->youtube_url)
                                    <a href="{{ $row->youtube_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-error text-white gap-1">
                                        Video
                                    </a>
                                @else
                                    <span class="text-xs text-base-content/30">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-base-content/50">
                                Belum ada angkatan yang tercatat untuk gerakan ini. Jadilah yang pertama! 🏆
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($leaderboard->hasPages())
            <div class="p-4 border-t border-base-200">
                {{ $leaderboard->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Dialog Input PR (DaisyUI) -->
    <dialog id="log_modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg mb-4">Catat Personal Record (PR) Baru</h3>
            <p class="text-xs text-base-content/60 mb-4">
                Input angkatan terbaikmu. Estimasi 1RM akan dihitung otomatis dengan Epley Formula!
            </p>

            <form method="POST" action="/api/v1/records" id="prForm">
                @csrf
                <div class="form-control mb-3">
                    <label class="label"><span class="label-text">Pilih Gerakan:</span></label>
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
                        <label class="label"><span class="label-text">Beban (kg):</span></label>
                        <input type="number" step="0.5" name="weight" placeholder="misal: 100" class="input input-bordered w-full" required min="1" />
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Repetisi:</span></label>
                        <input type="number" name="reps" placeholder="misal: 5" class="input input-bordered w-full" required min="1" max="100" />
                    </div>
                </div>

                <div class="form-control mb-3">
                    <label class="label"><span class="label-text">Berat Badan Saat Angkatan (kg):</span></label>
                    <input type="number" step="0.1" name="bodyweight_at_lift" placeholder="misal: 75.5" class="input input-bordered w-full" />
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text">Link Video YouTube:</span></label>
                    <input type="url" name="youtube_url" placeholder="https://youtube.com/watch?v=..." class="input input-bordered w-full" />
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

@endsection