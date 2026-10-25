<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\PersonalRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyPersonalRecordSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cari Latihan Bench Press dan Deadlift
        $benchPress = Exercise::where('slug', 'like', '%bench%')->first();
        $deadlift   = Exercise::where('slug', 'like', '%deadlift%')->first();

        if (! $benchPress || ! $deadlift) {
            $this->command->error('Latihan Bench Press atau Deadlift belum ditemukan. Jalankan ExerciseSeeder terlebih dahulu!');
            return;
        }

        // 2. Daftar 10 Lifter Dummy Internasional (7 Pria, 3 Wanita, Umur 20-23)
        // Data beban & repetisi presisi: Bench 1RM <= 72kg (rasio <= 1.2x), Deadlift 1RM <= 120kg (rasio <= 1.6x)
        $lifters = [
            // --- 7 Laki-laki ---
            [
                'name' => 'Liam Dummy', 'gender' => 'male', 'age' => 21, 'bw' => 70.0,
                'bench'    => ['weight' => 60.0, 'reps' => 4, 'date' => '2026-08-14'], // 1RM: 68.0 kg (0.97x BB)
                'deadlift' => ['weight' => 95.0, 'reps' => 4, 'date' => '2026-09-02'], // 1RM: 107.6 kg (1.54x BB)
            ],
            [
                'name' => 'Noah Dummy', 'gender' => 'male', 'age' => 22, 'bw' => 65.0,
                'bench'    => ['weight' => 55.0, 'reps' => 6, 'date' => '2026-08-20'], // 1RM: 66.0 kg (1.02x BB)
                'deadlift' => ['weight' => 90.0, 'reps' => 3, 'date' => '2026-09-10'], // 1RM: 99.0 kg (1.52x BB)
            ],
            [
                'name' => 'Oliver Dummy', 'gender' => 'male', 'age' => 20, 'bw' => 62.0,
                'bench'    => ['weight' => 52.5, 'reps' => 5, 'date' => '2026-07-28'], // 1RM: 61.2 kg (0.99x BB)
                'deadlift' => ['weight' => 85.0, 'reps' => 5, 'date' => '2026-08-18'], // 1RM: 99.2 kg (1.60x BB)
            ],
            [
                'name' => 'Ethan Dummy', 'gender' => 'male', 'age' => 23, 'bw' => 72.0,
                'bench'    => ['weight' => 62.5, 'reps' => 4, 'date' => '2026-09-05'], // 1RM: 70.8 kg (0.98x BB)
                'deadlift' => ['weight' => 100.0, 'reps' => 4, 'date' => '2026-09-25'], // 1RM: 113.3 kg (1.57x BB)
            ],
            [
                'name' => 'Lucas Dummy', 'gender' => 'male', 'age' => 22, 'bw' => 60.0,
                'bench'    => ['weight' => 50.0, 'reps' => 5, 'date' => '2026-08-01'], // 1RM: 58.3 kg (0.97x BB)
                'deadlift' => ['weight' => 80.0, 'reps' => 5, 'date' => '2026-08-22'], // 1RM: 93.3 kg (1.56x BB)
            ],
            [
                'name' => 'Mason Dummy', 'gender' => 'male', 'age' => 21, 'bw' => 66.0,
                'bench'    => ['weight' => 60.0, 'reps' => 5, 'date' => '2026-09-12'], // 1RM: 70.0 kg (1.06x BB)
                'deadlift' => ['weight' => 92.5, 'reps' => 3, 'date' => '2026-10-02'], // 1RM: 101.7 kg (1.54x BB)
            ],
            [
                'name' => 'Logan Dummy', 'gender' => 'male', 'age' => 20, 'bw' => 75.0,
                'bench'    => ['weight' => 65.0, 'reps' => 3, 'date' => '2026-09-18'], // 1RM: 71.5 kg (0.95x BB)
                'deadlift' => ['weight' => 105.0, 'reps' => 4, 'date' => '2026-10-10'], // 1RM: 119.0 kg (1.59x BB)
            ],

            // --- 3 Perempuan ---
            [
                'name' => 'Emma Dummy', 'gender' => 'female', 'age' => 21, 'bw' => 52.0,
                'bench'    => ['weight' => 35.0, 'reps' => 5, 'date' => '2026-08-10'], // 1RM: 40.8 kg (0.78x BB)
                'deadlift' => ['weight' => 65.0, 'reps' => 5, 'date' => '2026-09-08'], // 1RM: 75.8 kg (1.46x BB)
            ],
            [
                'name' => 'Chloe Dummy', 'gender' => 'female', 'age' => 22, 'bw' => 55.0,
                'bench'    => ['weight' => 40.0, 'reps' => 4, 'date' => '2026-08-25'], // 1RM: 45.3 kg (0.82x BB)
                'deadlift' => ['weight' => 70.0, 'reps' => 5, 'date' => '2026-09-20'], // 1RM: 81.7 kg (1.48x BB)
            ],
            [
                'name' => 'Sophia Dummy', 'gender' => 'female', 'age' => 23, 'bw' => 50.0,
                'bench'    => ['weight' => 32.5, 'reps' => 6, 'date' => '2026-09-01'], // 1RM: 39.0 kg (0.78x BB)
                'deadlift' => ['weight' => 65.0, 'reps' => 4, 'date' => '2026-09-28'], // 1RM: 73.7 kg (1.47x BB)
            ],
        ];

        // 3. Masukkan Data ke Database (Tanpa Kolom height)
        foreach ($lifters as $data) {
            $email = Str::slug($data['name'], '.') . '@forj.test';

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'       => $data['name'],
                    'password'   => Hash::make('password123'),
                    'gender'     => $data['gender'],
                    'age'        => $data['age'],
                    'bodyweight' => $data['bw'],
                    // height sudah dihilangkan sepenuhnya
                ]
            );

            // Log PR Bench Press
            PersonalRecord::updateOrCreate(
                [
                    'user_id'     => $user->id,
                    'exercise_id' => $benchPress->id,
                ],
                [
                    'weight'             => $data['bench']['weight'],
                    'reps'               => $data['bench']['reps'],
                    'bodyweight_at_lift' => $data['bw'],
                    'achieved_at'        => $data['bench']['date'],
                    'youtube_url'        => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                ]
            );

            // Log PR Deadlift
            PersonalRecord::updateOrCreate(
                [
                    'user_id'     => $user->id,
                    'exercise_id' => $deadlift->id,
                ],
                [
                    'weight'             => $data['deadlift']['weight'],
                    'reps'               => $data['deadlift']['reps'],
                    'bodyweight_at_lift' => $data['bw'],
                    'achieved_at'        => $data['deadlift']['date'],
                    'youtube_url'        => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                ]
            );
        }

        $this->command->info('10 data dummy lifter internasional berhasil dibuat!');
    }

        /**
     * Menghapus semua data user dummy beserta catatan PR-nya
     */
    public function delete(): void
    {
        // Cari semua user dummy berdasarkan domain email @forj.test atau nama belakang Dummy
        $dummyUsers = User::where('email', 'like', '%@forj.test')
            ->orWhere('name', 'like', '% Dummy')
            ->get();

        $count = $dummyUsers->count();

        // Karena di tabel personal_records kita memasang cascadeOnDelete(),
        // menghapus user akan otomatis menghapus semua log PR milik mereka juga!
        foreach ($dummyUsers as $user) {
            $user->delete();
        }

        echo "Berhasil menghapus {$count} data dummy lifter dan catatan PR-nya!\n";
    }
}