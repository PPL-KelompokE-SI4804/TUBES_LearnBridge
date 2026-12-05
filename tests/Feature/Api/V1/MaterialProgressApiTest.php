<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MaterialProgressApiTest extends TestCase
{
    use RefreshDatabase;

    private function basicAuth(User $user): array
    {
        return [
            'Authorization' => 'Basic '.base64_encode($user->email.':password'),
            'Accept' => 'application/json',
        ];
    }

    private function approvedInstitution(): array
    {
        $user = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $user->id, 'name' => 'Institusi Uji', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return [$user, $institutionId];
    }

    private function program(string $type, int $institutionId, string $status = 'published'): int
    {
        return DB::table($type === 'bootcamp' ? 'bootcamps' : 'courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => $type === 'bootcamp' ? 'Bootcamp Uji' : 'Kursus Uji',
            'status' => $status, 'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function material(string $type, int $programId, string $title = 'Materi Uji', int $position = 1): int
    {
        return DB::table('materials')->insertGetId([
            'program_type' => $type, 'program_id' => $programId, 'title' => $title, 'body' => 'Isi materi.',
            'position' => $position, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function enroll(User $user, string $type, int $programId): void
    {
        DB::table('enrollments')->insert([
            'user_id' => $user->id, 'program_type' => $type, 'program_id' => $programId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_pelajar_mencatat_memperbarui_dan_melihat_progres_materi(): void
    {
        [$institutionUser, $institutionId] = $this->approvedInstitution();
        $courseId = $this->program('course', $institutionId);
        $materialId = $this->material('course', $courseId);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $this->enroll($pelajar, 'course', $courseId);

        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', [
            'material_id' => $materialId, 'percent' => 40,
        ])->assertCreated()->assertJsonPath('data.percent', 40)->assertJsonPath('data.completed', false);

        // PATCH tanpa catatan awal membuat catatan sendiri (satu titik pembaruan).
        $other = $this->material('course', $courseId, 'Materi Kedua', 2);
        $this->withHeaders($this->basicAuth($pelajar))->patch("/api/v1/users/me/material-progress/{$other}", ['completed' => true])
            ->assertOk()->assertJsonPath('data.percent', 100)->assertJsonPath('data.completed', true);

        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/users/me/material-progress/{$materialId}")
            ->assertOk()->assertJsonPath('data.material_title', 'Materi Uji')->assertJsonPath('data.percent', 40);
    }

    public function test_progres_kursus_meringkas_seluruh_materi_program(): void
    {
        [$institutionUser, $institutionId] = $this->approvedInstitution();
        $courseId = $this->program('course', $institutionId);
        $m1 = $this->material('course', $courseId, 'Materi 1', 1);
        $m2 = $this->material('course', $courseId, 'Materi 2', 2);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $this->enroll($pelajar, 'course', $courseId);

        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $m1, 'completed' => true]);
        $this->withHeaders($this->basicAuth($pelajar))->patch("/api/v1/users/me/material-progress/{$m2}", ['percent' => 50]);

        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/users/me/courses/{$courseId}/progress")
            ->assertOk()
            ->assertJsonPath('data.program_title', 'Kursus Uji')
            ->assertJsonPath('data.materials_total', 2)
            ->assertJsonPath('data.materials_completed', 1)
            ->assertJsonPath('data.percent', 75)
            ->assertJsonPath('data.completed', false)
            ->assertJsonCount(2, 'data.materials');
    }

    public function test_progres_bootcamp_mengikuti_alur_yang_sama(): void
    {
        [$institutionUser, $institutionId] = $this->approvedInstitution();
        $bootcampId = $this->program('bootcamp', $institutionId);
        $materialId = $this->material('bootcamp', $bootcampId);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $this->enroll($pelajar, 'bootcamp', $bootcampId);

        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $materialId, 'percent' => 100])
            ->assertCreated()->assertJsonPath('data.completed', true);

        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/users/me/bootcamps/{$bootcampId}/progress")
            ->assertOk()->assertJsonPath('data.program_type', 'bootcamp')->assertJsonPath('data.completed', true);
    }

    public function test_pelajar_tidak_dapat_mengakses_progres_tanpa_pendaftaran_atau_milik_orang_lain(): void
    {
        [$institutionUser, $institutionId] = $this->approvedInstitution();
        $courseId = $this->program('course', $institutionId);
        $materialId = $this->material('course', $courseId);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $penggunaLain = User::factory()->create(['role' => 'pelajar']);
        $this->enroll($penggunaLain, 'course', $courseId);
        DB::table('material_progress')->insert([
            'user_id' => $penggunaLain->id, 'material_id' => $materialId, 'percent' => 20, 'completed' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Belum mendaftar program.
        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $materialId])
            ->assertForbidden();
        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/users/me/material-progress/{$materialId}")
            ->assertForbidden();
        // Catatan milik pengguna lain tidak ikut terbawa.
        $this->withHeaders($this->basicAuth($penggunaLain))->patch("/api/v1/users/me/material-progress/{$materialId}", ['percent' => 80])
            ->assertOk()->assertJsonPath('data.percent', 80);
        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/users/me/courses/{$courseId}/progress")
            ->assertForbidden();
    }

    public function test_validasi_dan_kewenangan_endpoint_progres(): void
    {
        [$institutionUser, $institutionId] = $this->approvedInstitution();
        $courseId = $this->program('course', $institutionId);
        $materialId = $this->material('course', $courseId);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->enroll($pelajar, 'course', $courseId);

        // Tanpa kredensial API. Dilakukan sebelum withHeaders agar header
        // autentikasi dari pemanggilan lain tidak ikut menempel.
        $this->postJson('/api/v1/users/me/material-progress')->assertUnauthorized();

        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $materialId, 'percent' => 150], ['Accept' => 'application/json'])
            ->assertUnprocessable();
        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $materialId])
            ->assertCreated();
        // Progres bersifat riwayat: tidak dapat dibuat dua kali.
        $this->withHeaders($this->basicAuth($pelajar))->post('/api/v1/users/me/material-progress', ['material_id' => $materialId])
            ->assertConflict();
        $this->withHeaders($this->basicAuth($pelajar))->patch("/api/v1/users/me/material-progress/{$materialId}", [], ['Accept' => 'application/json'])
            ->assertUnprocessable();

        // Peran selain pelajar tidak boleh memakai endpoint progres.
        $this->withHeaders($this->basicAuth($admin))->get("/api/v1/users/me/courses/{$courseId}/progress")->assertForbidden();
    }
}
