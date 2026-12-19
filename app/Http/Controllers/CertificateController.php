<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FeatureErrorPages;
use App\Models\Certificate;
use App\Services\CertificateService;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CertificateController extends Controller
{
    // PBI 14 - Penerbitan sertifikat oleh admin, pencabutan, Sertifikat Saya,
    // cetak sertifikat, unduh PDF, dan verifikasi publik.
    use FeatureErrorPages;

    public function __construct(private CertificateService $certificates)
    {
    }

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
            if ($this->certificates->qualificationIssue($enrollment) !== null) continue;
            $qualified->push($this->enrollmentDetail($enrollment));
        }
        $certificates = $this->certificates->detailQuery()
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
        // Persyaratan divalidasi ulang dan dikunci di CertificateService (dipakai juga oleh API).
        try {
            $code = $this->certificates->issue((int) $data['enrollment_id'], auth()->id())->verification_code;
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            // Gagal membuat QR / menyimpan berkas / menulis database: transaksi sudah dibatalkan.
            report($e);
            return back()->withInput()->withErrors([
                'enrollment_id' => 'Sertifikat gagal diterbitkan karena kendala sistem (pembuatan QR Code atau penyimpanan data). Tidak ada sertifikat yang dibuat. Silakan coba lagi.',
            ]);
        }
        return back()->with('success', 'Sertifikat dengan kode '.$code.' berhasil diterbitkan.');
    }

    public function revoke(Request $request, int $id)
    {
        $data = $request->validate(
            ['reason' => 'required|string|max:2000'],
            [
                'reason.required' => 'Alasan pencabutan wajib diisi.',
                'reason.string' => 'Alasan pencabutan harus berupa teks.',
                'reason.max' => 'Alasan pencabutan maksimal 2000 karakter.',
            ]
        );
        $certificate = Certificate::find($id);
        $this->failUnless($certificate, 404, 'Sertifikat yang akan dicabut tidak ditemukan. Mungkin data sudah tidak tersedia.');
        // Pencabutan bersyarat (tidak bisa dua kali) ada di CertificateService.
        if (! $this->certificates->revoke($certificate, $data['reason'])) {
            return back()->withInput()->withErrors(['reason' => 'Sertifikat '.$certificate->verification_code.' sudah dicabut sebelumnya.']);
        }
        return back()->with('success', 'Sertifikat '.$certificate->verification_code.' telah dicabut.');
    }

    public function updateVisibility(Request $request)
    {
        // Hanya mengatur tampilan sertifikat di profil publik; tidak memengaruhi
        // daftar Sertifikat Saya maupun hasil verifikasi publik.
        $request->validate(['certificates_public' => 'nullable|boolean'], [
            'certificates_public.boolean' => 'Pilihan tampilan sertifikat di profil publik tidak valid.',
        ]);
        $visible = $request->boolean('certificates_public');
        auth()->user()->update(['certificates_public' => $visible]);
        return back()->with('success', $visible
            ? 'Sertifikat Anda kini ditampilkan di profil publik.'
            : 'Sertifikat Anda kini disembunyikan dari profil publik.');
    }

    public function myCertificates()
    {
        $certificates = $this->certificates->detailQuery()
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
        $certificate = $this->certificates->detailQuery()->where('certificates.id', $id)->first();
        $this->failUnless($certificate, 404, 'Sertifikat tidak ditemukan.');
        // Kepemilikan divalidasi di backend; ID dibandingkan sebagai integer karena
        // driver database dapat mengembalikan kolom angka sebagai string.
        $this->failUnless(
            auth()->user()->isAdmin() || (int) $certificate->user_id === (int) auth()->id(),
            403,
            'Anda hanya dapat mencetak sertifikat milik Anda.'
        );
        try {
            // Sertifikat lama (sebelum fitur QR) atau yang berkas QR-nya hilang
            // dibuatkan QR kembali, lalu path-nya disimpan.
            if ($certificate->qr_path === null || !Storage::disk('public')->exists($certificate->qr_path)) {
                $certificate->qr_path = $this->certificates->storeQr($certificate->verification_code);
                Certificate::where('id', $certificate->id)->update(['qr_path' => $certificate->qr_path]);
            }
            // QR disisipkan sebagai data URI agar selalu ikut tercetak / tersimpan ke PDF,
            // tanpa bergantung pada symlink public/storage.
            $svg = Storage::disk('public')->get($certificate->qr_path);
            if ($svg === null) {
                throw new \RuntimeException('Berkas QR Code '.$certificate->qr_path.' tidak dapat dibaca.');
            }
        } catch (Throwable $e) {
            report($e);
            return redirect($this->certificateHome())->withErrors([
                'sertifikat' => 'Halaman cetak sertifikat '.$certificate->verification_code.' gagal disiapkan karena QR Code tidak dapat dibuat. Silakan coba lagi.',
            ]);
        }
        $certificate->verify_url = Certificate::verifyUrl($certificate->verification_code);
        $certificate->qr_data_uri = 'data:image/svg+xml;base64,'.base64_encode($svg);
        return view('certificates.print', compact('certificate'));
    }

    public function downloadPdf(int $id)
    {
        // Policy: hanya pemilik atau admin, dan sertifikat yang dicabut tidak dapat diunduh.
        $model = Certificate::find($id);
        $this->failUnless($model, 404, 'Sertifikat tidak ditemukan.');
        $decision = Gate::inspect('download', $model);
        $this->failUnless($decision->allowed(), 403, $decision->message() ?: 'Anda tidak dapat mengunduh sertifikat ini.');
        $certificate = $this->certificates->detailQuery()->where('certificates.id', $model->id)->first();
        $this->failUnless($certificate, 404, 'Data sertifikat tidak lengkap sehingga tidak dapat diunduh.');
        $certificate->verify_url = Certificate::verifyUrl($certificate->verification_code);
        try {
            // QR PNG (ekstensi GD) sebagai data URI: dirender dompdf tanpa imagick
            // dan tanpa mengakses berkas atau URL luar.
            $certificate->qr_png = $this->qrPngDataUri($certificate->verification_code);
            return Pdf::loadView('certificates.pdf', compact('certificate'))
                ->setPaper('a4', 'landscape')
                ->download('Sertifikat-'.$certificate->verification_code.'.pdf');
        } catch (Throwable $e) {
            report($e);
            return redirect($this->certificateHome())->withErrors([
                'sertifikat' => 'Sertifikat PDF '.$certificate->verification_code.' gagal dibuat. Silakan coba lagi beberapa saat lagi atau gunakan menu Cetak.',
            ]);
        }
    }

    // GET /certificates/verify?code=...: form verifikasi tanpa JavaScript, juga untuk kode kosong.
    public function verifyForm(Request $request)
    {
        if (! $request->has('code')) {
            return view('certificates.verify', ['certificate' => null, 'code' => null, 'formatError' => null]);
        }
        $code = trim((string) $request->query('code'));
        if (($issue = Certificate::codeFormatIssue($code)) !== null) {
            return response()->view('certificates.verify', ['certificate' => null, 'code' => $code, 'formatError' => $issue], 422);
        }
        return redirect('/certificates/verify/'.rawurlencode($code));
    }

    public function verify(string $code)
    {
        // Kode kosong/terlalu panjang/berkarakter tidak sah dijawab pesan khusus tanpa query database.
        if (($issue = Certificate::codeFormatIssue($code)) !== null) {
            return response()->view('certificates.verify', ['certificate' => null, 'code' => $code, 'formatError' => $issue], 422);
        }
        $certificate = $this->certificates->detailQuery()->where('certificates.verification_code', $code)->first();
        // Collation MySQL umumnya tidak membedakan huruf besar/kecil maupun spasi di akhir;
        // kode harus identik persis dengan data tersimpan agar dianggap terdaftar.
        if ($certificate && !hash_equals($certificate->verification_code, $code)) {
            $certificate = null;
        }
        return view('certificates.verify', ['certificate' => $certificate, 'code' => $code, 'formatError' => null]);
    }

    // Halaman tujuan bila berkas sertifikat gagal dibuat; tidak memakai back() agar tidak berputar
    // kembali ke URL unduhan yang sama.
    private function certificateHome(): string
    {
        return auth()->user()->isAdmin() ? '/admin/sertifikat' : '/sertifikat-saya';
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

    private function qrPngDataUri(string $code): string
    {
        return (new QRCode(new QROptions(['outputType' => QROutputInterface::GDIMAGE_PNG, 'outputBase64' => true, 'scale' => 8])))
            ->render(Certificate::verifyUrl($code));
    }

}
