<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'user_id',
        'program_type',
        'program_id',
        'rating',
        'body',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'program_id');
    }

    public function bootcamp(): BelongsTo
    {
        return $this->belongsTo(Bootcamp::class, 'program_id');
    }

    public function getProgramTitleAttribute(): string
    {
        if ($this->program_type === 'bootcamp') {
            return $this->bootcamp?->title ?? 'Bootcamp #' . $this->program_id;
        }

        return $this->course?->title ?? 'Kursus #' . $this->program_id;
    }

    public function getProgramTypeLabelAttribute(): string
    {
        return $this->program_type === 'bootcamp' ? 'Bootcamp' : 'Kursus';
    }

    public function getIsEditedAttribute(): bool
    {
        if (!$this->created_at || !$this->updated_at) {
            return false;
        }

        return $this->updated_at->gt($this->created_at);
    }

    public function canBeManagedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->role === 'admin' || (int) $this->user_id === (int) $user->id;
    }
}