<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forj - The Pursuit of Strength</title>
    <!-- Tailwind CSS & DaisyUI CDN (Langsung jalan tanpa npm) -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-base-300 min-h-screen text-base-content flex flex-col">

    <!-- Navbar -->
    <div class="navbar bg-base-100 shadow-lg px-4 lg:px-8 border-b border-base-200">
        <div class="flex-1">
            <a href="/" class="btn btn-ghost text-2xl font-black tracking-wider text-primary">
                FORJ
            </a>
            <span class="text-xs uppercase tracking-widest text-base-content/50 hidden sm:inline">Strength Leaderboard</span>
        </div>
        <div class="flex-none gap-2">
            <!-- Tombol Buka Modal Input PR -->
            <button onclick="log_modal.showModal()" class="btn btn-primary btn-sm sm:btn-md gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Catat PR
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-6 max-w-6xl">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-4 bg-base-100 text-base-content/60 border-t border-base-200">
        <aside>
            <p>© {{ date('Y') }} Forj - The Pursuit of Strength</p>
        </aside>
    </footer>

</body>
</html>