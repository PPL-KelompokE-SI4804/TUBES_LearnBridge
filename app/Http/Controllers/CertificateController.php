<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CertificateController extends Controller
{
    // PBI 14 - Penerbitan sertifikat oleh admin, pencabutan, Sertifikat Saya,
    // cetak sertifikat, dan verifikasi publik.

    public function create()
    {
        $qualified = collect();
        foreach (DB::table('enrollments')->where('status', 'active')->orderByDesc('id')->get() as $enrollment) {
            if ($this->qualificationIssue($enrollment) !== null) continue;
            $qualified->push($this->enrollmentDetail($enrollment));
        }
        $certificates = $this->certificateQuery()->orderByDesc('certificates.id')->get();
        return view('certificates.admin', compact('qualified', 'certificates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            ['enrollment' => 'required|string'],
            ['enrollment.required' => 'Pilih pendaftaran yang akan diterbitkan sertifikatnya.']
        );
        // Nilai dropdown berformat "tipe-program-pelajar"; pemetaan ke enrollment
        // diulang di backend, bukan sekadar mengandalkan filter dropdown.
        abort_unless(preg_match('/^(course|bootcamp)-(\d+)-(\d+)$/', $data['enrollment'], $matches) === 1, 422, 'Pendaftaran tidak valid.');
        // Pendaftaran dikunci selama transaksi agar dua permintaan bersamaan tidak
        // dapat menerbitkan sertifikat aktif ganda untuk pendaftaran yang sama.
        $code = null;
        DB::transaction(function () use ($matches, &$code) {
            $enrollment = DB::table('enrollments')
                ->where('program_type', $matches[1])
                ->where('program_id', (int) $matches[2])
                ->where('user_id', (int) $matches[3])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();
            abort_unless($enrollment, 422, 'Pendaftaran tidak ditemukan atau tidak aktif.');
            // Validasi ulang seluruh persyaratan kelulusan sebelum menerbitkan.
            $issue = $this->qualificationIssue($enrollment);
            abort_unless($issue === null, 422, $issue);

            $code = $this->uniqueCode();
            try {
                $qrPath = $this->storeQr($code);
                Certificate::create([
                    'user_id' => $enrollment->user_id,
                    'program_type' => $enrollment->program_type,
                    'program_id' => $enrollment->program_id,
                    'verification_code' => $code,
                    'qr_path' => $qrPath,
                    'issued_by' => auth()->id(),
                    'issued_at' => now(),
                ]);
            } catch (Throwable $e) {
                // Transaksi dibatalkan: berkas QR yang baru dibuat ikut dibuang.
                Storage::disk('public')->delete('certificates/'.$code.'.svg');
                throw $e;
            }
        });
        return back()->with('success', 'Sertifikat dengan kode '.$code.' berhasil diterbitkan.');
    }

    public function revoke(Request $request, int $id)
    {
        $data = $request->validate(
            ['reason' => 'required|string|max:2000'],
            ['reason.required' => 'Alasan pencabutan wajib diisi.', 'reason.max' => 'Alasan pencabutan maksimal 2000 karakter.']
        );
        $certificate = Certificate::findOrFail($id);
        abort_if($certificate->revoked_at !== null, 422, 'Sertifikat ini sudah dicabut sebelumnya.');
        $certificate->update(['revoked_at' => now(), 'revocation_reason' => $data['reason']]);
        return back()->with('success', 'Sertifikat '.$certificate->verification_code.' telah dicabut.');
    }

    public function myCertificates()
    {
        $certificates = $this->certificateQuery()
            ->where('certificates.user_id', auth()->id())
            ->orderByDesc('certificates.id')
            ->get();
        return view('certificates.index', [
            'certificates' => $certificates,
            'publicVisibility' => auth()->user()->certificates_public,
        ]);
    }

    public function printCertificate(int $id)
    {
        $certificate = $this->certificateQuery()->where('certificates.id', $id)->first();
        abort_unless($certificate, 404, 'Sertifikat tidak ditemukan.');
        abort_unless(auth()->user()->isAdmin() || $certificate->user_id === auth()->id(), 403, 'Anda hanya dapat mencetak sertifikat milik Anda.');
        // Sertifikat yang diterbitkan sebelum fitur QR tersedia diisi QR-nya saat pertama kali dicetak.
        if ($certificate->qr_path === null) {
            $certificate->qr_path = $this->storeQr($certificate->verification_code);
            Certificate::where('id', $certificate->id)->update(['qr_path' => $certificate->qr_path]);
        }
        $certificate->verify_url = url('/certificates/verify/'.$certificate->verification_code);
        return view('certificates.print', compact('certificate'));
    }

    public function verify(string $code)
    {
        $certificate = $this->certificateQuery()->where('certificates.verification_code', $code)->first();
        return view('certificates.verify', ['certificate' => $certificate, 'code' => $code]);
    }

    // Kriteria kelulusan satu pendaftaran: program tayang dari institusi aktif,
    // seluruh materi selesai (material_progress), seluruh kuis lulus (jika ada),
    // dan belum memiliki sertifikat aktif. Mengembalikan null bila memenuhi.
    private function qualificationIssue(object $enrollment): ?string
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
        if ($materialIds->isNotEmpty()) {
            $completed = DB::table('material_progress')
                ->where('user_id', $enrollment->user_id)
                ->whereIn('material_id', $materialIds)
                ->where('completed', true)
                ->count();
            if ($completed < $materialIds->count()) return 'Materi program belum diselesaikan seluruhnya.';
        }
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

    private function enrollmentDetail(object $enrollment): array
    {
        $table = $enrollment->program_type === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($table)
            ->join('institutions', 'institutions.id', '=', $table.'.institution_id')
            ->where($table.'.id', $enrollment->program_id)
            ->select($table.'.title', 'institutions.name as institution_name')
            ->first();
        $learner = DB::table('users')->where('id', $enrollment->user_id)->first();
        return [
            'value' => $enrollment->program_type.'-'.$enrollment->program_id.'-'.$enrollment->user_id,
            'learner' => $learner->name ?? 'Pelajar #'.$enrollment->user_id,
            'program' => $program->title ?? '-',
            'institution' => $program->institution_name ?? '-',
            'type' => $enrollment->program_type,
            'enrolled_at' => $enrollment->enrolled_at,
        ];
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

    private function storeQr(string $code): string
    {
        $verifyUrl = url('/certificates/verify/'.$code);
        $svg = (new QRCode(new QROptions(['outputType' => QROutputInterface::MARKUP_SVG, 'outputBase64' => false, 'scale' => 6])))->render($verifyUrl);
        $path = 'certificates/'.$code.'.svg';
        Storage::disk('public')->put($path, $svg);
        return $path;
    }

    private function certificateQuery()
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
                'certificates.program_type',
                'certificates.issued_at',
                'certificates.revoked_at',
                'certificates.revocation_reason',
                'learners.name as learner_name',
                'institutions.name as institution_name',
                DB::raw('COALESCE(courses.title, bootcamps.title) as program_title')
            );
    }
}
