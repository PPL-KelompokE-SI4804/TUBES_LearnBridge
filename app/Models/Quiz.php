<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = ['material_id', 'title', 'instructions', 'passing_score', 'duration_minutes', 'attempt_limit', 'status'];

    protected function casts(): array
    {
        return ['passing_score' => 'integer', 'duration_minutes' => 'integer', 'attempt_limit' => 'integer'];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order')->orderBy('id');
    }
}
