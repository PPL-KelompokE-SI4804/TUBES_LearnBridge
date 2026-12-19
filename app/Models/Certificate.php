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

    // Batas & format kode verifikasi yang diterima halaman verifikasi dan API (huruf, angka, tanda hubung).
    // Sengaja longgar agar kode lama di luar pola LB-YYYY-XXXXX tetap dapat diverifikasi.
    public const CODE_MAX_LENGTH = 64;

    // Mengembalikan pesan kesalahan bila kode kosong/salah format, atau null bila formatnya dapat diperiksa.
    public static function codeFormatIssue(?string $code): ?string
    {
        $code = trim((string) $code);
        if ($code === '') {
            return 'Kode sertifikat wajib diisi.';
        }
        if (mb_strlen($code) > self::CODE_MAX_LENGTH) {
            return 'Kode sertifikat maksimal '.self::CODE_MAX_LENGTH.' karakter.';
        }
        if (! preg_match('/^[A-Za-z0-9-]+$/', $code)) {
            return 'Format kode sertifikat tidak valid. Kode hanya berisi huruf, angka, dan tanda hubung, contoh LB-'.now()->format('Y').'-AB12C.';
        }
        return null;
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
