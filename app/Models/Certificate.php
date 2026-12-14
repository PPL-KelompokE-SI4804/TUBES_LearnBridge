<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    // PBI 14 - Nilai kolom status. revoked_at tetap menjadi penanda utama pencabutan.
    public const STATUS_ACTIVE = 'aktif';
    public const STATUS_REVOKED = 'dicabut';

    protected $fillable = [
        'user_id',
        'program_type',
        'program_id',
        'verification_code',
        'qr_path',
        'status',
        'issued_by',
        'issued_at',
        'revoked_at',
        'revocation_reason',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // URL verifikasi publik yang dituju QR Code sertifikat.
    public static function verifyUrl(string $code): string
    {
        return url('/certificates/verify/'.rawurlencode($code));
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null || $this->status === self::STATUS_REVOKED;
    }

    public function programTable(): string
    {
        return $this->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
    }
}
