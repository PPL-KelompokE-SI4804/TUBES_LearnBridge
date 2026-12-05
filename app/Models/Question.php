<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = ['quiz_id', 'prompt', 'type', 'options', 'correct_option', 'points', 'sort_order'];

    protected function casts(): array
    {
        return ['options' => 'array', 'correct_option' => 'integer', 'points' => 'integer', 'sort_order' => 'integer'];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // Bentuk soal untuk respons API. Kunci jawaban hanya dikirim ke institusi dan admin.
    public function toApiArray(bool $includeAnswer = true): array
    {
        return [
            'id' => $this->id,
            'quiz_id' => $this->quiz_id,
            'type' => $this->type,
            'prompt' => $this->prompt,
            'options' => $this->options,
            'points' => $this->points,
            'sort_order' => $this->sort_order,
        ] + ($includeAnswer ? ['correct_option' => $this->correct_option] : []);
    }
}
