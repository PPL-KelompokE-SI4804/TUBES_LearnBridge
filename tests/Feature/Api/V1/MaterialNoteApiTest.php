<?php

namespace Tests\Feature\Api\V1;

use App\Models\MaterialNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// PBI 15 - API catatan pribadi pada materi.
class MaterialNoteApiTest extends TestCase
{
    use RefreshDatabase;

    private function basicAuth(User $user): array
    {
        return ['Authorization' => 'Basic '.base64_encode($user->email.':password'), 'Accept' => 'application/json'];
    }

    // Materi pada kursus tayang; pelajar yang dikembalikan sudah terdaftar.
    private function context(): array
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi API', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Catatan API', 'status' => 'published',
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi Catatan',
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $learner = $this->enrolledLearner($courseId);
        return [$learner, $materialId, $courseId];
    }

    private function enrolledLearner(int $courseId): User
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        DB::table('enrollments')->insert([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return $learner;
    }

    public function test_pelajar_membuat_melihat_mengubah_dan_menghapus_catatan(): void
    {
        [$learner, $materialId] = $this->context();
        $auth = $this->basicAuth($learner);

        $id = $this->withHeaders($auth)->postJson("/api/v1/materials/{$materialId}/notes", ['body' => 'Poin penting'])
            ->assertCreated()->assertJsonPath('data.body', 'Poin penting')->assertJsonPath('data.material.id', $materialId)
            ->json('data.id');
        $this->assertDatabaseHas('material_notes', ['id' => $id, 'user_id' => $learner->id, 'material_id' => $materialId]);

        $this->withHeaders($auth)->getJson('/api/v1/users/me/material-notes')->assertOk()->assertJsonCount(1, 'data');
        $this->withHeaders($auth)->getJson("/api/v1/materials/{$materialId}/notes")->assertOk()->assertJsonPath('data.0.id', $id);
        $this->withHeaders($auth)->getJson("/api/v1/users/me/material-notes/{$id}")->assertOk()->assertJsonPath('data.body', 'Poin penting');

        $this->withHeaders($auth)->patchJson("/api/v1/users/me/material-notes/{$id}", ['body' => 'Sudah diperbarui'])
            ->assertOk()->assertJsonPath('data.body', 'Sudah diperbarui');

        $this->withHeaders($auth)->deleteJson("/api/v1/users/me/material-notes/{$id}")->assertNoContent();
        $this->assertDatabaseMissing('material_notes', ['id' => $id]);
        $this->withHeaders($auth)->getJson("/api/v1/users/me/material-notes/{$id}")->assertNotFound();
    }

    public function test_validasi_isi_catatan_mengikuti_batas_yang_sama_dengan_web(): void
    {
        [$learner, $materialId] = $this->context();
        $auth = $this->basicAuth($learner);
        $max = MaterialNote::BODY_MAX_LENGTH;

        $this->withHeaders($auth)->postJson("/api/v1/materials/{$materialId}/notes", [])->assertUnprocessable()->assertJsonValidationErrors('body');
        $this->withHeaders($auth)->postJson("/api/v1/materials/{$materialId}/notes", ['body' => ['bukan teks']])->assertUnprocessable()->assertJsonValidationErrors('body');
        $this->withHeaders($auth)->postJson("/api/v1/materials/{$materialId}/notes", ['body' => str_repeat('a', $max + 1)])->assertUnprocessable()->assertJsonValidationErrors('body');
        $id = $this->withHeaders($auth)->postJson("/api/v1/materials/{$materialId}/notes", ['body' => str_repeat('a', $max)])->assertCreated()->json('data.id');
        $this->withHeaders($auth)->patchJson("/api/v1/users/me/material-notes/{$id}", ['body' => ''])->assertUnprocessable()->assertJsonValidationErrors('body');
        $this->withHeaders($auth)->postJson('/api/v1/materials/999999/notes', ['body' => 'x'])->assertNotFound();
    }

    public function test_pelajar_tidak_dapat_mengakses_catatan_atau_materi_orang_lain(): void
    {
        [$owner, $materialId, $courseId] = $this->context();
        $other = $this->enrolledLearner($courseId);
        $notEnrolled = User::factory()->create(['role' => 'pelajar']);
        $noteId = DB::table('material_notes')->insertGetId([
            'user_id' => $owner->id, 'material_id' => $materialId, 'body' => 'Rahasia pemilik', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $auth = $this->basicAuth($other);

        $this->withHeaders($auth)->getJson("/api/v1/users/me/material-notes/{$noteId}")->assertNotFound();
        $this->withHeaders($auth)->patchJson("/api/v1/users/me/material-notes/{$noteId}", ['body' => 'Diubah'])->assertNotFound();
        $this->withHeaders($auth)->deleteJson("/api/v1/users/me/material-notes/{$noteId}")->assertNotFound();
        $this->withHeaders($auth)->getJson('/api/v1/users/me/material-notes')->assertOk()->assertJsonCount(0, 'data')->assertDontSee('Rahasia pemilik');
        $this->withHeaders($auth)->getJson("/api/v1/materials/{$materialId}/notes")->assertOk()->assertJsonCount(0, 'data');
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Rahasia pemilik']);

        // Belum terdaftar pada program materi: tidak boleh membuat / membaca catatan materi itu.
        $this->withHeaders($this->basicAuth($notEnrolled))->postJson("/api/v1/materials/{$materialId}/notes", ['body' => 'x'])->assertForbidden();
        $this->withHeaders($this->basicAuth($notEnrolled))->getJson("/api/v1/materials/{$materialId}/notes")->assertForbidden();
    }

    public function test_autentikasi_dan_peran_endpoint_catatan(): void
    {
        [, $materialId] = $this->context();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->getJson('/api/v1/users/me/material-notes')->assertUnauthorized();
        $this->postJson("/api/v1/materials/{$materialId}/notes", ['body' => 'x'])->assertUnauthorized();
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/users/me/material-notes')->assertForbidden();
        $this->withHeaders($this->basicAuth($admin))->postJson("/api/v1/materials/{$materialId}/notes", ['body' => 'x'])->assertForbidden();
        $this->assertDatabaseCount('material_notes', 0);
    }

    // ===== PBI 15: format error API v1 { message, errors } =====

    public function test_error_api_catatan_berformat_message_dan_errors(): void
    {
        [$learner, $materialId] = $this->context();
        $outsider = User::factory()->create(['role' => 'pelajar']);

        $this->withHeaders($this->basicAuth($learner))->postJson('/api/v1/materials/999999/notes', ['body' => 'Isi'])
            ->assertNotFound()->assertExactJson(['message' => 'Materi tidak ditemukan.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($outsider))->postJson("/api/v1/materials/{$materialId}/notes", ['body' => 'Isi'])
            ->assertForbidden()->assertExactJson(['message' => 'Daftar program terlebih dahulu untuk membuat catatan pada materi ini.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($learner))->getJson('/api/v1/users/me/material-notes/999999')
            ->assertNotFound()->assertExactJson(['message' => 'Catatan tidak ditemukan.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($learner))->postJson("/api/v1/materials/{$materialId}/notes", ['body' => str_repeat('a', 5001)])
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'Isi catatan maksimal 5000 karakter.', 'errors' => ['body' => ['Isi catatan maksimal 5000 karakter.']]]);
        $this->withHeaders($this->basicAuth($learner))->postJson("/api/v1/materials/{$materialId}/notes", [])
            ->assertUnprocessable()->assertJsonPath('message', 'Isi catatan wajib diisi.');
        $this->withHeaders(['Authorization' => 'Basic '.base64_encode($learner->email.':salah'), 'Accept' => 'application/json'])
            ->getJson('/api/v1/users/me/material-notes')
            ->assertUnauthorized()->assertExactJson(['message' => 'Kredensial API tidak valid.', 'errors' => []]);
        $this->assertDatabaseCount('material_notes', 0);
    }
}
