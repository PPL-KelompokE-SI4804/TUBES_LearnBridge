<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Berkas QR hasil pengujian tidak boleh menulis ke storage aplikasi sungguhan.
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function setupProgram(bool $withQuiz = true, int $materials = 1, string $status = 'published'): array
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi Uji', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Uji', 'status' => $status,
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialIds = [];
        for ($index = 1; $index <= $materials; $index++) {
            $materialIds[] = DB::table('materials')->insertGetId([
                'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi '.$index,
                'position' => $index, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $quizId = null;
        if ($withQuiz) {
            $quizId = DB::table('quizzes')->insertGetId([
                'material_id' => end($materialIds), 'title' => 'Kuis Uji', 'passing_score' => 70,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        return [$institutionId, $courseId, $materialIds, $quizId];
    }

    private function enrollLearner(int $courseId, array $attributes = []): User
    {
        $learner = User::factory()->create(['role' => 'pelajar'] + $attributes);
        DB::table('enrollments')->insert([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return $learner;
    }

    private function completeMaterials(User $learner, array $materialIds): void
    {
        foreach ($materialIds as $materialId) {
            DB::table('material_progress')->insert([
                'user_id' => $learner->id, 'material_id' => $materialId,
                'completed' => true, 'percent' => 100,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    private function passQuiz(User $learner, int $quizId, int $score = 80): void
    {
        DB::table('quiz_attempts')->insert([
            'quiz_id' => $quizId, 'user_id' => $learner->id, 'score' => $score,
            'answers' => json_encode([]), 'submitted_at' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function issueCertificate(User $learner, string $programType, int $programId, string $code = 'LB-TEST-AAA11'): int
    {
        return DB::table('certificates')->insertGetId([
            'user_id' => $learner->id, 'program_type' => $programType, 'program_id' => $programId,
            'verification_code' => $code, 'qr_path' => 'certificates/'.$code.'.svg',
            'issued_by' => $this->admin()->id, 'issued_at' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function enrollmentId(User $learner, int $courseId): int
    {
        return (int) DB::table('enrollments')
            ->where('user_id', $learner->id)->where('program_type', 'course')->where('program_id', $courseId)
            ->value('id');
    }

    public function test_dropdown_hanya_menampilkan_enrollment_memenuhi_syarat(): void
    {
        [, $courseId, $materialIds, $quizId] = $this->setupProgram(withQuiz: true);
        $learner = $this->enrollLearner($courseId, ['name' => 'Pelajar Uji']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/sertifikat')->assertOk()->assertDontSee('Pelajar Uji');

        $this->completeMaterials($learner, $materialIds);
        $this->actingAs($admin)->get('/admin/sertifikat')->assertDontSee('Pelajar Uji');

        $this->passQuiz($learner, $quizId);
        $this->actingAs($admin)->get('/admin/sertifikat')
            ->assertOk()
            ->assertSee('Pelajar Uji')
            ->assertSee('Kursus Uji');
    }

    public function test_kursus_tanpa_kuis_memenuhi_syarat_setelah_seluruh_materi_selesai(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false, materials: 2);
        $learner = $this->enrollLearner($courseId, ['name' => 'Pelajar Uji']);
        $admin = $this->admin();

        $this->completeMaterials($learner, [$materialIds[0]]);
        $this->actingAs($admin)->get('/admin/sertifikat')->assertDontSee('Pelajar Uji');

        $this->completeMaterials($learner, [$materialIds[1]]);
        $this->actingAs($admin)->get('/admin/sertifikat')
            ->assertOk()
            ->assertSee('Pelajar Uji');
    }

    public function test_enrollment_dengan_sertifikat_aktif_tidak_muncul(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false);
        // Nama + kursus hanya muncul bersamaan pada opsi dropdown yang memenuhi syarat.
        $learner = $this->enrollLearner($courseId, ['name' => 'Pelajar Terkunci']);
        $this->completeMaterials($learner, $materialIds);
        $certificateId = $this->issueCertificate($learner, 'course', $courseId);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/sertifikat')->assertDontSee('Pelajar Terkunci — Kursus Uji');

        DB::table('certificates')->where('id', $certificateId)->update(['revoked_at' => now(), 'revocation_reason' => 'Ditarik']);
        $this->actingAs($admin)->get('/admin/sertifikat')->assertSee('Pelajar Terkunci — Kursus Uji');
    }

    public function test_admin_dapat_menerbitkan_sertifikat_dengan_kode_dan_qr(): void
    {
        [, $courseId, $materialIds, $quizId] = $this->setupProgram(withQuiz: true);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);
        $this->passQuiz($learner, $quizId);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])
            ->assertRedirect();

        $certificate = DB::table('certificates')->where('user_id', $learner->id)->first();
        $this->assertNotNull($certificate);
        $this->assertMatchesRegularExpression('/^LB-\d{4}-[A-Z0-9]{5}$/', $certificate->verification_code);
        $this->assertSame((string) now()->format('Y'), substr($certificate->verification_code, 3, 4));
        $this->assertSame($admin->id, $certificate->issued_by);
        $this->assertNotNull($certificate->qr_path);
        Storage::disk('public')->assertExists($certificate->qr_path);
        // QR disimpan sebagai SVG modul; kebenaran rute verifikasi diuji pada halaman verifikasi publik.
        $this->assertStringContainsString('<svg', Storage::disk('public')->get($certificate->qr_path));
    }

    public function test_backend_menolak_penerbitan_yang_belum_memenuhi_syarat(): void
    {
        [, $courseId, $materialIds, $quizId] = $this->setupProgram(withQuiz: true);
        $admin = $this->admin();

        // Materi belum selesai.
        $pelajarMateri = $this->enrollLearner($courseId);
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($pelajarMateri, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 0);

        // Materi selesai tetapi kuis belum lulus.
        $pelajarKuis = $this->enrollLearner($courseId);
        $this->completeMaterials($pelajarKuis, $materialIds);
        $this->passQuiz($pelajarKuis, $quizId, 50);
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($pelajarKuis, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 0);

        // Sudah memiliki sertifikat aktif.
        $pelajarAktif = $this->enrollLearner($courseId);
        $this->completeMaterials($pelajarAktif, $materialIds);
        $this->passQuiz($pelajarAktif, $quizId);
        $this->issueCertificate($pelajarAktif, 'course', $courseId);
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($pelajarAktif, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 1);
    }

    public function test_admin_dapat_mencabut_sertifikat_dengan_alasan(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-REV01');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => 999999])->assertSessionHasErrors('enrollment_id');

        $this->actingAs($admin)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Pelanggaran akademik'])
            ->assertRedirect();
        $certificate = DB::table('certificates')->where('id', $certificateId)->first();
        $this->assertNotNull($certificate->revoked_at);
        $this->assertSame('Pelanggaran akademik', $certificate->revocation_reason);
        $this->assertSame('LB-TEST-REV01', $certificate->verification_code);

        // Sertifikat yang sudah dicabut tidak dapat dicabut lagi.
        $this->actingAs($admin)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Ulang'])->assertSessionHasErrors('reason');
    }

    public function test_alasan_pencabutan_wajib_diisi(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-REV02');
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => ''])
            ->assertRedirect()
            ->assertSessionHasErrors('reason');
        $this->assertNull(DB::table('certificates')->where('id', $certificateId)->value('revoked_at'));
    }

    public function test_hanya_admin_yang_dapat_menerbitkan_dan_mencabut(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-REV03');
        $institutionUser = User::factory()->create(['role' => 'institusi']);

        $this->actingAs($learner)->get('/admin/sertifikat')->assertForbidden();
        $this->actingAs($learner)->post('/admin/sertifikat', ['enrollment_id' => 999999])->assertForbidden();
        $this->actingAs($learner)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Paksa'])->assertForbidden();
        $this->actingAs($institutionUser)->post('/admin/sertifikat', ['enrollment_id' => 999999])->assertForbidden();
        $this->assertNull(DB::table('certificates')->where('id', $certificateId)->value('revoked_at'));
        // Hentikan sesi login sebelumnya agar pengujian berikut benar-benar sebagai tamu.
        auth()->logout();
        $this->get('/admin/sertifikat')->assertRedirect('/login');
    }

    public function test_pelajar_hanya_melihat_sertifikat_miliknya(): void
    {
        $learnerA = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar A']);
        $learnerB = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar B']);
        $certificateA = $this->issueCertificate($learnerA, 'course', 1, 'LB-TEST-AAA01');
        $certificateB = $this->issueCertificate($learnerB, 'course', 1, 'LB-TEST-AAA02');

        $this->actingAs($learnerA)->get('/sertifikat-saya')
            ->assertOk()
            ->assertSee('LB-TEST-AAA01')
            ->assertDontSee('LB-TEST-AAA02');

        $this->actingAs($learnerA)->get("/sertifikat/{$certificateB}/cetak")->assertForbidden();
    }

    public function test_halaman_cetak_menampilkan_informasi_lengkap(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Uji']);
        $certificateId = $this->issueCertificate($learner, 'course', 1, 'LB-TEST-PRINT');
        Storage::disk('public')->put('certificates/LB-TEST-PRINT.svg', '<svg>qr-test</svg>');
        DB::table('institutions')->insert([
            'id' => 1, 'user_id' => User::factory()->create(['role' => 'institusi'])->id,
            'name' => 'Institusi Uji', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('courses')->insert([
            'id' => 1, 'institution_id' => 1, 'title' => 'Kursus Uji', 'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($learner)->get("/sertifikat/{$certificateId}/cetak")
            ->assertOk()
            ->assertSee('Pelajar Uji')
            ->assertSee('Kursus Uji')
            ->assertSee('Institusi Uji')
            ->assertSee('LB-TEST-PRINT')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('data:image/svg+xml;base64,'.base64_encode('<svg>qr-test</svg>'), false);

        $this->actingAs($this->admin())->get("/sertifikat/{$certificateId}/cetak")->assertOk();
    }

    public function test_verifikasi_publik_membedakan_tiga_status(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Uji']);
        $certificateId = $this->issueCertificate($learner, 'course', 1, 'LB-TEST-VERIF');
        DB::table('institutions')->insert([
            'id' => 1, 'user_id' => User::factory()->create(['role' => 'institusi'])->id,
            'name' => 'Institusi Uji', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('courses')->insert([
            'id' => 1, 'institution_id' => 1, 'title' => 'Kursus Uji', 'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Status valid, tanpa login.
        $this->get('/certificates/verify/LB-TEST-VERIF')
            ->assertOk()
            ->assertSee('Valid / Terbit')
            ->assertSee('Pelajar Uji')
            ->assertSee('Kursus Uji')
            ->assertSee('Institusi Uji');

        // URL verifikasi lama tetap berfungsi.
        $this->get('/sertifikat/verifikasi/LB-TEST-VERIF')->assertOk()->assertSee('Valid / Terbit');

        // Status dicabut beserta alasannya.
        DB::table('certificates')->where('id', $certificateId)->update(['revoked_at' => now(), 'revocation_reason' => 'Pelanggaran akademik']);
        $this->get('/certificates/verify/LB-TEST-VERIF')
            ->assertOk()
            ->assertSee('Dicabut')
            ->assertSee('Pelanggaran akademik')
            ->assertSee('Pelajar Uji');

        // Kode tidak dikenal.
        $this->get('/certificates/verify/LB-99999-XXXXX')->assertOk()->assertSee('tidak ditemukan');
    }

    public function test_penerbitan_kedua_untuk_pendaftaran_sama_ditolak(): void
    {
        [, $courseId, $materialIds, $quizId] = $this->setupProgram(withQuiz: true);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);
        $this->passQuiz($learner, $quizId);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])->assertRedirect();
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 1);
    }

    public function test_sertifikat_lama_tanpa_qr_diisi_saat_pertama_kali_dicetak(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Lama']);
        $certificateId = DB::table('certificates')->insertGetId([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => 999,
            'verification_code' => 'KODELAMA12345678', 'issued_by' => $this->admin()->id, 'issued_at' => now(),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($learner)->get("/sertifikat/{$certificateId}/cetak")
            ->assertOk()
            ->assertSee('data:image/svg+xml;base64,', false);

        $qrPath = DB::table('certificates')->where('id', $certificateId)->value('qr_path');
        $this->assertSame('certificates/KODELAMA12345678.svg', $qrPath);
        Storage::disk('public')->assertExists($qrPath);
    }

    public function test_visibilitas_sertifikat_pada_profil_publik(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Uji', 'profile_public' => true, 'certificates_public' => false]);
        $this->issueCertificate($learner, 'course', 1, 'LB-TEST-VIS01');

        // Visibilitas nonaktif: sertifikat tidak tampil di profil publik.
        $this->get("/profil/publik/{$learner->id}")->assertDontSee('LB-TEST-VIS01');

        DB::table('users')->where('id', $learner->id)->update(['certificates_public' => true]);
        $this->get("/profil/publik/{$learner->id}")->assertOk()->assertSee('LB-TEST-VIS01');

        // Sertifikat dicabut tetap tidak tampil di profil publik.
        DB::table('certificates')->where('verification_code', 'LB-TEST-VIS01')->update(['revoked_at' => now(), 'revocation_reason' => 'Selesai']);
        $this->get("/profil/publik/{$learner->id}")->assertDontSee('LB-TEST-VIS01');

        // Sertifikat tetap terlihat di halaman Sertifikat Saya meski dicabut.
        $this->actingAs($learner)->get('/sertifikat-saya')->assertSee('LB-TEST-VIS01');
    }

    public function test_program_tanpa_materi_tidak_memenuhi_syarat(): void
    {
        [, $courseId] = $this->setupProgram(withQuiz: false, materials: 0);
        $learner = $this->enrollLearner($courseId, ['name' => 'Pelajar Kosong']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/sertifikat')->assertOk()->assertDontSee('Pelajar Kosong');
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_progres_materi_pelajar_lain_tidak_dihitung(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false);
        $learner = $this->enrollLearner($courseId, ['name' => 'Pelajar Belum Selesai']);
        $other = $this->enrollLearner($courseId, ['name' => 'Pelajar Lain']);
        $this->completeMaterials($other, $materialIds);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/sertifikat')->assertDontSee('Pelajar Belum Selesai')->assertSee('Pelajar Lain');
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_enrollment_tidak_aktif_ditolak_backend(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);
        DB::table('enrollments')->where('user_id', $learner->id)->update(['status' => 'cancelled']);

        $this->actingAs($this->admin())->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])
            ->assertSessionHasErrors('enrollment_id');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_qr_mengarah_ke_url_verifikasi_dan_sertifikat_terhubung_ke_enrollment(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);

        $this->actingAs($this->admin())->post('/admin/sertifikat', ['enrollment_id' => $this->enrollmentId($learner, $courseId)])
            ->assertSessionHasNoErrors()->assertSessionHas('success');

        $certificate = DB::table('certificates')->first();
        $this->assertSame($learner->id, (int) $certificate->user_id);
        $this->assertSame('course', $certificate->program_type);
        $this->assertSame($courseId, (int) $certificate->program_id);
        $this->assertSame('certificates/'.$certificate->verification_code.'.svg', $certificate->qr_path);

        // QR yang tersimpan identik dengan QR untuk URL /certificates/verify/{kode}.
        $verifyUrl = url('/certificates/verify/'.$certificate->verification_code);
        $expected = (new \chillerlan\QRCode\QRCode(new \chillerlan\QRCode\QROptions([
            'outputType' => \chillerlan\QRCode\Output\QROutputInterface::MARKUP_SVG, 'outputBase64' => false, 'scale' => 6,
        ])))->render($verifyUrl);
        $this->assertSame($expected, Storage::disk('public')->get($certificate->qr_path));
        $this->get('/certificates/verify/'.$certificate->verification_code)->assertOk()->assertSee('Valid / Terbit');
    }

    public function test_kode_unik_tidak_bentrok_dengan_sertifikat_dicabut(): void
    {
        [, $courseId, $materialIds] = $this->setupProgram(withQuiz: false);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);
        $admin = $this->admin();
        $enrollmentId = $this->enrollmentId($learner, $courseId);

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId]);
        $firstId = DB::table('certificates')->value('id');
        $this->actingAs($admin)->post("/admin/sertifikat/{$firstId}/cabut", ['reason' => 'Data salah']);
        // Setelah dicabut, pendaftaran boleh diterbitkan ulang dengan kode baru.
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])->assertSessionHasNoErrors();

        $codes = DB::table('certificates')->pluck('verification_code');
        $this->assertCount(2, $codes);
        $this->assertCount(2, $codes->unique());
        $this->assertSame(1, DB::table('certificates')->whereNull('revoked_at')->count());
    }

    public function test_verifikasi_mencocokkan_kode_persis(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Uji']);
        $this->issueCertificate($learner, 'course', 1, 'LB-2026-ABCDE');

        $this->get('/certificates/verify/LB-2026-ABCDE')->assertOk()->assertSee('Valid / Terbit');
        $this->get('/certificates/verify/lb-2026-abcde')->assertOk()->assertSee('tidak ditemukan')->assertDontSee('Pelajar Uji');
    }

    public function test_pelajar_dapat_mengatur_visibilitas_dari_sertifikat_saya(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'profile_public' => true, 'certificates_public' => false]);
        $other = User::factory()->create(['role' => 'pelajar', 'certificates_public' => false]);
        $this->issueCertificate($learner, 'course', 1, 'LB-TEST-VIS02');

        $this->actingAs($learner)->post('/sertifikat-saya/visibilitas', ['certificates_public' => 1])->assertRedirect();
        $this->assertTrue((bool) DB::table('users')->where('id', $learner->id)->value('certificates_public'));
        $this->assertFalse((bool) DB::table('users')->where('id', $other->id)->value('certificates_public'));
        $this->get("/profil/publik/{$learner->id}")->assertSee('LB-TEST-VIS02');

        $this->actingAs($learner)->post('/sertifikat-saya/visibilitas', ['certificates_public' => 0]);
        $this->get("/profil/publik/{$learner->id}")->assertDontSee('LB-TEST-VIS02');
        // Visibilitas tidak memengaruhi Sertifikat Saya maupun verifikasi publik.
        $this->actingAs($learner)->get('/sertifikat-saya')->assertSee('LB-TEST-VIS02');
        auth()->logout();
        $this->get('/certificates/verify/LB-TEST-VIS02')->assertSee('Valid / Terbit');
        $this->post('/sertifikat-saya/visibilitas', ['certificates_public' => 1])->assertRedirect('/login');
    }

    // ===== PBI 14 lanjutan: status, pencarian/filter/pagination, dan unduh PDF =====

    public function test_sertifikat_lama_berstatus_aktif_secara_default(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-STS01');

        $this->assertSame('aktif', DB::table('certificates')->where('id', $certificateId)->value('status'));
    }

    public function test_admin_mencabut_mengubah_status_dan_verifikasi_menampilkan_dicabut(): void
    {
        [, $courseId] = $this->setupProgram(false);
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar Cabut']);
        $certificateId = $this->issueCertificate($learner, 'course', $courseId, 'LB-TEST-STS02');

        $this->get('/certificates/verify/LB-TEST-STS02')->assertOk()->assertSee('Valid / Terbit');

        $this->actingAs($this->admin())
            ->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Data peserta tidak sesuai'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $certificate = DB::table('certificates')->where('id', $certificateId)->first();
        $this->assertSame('dicabut', $certificate->status);
        $this->assertNotNull($certificate->revoked_at);

        auth()->logout();
        $this->get('/certificates/verify/LB-TEST-STS02')
            ->assertOk()
            ->assertSee('Dicabut')
            ->assertSee('Data peserta tidak sesuai')
            ->assertDontSee('Valid / Terbit');
    }

    public function test_non_admin_ditolak_mencabut_sertifikat(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-STS03');
        $institutionUser = User::factory()->create(['role' => 'institusi']);

        $this->actingAs($learner)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Coba'])->assertForbidden();
        $this->actingAs($institutionUser)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Coba'])->assertForbidden();
        auth()->logout();
        $this->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Coba'])->assertRedirect('/login');

        $certificate = DB::table('certificates')->where('id', $certificateId)->first();
        $this->assertSame('aktif', $certificate->status);
        $this->assertNull($certificate->revoked_at);
    }

    public function test_pencarian_dan_filter_status_daftar_admin(): void
    {
        [, $courseId] = $this->setupProgram(false);
        $budi = User::factory()->create(['role' => 'pelajar', 'name' => 'Budi Santoso']);
        $citra = User::factory()->create(['role' => 'pelajar', 'name' => 'Citra Lestari']);
        $this->issueCertificate($budi, 'course', $courseId, 'LB-TEST-SRC01');
        $revokedId = $this->issueCertificate($citra, 'course', 999, 'LB-TEST-SRC02');
        DB::table('certificates')->where('id', $revokedId)->update([
            'status' => 'dicabut', 'revoked_at' => now(), 'revocation_reason' => 'Uji filter',
        ]);
        $admin = $this->admin();

        // Nama peserta.
        $this->actingAs($admin)->get('/admin/sertifikat?q=Budi')
            ->assertOk()->assertSee('LB-TEST-SRC01')->assertDontSee('LB-TEST-SRC02');
        // Nama kursus.
        $this->actingAs($admin)->get('/admin/sertifikat?q='.urlencode('Kursus Uji'))
            ->assertOk()->assertSee('LB-TEST-SRC01')->assertDontSee('LB-TEST-SRC02');
        // Kode sertifikat.
        $this->actingAs($admin)->get('/admin/sertifikat?q=SRC02')
            ->assertOk()->assertSee('LB-TEST-SRC02')->assertDontSee('LB-TEST-SRC01');

        // Filter status.
        $this->actingAs($admin)->get('/admin/sertifikat?status=aktif')
            ->assertOk()->assertSee('LB-TEST-SRC01')->assertDontSee('LB-TEST-SRC02');
        $this->actingAs($admin)->get('/admin/sertifikat?status=dicabut')
            ->assertOk()->assertSee('LB-TEST-SRC02')->assertDontSee('LB-TEST-SRC01');
        $this->actingAs($admin)->get('/admin/sertifikat?status=semua')
            ->assertOk()->assertSee('LB-TEST-SRC01')->assertSee('LB-TEST-SRC02');

        // Pencarian dan filter digabung: Budi tidak punya sertifikat yang dicabut.
        $this->actingAs($admin)->get('/admin/sertifikat?q=Budi&status=dicabut')
            ->assertOk()->assertDontSee('LB-TEST-SRC01')->assertSee('Tidak ada sertifikat yang cocok');

        // Nilai filter di luar daftar ditolak validasi.
        $this->actingAs($admin)->from('/admin/sertifikat')->get('/admin/sertifikat?status=palsu')
            ->assertRedirect('/admin/sertifikat')->assertSessionHasErrors('status');
        $this->actingAs($admin)->from('/admin/sertifikat')->get('/admin/sertifikat?q='.str_repeat('a', 101))
            ->assertSessionHasErrors('q');
    }

    public function test_daftar_admin_dipaginasi_10_per_halaman_dengan_query_string(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Peserta Paginasi']);
        for ($index = 1; $index <= 12; $index++) {
            $this->issueCertificate($learner, 'course', 999, sprintf('LB-PAG-%05d', $index));
        }
        $admin = $this->admin();

        // Urutan terbaru lebih dulu: halaman 1 berisi kode 12..3, halaman 2 berisi 2..1.
        $first = $this->actingAs($admin)->get('/admin/sertifikat?q=LB-PAG&status=aktif')->assertOk();
        $first->assertSee('LB-PAG-00012')->assertSee('LB-PAG-00003')->assertDontSee('LB-PAG-00002');
        $first->assertSee('12 sertifikat');
        // Tautan halaman berikutnya membawa kata kunci dan filter (withQueryString).
        $first->assertSee('q=LB-PAG&amp;status=aktif&amp;page=2', false);

        $this->actingAs($admin)->get('/admin/sertifikat?q=LB-PAG&status=aktif&page=2')
            ->assertOk()
            ->assertSee('LB-PAG-00002')
            ->assertSee('LB-PAG-00001')
            ->assertDontSee('LB-PAG-00003');
    }

    public function test_pdf_hanya_dapat_diunduh_pemilik_atau_admin(): void
    {
        [, $courseId] = $this->setupProgram(false);
        $owner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pemilik Sertifikat']);
        $other = User::factory()->create(['role' => 'pelajar']);
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $certificateId = $this->issueCertificate($owner, 'course', $courseId, 'LB-TEST-PDF01');

        $response = $this->actingAs($owner)->get("/sertifikat/{$certificateId}/pdf");
        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Sertifikat-LB-TEST-PDF01.pdf', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());

        $this->actingAs($this->admin())->get("/sertifikat/{$certificateId}/pdf")->assertOk();
        $this->actingAs($other)->get("/sertifikat/{$certificateId}/pdf")->assertForbidden();
        $this->actingAs($institutionUser)->get("/sertifikat/{$certificateId}/pdf")->assertForbidden();
        $this->actingAs($owner)->get('/sertifikat/999999/pdf')->assertNotFound();

        auth()->logout();
        $this->get("/sertifikat/{$certificateId}/pdf")->assertRedirect('/login');
    }

    public function test_pdf_sertifikat_dicabut_tidak_dapat_diunduh(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-PDF02');
        $this->actingAs($this->admin())->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Dicabut untuk uji']);

        $this->actingAs($owner)->get("/sertifikat/{$certificateId}/pdf")->assertForbidden();
        $this->actingAs($this->admin())->get("/sertifikat/{$certificateId}/pdf")->assertForbidden();
        // Tombol unduh PDF tidak ditawarkan untuk sertifikat yang dicabut.
        $this->actingAs($owner)->get('/sertifikat-saya')->assertOk()->assertDontSee("/sertifikat/{$certificateId}/pdf");
    }

    public function test_tombol_unduh_pdf_tampil_untuk_sertifikat_aktif(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-PDF03');
        Storage::disk('public')->put('certificates/LB-TEST-PDF03.svg', '<svg>qr-test</svg>');

        $this->actingAs($owner)->get('/sertifikat-saya')->assertOk()->assertSee("/sertifikat/{$certificateId}/pdf")->assertSee('Unduh PDF');
        $this->actingAs($owner)->get("/sertifikat/{$certificateId}/cetak")->assertOk()->assertSee('Unduh PDF');
    }

    // ===== PBI 14 lanjutan: pesan, kegagalan simpan, penerbitan ulang, dan penerbitan ganda =====

    // Pelajar terdaftar yang sudah menyelesaikan seluruh materi dan lulus kuis.
    private function qualifiedLearner(): array
    {
        [, $courseId, $materialIds, $quizId] = $this->setupProgram(withQuiz: true);
        $learner = $this->enrollLearner($courseId);
        $this->completeMaterials($learner, $materialIds);
        $this->passQuiz($learner, $quizId);
        return [$learner, $this->enrollmentId($learner, $courseId)];
    }

    public function test_penerbitan_menampilkan_pesan_sukses_dengan_kode(): void
    {
        [$learner, $enrollmentId] = $this->qualifiedLearner();

        $response = $this->actingAs($this->admin())->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect()->assertSessionHasNoErrors();

        $code = DB::table('certificates')->where('user_id', $learner->id)->value('verification_code');
        $response->assertSessionHas('success', "Sertifikat dengan kode {$code} berhasil diterbitkan.");
    }

    public function test_unduh_pdf_sertifikat_dicabut_menampilkan_pesan_penolakan(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-PDF04');
        $this->actingAs($this->admin())->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Dicabut untuk uji'])
            ->assertSessionHasNoErrors();

        // Pesan dari CertificatePolicy, baik pada halaman HTML maupun respons JSON.
        $this->actingAs($owner)->get("/sertifikat/{$certificateId}/pdf")
            ->assertForbidden()->assertSee('Sertifikat yang telah dicabut tidak dapat diunduh.');
        $this->actingAs($this->admin())->getJson("/sertifikat/{$certificateId}/pdf")
            ->assertForbidden()->assertJsonPath('message', 'Sertifikat yang telah dicabut tidak dapat diunduh.');
    }

    public function test_berkas_qr_dihapus_jika_penyimpanan_sertifikat_gagal(): void
    {
        [, $enrollmentId] = $this->qualifiedLearner();
        // Simulasi kegagalan simpan: event "creating" dijalankan setelah QR dibuat (storeQr dipanggil
        // saat menyusun atribut Certificate::create) dan sebelum baris sertifikat tersimpan.
        $qrPathDuringFailure = null;
        \App\Models\Certificate::creating(function ($certificate) use (&$qrPathDuringFailure) {
            $qrPathDuringFailure = $certificate->qr_path;
            // Pastikan berkas QR memang sudah dibuat saat kegagalan terjadi.
            Storage::disk('public')->assertExists($certificate->qr_path);
            throw new \RuntimeException('Simulasi kegagalan penyimpanan sertifikat.');
        });

        // Kegagalan sistem tidak lagi berupa error 500: admin kembali ke form dengan pesan yang jelas.
        \Illuminate\Support\Facades\Exceptions::fake();
        $this->actingAs($this->admin())->from('/admin/sertifikat')->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect('/admin/sertifikat')
            ->assertSessionHasErrors(['enrollment_id' => 'Sertifikat gagal diterbitkan karena kendala sistem (pembuatan QR Code atau penyimpanan data). Tidak ada sertifikat yang dibuat. Silakan coba lagi.']);
        \Illuminate\Support\Facades\Exceptions::assertReported(fn (\RuntimeException $e) => $e->getMessage() === 'Simulasi kegagalan penyimpanan sertifikat.');

        $this->assertNotNull($qrPathDuringFailure, 'Penerbitan harus sempat membuat QR sebelum gagal.');
        Storage::disk('public')->assertMissing($qrPathDuringFailure);
        $this->assertDatabaseCount('certificates', 0);
        $this->assertSame([], Storage::disk('public')->files('certificates'), 'Berkas QR yang baru dibuat harus ikut dihapus.');
    }

    public function test_setelah_dicabut_pendaftaran_dapat_diterbitkan_ulang_dengan_kode_baru(): void
    {
        [$learner, $enrollmentId] = $this->qualifiedLearner();
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])->assertSessionHasNoErrors();
        $first = DB::table('certificates')->where('user_id', $learner->id)->first();
        $this->actingAs($admin)->post("/admin/sertifikat/{$first->id}/cabut", ['reason' => 'Koreksi data program'])
            ->assertSessionHasNoErrors();

        // Pendaftaran kembali muncul di dropdown dan dapat diterbitkan ulang lewat web.
        $this->actingAs($admin)->get('/admin/sertifikat')->assertOk()->assertSee('value="'.$enrollmentId.'"', false);
        $response = $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseCount('certificates', 2);
        $second = DB::table('certificates')->where('user_id', $learner->id)->where('id', '!=', $first->id)->first();
        $this->assertNotSame($first->verification_code, $second->verification_code);
        $this->assertMatchesRegularExpression('/^LB-\d{4}-[A-Z0-9]{5}$/', $second->verification_code);
        $response->assertSessionHas('success', "Sertifikat dengan kode {$second->verification_code} berhasil diterbitkan.");
        // Sertifikat lama tetap tersimpan sebagai riwayat (dicabut); yang baru aktif.
        $this->assertDatabaseHas('certificates', ['id' => $first->id, 'status' => 'dicabut', 'revocation_reason' => 'Koreksi data program']);
        $this->assertDatabaseHas('certificates', ['id' => $second->id, 'status' => 'aktif', 'revoked_at' => null]);
        $this->get('/certificates/verify/'.$first->verification_code)->assertOk()->assertSee('Dicabut');
        $this->get('/certificates/verify/'.$second->verification_code)->assertOk()->assertSee('Valid / Terbit');
    }

    public function test_dua_penerbitan_berurutan_untuk_pendaftaran_sama_yang_kedua_ditolak(): void
    {
        // Batasan: lingkungan test memakai satu proses PHP dan (umumnya) SQLite, sehingga dua
        // permintaan yang benar-benar bersamaan tidak dapat disimulasikan, dan SQLite mengabaikan
        // lockForUpdate. Yang diuji di sini adalah dua permintaan berurutan. Pada MySQL, perlindungan
        // untuk permintaan bersamaan berasal dari lockForUpdate pada baris pendaftaran di dalam
        // transaksi CertificateService::issue, lalu pemeriksaan ulang sertifikat aktif; skenario itu
        // perlu diuji manual (misalnya dua permintaan paralel ke /admin/sertifikat di server MySQL).
        [$learner, $enrollmentId] = $this->qualifiedLearner();
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])->assertSessionHasNoErrors();
        $this->actingAs($admin)->from('/admin/sertifikat')->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect('/admin/sertifikat')
            ->assertSessionHasErrors(['enrollment_id' => 'Sertifikat tidak dapat diterbitkan: Sertifikat aktif untuk pendaftaran ini sudah ada.']);

        $this->assertSame(1, DB::table('certificates')->where('user_id', $learner->id)->count());
        // Penerbitan yang ditolak tidak meninggalkan berkas QR tambahan.
        $this->assertCount(1, Storage::disk('public')->files('certificates'));
    }

    // ===== PBI 14: error handling & pesan validasi =====

    public function test_pdf_gagal_dibuat_kembali_dengan_pesan_tanpa_error_500(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-ERR01');
        \Illuminate\Support\Facades\Exceptions::fake();
        \Barryvdh\DomPDF\Facade\Pdf::shouldReceive('loadView')->andThrow(new \RuntimeException('dompdf gagal'));

        $this->actingAs($owner)->get("/sertifikat/{$certificateId}/pdf")
            ->assertRedirect('/sertifikat-saya')
            ->assertSessionHasErrors(['sertifikat' => 'Sertifikat PDF LB-TEST-ERR01 gagal dibuat. Silakan coba lagi beberapa saat lagi atau gunakan menu Cetak.']);
        \Illuminate\Support\Facades\Exceptions::assertReported(fn (\RuntimeException $e) => $e->getMessage() === 'dompdf gagal');
        $this->actingAs($owner)->followingRedirects()->get("/sertifikat/{$certificateId}/pdf")
            ->assertOk()->assertSee('Sertifikat PDF LB-TEST-ERR01 gagal dibuat.');
    }

    public function test_cetak_sertifikat_gagal_membuat_qr_kembali_dengan_pesan(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        // Berkas QR belum ada di disk, sehingga halaman cetak mencoba membuatnya ulang.
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-ERR02');
        \Illuminate\Support\Facades\Exceptions::fake();
        $this->partialMock(\App\Services\CertificateService::class, fn ($mock) => $mock
            ->shouldReceive('storeQr')->andThrow(new \RuntimeException('disk penuh')));

        $this->actingAs($owner)->get("/sertifikat/{$certificateId}/cetak")
            ->assertRedirect('/sertifikat-saya')
            ->assertSessionHasErrors(['sertifikat' => 'Halaman cetak sertifikat LB-TEST-ERR02 gagal disiapkan karena QR Code tidak dapat dibuat. Silakan coba lagi.']);
        \Illuminate\Support\Facades\Exceptions::assertReported(\RuntimeException::class);
    }

    public function test_qr_yang_gagal_ditulis_ke_disk_tidak_diam_diam_dan_penerbitan_dibatalkan(): void
    {
        [, $enrollmentId] = $this->qualifiedLearner();
        $disk = \Mockery::mock(Storage::disk('public'))->makePartial();
        $disk->shouldReceive('put')->andReturn(false);
        Storage::set('public', $disk);
        \Illuminate\Support\Facades\Exceptions::fake();

        $this->actingAs($this->admin())->from('/admin/sertifikat')->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect('/admin/sertifikat')
            ->assertSessionHasErrors('enrollment_id');
        \Illuminate\Support\Facades\Exceptions::assertReported(fn (\RuntimeException $e) => str_contains($e->getMessage(), 'gagal disimpan'));
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_pesan_validasi_penerbitan_tampil_di_bawah_field(): void
    {
        [, $enrollmentId] = $this->qualifiedLearner();
        $admin = $this->admin();

        $this->actingAs($admin)->from('/admin/sertifikat')->post('/admin/sertifikat', [])
            ->assertRedirect('/admin/sertifikat')
            ->assertSessionHasErrors(['enrollment_id' => 'Pilih pendaftaran yang akan diterbitkan sertifikatnya.']);
        $this->actingAs($admin)->from('/admin/sertifikat')->post('/admin/sertifikat', ['enrollment_id' => 'abc'])
            ->assertSessionHasErrors(['enrollment_id' => 'Pendaftaran yang dipilih tidak valid.']);
        $this->actingAs($admin)->from('/admin/sertifikat')->post('/admin/sertifikat', ['enrollment_id' => 999999])
            ->assertSessionHasErrors(['enrollment_id' => 'Pendaftaran tidak ditemukan atau tidak aktif.']);

        $this->actingAs($admin)->from('/admin/sertifikat')->followingRedirects()->post('/admin/sertifikat', ['enrollment_id' => 999999])
            ->assertOk()
            ->assertSee('class="cert-field-error"', false)
            ->assertSee('Pendaftaran tidak ditemukan atau tidak aktif.')
            ->assertSee('data-submit-once', false)
            ->assertSee('name="enrollment_id" required', false);
        $this->assertNotNull($enrollmentId);
    }

    public function test_pencabutan_sertifikat_tidak_ada_dan_alasan_tidak_valid(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-ERR03');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat/999999/cabut', ['reason' => 'Uji'])
            ->assertNotFound()
            ->assertSee('Sertifikat yang akan dicabut tidak ditemukan.');

        $this->actingAs($admin)->from('/admin/sertifikat')->post("/admin/sertifikat/{$certificateId}/cabut", ['certificate_id' => $certificateId])
            ->assertSessionHasErrors(['reason' => 'Alasan pencabutan wajib diisi.']);

        // Isian terakhir dipertahankan dan pesan tampil di bawah textarea sertifikat yang sama.
        $tooLong = str_repeat('a', 2001);
        $this->actingAs($admin)->from('/admin/sertifikat')
            ->post("/admin/sertifikat/{$certificateId}/cabut", ['certificate_id' => $certificateId, 'reason' => $tooLong])
            ->assertRedirect('/admin/sertifikat')
            ->assertSessionHasErrors(['reason' => 'Alasan pencabutan maksimal 2000 karakter.']);
        $this->actingAs($admin)->from('/admin/sertifikat')->followingRedirects()
            ->post("/admin/sertifikat/{$certificateId}/cabut", ['certificate_id' => $certificateId, 'reason' => $tooLong])
            ->assertOk()
            ->assertSee('id="reason-error-'.$certificateId.'"', false)
            ->assertSee('Alasan pencabutan maksimal 2000 karakter.')
            ->assertSee($tooLong);
        $this->assertNull(DB::table('certificates')->where('id', $certificateId)->value('revoked_at'));
    }

    public function test_unduh_dan_cetak_sertifikat_tidak_ada_atau_milik_orang_lain(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $other = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($owner, 'course', 999, 'LB-TEST-ERR04');

        $this->actingAs($owner)->get('/sertifikat/999999/pdf')->assertNotFound()->assertSee('Sertifikat tidak ditemukan.');
        $this->actingAs($owner)->get('/sertifikat/999999/cetak')->assertNotFound()->assertSee('Sertifikat tidak ditemukan.');
        $this->actingAs($other)->get("/sertifikat/{$certificateId}/pdf")
            ->assertForbidden()->assertSee('Anda hanya dapat mengunduh sertifikat milik Anda.');
        $this->actingAs($other)->get("/sertifikat/{$certificateId}/cetak")
            ->assertForbidden()->assertSee('Anda hanya dapat mencetak sertifikat milik Anda.');
        $this->actingAs($other)->getJson('/sertifikat/999999/pdf')
            ->assertNotFound()->assertExactJson(['message' => 'Sertifikat tidak ditemukan.', 'errors' => []]);
    }

    public function test_verifikasi_kode_kosong_dan_salah_format_mendapat_pesan_khusus(): void
    {
        $this->get('/certificates/verify')->assertOk()->assertSee('Masukkan kode sertifikat')->assertDontSee('tidak ditemukan');
        $this->get('/certificates/verify?code=')->assertStatus(422)->assertSee('Kode sertifikat wajib diisi.');
        $this->get('/certificates/verify?code='.urlencode('   '))->assertStatus(422)->assertSee('Kode sertifikat wajib diisi.');
        $this->get('/certificates/verify?code='.urlencode('LB 2026'))->assertStatus(422)->assertSee('Format kode sertifikat tidak valid.');
        $this->get('/certificates/verify/'.rawurlencode('LB-<b>'))->assertStatus(422)
            ->assertSee('Format kode sertifikat tidak valid.')->assertDontSee('LB-<b>', false);
        $this->get('/certificates/verify/'.str_repeat('A', 65))->assertStatus(422)->assertSee('Kode sertifikat maksimal 64 karakter.');

        // Kode yang formatnya benar diteruskan ke halaman hasil, spasi di tepi diabaikan.
        $this->get('/certificates/verify?code='.urlencode(' LB-2026-ABCDE '))->assertRedirect('/certificates/verify/LB-2026-ABCDE');
        $this->get('/certificates/verify/LB-2026-ABCDE')->assertOk()->assertSee('tidak ditemukan');
        $this->get('/certificates/verify')->assertSee('maxlength="64"', false)->assertSee('action="/certificates/verify"', false);
    }

    public function test_visibilitas_sertifikat_tidak_valid_mendapat_pesan_indonesia(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $this->actingAs($learner)->from('/sertifikat-saya')->post('/sertifikat-saya/visibilitas', ['certificates_public' => 'mungkin'])
            ->assertRedirect('/sertifikat-saya')
            ->assertSessionHasErrors(['certificates_public' => 'Pilihan tampilan sertifikat di profil publik tidak valid.']);
    }
}
