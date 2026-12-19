<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// PBI 14, 15, 16 - Format error API v1 yang konsisten: { "message": "...", "errors": { ... } }.
// Dipasang paling luar pada grup route sertifikat, catatan, dan bookmark, sehingga juga
// menyeragamkan 401 (api.basic), 403 (role), 404, 422, 429 (throttle), dan 5xx.
// Exception sudah dilaporkan (report) oleh exception handler sebelum sampai ke sini.
// Catatan: 405 dan 404 untuk URL yang tidak terdaftar terjadi saat pencocokan route, sebelum
// middleware ini berjalan; keduanya hanya dapat diubah lewat exception handler global (bootstrap/app.php).
class FeatureApiErrors
{
    private const DEFAULT_MESSAGES = [
        401 => 'Autentikasi diperlukan. Kirim kredensial API yang valid.',
        403 => 'Anda tidak memiliki hak akses.',
        404 => 'Data tidak ditemukan.',
        422 => 'Data yang dikirim tidak valid.',
        429 => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
    ];

    // Pesan bawaan framework (bahasa Inggris) yang diganti pesan Indonesia.
    private const FRAMEWORK_MESSAGES = [
        '', 'Unauthenticated.', 'Unauthorized', 'This action is unauthorized.', 'Forbidden',
        'Not Found', 'Too Many Attempts.', 'Server Error',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Error dijawab JSON walau klien tidak mengirim header Accept (mis. verifikasi publik dari browser).
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);
        $status = $response->getStatusCode();
        if ($status < 400) {
            return $response;
        }

        $data = $response instanceof JsonResponse ? (array) $response->getData(true) : [];
        $errors = isset($data['errors']) && is_array($data['errors']) ? $data['errors'] : [];
        $message = is_string($data['message'] ?? null) ? $data['message'] : '';

        if ($status === 422 && $errors !== []) {
            // Laravel meringkas "Pesan (and 1 more error)" dalam bahasa Inggris; pakai pesan pertama saja.
            $message = (string) collect($errors)->flatten()->first();
        } elseif ($status === 429) {
            $retryAfter = $response->headers->get('Retry-After');
            $message = 'Terlalu banyak permintaan. Silakan coba lagi'.($retryAfter ? ' dalam '.$retryAfter.' detik.' : ' nanti.');
        } elseif ($status >= 500) {
            // Detail exception (file, trace) tidak dikirim ke klien; sudah tercatat di log.
            $data = [];
            $message = $status === 503 && $message !== '' ? $message : 'Terjadi kesalahan pada server. Silakan coba lagi beberapa saat lagi.';
        } elseif (in_array($message, self::FRAMEWORK_MESSAGES, true) || str_starts_with($message, 'No query results')) {
            $message = self::DEFAULT_MESSAGES[$status] ?? 'Permintaan tidak dapat diproses.';
        }

        unset($data['exception'], $data['file'], $data['line'], $data['trace']);
        $body = ['message' => $message, 'errors' => (object) $errors] + $data;

        $json = new JsonResponse($body, $status);
        foreach ($response->headers->all() as $name => $values) {
            if (strtolower($name) !== 'content-type' && strtolower($name) !== 'content-length') {
                $json->headers->set($name, $values);
            }
        }

        return $json;
    }
}
