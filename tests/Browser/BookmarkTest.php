<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\DB;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\LearnBridgeData;
use Tests\DuskTestCase;

/**
 * PBI 16 - Bookmark kursus (pengujian E2E dengan Laravel Dusk).
 *
 * FITUR YANG DIUJI
 * - Menyimpan kursus dari Katalog (/katalog) dan melihatnya di Bookmark Saya (/bookmark).
 * - Mencegah bookmark ganda, hapus satu, hapus massal (dialog konfirmasi).
 * - Pencarian & urutan di Bookmark Saya, lencana jumlah bookmark di dashboard.
 * - Tombol bookmark hanya untuk Pelajar.
 *
 * PEMBAGIAN KASUS UJI (equivalence partitioning)
 * - Valid       : kursus tayang tersimpan; bookmark milik sendiri terhapus (satu / massal).
 * - Tidak valid : menyimpan kursus yang sama dua kali (tidak ganda, tidak error); hapus massal tanpa
 *                 pilihan (tombol nonaktif); pencarian tanpa hasil.
 * - Tidak berhak: Admin tidak melihat tombol bookmark di katalog dan ditolak di /bookmark (403);
 *                 tamu diarahkan untuk masuk.
 *
 * KONDISI BATAS (boundary value)
 * - Jumlah pilihan hapus massal: 0 (tombol nonaktif), 1, dan semua bookmark di halaman.
 * - Jumlah bookmark di lencana dashboard: 0, n, dan n-1 setelah satu dihapus.
 *
 * PELAKU: Pelajar, Pelajar lain (pembanding jumlah), Admin, tamu (tanpa login).
 */
class BookmarkTest extends DuskTestCase
{
    use DatabaseTruncation;
    use LearnBridgeData;

    public function testPelajarMenyimpanKursusDariKatalogLaluTampilDiBookmarkSaya(): void
    {
        $this->publishedCourse('Kursus Laravel Pemula', 'Institusi Kode');
        $pelajar = $this->learner();

        $this->browse(function (Browser $browser) use ($pelajar) {
            $browser->loginAs($pelajar)
                ->visit('/katalog')
                ->assertSee('Kursus Laravel Pemula')
                ->assertPresent('.bm-btn[aria-pressed="false"]')
                ->press('Bookmark')
                ->waitForText('Kursus berhasil disimpan ke daftar bookmark Anda.')
                ->assertPathIs('/katalog')
                // Tombol berubah menjadi "Tersimpan".
                ->assertPresent('.bm-btn.is-saved[aria-pressed="true"]')
                ->assertSeeIn('.bm-btn.is-saved', 'Tersimpan')
                ->visit('/bookmark')
                ->assertSee('Kursus Laravel Pemula')
                ->assertSee('Penyedia: Institusi Kode')
                ->assertSee('1 bookmark tersimpan')
                ->assertSeeLink('Lihat Detail →');
        });

        $this->assertDatabaseHas('bookmarks', ['user_id' => $pelajar->id, 'program_type' => 'course']);
    }

    public function testMenyimpanKursusYangSamaDuaKaliTidakMembuatBookmarkGanda(): void
    {
        $courseId = $this->publishedCourse('Kursus Laravel Pemula');
        $pelajar = $this->learner();

        // Dua tab milik pelajar yang sama, keduanya masih menampilkan tombol "Bookmark".
        $this->browse(function (Browser $tabA, Browser $tabB) use ($pelajar) {
            $tabA->loginAs($pelajar)->visit('/katalog')->assertPresent('.bm-btn[aria-pressed="false"]');
            $tabB->loginAs($pelajar)->visit('/katalog')->assertPresent('.bm-btn[aria-pressed="false"]');

            $tabA->press('Bookmark')
                ->waitForText('Kursus berhasil disimpan ke daftar bookmark Anda.');

            $tabB->press('Bookmark')
                ->waitForText('Kursus sudah ada di daftar bookmark Anda.')
                ->assertPathIs('/katalog')
                ->assertPresent('.bm-btn.is-saved')
                ->visit('/bookmark')
                ->assertSee('1 bookmark tersimpan')
                ->assertSee('1 kursus');
        });

        $this->assertSame(1, DB::table('bookmarks')->where('user_id', $pelajar->id)->where('program_id', $courseId)->count());
    }

