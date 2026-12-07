<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ForumThread extends Model
{
    use HasFactory;

    protected $table = 'discussions';

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'status',
    ];

    protected $attributes = [
        'status' => 'active',
        'status' => 'visible',
    ];

    protected $appends = [
        'excerpt',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ForumComment::class, 'discussion_id')->latest('id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 'visible');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', 'archived');
    }

    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('body', 'like', "%{$keyword}%");
        });
    }

    public function scopeSortByFilter(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'popular' => $query->orderByDesc('comments_count')->latest('id'),
            'oldest' => $query->oldest('id'),
            default => $query->latest('id'),
        };
    }

    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags((string) $this->body), 160);
    }

    public function canBeEditedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->role === 'admin' || (int) $this->user_id === (int) $user->id;
    }

    public function canBeModeratedBy(?User $user): bool
    {
        return $user !== null && $user->role === 'admin';
    }
}