<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ForumComment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'discussion_id',
        'recommended_course_id',
        'user_id',
        'body',
        'status',
        'moderation_note',
    ];

    protected $appends = [
        'short_body',
        'is_edited',
    ];

    public function thread(): BelongsTo
    {
        return $this->belongsTo(ForumThread::class, 'discussion_id');
    }

    public function recommendedCourse(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'recommended_course_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeForThread(Builder $query, int $threadId): Builder
    {
        return $query->where('discussion_id', $threadId);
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

        return $query->where('body', 'like', "%{$keyword}%");
    }

    public function scopeSortByOrder(Builder $query, ?string $sort): Builder
    {
        return $sort === 'latest'
            ? $query->latest('id')
            : $query->oldest('id');
    }

    public function scopeVisibleOnly(Builder $query): Builder
    {
        return $query->where('status', '!=', 'hidden');
    }

    public function getShortBodyAttribute(): string
    {
        return Str::limit(strip_tags((string) $this->body), 120);
    }

    public function getIsEditedAttribute(): bool
    {
        if (!$this->created_at || !$this->updated_at) {
            return false;
        }

        return $this->updated_at->gt($this->created_at);
    }

    public function canBeEditedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->role === 'admin' || (int) $this->user_id === (int) $user->id;
    }

    public function canBeDeletedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->role === 'admin' || (int) $this->user_id === (int) $user->id) {
            return true;
        }

        return $this->thread !== null && (int) $this->thread->user_id === (int) $user->id;
    }
}