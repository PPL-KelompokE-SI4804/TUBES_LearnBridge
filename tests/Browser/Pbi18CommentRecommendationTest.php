<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Pbi18CommentRecommendationTest extends DuskTestCase
{
    private function createSampleCourse(string $suffix): Course
    {
        $institutionId = DB::table('institutions')->value('id');

        if (!$institutionId) {
            $institusiUser = User::factory()->create(['role' => 'institusi']);
            $data = [
                'name' => 'Institusi Dusk ' . $suffix,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('institutions', 'user_id')) {
                $data['user_id'] = $institusiUser->id;
            }
            if (Schema::hasColumn('institutions', 'email')) {
                $data['email'] = 'institusi_' . $suffix . '@example.com';
            }
            if (Schema::hasColumn('institutions', 'status')) {
                $data['status'] = 'approved';
            }
            $institutionId = DB::table('institutions')->insertGetId($data);
        }

        $course = new Course();
        $course->title = 'Kursus Laravel Lanjutan ' . $suffix;

        if (Schema::hasColumn($course->getTable(), 'status')) {
            $course->status = 'published';
        }
        if (Schema::hasColumn($course->getTable(), 'description')) {
            $course->description = 'Deskripsi kursus untuk pengujian rekomendasi komentar.';
        }
        if (Schema::hasColumn($course->getTable(), 'institution_id')) {
            $course->institution_id = $institutionId;
        }

        $course->save();

        return $course;
    }

    public function test_tamu_tanpa_login_diarahkan_ke_login_saat_akses_modul_komentar(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                    ->visit('/modul/komentar')
                    ->assertPathIs('/login');
        });
    }

    public function test_pelajar_dapat_mengirim_komentar_dengan_rekomendasi_kursus(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Diskusi Rekomendasi ' . $uid,
            'body' => 'Mohon rekomendasi kursus terbaik untuk memperdalam backend.',
            'status' => 'visible',
        ]);

        $course = $this->createSampleCourse($uid);
        $isiKomentar = 'Saya sangat merekomendasikan kursus ini karena materinya terstruktur ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $thread, $course, $isiKomentar) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/komentar')
                    ->select('#cm_discussion_id', (string) $thread->id)
                    ->select('#cm_course_id', (string) $course->id)
                    ->type('#cm_body', $isiKomentar)
                    ->press('Kirim Komentar')
                    ->waitForText($isiKomentar)
                    ->assertSee($isiKomentar)
                    ->assertSee('Rekomendasi Kursus:')
                    ->assertSee($course->title);
        });
    }

    public function test_pelajar_dapat_mengirim_komentar_tanpa_lampiran_kursus(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Diskusi Umum ' . $uid,
            'body' => 'Diskusi umum tanpa lampiran kursus tertentu.',
            'status' => 'visible',
        ]);

        $isiKomentar = 'Setuju dengan pendapat di atas, sangat membantu ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $thread, $isiKomentar) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/komentar')
                    ->select('#cm_discussion_id', (string) $thread->id)
                    ->type('#cm_body', $isiKomentar)
                    ->press('Kirim Komentar')
                    ->waitForText($isiKomentar)
                    ->assertSee($isiKomentar);
        });
    }

    public function test_pelajar_dapat_memfilter_tab_dan_mencari_komentar(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Filter Komentar ' . $uid,
            'body' => 'Isi topik untuk pengujian pencarian komentar.',
            'status' => 'visible',
        ]);

        $course = $this->createSampleCourse($uid);

        $komentarDenganRekomendasi = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'recommended_course_id' => $course->id,
            'body' => 'Komentar rekomendasi khusus ' . $uid,
            'status' => 'visible',
        ]);

        $komentarBiasa = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Komentar biasa tanpa kursus ' . $uid,
            'status' => 'visible',
        ]);

        $this->browse(function (Browser $browser) use ($pelajar, $uid, $komentarDenganRekomendasi, $komentarBiasa) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/komentar?tab=recommended')
                    ->type('.cm-filter-bar input[name="search"]', $uid)
                    ->press('Terapkan')
                    ->waitForText($komentarDenganRekomendasi->body)
                    ->assertSee($komentarDenganRekomendasi->body)
                    ->assertDontSee($komentarBiasa->body);
        });
    }

    public function test_pemilik_dapat_mengedit_dan_menghapus_komentarnya(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();

        $thread = ForumThread::create([
            'user_id' => $pelajar->id,
            'title' => 'Topik Edit Hapus Komentar ' . $uid,
            'body' => 'Isi topik untuk menguji edit dan hapus komentar.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pelajar->id,
            'body' => 'Komentar awal sebelum diedit ' . $uid,
            'status' => 'visible',
        ]);

        $teksBaru = 'Komentar sudah diperbarui via Dusk ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $comment, $teksBaru) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/komentar?tab=mine')
                    ->waitFor("button[data-toggle-edit='edit-cm-{$comment->id}']")
                    ->click("button[data-toggle-edit='edit-cm-{$comment->id}']")
                    ->waitFor("#edit-cm-{$comment->id} textarea[name='body']")
                    ->clear("#edit-cm-{$comment->id} textarea[name='body']")
                    ->type("#edit-cm-{$comment->id} textarea[name='body']", $teksBaru)
                    ->click("#edit-cm-{$comment->id} button[type='submit']")
                    ->waitForText($teksBaru)
                    ->assertSee($teksBaru)
                    ->press('Hapus')
                    ->waitFor('#lbDeleteModal.is-open')
                    ->click('#lbConfirmDeleteBtn')
                    ->waitUntilMissingText($teksBaru)
                    ->assertDontSee($teksBaru);
        });
    }

    public function test_pelajar_lain_dapat_menandai_komentar_dan_admin_memoderasinya(): void
    {
        $pemilik = User::factory()->create(['role' => 'pelajar']);
        $pelapor = User::factory()->create(['role' => 'pelajar']);
        $admin = User::factory()->create(['role' => 'admin']);
        $uid = uniqid();

        $thread = ForumThread::create([
            'user_id' => $pemilik->id,
            'title' => 'Topik Moderasi Komentar ' . $uid,
            'body' => 'Isi topik untuk menguji flagging dan moderasi admin.',
            'status' => 'visible',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $pemilik->id,
            'body' => 'Komentar yang akan ditandai dan dimoderasi ' . $uid,
            'status' => 'visible',
        ]);

        $this->browse(function (Browser $browser) use ($pelapor, $admin, $comment) {
            $browser->loginAs($pelapor)
                    ->visit('/modul/komentar')
                    ->type('.cm-filter-bar input[name="search"]', $comment->body)
                    ->press('Terapkan')
                    ->waitForText($comment->body)
                    ->press('Tandai')
                    ->waitForText('Flagged')
                    ->assertSee('Flagged');

            $browser->loginAs($admin)
                    ->visit('/modul/komentar?tab=flagged')
                    ->waitForText($comment->body)
                    ->assertSee($comment->body)
                    ->select('.cm-status-select', 'hidden')
                    ->waitForText('Hidden')
                    ->assertSee('Hidden');
        });
    }
}
