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
        foreach (range(1, $materials) as $index) {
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

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$learner->id}"])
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
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$pelajarMateri->id}"])
            ->assertStatus(422);
        $this->assertDatabaseCount('certificates', 0);

        // Materi selesai tetapi kuis belum lulus.
        $pelajarKuis = $this->enrollLearner($courseId);
        $this->completeMaterials($pelajarKuis, $materialIds);
        $this->passQuiz($pelajarKuis, $quizId, 50);
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$pelajarKuis->id}"])
            ->assertStatus(422);
        $this->assertDatabaseCount('certificates', 0);

        // Sudah memiliki sertifikat aktif.
        $pelajarAktif = $this->enrollLearner($courseId);
        $this->completeMaterials($pelajarAktif, $materialIds);
        $this->passQuiz($pelajarAktif, $quizId);
        $this->issueCertificate($pelajarAktif, 'course', $courseId);
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$pelajarAktif->id}"])
            ->assertStatus(422);
        $this->assertDatabaseCount('certificates', 1);
    }

    public function test_admin_dapat_mencabut_sertifikat_dengan_alasan(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $certificateId = $this->issueCertificate($learner, 'course', 999, 'LB-TEST-REV01');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => 'course-999-'.$learner->id])->assertStatus(422);

        $this->actingAs($admin)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Pelanggaran akademik'])
            ->assertRedirect();
        $certificate = DB::table('certificates')->where('id', $certificateId)->first();
        $this->assertNotNull($certificate->revoked_at);
        $this->assertSame('Pelanggaran akademik', $certificate->revocation_reason);
        $this->assertSame('LB-TEST-REV01', $certificate->verification_code);

        // Sertifikat yang sudah dicabut tidak dapat dicabut lagi.
        $this->actingAs($admin)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Ulang'])->assertStatus(422);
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
        $this->actingAs($learner)->post('/admin/sertifikat', ['enrollment' => 'course-999-'.$learner->id])->assertForbidden();
        $this->actingAs($learner)->post("/admin/sertifikat/{$certificateId}/cabut", ['reason' => 'Paksa'])->assertForbidden();
        $this->actingAs($institutionUser)->post('/admin/sertifikat', ['enrollment' => 'course-999-'.$learner->id])->assertForbidden();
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
            ->assertSee('storage/certificates/LB-TEST-PRINT.svg');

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

        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$learner->id}"])->assertRedirect();
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment' => "course-{$courseId}-{$learner->id}"])->assertStatus(422);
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
            ->assertSee('storage/certificates/KODELAMA12345678.svg');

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
}
