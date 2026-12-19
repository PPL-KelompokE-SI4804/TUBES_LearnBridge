<?php

namespace App\Services;

use App\Models\Certificate;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

// PBI 14 - Aturan penerbitan & pencabutan sertifikat yang dipakai bersama
// oleh halaman web admin dan API v1, agar keduanya tidak pernah berbeda.
class CertificateService
{
    // Menerbitkan sertifikat untuk satu pendaftaran. Persyaratan divalidasi ulang di backend.
    // Melempar ValidationException (field enrollment_id) bila tidak memenuhi syarat.
    public function issue(int $enrollmentId, ?int $issuedBy): Certificate
    {
        // Pendaftaran dikunci selama transaksi agar dua permintaan bersamaan tidak
        // dapat menerbitkan sertifikat aktif ganda untuk pendaftaran yang sama.
        return DB::transaction(function () use ($enrollmentId, $issuedBy) {
            $enrollment = DB::table('enrollments')
                ->where('id', $enrollmentId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();
            if (!$enrollment) {
                throw ValidationException::withMessages(['enrollment_id' => 'Pendaftaran tidak ditemukan atau tidak aktif.']);
            }
            // Validasi ulang seluruh persyaratan kelulusan di backend; filter dropdown
            // tidak dijadikan satu-satunya pengaman.
            $issue = $this->qualificationIssue($enrollment);
            if ($issue !== null) {
                throw ValidationException::withMessages(['enrollment_id' => 'Sertifikat tidak dapat diterbitkan: '.$issue]);
            }

            $code = $this->uniqueCode();
            try {
                // Sertifikat terhubung ke pelajar dan program dari pendaftaran terpilih;
                // pasangan (user_id, program_type, program_id) unik pada tabel enrollments.
                return Certificate::create([
                    'user_id' => $enrollment->user_id,
                    'program_type' => $enrollment->program_type,
                    'program_id' => $enrollment->program_id,
                    'verification_code' => $code,
                    'qr_path' => $this->storeQr($code),
                    'status' => Certificate::STATUS_ACTIVE,
                    'issued_by' => $issuedBy,
                    'issued_at' => now(),
                ]);
            } catch (Throwable $e) {
                // Transaksi dibatalkan: berkas QR yang baru dibuat ikut dibuang.
                Storage::disk('public')->delete($this->qrPath($code));
                throw $e;
            }
        });
    }

    // Pembaruan bersyarat: hanya sertifikat yang belum dicabut yang diubah, sehingga
    // alasan pencabutan pertama tidak dapat ditimpa. Data sertifikat tidak dihapus.
    // Mengembalikan false bila sertifikat sudah dicabut sebelumnya.
    public function revoke(Certificate $certificate, string $reason): bool
    {
        return Certificate::where('id', $certificate->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now(), 'status' => Certificate::STATUS_REVOKED, 'revocation_reason' => $reason]) > 0;
    }

    // Kriteria kelulusan satu pendaftaran: program tayang dari institusi aktif,
    // seluruh materi selesai (material_progress), seluruh kuis lulus (jika ada),
    // dan belum memiliki sertifikat aktif. Mengembalikan null bila memenuhi.
    public function qualificationIssue(object $enrollment): ?string
    {
        $table = $enrollment->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($table)
            ->whereIn('institution_id', DB::table('institutions')->where('is_active', true)->select('id'))
            ->where('id', $enrollment->program_id)
            ->where('status', 'published')
            ->first();
        if (!$program) return 'Program tidak tayang atau institusi tidak aktif.';
        $materialIds = DB::table('materials')
            ->where('program_type', $enrollment->program_type)
            ->where('program_id', $enrollment->program_id)
            ->pluck('id');
        // Program tanpa materi tidak memiliki bukti penyelesaian sehingga belum memenuhi syarat.
        if ($materialIds->isEmpty()) return 'Program belum memiliki materi.';
        // Setiap materi program harus tercatat selesai oleh pelajar pemilik pendaftaran.
        $completed = DB::table('material_progress')
            ->where('user_id', $enrollment->user_id)
            ->whereIn('material_id', $materialIds)
            ->where('completed', true)
            ->distinct()
            ->count('material_id');
        if ($completed < $materialIds->count()) return 'Materi program belum diselesaikan seluruhnya.';
        foreach (DB::table('quizzes')->whereIn('material_id', $materialIds)->get() as $quiz) {
            $best = (int) DB::table('quiz_attempts')->where('quiz_id', $quiz->id)->where('user_id', $enrollment->user_id)->max('score');
            if ($best < $quiz->passing_score) return 'Kuis "'.$quiz->title.'" belum lulus.';
        }
        $activeCertificate = DB::table('certificates')
            ->where('user_id', $enrollment->user_id)
            ->where('program_type', $enrollment->program_type)
            ->where('program_id', $enrollment->program_id)
            ->whereNull('revoked_at')
            ->exists();
        if ($activeCertificate) return 'Sertifikat aktif untuk pendaftaran ini sudah ada.';
        return null;
    }

    // Sertifikat beserta nama pelajar, program, dan institusi.
    public function detailQuery()
    {
        return DB::table('certificates')
            ->join('users as learners', 'learners.id', '=', 'certificates.user_id')
            ->leftJoin('courses', function ($join) {
                $join->on('courses.id', '=', 'certificates.program_id')->where('certificates.program_type', 'course');
            })
            ->leftJoin('bootcamps', function ($join) {
                $join->on('bootcamps.id', '=', 'certificates.program_id')->where('certificates.program_type', 'bootcamp');
            })
            ->leftJoin('institutions', function ($join) {
                $join->on('institutions.id', '=', 'courses.institution_id')->orOn('institutions.id', '=', 'bootcamps.institution_id');
            })
            ->select(
                'certificates.id',
                'certificates.user_id',
                'certificates.verification_code',
                'certificates.qr_path',
                'certificates.status',
                'certificates.program_type',
                'certificates.program_id',
                'certificates.issued_by',
                'certificates.issued_at',
                'certificates.revoked_at',
                'certificates.revocation_reason',
                'learners.name as learner_name',
                'learners.email as learner_email',
                'institutions.name as institution_name',
                DB::raw('COALESCE(courses.title, bootcamps.title) as program_title')
            );
    }

    public function storeQr(string $code): string
    {
        // QR mengarah ke URL verifikasi publik /certificates/verify/{certificate_code}
        // dan disimpan permanen di disk public (storage/app/public/certificates).
        $svg = (new QRCode(new QROptions(['outputType' => QROutputInterface::MARKUP_SVG, 'outputBase64' => false, 'scale' => 6])))
            ->render(Certificate::verifyUrl($code));
        $path = $this->qrPath($code);
        // put() mengembalikan false (tanpa exception) bila disk gagal ditulis; jangan sampai
        // qr_path tersimpan padahal berkasnya tidak ada.
        if (! Storage::disk('public')->put($path, $svg)) {
            throw new RuntimeException('Berkas QR Code sertifikat '.$code.' gagal disimpan.');
        }
        return $path;
    }

    private function uniqueCode(): string
    {
        // Tahun pada kode mengikuti tahun penerbitan; unik terhadap seluruh
        // sertifikat, termasuk yang sudah dicabut.
        do {
            $code = 'LB-'.now()->format('Y').'-'.Str::upper(Str::random(5));
        } while (DB::table('certificates')->where('verification_code', $code)->exists());
        return $code;
    }

    private function qrPath(string $code): string
    {
        return 'certificates/'.$code.'.svg';
    }
}
