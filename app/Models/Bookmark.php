<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    protected $fillable = ['user_id', 'program_type', 'program_id', 'folder_id', 'catatan'];

    // PBI 16 - Jumlah bookmark kursus milik pengguna (satu query COUNT).
    public static function countForUser(?int $userId): int
    {
        return $userId ? static::where('user_id', $userId)->where('program_type', 'course')->count() : 0;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(BookmarkFolder::class, 'folder_id');
    }
}
