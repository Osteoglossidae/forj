@extends('layouts.app')

@section('content')
    @if(!Auth::user()->gender)
        <div class="alert alert-warning shadow-md mb-6 flex justify-between items-center text-black">
            <div class="flex items-center gap-2">
                <span>⚠️ Profilmu belum lengkap! Tentukan gender kamu agar angkatanmu terbaca di Leaderboard.</span>
            </div>
            <button onclick="edit_profile_modal.showModal()" class="btn btn-sm btn-neutral">
                Lengkapi Sekarang
            </button>
        </div>
    @endif

    <!-- Header Profil Lengkap dengan Avatar -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-base-100 p-6 rounded-box shadow-md border border-base-200">
        <div class="flex items-center gap-4">
            
            <!-- Foto Profil / Inisial -->
            <div class="relative group">
                <div class="avatar placeholder">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full ring-2 ring-primary ring-offset-base-100 ring-offset-2 overflow-hidden bg-neutral text-neutral-content">
                        @if(Auth::user()->avatar_path)
                            <img src="{{ str_starts_with(Auth::user()->avatar_path, 'http') ? Auth::user()->avatar_path : Storage::url(Auth::user()->avatar_path) }}" 
                                alt="{{ Auth::user()->name }}" 
                                class="object-cover w-full h-full" />
                        @else
                            <div class="bg-primary text-primary-content w-full h-full flex items-center justify-center">
                                <span class="font-bold text-xs sm:text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                
                <button onclick="avatar_modal.showModal()" 
                        class="btn btn-circle btn-primary btn-xs absolute bottom-0 right-0 shadow" 
                        title="Ganti Foto Profil">
                </button>
            </div>

            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">{{ $user->name }}</h1>
                    @if($user->isAdmin())
                        <span class="badge badge-warning font-bold text-xs">Admin</span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-base-content/60 mt-0.5">
                    {{ $user->email }} • Bergabung sejak {{ $user->created_at->format('M Y') }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button onclick="edit_profile_modal.showModal()" class="btn btn-primary btn-sm gap-1 flex-1 sm:flex-none">
                Edit Profil
            </button>
            <a href="{{ route('progress.index') }}" class="btn btn-primary btn-sm gap-1 flex-1 sm:flex-none">
                Galeri Progres
            </a>
            <a href="{{ route('home') }}" class="btn btn-ghost btn-sm gap-1 w-full sm:w-auto">
                ← Leaderboard
            </a>
        </div>
    </div>

    <!-- Stats Widgets (DaisyUI) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        
        <!-- Stat 1: Bodyweight & Profile -->
        <div class="stat bg-base-100 rounded-box shadow-md border border-base-200">
            <div class="stat-title text-xs uppercase font-bold tracking-wider">Berat Badan Saat Ini</div>
            <div class="stat-value text-primary text-3xl">
                {{ $user->bodyweight ? number_format($user->bodyweight, 1) : '-' }} <span class="text-base font-normal text-base-content/60">kg</span>
            </div>
        </div>

        <!-- Stat 2: Total Logs Recorded -->
        <div class="stat bg-base-100 rounded-box shadow-md border border-base-200">
            <div class="stat-title text-xs uppercase font-bold tracking-wider">Total PR Tercatat</div>
            <div class="stat-value text-accent text-3xl">
                {{ $totalLogsCount }} <span class="text-base font-normal text-base-content/60">kali</span>
            </div>
        </div>

        <!-- Stat 3: Top 1 Best Lift -->
        <div class="stat bg-base-100 rounded-box shadow-md border border-base-200">
            <div class="stat-title text-xs uppercase font-bold tracking-wider">All-Time Highest 1RM</div>
            <div class="stat-value text-warning text-3xl">
                @if($top3Lifts->isNotEmpty())
                    {{ number_format($top3Lifts->first()->calculated_1rm, 1) }} <span class="text-base font-normal text-base-content/60">kg</span>
                @else
                    -
                @endif
            </div>
            <div class="stat-desc text-xs mt-1 font-semibold truncate">
                {{ $top3Lifts->isNotEmpty() ? $top3Lifts->first()->exercise_name : 'Belum ada catatan angkatan' }}
            </div>
        </div>

    </div>

    <!-- Section: Top 3 Best Lifts Cards -->
    <div class="card bg-base-100 shadow-xl border border-base-200 mb-8">
        <div class="card-body p-5">
            <h2 class="card-title text-xl font-bold mb-4 flex items-center gap-2">
                Top 3 Best Lifts
                <span class="text-xs font-normal text-base-content/50">(Berdasarkan Estimasi 1RM Tertinggi per Gerakan)</span>
            </h2>

            @if($top3Lifts->isEmpty())
                <div class="text-center py-6 text-base-content/50 text-sm">
                    Kamu belum memiliki catatan angkatan. Klik tombol <strong>Catat PR</strong> untuk memulai!
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($top3Lifts as $index => $lift)
                        <div class="p-4 rounded-xl bg-base-200/50 border border-base-200 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-2xl">
                                        @if($index === 0) 🥇 @elseif($index === 1) 🥈 @else 🥉 @endif
                                    </span>
                                    <span class="badge badge-sm badge-outline">{{ date('d M Y', strtotime($lift->achieved_at)) }}</span>
                                </div>
                                <h3 class="font-extrabold text-base text-base-content">{{ $lift->exercise_name }}</h3>
                                <div class="text-xs text-base-content/60 mt-1">
                                    <strong>{{ number_format($lift->weight, 1) }} kg</strong> × {{ $lift->reps }} reps
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-base-300 flex justify-between items-baseline">
                                <span class="text-xs font-semibold text-base-content/50">Est. 1RM</span>
                                <span class="text-xl font-black text-primary">{{ number_format($lift->calculated_1rm, 1) }} kg</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Section: Visual Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- CHART 1: Strength Progression Chart -->
        <div class="card bg-base-100 shadow-xl border border-base-200">
            <div class="card-body p-5">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4">
                    <div>
                        <h3 class="font-bold text-lg">Strength Progression</h3>
                        <p class="text-xs text-base-content/50">Grafik kenaikan 1RM dari waktu ke waktu</p>
                    </div>

                    <!-- Dropdown Pilih Gerakan untuk Grafik -->
                    @if($userExercises->isNotEmpty())
                        <form method="GET" action="{{ route('dashboard') }}" class="w-full sm:w-auto">
                            <select name="exercise_id" class="select select-bordered select-xs w-full sm:w-auto" onchange="this.form.submit()">
                                @foreach($userExercises as $ex)
                                    <option value="{{ $ex->id }}" {{ $selectedExerciseId == $ex->id ? 'selected' : '' }}>
                                        {{ $ex->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                </div>

                <div class="relative w-full h-64 sm:h-72">
                    @if($strengthChartValues->isEmpty())
                        <div class="flex h-full items-center justify-center text-xs text-base-content/40">
                            Belum ada riwayat data untuk gerakan ini.
                        </div>
                    @else
                        <canvas id="strengthChart" 
                                data-dates='@json($strengthChartDates)' 
                                data-values='@json($strengthChartValues)'></canvas>
                    @endif
                </div>
            </div>
        </div>

        <!-- CHART 2: Bodyweight Trend Chart -->
        <div class="card bg-base-100 shadow-xl border border-base-200">
            <div class="card-body p-5">
                <div class="mb-4">
                    <h3 class="font-bold text-lg">Bodyweight Log</h3>
                    <p class="text-xs text-base-content/50">Grafik fluktuasi berat badan saat sesi latihan</p>
                </div>

                <div class="relative w-full h-64 sm:h-72">
                    @if($bwChartValues->isEmpty())
                        <div class="flex h-full items-center justify-center text-xs text-base-content/40">
                            Belum ada catatan berat badan saat angkatan.
                        </div>
                    @else
                        <canvas id="bodyweightChart" 
                                data-dates='@json($bwChartDates)' 
                                data-values='@json($bwChartValues)'></canvas>
                    @endif
                </div>
            </div>
        </div>

    </div>

@include('modals.upload-pp')
@include('modals.edit-profile')

@endsection

@push('scripts')
    @push('scripts')
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Script Khusus Dashboard -->
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush