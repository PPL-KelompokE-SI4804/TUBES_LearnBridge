<?php

namespace Tests\Browser;

use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Pbi17ForumDiscussionTest extends DuskTestCase
{
    public function test_tamu_tanpa_login_diarahkan_ke_halaman_login_saat_akses_forum(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                    ->visit('/modul/forum')
                    ->assertPathIs('/login');
        });
    }

    public function test_pelajar_dapat_melihat_daftar_dan_mencari_diskusi(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $keyword = 'LaravelDusk' . uniqid();

        $visibleThread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Tips Menyelesaikan Proyek ' . $keyword,
            'body' => 'Gunakan struktur MVC yang bersih agar mudah dipelihara bersama tim.',
            'status' => 'visible',
        ]);

        $hiddenThread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Tersembunyi ' . $keyword,
            'body' => 'Konten ini tidak boleh tampil ke pelajar biasa.',
            'status' => 'hidden',
        ]);

        $this->browse(function (Browser $browser) use ($pelajar, $keyword, $visibleThread, $hiddenThread) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/forum')
                    ->type('#fm_search', $keyword)
                    ->press('Terapkan')
                    ->waitForText($visibleThread->title)
                    ->assertSee($visibleThread->title)
                    ->assertDontSee($hiddenThread->title);
        });
    }

    public function test_pelajar_dapat_membuat_topik_diskusi_baru(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $judul = 'Cara Menggunakan Eloquent Relationship ' . uniqid();

        $this->browse(function (Browser $browser) use ($pelajar, $judul) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/forum')
                    ->type('#forum_title', $judul)
                    ->type('#forum_body', 'Bagaimana mendefinisikan relasi hasMany dan belongsTo pada Laravel?')
                    ->press('Publikasikan Diskusi')
                    ->waitForText($judul)
                    ->assertSee($judul);
        });
    }

    public function test_validasi_gagal_jika_judul_atau_isi_diskusi_terlalu_pendek(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $this->browse(function (Browser $browser) use ($pelajar) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/forum')
                    ->type('#forum_title', 'Tes')
                    ->type('#forum_body', 'Pendek')
                    ->press('Publikasikan Diskusi')
                    ->waitFor('.fm-alert-error')
                    ->assertPresent('.fm-alert-error');
        });
    }

    public function test_pelajar_dapat_melihat_detail_diskusi_dan_mengirim_balasan(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Diskusi Detail Thread Forum ' . uniqid(),
            'body' => 'Isi lengkap diskusi untuk menguji halaman detail dan komentar.',
            'status' => 'visible',
        ]);

        $balasan = 'Komentar balasan pertama melalui Laravel Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($pelajar, $thread, $balasan) {
            $browser->loginAs($pelajar)
                    ->visit("/modul/forum/{$thread->id}")
                    ->assertSee($thread->title)
                    ->assertSee($thread->body)
                    ->type('.fm-reply-inline textarea[name="body"]', $balasan)
                    ->press('Kirim Balasan')
                    ->waitForText($balasan)
                    ->assertSee($balasan);
        });
    }

    public function test_pemilik_dapat_memperbarui_diskusi_dan_balasan_miliknya(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Judul Diskusi Lama ' . uniqid(),
            'body' => 'Isi diskusi sebelum dilakukan pembaruan konten oleh pemilik.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Balasan awal sebelum diedit.',
        ]);

        $judulBaru = 'Judul Diskusi Sudah Diperbarui ' . uniqid();
        $balasanBaru = 'Balasan sudah diperbarui via Dusk ' . uniqid();

        $this->browse(function (Browser $browser) use ($pelajar, $thread, $comment, $judulBaru, $balasanBaru) {
            $browser->loginAs($pelajar)
                    ->visit("/modul/forum/{$thread->id}")
                    ->click('button[data-toggle-edit="edit-topic-panel"]')
                    ->waitFor('#edit_thread_title')
                    ->clear('#edit_thread_title')
                    ->type('#edit_thread_title', $judulBaru)
                    ->clear('#edit_thread_body')
                    ->type('#edit_thread_body', 'Isi diskusi setelah diperbarui dengan penjelasan lengkap.')
                    ->press('Simpan Perubahan')
                    ->waitForText($judulBaru)
                    ->assertSee($judulBaru)
                    ->click("button[data-toggle-edit='edit-comment-{$comment->id}']")
                    ->waitFor("#edit-comment-{$comment->id} textarea[name='body']")
                    ->clear("#edit-comment-{$comment->id} textarea[name='body']")
                    ->type("#edit-comment-{$comment->id} textarea[name='body']", $balasanBaru)
                    ->click("#edit-comment-{$comment->id} button[type='submit']")
                    ->waitForText($balasanBaru)
                    ->assertSee($balasanBaru);
        });
    }

    public function test_pelajar_lain_tidak_melihat_tombol_edit_atau_hapus_pada_diskusi_orang_lain(): void
    {
        $pemilik = User::factory()->create(['role' => 'pelajar']);
        $pelajarLain = User::factory()->create(['role' => 'pelajar']);

        $thread = ForumThread::create([
            'user_id' => $pemilik->id,
            'title' => 'Topik Diskusi Milik Pemilik ' . uniqid(),
            'body' => 'Konten diskusi yang dilindungi dari modifikasi atau penghapusan pihak lain.',
            'status' => 'visible',
        ]);

        $this->browse(function (Browser $browser) use ($pelajarLain, $thread) {
            $browser->loginAs($pelajarLain)
                    ->visit("/modul/forum/{$thread->id}")
                    ->assertSee($thread->title)
                    ->assertMissing('button[data-toggle-edit="edit-topic-panel"]')
                    ->assertDontSee('Hapus');
        });
    }

    public function test_admin_dapat_memoderasi_status_dan_menghapus_diskusi(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Moderasi Admin ' . uniqid(),
            'body' => 'Konten diskusi yang akan diuji moderasi status dan penghapusannya oleh admin.',
            'status' => 'visible',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $thread) {
            $browser->loginAs($admin)
                    ->visit("/modul/forum/{$thread->id}")
                    ->click('button[data-toggle-edit="edit-topic-panel"]')
                    ->waitFor('#edit_thread_status')
                    ->select('#edit_thread_status', 'archived')
                    ->press('Simpan Perubahan')
                    ->waitForText('Archived')
                    ->assertSee('Archived')
                    ->visit('/modul/forum')
                    ->type('#fm_search', $thread->title)
                    ->press('Terapkan')
                    ->waitForText($thread->title)
                    ->press('Hapus')
                    ->waitFor('#lbDeleteModal.is-open')
                    ->click('#lbConfirmDeleteBtn')
                    ->waitUntilMissingText($thread->title)
                    ->assertDontSee($thread->title);
        });
    }
}
