<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $userBaru)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚡ [Forj] Pengguna Baru Mendaftar via Google')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Ada lifter baru yang mendaftar menggunakan akun Google:')
            ->line('Nama  : ' . $this->userBaru->name)
            ->line('Email : ' . $this->userBaru->email)
            ->action('Buka Dashboard Admin', route('dashboard'))
            ->line('Terima kasih.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->userBaru->id,
            'nama'    => $this->userBaru->name,
            'email'   => $this->userBaru->email,
            'pesan'   => 'Pengguna baru mendaftar via Google: ' . $this->userBaru->name,
            'waktu'   => now()->toDateTimeString(),
        ];
    }
}