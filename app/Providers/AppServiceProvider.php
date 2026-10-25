<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL; // <-- Tambahkan import ini di atas
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Jika diakses melalui proxy/tunnel HTTPS, paksa semua link Laravel menggunakan HTTPS
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
