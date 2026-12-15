<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialNote extends Model
{
    // PBI 15 - Batas panjang isi catatan; dipakai aturan validasi dan penghitung karakter di form.
    public const BODY_MAX_LENGTH = 5000;

    // Aturan & pesan validasi isi catatan, dipakai halaman web dan API v1.
    public static function bodyRules(): array
    {
        return ['body' => 'required|string|max:'.self::BODY_MAX_LENGTH];
    }

    public static function bodyMessages(): array
    {
        return [
            'body.required' => 'Isi catatan wajib diisi.',
            'body.string' => 'Isi catatan harus berupa teks.',
            'body.max' => 'Isi catatan maksimal '.self::BODY_MAX_LENGTH.' karakter.',
        ];
    }

    protected $fillable =['user_id', 'material_id', 'body', 'is_pinned', 'pinned_at'];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'pinned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
