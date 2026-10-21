<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'is_custom',
    ];

    protected function casts(): array
    {
        return [
            'is_custom' => 'boolean',
        ];
    }

    // Helper otomatis membuat slug saat membuat latihan baru jika slug kosong
    protected static function booted()
    {
        static::creating(function ($exercise) {
            if (empty($exercise->slug)) {
                $exercise->slug = Str::slug($exercise->name);
            }
        });
    }

    // Relasi ke User pembuat (jika custom)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke semua catatan PR gerakan ini
    public function personalRecords(): HasMany
    {
        return $this->hasMany(PersonalRecord::class);
    }
}