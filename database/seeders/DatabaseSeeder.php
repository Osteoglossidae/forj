<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // Akun admin yang akan menerima notif pengguna baru
       User::updateOrCreate(
        ['email' => 'atmint@ssoforj.test'],
        [
            'name' => 'Atmint',
            'password' => 'admin123',
            'role' => 'admin',
        ]
       );
    }
}
