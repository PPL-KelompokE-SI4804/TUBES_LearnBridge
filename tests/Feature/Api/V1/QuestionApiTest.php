<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuestionApiTest extends TestCase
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

    private function learningQuiz(string $verificationStatus = 'approved'): array
    {
        [$user, $institutionId] = $this->institution($verificationStatus);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Uji', 'status' => 'published',
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi Uji', 'body' => 'Isi materi.',
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $quizId = DB::table('quizzes')->insertGetId([
            'material_id' => $materialId, 'title' => 'Kuis Uji', 'passing_score' => 70,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return [$user, $quizId, $courseId];
    }

    private function question(int $quizId, array $overrides = []): int
    {
        return DB::table('questions')->insertGetId([
            'quiz_id' => $quizId,
            'prompt' => $overrides['prompt'] ?? 'Pertanyaan awal?',
            'options' => json_encode($overrides['options'] ?? ['Opsi A', 'Opsi B']),
            'correct_option' => $overrides['correct_option'] ?? 0,
            'points' => $overrides['points'] ?? 1,
            'sort_order' => $overrides['sort_order'] ?? 1,
            'type' => $overrides['type'] ?? 'multiple_choice',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_institusi_dapat_mengelola_soal_pada_kuisnya(): void
    {
        [$institutionUser, $quizId] = $this->learningQuiz();

        $first = $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/quizzes/{$quizId}/questions", [
                'prompt' => 'Apa kepanjangan MVC?',
                'options' => [' Model View Controller ', 'Main View Code'],
                'correct_option' => 0,
                'points' => 2,
            ])->assertCreated()
            ->assertJsonPath('data.prompt', 'Apa kepanjangan MVC?')
            // Opsi yang dikirim dengan spasi berlebih dibersihkan otomatis.
            ->assertJsonPath('data.options.0', 'Model View Controller')
            // Soal pertama pada kuis kosong menempati urutan 1.
            ->assertJsonPath('data.sort_order', 1);
        $questionId = $first->json('data.id');

        // Soal berikutnya diletakkan di akhir kuis.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/quizzes/{$quizId}/questions", [
                'prompt' => 'Laravel menggunakan bahasa apa?',
                'options' => ['PHP', 'Python'], 'correct_option' => 0,
            ])->assertCreated()->assertJsonPath('data.sort_order', 2);

        $this->withHeaders($this->basicAuth($institutionUser))->get("/api/v1/institution/quizzes/{$quizId}/questions")
            ->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('data.0.sort_order', 1);
        $this->withHeaders($this->basicAuth($institutionUser))->get("/api/v1/institution/questions/{$questionId}")
            ->assertOk()->assertJsonPath('data.correct_option', 0);

        $this->withHeaders($this->basicAuth($institutionUser))->patch("/api/v1/institution/questions/{$questionId}", [
            'prompt' => 'MVC merupakan singkatan dari apa?', 'points' => 3,
        ])->assertOk()->assertJsonPath('data.points', 3)->assertJsonPath('data.prompt', 'MVC merupakan singkatan dari apa?');

        $this->withHeaders($this->basicAuth($institutionUser))->delete("/api/v1/institution/questions/{$questionId}")
            ->assertOk();
        $this->assertDatabaseMissing('questions', ['id' => $questionId]);
        $this->withHeaders($this->basicAuth($institutionUser))->get("/api/v1/institution/quizzes/{$quizId}/questions")
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_validasi_kunci_jawaban_dan_tipe_soal(): void
    {
        [$institutionUser, $quizId] = $this->learningQuiz();

        // Kunci jawaban menunjuk opsi yang tidak ada (sesuai pola modul generik, ditolak 422).
        $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/quizzes/{$quizId}/questions", [
                'prompt' => 'Soal uji', 'options' => ['A', 'B'], 'correct_option' => 5,
            ], ['Accept' => 'application/json'])->assertStatus(422);

        // Soal benar/salah harus tepat dua opsi.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/quizzes/{$quizId}/questions", [
                'prompt' => 'Laravel berbasis PHP?', 'type' => 'true_false',
                'options' => ['Benar', 'Salah', 'Mungkin'], 'correct_option' => 0,
            ], ['Accept' => 'application/json'])->assertStatus(422);

        // Soal dengan satu opsi ditolak validasi.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->post("/api/v1/institution/quizzes/{$quizId}/questions", [
                'prompt' => 'Soal uji', 'options' => ['Hanya satu'], 'correct_option' => 0,
            ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors(['options']);

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_pembaruan_opsi_tanpa_kunci_yang_cocok_ditolak(): void
    {
        [$institutionUser, $quizId] = $this->learningQuiz();
        $questionId = $this->question($quizId, ['correct_option' => 1]);

        // Opsi dikurangi menjadi satu entri sehingga ditolak validasi jumlah opsi.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->patch("/api/v1/institution/questions/{$questionId}", ['options' => ['Hanya satu']], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors(['options']);

        // Opsi baru disertai kunci di luar rentangnya ditolak.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->patch("/api/v1/institution/questions/{$questionId}", ['options' => ['Baru A', 'Baru B'], 'correct_option' => 5], ['Accept' => 'application/json'])
            ->assertStatus(422);
        $this->assertDatabaseHas('questions', ['id' => $questionId, 'correct_option' => 1]);

        // Mengganti kunci ke opsi yang valid diperbolehkan.
        $this->withHeaders($this->basicAuth($institutionUser))
            ->patch("/api/v1/institution/questions/{$questionId}", ['correct_option' => 0, 'type' => 'true_false'])
            ->assertOk()->assertJsonPath('data.correct_option', 0);
    }

    public function test_soal_institusi_lain_tidak_dapat_diakses_dan_tidak_dapat_dihapus_saat_sudah_dikerjakan(): void
    {
        [$owner, $quizId] = $this->learningQuiz();
        $questionId = $this->question($quizId);
        [$intruder] = $this->learningQuiz();

        $this->withHeaders($this->basicAuth($intruder))->get("/api/v1/institution/quizzes/{$quizId}/questions")->assertNotFound();
        $this->withHeaders($this->basicAuth($intruder))->get("/api/v1/institution/questions/{$questionId}")->assertNotFound();
        $this->withHeaders($this->basicAuth($intruder))->patch("/api/v1/institution/questions/{$questionId}", ['prompt' => 'Diganti'])->assertNotFound();
        $this->withHeaders($this->basicAuth($intruder))->delete("/api/v1/institution/questions/{$questionId}")->assertNotFound();

        // Institusi belum terverifikasi tidak dapat menambah soal pada kuis miliknya sendiri.
        [$pending, $pendingQuizId] = $this->learningQuiz('pending');
        $this->withHeaders($this->basicAuth($pending))->post("/api/v1/institution/quizzes/{$pendingQuizId}/questions", [
            'prompt' => 'Soal uji', 'options' => ['A', 'B'], 'correct_option' => 0,
        ])->assertForbidden();

        // Kuis yang sudah dikerjakan tidak boleh kehilangan soalnya.
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        DB::table('enrollments')->insert([
            'user_id' => $pelajar->id, 'program_type' => 'course',
            'program_id' => DB::table('materials')->where('id', DB::table('quizzes')->where('id', $quizId)->value('material_id'))->value('program_id'),
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('quiz_attempts')->insert([
            'quiz_id' => $quizId, 'user_id' => $pelajar->id, 'score' => 100, 'answers' => json_encode([]),
            'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->withHeaders($this->basicAuth($owner))->delete("/api/v1/institution/questions/{$questionId}")
            ->assertStatus(409);
        $this->assertDatabaseHas('questions', ['id' => $questionId]);
    }

    public function test_admin_dapat_meninjau_soal_dan_pelajar_ditolak(): void
    {
        [$institutionUser, $quizId] = $this->learningQuiz();
        $questionId = $this->question($quizId, ['prompt' => 'Soal ditinjau']);
        $admin = User::factory()->create(['role' => 'admin']);
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $this->withHeaders($this->basicAuth($admin))->get('/api/v1/admin/questions')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.prompt', 'Soal ditinjau')
            ->assertJsonPath('data.0.quiz.title', 'Kuis Uji')
            ->assertJsonPath('data.0.material.title', 'Materi Uji');
        $this->withHeaders($this->basicAuth($admin))->get("/api/v1/admin/questions?quiz_id={$quizId}")
            ->assertOk()->assertJsonCount(1, 'data');
        $this->withHeaders($this->basicAuth($admin))->get("/api/v1/admin/questions/{$questionId}")
            ->assertOk()->assertJsonPath('data.correct_option', 0);

        $this->withHeaders($this->basicAuth($pelajar))->get('/api/v1/admin/questions')->assertForbidden();
        $this->withHeaders($this->basicAuth($institutionUser))->get('/api/v1/admin/questions')->assertForbidden();
    }
}
