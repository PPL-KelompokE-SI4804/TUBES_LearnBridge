<?php

namespace Tests\Feature;

use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ForumCommentTest extends TestCase
{
    use DatabaseTransactions;

    private function basicAuthHeaders(User $user): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode($user->email . ':password'),
            'Accept' => 'application/json',
        ];
    }

    public function test_tamu_tanpa_autentikasi_ditolak_mengakses_komentar(): void
    {
        $pemilik = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pemilik->id,
            'title' => 'Diskusi Publik untuk Tes Komentar',
            'body' => 'Konten diskusi untuk menguji autentikasi endpoint komentar forum.',
            'status' => 'visible',
        ]);

        $this->getJson("/api/v1/forum-threads/{$thread->id}/comments")
            ->assertUnauthorized();
    }

    public function test_pelajar_dapat_melihat_dan_mencari_komentar_dalam_thread(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Struktur Database',
            'body' => 'Bagaimana cara melakukan normalisasi tabel pada proyek Laravel?',
            'status' => 'visible',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Pastikan setiap tabel memiliki primary key dan foreign key yang jelas.',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Gunakan migration untuk menjaga konsistensi skema database tim.',
        ]);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->getJson("/api/v1/forum-threads/{$thread->id}/comments?search=migration");

        $response->assertOk()
            ->assertJsonFragment(['body' => 'Gunakan migration untuk menjaga konsistensi skema database tim.'])
            ->assertJsonMissing(['body' => 'Pastikan setiap tabel memiliki primary key dan foreign key yang jelas.']);
    }

    public function test_pelajar_dapat_menambahkan_komentar_baru(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Tanya Jawab REST API',
            'body' => 'Apakah status code 201 wajib digunakan saat resource baru berhasil dibuat?',
            'status' => 'visible',
        ]);

        $response = $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->postJson("/api/v1/forum-threads/{$thread->id}/comments", [
                'body' => 'Benar, HTTP 201 Created adalah standar untuk pembuatan data baru.',
            ]);

        $response->assertCreated()
            ->assertJsonFragment([
                'body' => 'Benar, HTTP 201 Created adalah standar untuk pembuatan data baru.',
            ]);

        $this->assertDatabaseHas('comments', [
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Benar, HTTP 201 Created adalah standar untuk pembuatan data baru.',
        ]);
    }

    public function test_pelajar_gagal_berkomentar_pada_diskusi_yang_diarsipkan(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Sudah Ditutup',
            'body' => 'Diskusi ini sudah selesai dan diarsipkan oleh administrator.',
            'status' => 'archived',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->postJson("/api/v1/forum-threads/{$thread->id}/comments", [
                'body' => 'Mencoba mengirim komentar pada diskusi yang sudah diarsipkan.',
            ])
            ->assertUnprocessable();
    }

    public function test_validasi_gagal_jika_komentar_terlalu_pendek(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Validasi Komentar',
            'body' => 'Pengujian validasi panjang minimal isi komentar pada forum.',
            'status' => 'visible',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->postJson("/api/v1/forum-threads/{$thread->id}/comments", [
                'body' => 'Ok',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['body']);
    }

    public function test_pemilik_komentar_dapat_memperbarui_komentarnya(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Edit Komentar',
            'body' => 'Pengujian pembaruan komentar oleh pengguna yang menulisnya.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Komentar awal sebelum diperbaiki.',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pelajar))
            ->putJson("/api/v1/forum-threads/{$thread->id}/comments/{$comment->id}", [
                'body' => 'Komentar yang sudah diperbarui dengan penjelasan lebih detail.',
            ])
            ->assertOk()
            ->assertJsonFragment([
                'body' => 'Komentar yang sudah diperbarui dengan penjelasan lebih detail.',
            ]);
    }

    public function test_pemilik_thread_berhak_menghapus_komentar_pada_diskusinya(): void
    {
        $pemilikThread = User::factory()->create(['role' => 'pelajar']);
        $komentator = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pemilikThread->id,
            'title' => 'Diskusi Moderasi Pemilik Thread',
            'body' => 'Pemilik thread dapat menghapus komentar yang tidak relevan di topiknya.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $komentator->id,
            'body' => 'Komentar promosi tidak relevan di dalam diskusi belajar.',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pemilikThread))
            ->deleteJson("/api/v1/forum-threads/{$thread->id}/comments/{$comment->id}")
            ->assertOk();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_pengguna_lain_ditolak_mengubah_atau_menghapus_komentar_orang_lain(): void
    {
        $pemilikThread = User::factory()->create(['role' => 'pelajar']);
        $komentator = User::factory()->create(['role' => 'pelajar']);
        $pihakKetiga = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pemilikThread->id,
            'title' => 'Diskusi Proteksi Hak Akses Komentar',
            'body' => 'Memastikan pihak ketiga tidak bisa mengubah maupun menghapus komentar.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $komentator->id,
            'body' => 'Komentar asli dari komentator terdaftar.',
        ]);

        $this->withHeaders($this->basicAuthHeaders($pihakKetiga))
            ->putJson("/api/v1/forum-threads/{$thread->id}/comments/{$comment->id}", [
                'body' => 'Percobaan mengubah komentar milik orang lain.',
            ])
            ->assertForbidden();

        $this->withHeaders($this->basicAuthHeaders($pihakKetiga))
            ->deleteJson("/api/v1/forum-threads/{$thread->id}/comments/{$comment->id}")
            ->assertForbidden();
    }

    public function test_halaman_web_forum_menampilkan_pembuat_dan_jumlah_reply(): void
    {
        $pembuat = User::factory()->create(['name' => 'Maura Resky', 'role' => 'pelajar']);
        $pembaca = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pembuat->id,
            'title' => 'Panduan Integrasi Web Forum LearnBridge',
            'body' => 'Topik ini menguji tampilan nama pembuat dan jumlah reply pada halaman web.',
            'status' => 'visible',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pembaca->id,
            'body' => 'Terima kasih atas penjelasannya, sangat membantu.',
        ]);

        $this->actingAs($pembaca)
            ->get('/modul/forum')
            ->assertOk()
            ->assertSee('Panduan Integrasi Web Forum LearnBridge')
            ->assertSee('Maura Resky')
            ->assertSee('1 Reply');
    }

    public function test_pelajar_dapat_mengirim_balasan_komentar_melalui_web(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Uji Kirim Reply dari Web',
            'body' => 'Menguji pengiriman balasan komentar melalui form halaman detail forum.',
            'status' => 'visible',
        ]);

        $this->actingAs($pelajar)
            ->post("/modul/forum/{$thread->id}/comments", [
                'body' => 'Ini adalah balasan komentar yang dikirim melalui antarmuka web.',
            ])
            ->assertRedirect("/modul/forum/{$thread->id}");

        $this->assertDatabaseHas('comments', [
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Ini adalah balasan komentar yang dikirim melalui antarmuka web.',
        ]);
    }
}