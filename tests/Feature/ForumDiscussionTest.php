<?php

namespace Tests\Feature;

use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ForumDiscussionTest extends TestCase
{
    use DatabaseTransactions;

    private function basicAuthHeaders(User $user): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode($user->email . ':password'),
            'Accept' => 'application/json',
        ];
    }

    public function test_tamu_tanpa_autentikasi_ditolak_mengakses_forum(): void
    {
        $response = $this->getJson('/api/v1/forum-threads');

        $response->assertUnauthorized();
    }

    public function test_pelajar_dapat_melihat_daftar_statistik_dan_mencari_diskusi(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Tips Menyelesaikan Proyek Laravel',
            'body' => 'Gunakan struktur MVC yang bersih agar mudah dipelihara bersama tim.',
            'status' => 'visible',
        ]);

        ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Tersembunyi Moderasi',
            'body' => 'Konten ini tidak boleh tampil ke pelajar biasa.',
            'status' => 'hidden',
        ]);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->getJson('/api/v1/forum-threads?search=Laravel');

        $response->assertOk()
            ->assertJsonStructure(['message', 'statistics', 'data'])
            ->assertJsonFragment(['title' => 'Tips Menyelesaikan Proyek Laravel'])
            ->assertJsonMissing(['title' => 'Diskusi Tersembunyi Moderasi']);
    }

    public function test_pelajar_dapat_membuat_topik_diskusi_baru(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->postJson('/api/v1/forum-threads', [
                'title' => 'Cara Menggunakan Eloquent Relationship',
                'body' => 'Bagaimana mendefinisikan relasi hasMany dan belongsTo pada Laravel?',
                'status' => 'hidden', // pelajar tidak boleh mem-bypass status hidden
            ]);

        $response->assertCreated()
            ->assertJsonFragment([
                'title' => 'Cara Menggunakan Eloquent Relationship',
                'status' => 'visible',
            ]);

        $this->assertDatabaseHas('discussions', [
            'user_id' => $pelajar->id,
            'title' => 'Cara Menggunakan Eloquent Relationship',
            'status' => 'visible',
        ]);
    }

    public function test_validasi_gagal_jika_judul_atau_isi_diskusi_terlalu_pendek(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->postJson('/api/v1/forum-threads', [
                'title' => 'Tes',
                'body' => 'Terlalu singkat',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_pelajar_dapat_melihat_detail_diskusi_beserta_komentar(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Detail Thread Forum',
            'body' => 'Isi lengkap diskusi untuk menguji halaman detail dan komentar.',
            'status' => 'visible',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Komentar pertama pada topik diskusi ini.',
        ]);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->getJson("/api/v1/forum-threads/{$thread->id}");

        $response->assertOk()
            ->assertJsonFragment(['title' => 'Diskusi Detail Thread Forum'])
            ->assertJsonFragment(['body' => 'Komentar pertama pada topik diskusi ini.']);
    }

    public function test_pemilik_dapat_memperbarui_diskusi_miliknya(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Judul Diskusi Lama',
            'body' => 'Isi diskusi sebelum dilakukan pembaruan konten oleh pemilik.',
            'status' => 'visible',
        ]);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->putJson("/api/v1/forum-threads/{$thread->id}", [
                'title' => 'Judul Diskusi Sudah Diperbarui',
                'body' => 'Isi diskusi setelah diperbarui dengan penjelasan yang lebih lengkap.',
            ]);

        $response->assertOk()
            ->assertJsonFragment(['title' => 'Judul Diskusi Sudah Diperbarui']);
    }

    public function test_pelajar_lain_ditolak_saat_mengubah_atau_menghapus_diskusi_orang_lain(): void
    {
        $pemilik = User::factory()->create(['role' => 'pelajar']);
        $pelajarLain = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pemilik->id,
            'title' => 'Topik Diskusi Milik Pemilik',
            'body' => 'Konten diskusi yang dilindungi dari modifikasi atau penghapusan pihak lain.',
            'status' => 'visible',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pelajarLain))
            ->putJson("/api/v1/forum-threads/{$thread->id}", [
                'title' => 'Percobaan Edit Ilegal',
                'body' => 'Konten ini seharusnya ditolak oleh sistem otorisasi.',
            ])
            ->assertForbidden();

        $this->withHeaders($this->basicAuthHeaders($pelajarLain))
            ->deleteJson("/api/v1/forum-threads/{$thread->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('discussions', ['id' => $thread->id]);
    }

    public function test_admin_dapat_memoderasi_status_dan_menghapus_diskusi(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Untuk Moderasi Admin',
            'body' => 'Konten diskusi yang akan diuji moderasi status dan penghapusannya oleh admin.',
            'status' => 'visible',
        ]);

        $this->withHeaders($this->basicAuthHeaders($admin))
            ->patchJson("/api/v1/forum-threads/{$thread->id}/status", [
                'status' => 'archived',
            ])
            ->assertOk();

        $this->assertDatabaseHas('discussions', [
            'id' => $thread->id,
            'status' => 'archived',
        ]);

        $this->withHeaders($this->basicAuthHeaders($admin))
            ->deleteJson("/api/v1/forum-threads/{$thread->id}")
            ->assertOk();

        $this->assertDatabaseMissing('discussions', ['id' => $thread->id]);
    }
}