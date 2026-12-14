<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CertificateController extends Controller
{
    // PBI 14 - Penerbitan sertifikat oleh admin, pencabutan, Sertifikat Saya,
    // cetak sertifikat, unduh PDF, dan verifikasi publik.

    public function create(Request $request)
    {
        // Pencarian & filter daftar sertifikat; nilai di luar daftar ditolak.
        $filters = $request->validate(
            ['q' => 'nullable|string|max:100', 'status' => 'nullable|in:semua,aktif,dicabut'],
            [
                'q.string' => 'Kata kunci pencarian tidak valid.',
                'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
                'status.in' => 'Filter status tidak valid.',
            ]
        );
        $search = trim((string) ($filters['q'] ?? ''));
        $status = $filters['status'] ?? 'semua';

        $qualified = collect();
        foreach (DB::table('enrollments')->where('status', 'active')->orderByDesc('id')->get() as $enrollment) {
            if ($this->qualificationIssue($enrollment) !== null) continue;
            $qualified->push($this->enrollmentDetail($enrollment));
        }
        $certificates = $this->certificateQuery()
            // Cari berdasarkan nama peserta, nama kursus/bootcamp, atau kode sertifikat.
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('learners.name', 'like', $like)
                        ->orWhere('courses.title', 'like', $like)
                        ->orWhere('bootcamps.title', 'like', $like)
                        ->orWhere('certificates.verification_code', 'like', $like);
                });
            })
            // Dicabut = revoked_at terisi atau status "dicabut" (sama dengan Certificate::isRevoked).
            ->when($status === 'aktif', fn ($query) => $query
                ->whereNull('certificates.revoked_at')
                ->where('certificates.status', '!=', Certificate::STATUS_REVOKED))
            ->when($status === 'dicabut', fn ($query) => $query->where(function ($sub) {
                $sub->whereNotNull('certificates.revoked_at')->orWhere('certificates.status', Certificate::STATUS_REVOKED);
            }))
            ->orderByDesc('certificates.id')
            ->paginate(10)
            ->withQueryString();
        return view('certificates.admin', compact('qualified', 'certificates', 'search', 'status'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            ['enrollment_id' => 'required|integer'],
            [
                'enrollment_id.required' => 'Pilih pendaftaran yang akan diterbitkan sertifikatnya.',
                'enrollment_id.integer' => 'Pendaftaran yang dipilih tidak valid.',
            ]
        );
        // Pendaftaran dikunci selama transaksi agar dua permintaan bersamaan tidak
        // dapat menerbitkan sertifikat aktif ganda untuk pendaftaran yang sama.
        $code = DB::transaction(function () use ($data) {
            $enrollment = DB::table('enrollments')
                ->where('id', $data['enrollment_id'])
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
                Certificate::create([
                    'user_id' => $enrollment->user_id,
                    'program_type' => $enrollment->program_type,
                    'program_id' => $enrollment->program_id,
                    'verification_code' => $code,
                    'qr_path' => $this->storeQr($code),
                    'status' => Certificate::STATUS_ACTIVE,
                    'issued_by' => auth()->id(),
                    'issued_at' => now(),
                ]);
            } catch (Throwable $e) {
                // Transaksi dibatalkan: berkas QR yang baru dibuat ikut dibuang.
                Storage::disk('public')->delete($this->qrPath($code));
                throw $e;
            }
            return $code;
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
        // Pembaruan bersyarat: hanya sertifikat yang belum dicabut yang diubah, sehingga
        // alasan pencabutan pertama tidak dapat ditimpa. Data sertifikat tidak dihapus.
        $updated = Certificate::where('id', $certificate->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now(), 'status' => Certificate::STATUS_REVOKED, 'revocation_reason' => $data['reason']]);
        if ($updated === 0) {
            return back()->withErrors(['reason' => 'Sertifikat '.$certificate->verification_code.' sudah dicabut sebelumnya.']);
        }
        return back()->with('success', 'Sertifikat '.$certificate->verification_code.' telah dicabut.');
    }

    public function updateVisibility(Request $request)
    {
        // Hanya mengatur tampilan sertifikat di profil publik; tidak memengaruhi
        // daftar Sertifikat Saya maupun hasil verifikasi publik.
        $request->validate(['certificates_public' => 'nullable|boolean']);
        $visible = $request->boolean('certificates_public');
        auth()->user()->update(['certificates_public' => $visible]);
        return back()->with('success', $visible
            ? 'Sertifikat Anda kini ditampilkan di profil publik.'
            : 'Sertifikat Anda kini disembunyikan dari profil publik.');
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
        // Kepemilikan divalidasi di backend; ID dibandingkan sebagai integer karena
        // driver database dapat mengembalikan kolom angka sebagai string.
        abort_unless(
            auth()->user()->isAdmin() || (int) $certificate->user_id === (int) auth()->id(),
            403,
            'Anda hanya dapat mencetak sertifikat milik Anda.'
        );
        // Sertifikat lama (sebelum fitur QR) atau yang berkas QR-nya hilang
        // dibuatkan QR kembali, lalu path-nya disimpan.
        if ($certificate->qr_path === null || !Storage::disk('public')->exists($certificate->qr_path)) {
            $certificate->qr_path = $this->storeQr($certificate->verification_code);
            Certificate::where('id', $certificate->id)->update(['qr_path' => $certificate->qr_path]);
        }
        $certificate->verify_url = Certificate::verifyUrl($certificate->verification_code);
        // QR disisipkan sebagai data URI agar selalu ikut tercetak / tersimpan ke PDF,
        // tanpa bergantung pada symlink public/storage.
        $certificate->qr_data_uri = 'data:image/svg+xml;base64,'.base64_encode(Storage::disk('public')->get($certificate->qr_path));
        return view('certificates.print', compact('certificate'));
    }

    public function downloadPdf(int $id)
    {
        // Policy: hanya pemilik atau admin, dan sertifikat yang dicabut tidak dapat diunduh.
        $model = Certificate::findOrFail($id);
        Gate::authorize('download', $model);
        $certificate = $this->certificateQuery()->where('certificates.id', $model->id)->first();
        abort_unless($certificate, 404, 'Sertifikat tidak ditemukan.');
        $certificate->verify_url = Certificate::verifyUrl($certificate->verification_code);
        // QR PNG (ekstensi GD) sebagai data URI: dirender dompdf tanpa imagick
        // dan tanpa mengakses berkas atau URL luar.
        $certificate->qr_png = $this->qrPngDataUri($certificate->verification_code);
        return Pdf::loadView('certificates.pdf', compact('certificate'))
            ->setPaper('a4', 'landscape')
            ->download('Sertifikat-'.$certificate->verification_code.'.pdf');
    }

    public function verify(string $code)
    {
        $certificate = $this->certificateQuery()->where('certificates.verification_code', $code)->first();
        // Collation MySQL umumnya tidak membedakan huruf besar/kecil maupun spasi di akhir;
        // kode harus identik persis dengan data tersimpan agar dianggap terdaftar.
        if ($certificate && !hash_equals($certificate->verification_code, $code)) {
            $certificate = null;
        }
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
            'value' => $enrollment->id,
            'learner' => $learner->name ?? 'Pelajar #'.$enrollment->user_id,
            'email' => $learner->email ?? null,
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
        // QR mengarah ke URL verifikasi publik /certificates/verify/{certificate_code}
        // dan disimpan permanen di disk public (storage/app/public/certificates).
        $svg = (new QRCode(new QROptions(['outputType' => QROutputInterface::MARKUP_SVG, 'outputBase64' => false, 'scale' => 6])))
            ->render(Certificate::verifyUrl($code));
        $path = $this->qrPath($code);
        Storage::disk('public')->put($path, $svg);
        return $path;
    }

    private function qrPngDataUri(string $code): string
    {
        return (new QRCode(new QROptions(['outputType' => QROutputInterface::GDIMAGE_PNG, 'outputBase64' => true, 'scale' => 8])))
            ->render(Certificate::verifyUrl($code));
    }

    private function qrPath(string $code): string
    {
        return 'certificates/'.$code.'.svg';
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
                'certificates.status',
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
