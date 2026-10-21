<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'weight',
        'reps',
        'bodyweight_at_lift',
        'calculated_1rm',
        'youtube_url',
        'achieved_at',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'bodyweight_at_lift' => 'decimal:2',
            'calculated_1rm' => 'decimal:2',
            'reps' => 'integer',
            'achieved_at' => 'date',
        ];
    }

    // Helper Statis untuk Menghitung 1RM (Epley Formula)
    public static function calculate1RM(float $weight, int $reps): float
    {
        if ($reps <= 1) {
            return round($weight, 2);
        }

        // Rumus: Weight * (1 + reps / 30)
        return round($weight * (1 + ($reps / 30)), 2);
    }

    // Event otomatis: Saat record dibuat atau diupdate, hitung 1RM-nya
    protected static function booted()
    {
        static::saving(function ($record) {
            $record->calculated_1rm = self::calculate1RM($record->weight, $record->reps);
        });
    }

    // Relasi ke User pemilik PR
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Exercise
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}