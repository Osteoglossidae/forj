<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Terima data user yang baru saja mendaftar
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Eksekusi pengiriman email di background (antrean)
     */
    public function handle(): void
    {
        // Kirim email menggunakan template resources/views/emails/welcome.blade.php
        Mail::send('emails.welcome', [
            'user'         => $this->user,
            'dashboardUrl' => route('dashboard'),
        ], function ($message) {
            $message->to($this->user->email, $this->user->name)
                    ->subject('⚡ Selamat Datang di Forj - Arena Kekuatanmu!');
        });
    }
}