<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultExercises = [
            'Bench Press',
            'Zercher Squat',
            'Deadlift',
            'Overhead Press',
            'Pull Up',
            'Dips'
        ];

        foreach ($defaultExercises as $name) {
            Exercise::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'user_id' => null, // null menandakan ini latihan bawaan sistem
                    'is_custom' => false,
                ]
            );
        }
    }
}