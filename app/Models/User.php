<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProgressGallery;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'password',
        'role',
        'avatar_path',
        'bodyweight',
        'height',
        'gender',
        'age',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'bodyweight' => 'decimal:2',
            'height' => 'decimal:2',
            'age' => 'integer',
        ];
    }

    //Helper mengecek apakah user adalah atmint
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi: User punya banyak catatan PR
    public function personalRecords(): HasMany
    {
        return $this->hasMany(PersonalRecord::class);
    }

    // Relasi: User bisa membuat latihan custom
    public function customExercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }

    public function progressGalleries(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProgressGallery::class);
    }
}