<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// PBI 14 - API penerbitan, daftar, pencabutan, dan verifikasi sertifikat.
class CertificateApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function basicAuth(User $user): array
    {
        return ['Authorization' => 'Basic '.base64_encode($user->email.':password'), 'Accept' => 'application/json'];
    }

    // Kursus tayang dengan satu materi; pelajar terdaftar. $complete = materi sudah diselesaikan.
    private function enrollment(bool $complete = true): array
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi API', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Sertifikat API', 'status' => 'published',
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi 1',
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $learner = User::factory()->create(['role' => 'pelajar', 'name' => 'Pelajar API']);
        $enrollmentId = DB::table('enrollments')->insertGetId([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($complete) {
            DB::table('material_progress')->insert([
                'user_id' => $learner->id, 'material_id' => $materialId, 'completed' => true, 'percent' => 100,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        return [$learner, $enrollmentId, $courseId];
    }

    public function test_admin_menerbitkan_sertifikat_hanya_untuk_pendaftaran_yang_memenuhi_syarat_dan_tidak_ganda(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$learner, $enrollmentId] = $this->enrollment();
        [, $belumLulusId] = $this->enrollment(false);

        $response = $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])
            ->assertCreated()
            ->assertJsonPath('data.status', 'aktif')
            ->assertJsonPath('data.learner.id', $learner->id)
            ->assertJsonPath('data.program.title', 'Kursus Sertifikat API');
        $this->assertMatchesRegularExpression('/^LB-\d{4}-[A-Z0-9]{5}$/', $response->json('data.verification_code'));

        // Sertifikat aktif ganda ditolak.
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])
            ->assertUnprocessable()->assertJsonValidationErrors('enrollment_id');
        // Belum memenuhi syarat (materi belum selesai) divalidasi ulang di backend.
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $belumLulusId])
            ->assertUnprocessable()->assertJsonValidationErrors('enrollment_id');
        // Validasi input & pendaftaran tidak ada.
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', [])
            ->assertUnprocessable()->assertJsonValidationErrors('enrollment_id');
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => 'abc'])
            ->assertUnprocessable()->assertJsonValidationErrors('enrollment_id');
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => 999999])
            ->assertNotFound();

        $this->assertDatabaseCount('certificates', 1);
    }

    public function test_admin_melihat_daftar_dan_detail_sertifikat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, $enrollmentId] = $this->enrollment();
        $id = $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])->json('data.id');

        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates?status=dicabut')
            ->assertOk()->assertJsonCount(0, 'data');
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates?status=salah')
            ->assertUnprocessable();
        $this->withHeaders($this->basicAuth($admin))->getJson("/api/v1/admin/certificates/{$id}")
            ->assertOk()->assertJsonPath('data.id', $id);
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates/999999')
            ->assertNotFound();
    }

    public function test_pencabutan_wajib_alasan_dan_tidak_bisa_dua_kali(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, $enrollmentId] = $this->enrollment();
        $id = $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])->json('data.id');

        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/admin/certificates/{$id}/revoke", [])
            ->assertUnprocessable()->assertJsonValidationErrors('reason');
        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/admin/certificates/{$id}/revoke", ['reason' => str_repeat('a', 2001)])
            ->assertUnprocessable()->assertJsonValidationErrors('reason');
        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/admin/certificates/{$id}/revoke", ['reason' => 'Data nilai keliru'])
            ->assertOk()->assertJsonPath('data.status', 'dicabut')->assertJsonPath('data.revocation_reason', 'Data nilai keliru');
        // Kedua kali ditolak; alasan pertama tidak tertimpa.
        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/admin/certificates/{$id}/revoke", ['reason' => 'Alasan lain'])
            ->assertUnprocessable();
        $this->assertDatabaseHas('certificates', ['id' => $id, 'revocation_reason' => 'Data nilai keliru']);
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates/999999/revoke', ['reason' => 'x'])
            ->assertNotFound();

        // Setelah dicabut, sertifikat dapat diterbitkan ulang (koreksi lewat penerbitan ulang).
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])
            ->assertCreated();
    }

    public function test_pelajar_hanya_melihat_sertifikat_miliknya(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$learner, $enrollmentId] = $this->enrollment();
        [$other, $otherEnrollment] = $this->enrollment();
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])->assertCreated();
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $otherEnrollment])->assertCreated();

        $this->withHeaders($this->basicAuth($learner))->getJson('/api/v1/users/me/certificates')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonMissingPath('data.0.learner');
        $this->withHeaders($this->basicAuth($other))->getJson('/api/v1/users/me/certificates')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_verifikasi_publik_membedakan_valid_dicabut_dan_tidak_ditemukan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$learner, $enrollmentId] = $this->enrollment();
        $created = $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId]);
        $code = $created->json('data.verification_code');

        // Tanpa autentikasi.
        $this->getJson("/api/v1/certificates/verify/{$code}")
            ->assertOk()->assertJsonPath('data.status', 'valid')->assertJsonPath('data.learner_name', 'Pelajar API')
            ->assertJsonMissingPath('data.email')->assertDontSee($learner->email);
        $this->getJson('/api/v1/certificates/verify/'.strtolower($code))
            ->assertNotFound()->assertJsonPath('data.status', 'not_found');
        $this->getJson('/api/v1/certificates/verify/LB-0000-XXXXX')
            ->assertNotFound()->assertJsonPath('data.status', 'not_found');

        $id = $created->json('data.id');
        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/admin/certificates/{$id}/revoke", ['reason' => 'Kecurangan'])->assertOk();
        $this->getJson("/api/v1/certificates/verify/{$code}")
            ->assertOk()->assertJsonPath('data.status', 'revoked')->assertJsonPath('data.revocation_reason', 'Kecurangan');
    }

    public function test_autentikasi_dan_otorisasi_endpoint_sertifikat(): void
    {
        [$learner, $enrollmentId] = $this->enrollment();
        $institution = User::factory()->create(['role' => 'institusi']);

        $this->getJson('/api/v1/admin/certificates')->assertUnauthorized();
        $this->getJson('/api/v1/users/me/certificates')->assertUnauthorized();
        foreach ([$learner, $institution] as $user) {
            $this->withHeaders($this->basicAuth($user))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])->assertForbidden();
            $this->withHeaders($this->basicAuth($user))->getJson('/api/v1/admin/certificates')->assertForbidden();
            $this->withHeaders($this->basicAuth($user))->getJson('/api/v1/admin/certificates/1')->assertForbidden();
            $this->withHeaders($this->basicAuth($user))->postJson('/api/v1/admin/certificates/1/revoke', ['reason' => 'x'])->assertForbidden();
        }
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_tidak_ada_endpoint_update_atau_delete_sertifikat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, $enrollmentId] = $this->enrollment();
        $id = $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])->json('data.id');

        $this->withHeaders($this->basicAuth($admin))->putJson("/api/v1/admin/certificates/{$id}", [])->assertMethodNotAllowed();
        $this->withHeaders($this->basicAuth($admin))->patchJson("/api/v1/admin/certificates/{$id}", [])->assertMethodNotAllowed();
        $this->withHeaders($this->basicAuth($admin))->deleteJson("/api/v1/admin/certificates/{$id}")->assertMethodNotAllowed();
        $this->assertDatabaseHas('certificates', ['id' => $id]);
    }

    // ===== PBI 14: format error API v1 { message, errors } =====

    public function test_error_api_sertifikat_berformat_message_dan_errors(): void
    {
        [$learner] = $this->enrollment();
        $admin = User::factory()->create(['role' => 'admin']);

        // 401: tanpa kredensial / kata sandi salah; header WWW-Authenticate tetap dikirim.
        $this->getJson('/api/v1/admin/certificates')
            ->assertUnauthorized()->assertHeader('WWW-Authenticate')
            ->assertExactJson(['message' => 'Kredensial API tidak valid.', 'errors' => []]);
        // 403: peran tidak sesuai.
        $this->withHeaders($this->basicAuth($learner))->getJson('/api/v1/admin/certificates')
            ->assertForbidden()->assertExactJson(['message' => 'Anda tidak memiliki hak akses.', 'errors' => []]);
        // 404: data tidak ditemukan.
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates/999999')
            ->assertNotFound()->assertExactJson(['message' => 'Sertifikat tidak ditemukan.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => 999999])
            ->assertNotFound()->assertJsonPath('message', 'Pendaftaran tidak ditemukan.')->assertJsonPath('errors', []);
        // 422: message = pesan error pertama (tanpa ringkasan "(and 1 more error)" berbahasa Inggris).
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', [])
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'enrollment_id wajib diisi.', 'errors' => ['enrollment_id' => ['enrollment_id wajib diisi.']]]);
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates/1/revoke', ['reason' => str_repeat('x', 2001)])
            ->assertUnprocessable()->assertJsonPath('message', 'Alasan pencabutan maksimal 2000 karakter.')
            ->assertJsonValidationErrors(['reason' => 'Alasan pencabutan maksimal 2000 karakter.']);
    }

    public function test_verifikasi_api_kode_kosong_salah_format_dan_tanpa_header_accept(): void
    {
        $this->getJson('/api/v1/certificates/verify')
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'Kode sertifikat wajib diisi.', 'errors' => ['verification_code' => ['Kode sertifikat wajib diisi.']]]);
        $this->getJson('/api/v1/certificates/verify/'.rawurlencode('LB 2026'))
            ->assertUnprocessable()->assertJsonValidationErrors('verification_code')
            ->assertJsonPath('message', fn ($message) => str_starts_with($message, 'Format kode sertifikat tidak valid.'));
        $this->getJson('/api/v1/certificates/verify/'.str_repeat('A', 65))
            ->assertUnprocessable()->assertJsonPath('message', 'Kode sertifikat maksimal 64 karakter.');

        // Tanpa header Accept (mis. dibuka dari browser) tetap dijawab JSON; data status tetap ada.
        $this->get('/api/v1/certificates/verify/LB-2026-ZZZZZ')
            ->assertNotFound()->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('message', 'Sertifikat dengan kode tersebut tidak ditemukan.')
            ->assertJsonPath('errors', [])
            ->assertJsonPath('data.status', 'not_found');
    }

    public function test_verifikasi_api_dibatasi_dengan_pesan_429_indonesia(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->getJson('/api/v1/certificates/verify/LB-2026-RATE1')->assertNotFound();
        }
        $this->getJson('/api/v1/certificates/verify/LB-2026-RATE1')
            ->assertTooManyRequests()
            ->assertHeader('Retry-After')
            ->assertJsonPath('errors', [])
            ->assertJsonPath('message', fn ($message) => str_starts_with($message, 'Terlalu banyak permintaan. Silakan coba lagi dalam '));
    }

    public function test_penerbitan_api_gagal_sistem_dijawab_503_dan_dicatat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [, $enrollmentId] = $this->enrollment();
        \Illuminate\Support\Facades\Exceptions::fake();
        $this->partialMock(\App\Services\CertificateService::class, fn ($mock) => $mock
            ->shouldReceive('storeQr')->andThrow(new \RuntimeException('disk penuh')));

        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/admin/certificates', ['enrollment_id' => $enrollmentId])
            ->assertStatus(503)
            ->assertExactJson([
                'message' => 'Sertifikat gagal diterbitkan karena kendala sistem. Tidak ada sertifikat yang dibuat. Silakan coba lagi.',
                'errors' => [],
            ]);
        \Illuminate\Support\Facades\Exceptions::assertReported(fn (\RuntimeException $e) => $e->getMessage() === 'disk penuh');
        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_error_tak_terduga_tidak_membocorkan_detail_exception(): void
    {
        config(['app.debug' => true]);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->partialMock(\App\Services\CertificateService::class, fn ($mock) => $mock
            ->shouldReceive('detailQuery')->andThrow(new \RuntimeException('rahasia internal')));

        $response = $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/admin/certificates')
            ->assertStatus(500)
            ->assertExactJson(['message' => 'Terjadi kesalahan pada server. Silakan coba lagi beberapa saat lagi.', 'errors' => []]);
        $this->assertStringNotContainsString('rahasia internal', $response->getContent());
    }
}
