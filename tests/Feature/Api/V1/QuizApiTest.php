<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuizApiTest extends TestCase
{
    use RefreshDatabase;

    private function basicAuth(User $user): array
    {
        return [
            'Authorization' => 'Basic '.base64_encode($user->email.':password'),
            'Accept' => 'application/json',
        ];
    }

    private function institution(string $verificationStatus = 'approved'): array
    {
        $user = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $user->id, 'name' => 'Institusi Uji', 'verification_status' => $verificationStatus,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return [$user, $institutionId];
    }

    private function program(int $institutionId, string $status = 'published'): int
    {
        return DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Uji', 'status' => $status,
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function material(int $programId, string $title = 'Materi Uji'): int
    {
        return DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $programId, 'title' => $title, 'body' => 'Isi materi.',
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function quiz(int $materialId, array $overrides = []): int
    {
        return DB::table('quizzes')->insertGetId([
            'material_id' => $materialId, 'title' => $overrides['title'] ?? 'Kuis Uji',
            'passing_score' => $overrides['passing_score'] ?? 70,
            'instructions' => $overrides['instructions'] ?? null,
            'duration_minutes' => $overrides['duration_minutes'] ?? null,
            'attempt_limit' => $overrides['attempt_limit'] ?? null,
            'status' => $overrides['status'] ?? 'active',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function question(int $quizId, int $correctOption = 0): int
    {
        return DB::table('questions')->insertGetId([
            'quiz_id' => $quizId, 'prompt' => 'Apa itu Laravel?',
            'options' => json_encode(['Framework PHP', 'Bahasa pemrograman']),
            'correct_option' => $correctOption, 'points' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function enroll(User $user, int $programId): void
    {
        DB::table('enrollments')->insert([
            'user_id' => $user->id, 'program_type' => 'course', 'program_id' => $programId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_institusi_dapat_mengelola_kuis_pada_materinya(): void
    {
        [$institutionUser, $institutionId] = $this->institution();
        $programId = $this->program($institutionId);
        $materialId = $this->material($programId);

        $created = $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/materials/{$materialId}/quizzes", [
                'title' => 'Kuis Pengenalan', 'instructions' => 'Kerjakan seluruh soal.',
                'passing_score' => 60, 'duration_minutes' => 30, 'attempt_limit' => 2,
            ])->assertCreated()
            ->assertJsonPath('data.title', 'Kuis Pengenalan')
            ->assertJsonPath('data.status', 'active')
            ->assertJsonPath('data.material.title', 'Materi Uji')
            ->assertJsonPath('data.program.title', 'Kursus Uji')
            ->assertJsonPath('data.program.institution_name', 'Institusi Uji');
        $quizId = $created->json('data.id');

        $this->withHeaders($this->basicAuth($institutionUser))->get('/api/v1/institution/quizzes')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.questions_count', 0);
        $this->withHeaders($this->basicAuth($institutionUser))->get("/api/v1/institution/quizzes/{$quizId}")
            ->assertOk()->assertJsonPath('data.instructions', 'Kerjakan seluruh soal.');

        $this->withHeaders($this->basicAuth($institutionUser))->patch("/api/v1/institution/quizzes/{$quizId}", [
            'title' => 'Kuis Revisi', 'attempt_limit' => 3,
        ])->assertOk()->assertJsonPath('data.title', 'Kuis Revisi')->assertJsonPath('data.attempt_limit', 3);

        $this->withHeaders($this->basicAuth($institutionUser))->delete("/api/v1/institution/quizzes/{$quizId}")
            ->assertOk();
        $this->assertDatabaseMissing('quizzes', ['id' => $quizId]);
    }

    public function test_kuis_dengan_hasil_pengerjaan_tidak_dapat_dihapus(): void
    {
        [$institutionUser, $institutionId] = $this->institution();
        $programId = $this->program($institutionId);
        $materialId = $this->material($programId);
        $quizId = $this->quiz($materialId);
        $this->question($quizId);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $this->enroll($pelajar, $programId);
        DB::table('quiz_attempts')->insert([
            'quiz_id' => $quizId, 'user_id' => $pelajar->id, 'score' => 80, 'answers' => json_encode([]),
            'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->withHeaders($this->basicAuth($institutionUser))->delete("/api/v1/institution/quizzes/{$quizId}")
            ->assertStatus(409);
        $this->assertDatabaseHas('quizzes', ['id' => $quizId]);
    }

    public function test_institusi_lain_tidak_dapat_mengakses_kuis_milik_institusi_lain(): void
    {
        [$owner, $ownerInstitutionId] = $this->institution();
        $programId = $this->program($ownerInstitutionId);
        $materialId = $this->material($programId);
        $quizId = $this->quiz($materialId);
        [$intruder] = $this->institution();

        $this->withHeaders($this->basicAuth($intruder))->get("/api/v1/institution/quizzes/{$quizId}")->assertNotFound();
        $this->withHeaders($this->basicAuth($intruder))->patch("/api/v1/institution/quizzes/{$quizId}", ['title' => 'Diganti'])->assertNotFound();
        $this->withHeaders($this->basicAuth($intruder))->delete("/api/v1/institution/quizzes/{$quizId}")->assertNotFound();
        $this->assertDatabaseHas('quizzes', ['id' => $quizId]);

        // Kuis hanya bisa dibuat pada materi program milik institusi sendiri.
        $otherProgramId = $this->program($ownerInstitutionId);
        $otherMaterialId = $this->material($otherProgramId, 'Materi Institusi Lain');
        $this->withHeaders($this->basicAuth($intruder))->post("/api/v1/institution/materials/{$otherMaterialId}/quizzes", [
            'title' => 'Kuis Menyusup',
        ])->assertNotFound();
    }

    public function test_institusi_belum_terverifikasi_tidak_dapat_membuat_kuis(): void
    {
        [$institutionUser, $institutionId] = $this->institution('pending');
        $programId = $this->program($institutionId);
        $materialId = $this->material($programId);

        $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/materials/{$materialId}/quizzes", ['title' => 'Kuis'])
            ->assertForbidden();
    }

    public function test_admin_dapat_meninjau_kuis_dan_membatasi_statusnya(): void
    {
        [$institutionUser, $institutionId] = $this->institution();
        $programId = $this->program($institutionId);
        $materialId = $this->material($programId);
        $quizId = $this->quiz($materialId);
        $this->question($quizId);
        $admin = User::factory()->create(['role' => 'admin']);
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $this->withHeaders($this->basicAuth($admin))->get('/api/v1/admin/quizzes')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.questions_count', 1);
        $this->withHeaders($this->basicAuth($admin))->get("/api/v1/admin/quizzes/{$quizId}")
            ->assertOk()->assertJsonPath('data.questions.0.correct_option', 0);
        $this->withHeaders($this->basicAuth($admin))->patch("/api/v1/admin/quizzes/{$quizId}/status", ['status' => 'restricted'])
            ->assertOk()->assertJsonPath('data.status', 'restricted');
        $this->withHeaders($this->basicAuth($admin))->get('/api/v1/admin/quizzes?status=restricted')
            ->assertOk()->assertJsonCount(1, 'data');

        // Peran lain tidak boleh memakai endpoint admin.
        $this->withHeaders($this->basicAuth($pelajar))->get('/api/v1/admin/quizzes')->assertForbidden();
        $this->withHeaders($this->basicAuth($institutionUser))->patch("/api/v1/admin/quizzes/{$quizId}/status", ['status' => 'flagged'])
            ->assertForbidden();
    }

    public function test_pelajar_dapat_membuka_kuis_aktif_tanpa_kunci_jawaban(): void
    {
        [$institutionUser, $institutionId] = $this->institution();
        $programId = $this->program($institutionId);
        $materialId = $this->material($programId);
        $quizId = $this->quiz($materialId, ['attempt_limit' => 2, 'duration_minutes' => 30]);
        $this->question($quizId, 1);
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        // Belum mendaftar program.
        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/quizzes/{$quizId}")->assertForbidden();

        $this->enroll($pelajar, $programId);
        DB::table('quiz_attempts')->insert([
            'quiz_id' => $quizId, 'user_id' => $pelajar->id, 'score' => 50, 'answers' => json_encode([]),
            'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/quizzes/{$quizId}")
            ->assertOk()
            ->assertJsonPath('data.attempts_count', 1)
            ->assertJsonPath('data.attempts_remaining', 1)
            ->assertJsonPath('data.best_score', 50)
            ->assertJsonPath('data.questions.0.prompt', 'Apa itu Laravel?');

        // Kunci jawaban tidak dikirim ke pelajar.
        $learnerQuiz = $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/quizzes/{$quizId}")->json('data');
        $this->assertArrayNotHasKey('correct_option', $learnerQuiz['questions'][0]);

        // Kuis yang dibatasi admin tidak dapat dikerjakan.
        DB::table('quizzes')->where('id', $quizId)->update(['status' => 'restricted']);
        $this->withHeaders($this->basicAuth($pelajar))->get("/api/v1/quizzes/{$quizId}")->assertForbidden();
    }
}
