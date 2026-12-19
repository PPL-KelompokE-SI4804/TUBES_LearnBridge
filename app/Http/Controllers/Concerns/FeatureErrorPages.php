<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Exceptions\HttpResponseException;

// PBI 14, 15, 16 - Halaman 403/404 berbahasa Indonesia untuk fitur sertifikat, catatan, dan bookmark.
// Halaman error bawaan Laravel untuk 404 selalu menampilkan "Not Found" tanpa pesan, sehingga
// fitur ini merender halaman sendiri dengan status HTTP yang tetap benar.
trait FeatureErrorPages
{
    protected function failWith(int $status, string $message): never
    {
        // Klien yang meminta JSON (fetch/AJAX) mendapat format { message, errors } yang sama dengan API v1.
        if (request()->expectsJson()) {
            throw new HttpResponseException(response()->json(['message' => $message, 'errors' => (object) []], $status));
        }
        throw new HttpResponseException(response()->view('errors.fitur', [
            'status' => $status,
            'message' => $message,
        ], $status));
    }

    protected function failUnless(mixed $condition, int $status, string $message): void
    {
        if (! $condition) {
            $this->failWith($status, $message);
        }
    }
}
