<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forj - The Pursuit of Strength</title>
    <!-- DaisyUI & Tailwind CSS CDN (Langsung jalan tanpa install npm) -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}??v=2">
    <!-- Flatpickr (Kalender Interaktif) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
</head>
<body class="bg-base-300 min-h-screen text-base-content flex flex-col font-sans">

    <!-- Navbar -->
    <div class="navbar bg-base-100 shadow-lg px-4 lg:px-8 border-b border-base-200 sticky top-0 z-50">
        <div class="flex-1">
            <a href="{{ route('home') }}" class="btn btn-ghost text-2xl font-black tracking-wider text-primary">
                FORJ
            </a>
            <span class="text-xs uppercase tracking-widest text-base-content/50 hidden sm:inline">Strength Leaderboard</span>
        </div>

        <div class="flex-none gap-2">
            @auth
                @if(Auth::user()->isAdmin())
                @php
                    $pendingCount = \App\Models\PersonalRecord::where('status', 'pending')->count();
                @endphp

                <!-- Tombol Menu Verifikasi PR Khusus Admin -->
                    <a href="{{ route('admin.verifications.index') }}" 
                    class="btn btn-outline btn-warning btn-sm sm:btn-md gap-3 hidden md:inline-flex {{ request()->routeIs('admin.verifications.*') ? 'btn-active' : '' }}">
                        Verifikasi PR
                        @if($pendingCount > 0)
                            <span class="badge badge-error badge-xs text-white font-bold ml-1">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </a>
                @endif

                <button onclick="exercise_modal.showModal()" class="btn btn-outline btn-sm sm:btn-md gap-3 hidden md:inline-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Gerakan Baru
                </button>
                <!-- Tombol Buka Modal Input PR -->
                <button onclick="log_modal.showModal()" class="btn btn-primary btn-sm sm:btn-md gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Catat PR
                </button>

                <a href="{{ route('progress.index') }}" class="btn btn-ghost btn-sm gap-1 hidden sm:inline-flex {{ request()->routeIs('progress.*') ? 'btn-active text-primary' : '' }}">
                    Galeri Progres
                </a>

                @if(Auth::user()->isAdmin())
                @php
                    $unreadCount = Auth::user()->unreadNotifications->count();
                    $recentNotifications = Auth::user()->notifications()->take(5)->get();
                @endphp
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle btn-sm sm:btn-md relative" title="Notifikasi Admin">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <!-- Badge Angka Merah jika ada notifikasi baru -->
                        @if($unreadCount > 0)
                            <span class="badge badge-error badge-xs absolute top-1 right-1 text-white font-bold p-1 min-w-[18px] min-h-[18px]">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </div>
                    <!-- Isi Dropdown Notifikasi -->
                    <div tabindex="0" class="mt-3 z-[1] card card-compact dropdown-content w-80 bg-base-100 shadow-2xl border border-base-200">
                        <div class="card-body p-3">
                            <div class="flex justify-between items-center border-b border-base-200 pb-2 mb-2">
                                <span class="font-bold text-sm">Notifikasi Admin ({{ $unreadCount }} Baru)</span>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.markAsRead') }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-primary hover:underline">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <div class="divide-y divide-base-200 max-h-64 overflow-y-auto">
                                @forelse($recentNotifications as $notif)
                                    <div class="py-2.5 px-1 {{ $notif->read_at ? 'opacity-60' : 'bg-base-200/40 rounded' }}">
                                        <p class="text-xs font-semibold text-base-content">
                                            {{ $notif->data['pesan'] ?? 'Notifikasi baru' }}
                                        </p>
                                        <span class="text-[10px] text-base-content/50">
                                            {{ $notif->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-xs text-center py-4 text-base-content/40">
                                        Belum ada notifikasi baru.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif

                <!-- 3. Icon Avatar Profil (KLIK LANGSUNG MENUJU KE DASHBOARD) -->
                <a href="{{ route('dashboard') }}" 
                class="btn btn-ghost btn-circle avatar placeholder btn-sm sm:btn-md {{ request()->routeIs('dashboard') ? 'ring-2 ring-primary ring-offset-2 ring-offset-base-100' : '' }}" 
                title="Buka Athlete Dashboard ({{ Auth::user()->name }})">
                    <div class="rounded-full w-8 sm:w-10 overflow-hidden ring-1 ring-base-300">
                        @if(Auth::user()->avatar_path)
                            <img src="{{ str_starts_with(Auth::user()->avatar_path, 'http') ? Auth::user()->avatar_path : Storage::url(Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}" class="object-cover w-full h-full" />
                        @else
                            <div class="bg-primary text-primary-content w-full h-full flex items-center justify-center">
                                <span class="font-bold text-xs sm:text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                            </div>
                        @endif
                    </div>
                </a>
                
                <!-- 4. Tombol Logout Minimalis -->
                <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-circle btn-sm sm:btn-md text-error hover:bg-error/20" title="Keluar (Logout)">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </div>
    </div>

    <!-- Alert Notifikasi Flash Message -->
    <div class="container mx-auto px-4 max-w-6xl mt-4">
        @if(session('success'))
            <div class="alert alert-success shadow-md text-white mb-2">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info shadow-md text-white mb-2">
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error shadow-md text-white mb-2">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-4 max-w-6xl">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-4 bg-base-100 text-base-content/60 border-t border-base-200">
        <aside>
            <p>© {{ date('Y') }} Forj - The Pursuit of Strength</p>
        </aside>
    </footer>

    @stack('scripts')

</body>
</html>