@extends('layouts.app')

@section('content')

    <!-- Header Halaman Admin -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight flex items-center gap-2">
                Verifikasi Angkatan PR
            </h1>
            <p class="text-sm text-base-content/60 mt-1">
                Tinjau bukti video dan data angkatan lifter sebelum ditampilkan di Leaderboard resmi Forj.
            </p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm gap-1">
            ← Kembali ke Leaderboard
        </a>
    </div>

    <!-- Tabel Antrean Verifikasi -->
    <div class="card bg-base-100 shadow-xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-base-200 text-xs uppercase tracking-wider">
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <th>Lifter</th>
                        <th>Gerakan</th>
                        <th class="text-right">Beban & Reps</th>
                        <th class="text-right">Est. 1RM</th>
                        <th class="text-center">Bukti Video</th>
                        <th class="text-center w-40">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPRs as $pr)
                        <tr class="hover">
                            <!-- Waktu Pengajuan -->
                            <td class="text-xs text-base-content/60 whitespace-nowrap">
                                {{ $pr->achieved_at->format('d M Y') }}<br>
                                <span class="text-[10px]">{{ $pr->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Lifter -->
                            <td>
                                <div class="font-bold text-sm">{{ $pr->user->name }}</div>
                                <div class="text-xs text-base-content/50">
                                    BB: {{ $pr->bodyweight_at_lift ? number_format($pr->bodyweight_at_lift, 1) . ' kg' : '-' }} • {{ ucfirst($pr->user->gender ?? 'Lifter') }}
                                </div>
                            </td>

                            <!-- Gerakan -->
                            <td class="font-semibold text-sm">
                                🏋️ {{ $pr->exercise->name }}
                            </td>

                            <!-- Beban x Reps Asli -->
                            <td class="text-right font-medium">
                                {{ number_format($pr->weight, 1) }} kg <span class="text-xs text-base-content/50">× {{ $pr->reps }}</span>
                            </td>

                            <!-- 1RM Hasil Kalkulasi -->
                            <td class="text-right font-black text-primary text-base">
                                {{ number_format($pr->calculated_1rm, 1) }} kg
                            </td>

                            <!-- Link Bukti Video YouTube -->
                            <td class="text-center">
                                @if($pr->youtube_url)
                                    <a href="{{ $pr->youtube_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-error text-white gap-1">
                                        Putar Video
                                    </a>
                                @else
                                    <span class="badge badge-ghost badge-sm text-xs opacity-50">Tanpa Bukti</span>
                                @endif
                            </td>

                            <!-- Tombol Aksi: Approve & Reject -->
                            <td class="text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Setujui -->
                                    <form method="POST" action="{{ route('admin.verifications.approve', $pr->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-xs text-white" title="Setujui Angkatan">
                                            Setujui
                                        </button>
                                    </form>

                                    <!-- Tombol Tolak -->
                                    <form method="POST" action="{{ route('admin.verifications.reject', $pr->id) }}" onsubmit="return confirm('Yakin ingin menolak angkatan ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-error btn-outline btn-xs" title="Tolak Angkatan">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-base-content/50">
                                <div class="font-bold">Tidak ada antrean verifikasi!</div>
                                <div class="text-xs text-base-content/40 mt-1">Semua catatan PR yang diajukan telah selesai ditinjau.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendingPRs->hasPages())
            <div class="p-4 border-t border-base-200 flex justify-center">
                {{ $pendingPRs->links() }}
            </div>
        @endif
    </div>

@endsection