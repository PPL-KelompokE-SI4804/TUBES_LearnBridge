<?php

namespace Tests\Feature;

use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelajar_dapat_mengakses_pusat_komentar_dan_tab_aktivitas(): void
    {
        $pembuatTopik = User::factory()->create(['role' => 'pelajar']);
        $penanggap = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pembuatTopik->id,
            'title' => 'Diskusi Struktur Database',
            'body' => 'Bagaimana relasi tabel comments ke discussions?',
            'status' => 'visible',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $penanggap->id,
            'body' => 'Relasinya menggunakan foreign key discussion_id.',
            'status' => 'visible',
        ]);

        $this->actingAs($pembuatTopik)
            ->get('/modul/komentar?tab=incoming')
            ->assertOk()
            ->assertSee('Pusat Komentar & Moderasi')
            ->assertSee('Relasinya menggunakan foreign key discussion_id.');
    }

    public function test_pelajar_dapat_menandai_dan_admin_dapat_memoderasi_komentar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pelajarA = User::factory()->create(['role' => 'pelajar']);
        $pelajarB = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pelajarA->id,
            'title' => 'Topik Moderasi Komentar',
            'body' => 'Isi topik.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajarA->id,
            'body' => 'Komentar yang akan ditandai.',
            'status' => 'visible',
        ]);

        $this->actingAs($pelajarB)
            ->patch("/modul/komentar/{$comment->id}/moderate")
            ->assertRedirect('/modul/komentar');

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 'flagged',
        ]);

        $this->actingAs($admin)
            ->patch("/modul/komentar/{$comment->id}/moderate", [
                'status' => 'hidden',
                'moderation_note' => 'Disembunyikan oleh admin',
            ])
            ->assertRedirect('/modul/komentar');

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 'hidden',
            'moderation_note' => 'Disembunyikan oleh admin',
        ]);
    }
}