<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'bodyweight',
        'phase',
        'notes',
        'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'bodyweight' => 'decimal:2',
            'logged_at'  => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}