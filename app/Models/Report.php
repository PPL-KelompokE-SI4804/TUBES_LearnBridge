<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'content_type',
        'content_id',
        'category',
        'description',
        'status',
        'priority',
        'admin_notes',
        'resolution_action',
        'dismissal_reason',
        'handled_by',
        'resolved_at',
        'handling_history',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'handling_history' => 'array',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
