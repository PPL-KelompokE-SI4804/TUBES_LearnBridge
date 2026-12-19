<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// PBI 16 - API bookmark kursus.
class BookmarkApiTest extends TestCase
{
    use RefreshDatabase;

    private function basicAuth(User $user): array
    {
        return ['Authorization' => 'Basic '.base64_encode($user->email.':password'), 'Accept' => 'application/json'];
    }

    private function course(string $status = 'published'): int
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi API', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Bookmark API', 'status' => $status,
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_pelajar_menyimpan_mengecek_melihat_dan_menghapus_bookmark(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $courseId = $this->course();
        $auth = $this->basicAuth($learner);

        $this->withHeaders($auth)->getJson("/api/v1/users/me/bookmarks/{$courseId}")->assertNotFound()->assertJsonPath('bookmarked', false);

        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])
            ->assertCreated()->assertJsonPath('data.course_id', $courseId)->assertJsonPath('data.course.title', 'Kursus Bookmark API');
        $this->withHeaders($auth)->getJson("/api/v1/users/me/bookmarks/{$courseId}")->assertOk()->assertJsonPath('bookmarked', true);
        $this->withHeaders($auth)->getJson('/api/v1/users/me/bookmarks')->assertOk()->assertJsonCount(1, 'data');

        $this->withHeaders($auth)->deleteJson("/api/v1/users/me/bookmarks/{$courseId}")->assertNoContent();
        $this->assertDatabaseCount('bookmarks', 0);
        $this->assertDatabaseHas('courses', ['id' => $courseId]);
        $this->withHeaders($auth)->deleteJson("/api/v1/users/me/bookmarks/{$courseId}")->assertNotFound();
    }

    public function test_bookmark_tidak_boleh_duplikat(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $courseId = $this->course();
        $auth = $this->basicAuth($learner);

        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])->assertCreated();
        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])
            ->assertOk()->assertJsonPath('message', 'Kursus sudah ada di bookmark Anda.');
        $this->assertDatabaseCount('bookmarks', 1);
    }

    public function test_validasi_input_dan_kursus_tidak_tayang(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $auth = $this->basicAuth($learner);

        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', [])->assertUnprocessable()->assertJsonValidationErrors('courseId');
        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => 'abc'])->assertUnprocessable()->assertJsonValidationErrors('courseId');
        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => 999999])->assertNotFound();
        $this->withHeaders($auth)->postJson('/api/v1/users/me/bookmarks', ['courseId' => $this->course('draft')])->assertNotFound();
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_bookmark_pengguna_lain_tidak_terlihat_dan_tidak_terhapus(): void
    {
        $owner = User::factory()->create(['role' => 'pelajar']);
        $other = User::factory()->create(['role' => 'pelajar']);
        $courseId = $this->course();
        $this->withHeaders($this->basicAuth($owner))->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])->assertCreated();

        $auth = $this->basicAuth($other);
        $this->withHeaders($auth)->getJson('/api/v1/users/me/bookmarks')->assertOk()->assertJsonCount(0, 'data');
        $this->withHeaders($auth)->getJson("/api/v1/users/me/bookmarks/{$courseId}")->assertNotFound();
        $this->withHeaders($auth)->deleteJson("/api/v1/users/me/bookmarks/{$courseId}")->assertNotFound();
        $this->assertDatabaseHas('bookmarks', ['user_id' => $owner->id, 'program_id' => $courseId]);
    }

    public function test_autentikasi_peran_dan_tidak_ada_endpoint_update(): void
    {
        $courseId = $this->course();
        $learner = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->getJson('/api/v1/users/me/bookmarks')->assertUnauthorized();
        $this->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])->assertUnauthorized();
        $this->withHeaders($this->basicAuth($admin))->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])->assertForbidden();

        $this->withHeaders($this->basicAuth($learner))->postJson('/api/v1/users/me/bookmarks', ['courseId' => $courseId])->assertCreated();
        $this->withHeaders($this->basicAuth($learner))->putJson("/api/v1/users/me/bookmarks/{$courseId}", [])->assertMethodNotAllowed();
        $this->withHeaders($this->basicAuth($learner))->patchJson("/api/v1/users/me/bookmarks/{$courseId}", [])->assertMethodNotAllowed();
    }

    // ===== PBI 16: format error API v1 { message, errors } =====

    public function test_error_api_bookmark_berformat_message_dan_errors(): void
    {
        $learner = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);
        $draft = $this->course('draft');

        $this->postJson('/api/v1/users/me/bookmarks', ['courseId' => 1])
            ->assertUnauthorized()->assertHeader('WWW-Authenticate')
            ->assertExactJson(['message' => 'Kredensial API tidak valid.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($admin))->getJson('/api/v1/users/me/bookmarks')
            ->assertForbidden()->assertExactJson(['message' => 'Anda tidak memiliki hak akses.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($learner))->postJson('/api/v1/users/me/bookmarks', ['courseId' => $draft])
            ->assertNotFound()->assertExactJson(['message' => 'Kursus tidak ditemukan.', 'errors' => []]);
        $this->withHeaders($this->basicAuth($learner))->getJson('/api/v1/users/me/bookmarks/999999')
            ->assertNotFound()->assertExactJson(['message' => 'Kursus tidak ada di bookmark Anda.', 'errors' => [], 'bookmarked' => false]);
        $this->withHeaders($this->basicAuth($learner))->postJson('/api/v1/users/me/bookmarks', ['courseId' => 'satu'])
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'courseId harus berupa angka.', 'errors' => ['courseId' => ['courseId harus berupa angka.']]]);
        $this->withHeaders($this->basicAuth($learner))->postJson('/api/v1/users/me/bookmarks', [])
            ->assertUnprocessable()->assertJsonPath('message', 'courseId wajib diisi.');
        $this->assertDatabaseCount('bookmarks', 0);
    }
}
