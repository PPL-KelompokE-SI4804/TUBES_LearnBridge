<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

// PBI 14 - API penerbitan, daftar, pencabutan, dan verifikasi sertifikat.
// Tidak ada update/delete: koreksi dilakukan lewat pencabutan lalu penerbitan ulang.
class CertificateApiController extends Controller
{
    public function __construct(private CertificateService $certificates)
    {
    }

    // POST /admin/certificates
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['enrollment_id' => 'required|integer'], [
            'enrollment_id.required' => 'enrollment_id wajib diisi.',
            'enrollment_id.integer' => 'enrollment_id harus berupa angka.',
        ]);
        if (! DB::table('enrollments')->where('id', $data['enrollment_id'])->exists()) {
            return response()->json(['message' => 'Pendaftaran tidak ditemukan.'], 404);
        }

        // Syarat kelulusan & pencegahan sertifikat ganda divalidasi ulang di service (422 bila gagal).
        try {
            $certificate = $this->certificates->issue((int) $data['enrollment_id'], $request->user()->id);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            // Gagal membuat QR / menyimpan berkas / menulis database: transaksi sudah dibatalkan.
            report($e);
            return response()->json([
                'message' => 'Sertifikat gagal diterbitkan karena kendala sistem. Tidak ada sertifikat yang dibuat. Silakan coba lagi.',
                'errors' => (object) [],
            ], 503);
        }

        return response()->json([
            'message' => 'Sertifikat berhasil diterbitkan.',
            'data' => $this->serialize($this->find($certificate->id), true),
        ], 201);
    }

    // GET /admin/certificates
    public function indexForAdmin(Request $request): JsonResponse
    {
        $filters = $request->validate(['status' => 'nullable|in:aktif,dicabut'], [
            'status.in' => 'Filter status hanya boleh aktif atau dicabut.',
        ]);
        $certificates = $this->certificates->detailQuery()
            ->when(($filters['status'] ?? null) === 'aktif', fn ($query) => $query
                ->whereNull('certificates.revoked_at')
                ->where('certificates.status', '!=', Certificate::STATUS_REVOKED))
            ->when(($filters['status'] ?? null) === 'dicabut', fn ($query) => $query->where(function ($sub) {
                $sub->whereNotNull('certificates.revoked_at')->orWhere('certificates.status', Certificate::STATUS_REVOKED);
            }))
            ->orderByDesc('certificates.id')
            ->get();

        return response()->json(['data' => $certificates->map(fn ($row) => $this->serialize($row, true))->values()]);
    }

    // GET /admin/certificates/{id}
    public function showForAdmin(int $id): JsonResponse
    {
        $certificate = $this->find($id);
        if (! $certificate) {
            return response()->json(['message' => 'Sertifikat tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $this->serialize($certificate, true)]);
    }

    // GET /users/me/certificates
    public function indexMine(Request $request): JsonResponse
    {
        $certificates = $this->certificates->detailQuery()
            ->where('certificates.user_id', $request->user()->id)
            ->orderByDesc('certificates.id')
            ->get();

        return response()->json(['data' => $certificates->map(fn ($row) => $this->serialize($row, false))->values()]);
    }

    // POST /admin/certificates/{id}/revoke
    public function revoke(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['reason' => 'required|string|max:2000'], [
            'reason.required' => 'Alasan pencabutan wajib diisi.',
            'reason.string' => 'Alasan pencabutan harus berupa teks.',
            'reason.max' => 'Alasan pencabutan maksimal 2000 karakter.',
        ]);
        $certificate = Certificate::find($id);
        if (! $certificate) {
            return response()->json(['message' => 'Sertifikat tidak ditemukan.'], 404);
        }
        if (! $this->certificates->revoke($certificate, $data['reason'])) {
            $message = 'Sertifikat '.$certificate->verification_code.' sudah dicabut sebelumnya.';
            return response()->json(['message' => $message, 'errors' => ['reason' => [$message]]], 422);
        }

        return response()->json([
            'message' => 'Sertifikat '.$certificate->verification_code.' telah dicabut.',
            'data' => $this->serialize($this->find($certificate->id), true),
        ]);
    }

    // GET /certificates/verify (tanpa kode)
    public function verifyWithoutCode(): JsonResponse
    {
        return $this->invalidCode('');
    }

    // GET /certificates/verify/{verificationCode} (publik, tanpa autentikasi)
    public function verify(string $verificationCode): JsonResponse
    {
        if (Certificate::codeFormatIssue($verificationCode) !== null) {
            return $this->invalidCode($verificationCode);
        }
        $certificate = $this->certificates->detailQuery()
            ->where('certificates.verification_code', $verificationCode)
            ->first();
        // Kode harus identik persis (collation MySQL tidak membedakan huruf besar/kecil).
        if (! $certificate || ! hash_equals($certificate->verification_code, $verificationCode)) {
            return response()->json([
                'message' => 'Sertifikat dengan kode tersebut tidak ditemukan.',
                'data' => ['status' => 'not_found', 'verification_code' => $verificationCode],
            ], 404);
        }

        $revoked = $this->isRevoked($certificate);

        // Hanya data yang memang dicetak pada sertifikat; email & ID pengguna tidak dibuka.
        return response()->json([
            'message' => $revoked ? 'Sertifikat telah dicabut dan tidak lagi valid.' : 'Sertifikat valid.',
            'data' => [
                'status' => $revoked ? 'revoked' : 'valid',
                'verification_code' => $certificate->verification_code,
                'learner_name' => $certificate->learner_name,
                'program' => ['type' => $certificate->program_type, 'title' => $certificate->program_title],
                'institution' => $certificate->institution_name,
                'issued_at' => $this->iso($certificate->issued_at),
                'revoked_at' => $revoked ? $this->iso($certificate->revoked_at) : null,
                'revocation_reason' => $revoked ? $certificate->revocation_reason : null,
            ],
        ]);
    }

    private function invalidCode(string $code): JsonResponse
    {
        $message = Certificate::codeFormatIssue($code);
        return response()->json(['message' => $message, 'errors' => ['verification_code' => [$message]]], 422);
    }

    private function find(int $id): ?object
    {
        return $this->certificates->detailQuery()->where('certificates.id', $id)->first();
    }

    private function isRevoked(object $certificate): bool
    {
        return $certificate->revoked_at !== null || $certificate->status === Certificate::STATUS_REVOKED;
    }

    private function serialize(object $certificate, bool $forAdmin): array
    {
        $revoked = $this->isRevoked($certificate);
        $data = [
            'id' => (int) $certificate->id,
            'verification_code' => $certificate->verification_code,
            'status' => $revoked ? Certificate::STATUS_REVOKED : Certificate::STATUS_ACTIVE,
            'is_revoked' => $revoked,
            'program' => [
                'type' => $certificate->program_type,
                'id' => (int) $certificate->program_id,
                'title' => $certificate->program_title,
            ],
            'institution' => $certificate->institution_name,
            'issued_at' => $this->iso($certificate->issued_at),
            'revoked_at' => $this->iso($certificate->revoked_at),
            'revocation_reason' => $certificate->revocation_reason,
            'verify_url' => Certificate::verifyUrl($certificate->verification_code),
        ];
        if ($forAdmin) {
            $data['learner'] = [
                'id' => (int) $certificate->user_id,
                'name' => $certificate->learner_name,
                'email' => $certificate->learner_email,
            ];
            $data['issued_by'] = $certificate->issued_by !== null ? (int) $certificate->issued_by : null;
        }

        return $data;
    }

    private function iso($value): ?string
    {
        return $value ? Carbon::parse($value)->toISOString() : null;
    }
}
