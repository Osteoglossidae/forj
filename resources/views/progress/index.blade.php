@extends('layouts.app')

@section('content')
<style>
    .flatpickr-calendar {
        z-index: 999999 !important;
    }
    .flatpickr-day.selected, 
    .flatpickr-day.selected:focus, 
    .flatpickr-day.selected:hover {
        background: #7480FF !important;
        border-color: #7480FF !important;
        color: #ffffff !important;
        font-weight: bold;
    }
    .flatpickr-day:hover {
        background: rgba(116, 128, 255, 0.2) !important;
    }
    .flatpickr-day.today {
        border-color: #7480FF !important;
    }
</style>

    <!-- Header Galeri -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight flex items-center gap-2">
                Physique Progress Gallery
            </h1>
            <p class="text-sm text-base-content/60 mt-1">
                Dokumentasi perubahan bentuk tubuhmu secara privat. Setiap upload otomatis tercatat di grafik berat badan.
            </p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">
                Dashboard
            </a>
            <button onclick="upload_progress_modal.showModal()" class="btn btn-primary btn-sm gap-2">
                + Tambah Foto Progres
            </button>
        </div>
    </div>

    <!-- Gallery Grid -->
    @if($photos->isEmpty())
        <div class="card bg-base-100 border border-base-200 shadow-md py-16 text-center">
            <h3 class="text-lg font-bold">Belum Ada Foto Progres</h3>
            <p class="text-xs text-base-content/50 max-w-md mx-auto mt-1 mb-4">
                Mulai abadikan perubahan fisikmu. Ambil foto di cermin gym/kamar dan masukkan berat badanmu hari ini!
            </p>
            <div>
                <button onclick="upload_progress_modal.showModal()" class="btn btn-primary btn-sm">
                    Upload Foto
                </button>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
            @foreach($photos as $item)
                <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden hover:shadow-xl transition duration-200 flex flex-col justify-between">
                    
                    <!-- Foto dengan Click to Zoom Modal -->
                    <figure class="relative aspect-[3/4] bg-base-300 cursor-pointer group" onclick="openLightbox('{{ Storage::url($item->image_path) }}', '{{ $item->logged_at->format('d M Y') }} - {{ number_format($item->bodyweight, 1) }} kg')">
                        <img src="{{ Storage::url($item->image_path) }}" 
                             alt="Progres {{ $item->logged_at->format('d M Y') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                        
                        <!-- Badge Fase -->
                        <div class="absolute top-2 left-2">
                            @if($item->phase === 'bulking')
                                <span class="badge badge-warning badge-sm font-bold uppercase text-black">Bulking</span>
                            @elseif($item->phase === 'cutting')
                                <span class="badge badge-success badge-sm font-bold uppercase text-white">Cutting</span>
                            @else
                                <span class="badge badge-info badge-sm font-bold uppercase text-white">Maintain</span>
                            @endif
                        </div>

                        <!-- Berat Badan Floating -->
                        <div class="absolute bottom-2 right-2 bg-black/70 backdrop-blur-md text-white text-xs px-2.5 py-1 rounded-full font-bold">
                            {{ number_format($item->bodyweight, 1) }} kg
                        </div>
                    </figure>

                    <!-- Info & Catatan -->
                    <div class="p-3.5 flex flex-col justify-between flex-grow">
                        <div>
                            <div class="text-xs text-base-content/50 font-semibold mb-1">
                                {{ $item->logged_at->format('d F Y') }}
                            </div>
                            @if($item->notes)
                                <p class="text-xs text-base-content/80 line-clamp-2 italic">
                                    "{{ $item->notes }}"
                                </p>
                            @else
                                <p class="text-xs text-base-content/30 italic">Tidak ada catatan</p>
                            @endif
                        </div>

                        <!-- Tombol Hapus -->
                        <div class="mt-3 pt-2 border-t border-base-200 flex justify-end">
                            <form method="POST" action="{{ route('progress.destroy', $item->id) }}" onsubmit="return confirm('Apakah kamu yakin ingin menghapus foto progres ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs text-error hover:bg-error/20">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($photos->hasPages())
            <div class="flex justify-center mb-8">
                {{ $photos->links() }}
            </div>
        @endif
    @endif

    <!-- Include Modal Parsial -->
    @include('modals.upload-progress')
    @include('modals.lightbox-progress')

@endsection

@push('scripts')
    <!-- Script JS Galeri Terpisah -->
    <script src="{{ asset('js/progress.js') }}"></script>
@endpush