    public function testMenghapusSatuBookmarkKursusnyaTetapAdaDiKatalog(): void
    {
        $courseId = $this->publishedCourse('Kursus Laravel Pemula');
        $pelajar = $this->learner();
        $this->bookmark($pelajar, $courseId);

        $this->browse(function (Browser $browser) use ($pelajar) {
            $browser->loginAs($pelajar)
                ->visit('/bookmark')
                ->assertSee('Kursus Laravel Pemula')
                ->press('Hapus Bookmark')
                ->waitForText('Bookmark berhasil dihapus.')
                ->assertPathIs('/bookmark')
                ->assertSee('Belum ada bookmark.')
                ->assertSee('0 bookmark tersimpan')
                ->visit('/katalog')
                ->assertSee('Kursus Laravel Pemula')
                ->assertPresent('.bm-btn[aria-pressed="false"]')
                ->assertMissing('.bm-btn.is-saved');
        });

        $this->assertDatabaseHas('courses', ['id' => $courseId]);
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function testHapusMassalDenganKonfirmasiDanTombolNonaktifTanpaPilihan(): void
    {
        $pelajar = $this->learner();
        $ids = [];
        foreach (['Kursus Alpha', 'Kursus Beta', 'Kursus Gamma'] as $title) {
            $ids[$title] = $this->bookmark($pelajar, $this->publishedCourse($title, 'Institusi '.$title));
        }

        $this->browse(function (Browser $browser) use ($pelajar, $ids) {
            $alpha = "input[data-bm-select][value='{$ids['Kursus Alpha']}']";
            $beta = "input[data-bm-select][value='{$ids['Kursus Beta']}']";

            // Batas 0 pilihan: tombol nonaktif.
            $browser->loginAs($pelajar)
                ->visit('/bookmark')
                ->assertSeeIn('[data-bm-selected-count]', '0 dipilih')
                ->assertButtonDisabled('Hapus Terpilih')
                // Pilih lalu batalkan pilihan: kembali nonaktif.
                ->check($alpha)
                ->assertButtonEnabled('Hapus Terpilih')
                ->uncheck($alpha)
                ->assertSeeIn('[data-bm-selected-count]', '0 dipilih')
                ->assertButtonDisabled('Hapus Terpilih')
                // Pilih semua (batas atas) lalu batalkan dialog: tidak ada yang terhapus.
                ->check('[data-bm-select-all]')
                ->assertSeeIn('[data-bm-selected-count]', '3 dipilih')
                ->press('Hapus Terpilih')
                ->waitForDialog()
                ->assertDialogOpened('Hapus 3 bookmark terpilih? Kursusnya tidak ikut terhapus.')
                ->dismissDialog()
                ->assertSee('3 bookmark tersimpan')
                // Pilih dua lalu terima dialog.
                ->uncheck('[data-bm-select-all]')
                ->check($alpha)
                ->check($beta)
                ->assertSeeIn('[data-bm-selected-count]', '2 dipilih')
                ->press('Hapus Terpilih')
                ->waitForDialog()
                ->assertDialogOpened('Hapus 2 bookmark terpilih? Kursusnya tidak ikut terhapus.')
                ->acceptDialog()
                ->waitForText('2 bookmark berhasil dihapus.')
                ->assertSee('1 bookmark tersimpan')
                ->assertSee('Kursus Gamma')
                ->assertDontSee('Kursus Alpha')
                ->assertDontSee('Kursus Beta');
        });

        $this->assertDatabaseCount('bookmarks', 1);
        $this->assertDatabaseHas('bookmarks', ['id' => $ids['Kursus Gamma']]);
    }

    public function testPencarianDanSortirBookmarkSaya(): void
    {
        $pelajar = $this->learner();
        // Disimpan berurutan: Gamma paling lama, Beta, lalu Alpha paling baru.
        $this->bookmark($pelajar, $this->publishedCourse('Gamma Desain UI', 'Institusi Desain'), ['created_at' => now()->subDays(3)]);
        $this->bookmark($pelajar, $this->publishedCourse('Beta Laravel API', 'Institusi Kode'), ['created_at' => now()->subDays(2)]);
        $this->bookmark($pelajar, $this->publishedCourse('Alpha Python Data', 'Institusi Data'), ['created_at' => now()->subDay()]);

        $this->browse(function (Browser $browser) use ($pelajar) {
            $browser->loginAs($pelajar)->visit('/bookmark');
            $this->assertSame(['Alpha Python Data', 'Beta Laravel API', 'Gamma Desain UI'], $this->textsOf($browser, '.bm-card-title'));

            $browser->select('sort', 'oldest')->press('Terapkan')->waitForLocation('/bookmark')->assertQueryStringHas('sort', 'oldest');
            $this->assertSame(['Gamma Desain UI', 'Beta Laravel API', 'Alpha Python Data'], $this->textsOf($browser, '.bm-card-title'));

            $browser->select('sort', 'title')->press('Terapkan')->waitForLocation('/bookmark')->assertQueryStringHas('sort', 'title');
            $this->assertSame(['Alpha Python Data', 'Beta Laravel API', 'Gamma Desain UI'], $this->textsOf($browser, '.bm-card-title'));

            // Pencarian judul kursus dan nama penyedia.
            $browser->type('q', 'Laravel')->press('Terapkan')->waitForLocation('/bookmark')
                ->assertQueryStringHas('q', 'Laravel');
            $this->assertSame(['Beta Laravel API'], $this->textsOf($browser, '.bm-card-title'));

            $browser->type('q', 'Institusi Desain')->press('Terapkan')->waitForLocation('/bookmark');
            $this->assertSame(['Gamma Desain UI'], $this->textsOf($browser, '.bm-card-title'));

            // Hasil kosong + Reset.
            $browser->type('q', 'tidak-ada-kursus-ini')
                ->press('Terapkan')
                ->waitForText('Tidak ada kursus yang cocok')
                ->assertMissing('.bm-card')
                ->clickLink('Reset')
                ->assertPathIs('/bookmark')
                ->assertSee('3 kursus');
        });
    }

    public function testLencanaJumlahBookmarkDiDashboardSesuaiJumlahSebenarnya(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner('Pelajar Lain');
        $this->bookmark($pelajar, $this->publishedCourse('Kursus Satu', 'Institusi Satu'));
        $this->bookmark($pelajar, $this->publishedCourse('Kursus Dua', 'Institusi Dua'));
        // Bookmark pelajar lain tidak boleh ikut terhitung.
        $this->bookmark($lain, $this->publishedCourse('Kursus Tiga', 'Institusi Tiga'));
        $badge = 'a[href="/bookmark"] [data-bookmark-count]';

        $this->browse(function (Browser $browser) use ($pelajar, $lain, $badge) {
            $browser->loginAs($pelajar)->visit('/dashboard');
            $this->assertSame(['2 bookmark'], $this->textsOf($browser, $badge));

            $browser->clickLink('Bookmark Saya')
                ->assertPathIs('/bookmark')
                ->press('Hapus Bookmark')
                ->waitForText('Bookmark berhasil dihapus.')
                ->visit('/dashboard');
            $this->assertSame(['1 bookmark'], $this->textsOf($browser, $badge));

            $browser->loginAs($lain)->visit('/dashboard');
            $this->assertSame(['1 bookmark'], $this->textsOf($browser, $badge));

            $tanpaBookmark = $this->learner('Pelajar Baru');
            $browser->loginAs($tanpaBookmark)->visit('/dashboard');
            $this->assertSame(['0 bookmark'], $this->textsOf($browser, $badge));
        });
    }

    public function testAdminTidakMelihatTombolBookmarkDanTamuDimintaMasuk(): void
    {
        $this->publishedCourse('Kursus Laravel Pemula');
        $admin = $this->admin();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/katalog')
                ->assertSee('Kursus Laravel Pemula')
                ->assertSeeLink('Lihat Detail')
                ->assertMissing('.bm-form')
                ->assertMissing('.bm-btn')
                ->assertDontSee('Masuk untuk bookmark');

            // Admin membuka /bookmark langsung: ditolak.
            $browser->visit('/bookmark')
                ->assertSee('403')
                ->assertSee('Anda tidak memiliki hak akses.');

            // Tamu: tidak ada tombol simpan, hanya ajakan masuk.
            $browser->logout()
                ->visit('/katalog')
                ->assertSee('Masuk sebagai pelajar untuk menyimpan kursus ke daftar bookmark Anda.')
                ->assertMissing('.bm-form')
                ->visit('/bookmark')
                ->assertPathIs('/login');
        });
    }

    public function testRegresiJalurModulBookmarkLamaDitolakDanDashboardTanpaKartuGanda(): void
    {
        $courseId = $this->publishedCourse('Kursus Laravel Pemula');
        $pelajar = $this->learner();
        $bookmarkId = $this->bookmark($pelajar, $courseId);

        $this->browse(function (Browser $browser) use ($pelajar, $bookmarkId) {
            $browser->loginAs($pelajar)
                ->visit('/modul/bookmark')
                ->assertSee('Halaman ini hanya untuk melihat data.')
                ->assertMissing("form[action^='/modul/bookmark']");

            // Jalur lama untuk menambah (bootcamp sembarang) dan menghapus ditolak 405.
            $this->submitForgedForm($browser, 'POST', '/modul/bookmark', ['program_type' => 'bootcamp', 'program_id' => 999]);
            $browser->waitForText('Gunakan halaman Bookmark Saya (/bookmark)')->assertSee('405');

            $browser->visit('/modul/bookmark');
            $this->submitForgedForm($browser, 'DELETE', "/modul/bookmark/{$bookmarkId}");
            $browser->waitForText('Gunakan halaman Bookmark Saya (/bookmark)')->assertSee('405');

            // Dashboard: hanya satu menu "Bookmark Saya", tanpa kartu generik "Bookmark".
            $browser->visit('/dashboard')
                ->assertMissing("a[href='/modul/bookmark']");
            $this->assertCount(1, $this->textsOf($browser, "a[href='/bookmark']"));
            $this->assertStringContainsString('Bookmark Saya', $this->textsOf($browser, "a[href='/bookmark']")[0]);
        });

        $this->assertDatabaseCount('bookmarks', 1);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId, 'program_type' => 'course']);
    }
}
