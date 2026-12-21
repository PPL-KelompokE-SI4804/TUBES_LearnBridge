<?php

namespace Tests\Browser;

use App\Models\MaterialNote;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\DB;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\LearnBridgeData;
use Tests\DuskTestCase;

/**
 * PBI 15 - Catatan belajar (pengujian E2E dengan Laravel Dusk).
 *
 * FITUR YANG DIUJI
 * - Menulis catatan di halaman materi (/materi/{id}) dan melihatnya di Catatan Belajar (/catatan).
 * - Validasi isi catatan, penghitung karakter, ubah, hapus (dialog konfirmasi), pin / lepas pin.
 * - Pencarian dan filter kursus/materi di /catatan.
 * - Privasi: catatan hanya terlihat dan dapat diubah pemiliknya.
 *
 * PEMBAGIAN KASUS UJI (equivalence partitioning)
 * - Valid       : isi catatan 1..5000 karakter tersimpan, berubah, terhapus, ter-pin.
 * - Tidak valid : isi kosong ditolak; lebih dari 5000 karakter ditolak; pencarian tanpa hasil.
 * - Tidak berhak: Pelajar lain tidak melihat catatan pemilik; ubah/hapus catatan orang lain -> 404.
 *
 * KONDISI BATAS (boundary value) - batas dari MaterialNote::BODY_MAX_LENGTH (aturan max:5000)
 * - Kosong (0 karakter): ditahan browser (required) dan ditolak server.
 * - Tepat batas (5000 karakter): diterima.
 * - Batas + 1 (5001 karakter): dipotong browser (maxlength), dan ditolak server bila maxlength dilewati.
 * - Penghitung karakter: 0 -> sesuai panjang ketikan; >= 90% batas diberi tanda "is-near".
 *
 * PELAKU: Pelajar (pemilik catatan), Pelajar lain yang terdaftar pada kursus yang sama.
 *
 * Ekspor TXT/PDF tidak diuji di browser headless (unduhan): cukup tombol & URL-nya benar.
 */
class MaterialNoteTest extends DuskTestCase
{
    use DatabaseTruncation;
    use LearnBridgeData;

    private const MAX = MaterialNote::BODY_MAX_LENGTH;

    // Kursus tayang dengan satu materi dan pelajar yang terdaftar.
    private function context(string $learnerName = 'Budi Pelajar'): array
    {
        $courseId = $this->publishedCourse('Kursus Matematika', 'Institusi Matematika');
        $materialId = $this->material($courseId, 'Geometri Dasar');
        $pelajar = $this->learner($learnerName);
        $this->enroll($pelajar, $courseId);

        return [$pelajar, $materialId, $courseId];
    }

    public function testPelajarMenulisCatatanLaluTampilDiCatatanBelajar(): void
    {
        [$pelajar, $materialId] = $this->context();

        $this->browse(function (Browser $browser) use ($pelajar, $materialId) {
            $browser->loginAs($pelajar)
                ->visit("/materi/{$materialId}")
                ->assertSee('Geometri Dasar')
                ->assertSee('Belum ada catatan untuk materi ini.')
                ->type('#note-new', 'Luas lingkaran adalah pi kali r kuadrat.')
                ->press('Simpan Catatan')
                ->waitForText('Catatan berhasil disimpan.')
                ->assertPathIs("/materi/{$materialId}")
                ->assertSeeIn('.note-list', 'Luas lingkaran adalah pi kali r kuadrat.')
                ->assertSee('1 catatan')
                ->clickLink('Lihat semua catatan saya →')
                ->assertPathIs('/catatan')
                ->assertSee('Catatan Belajar Saya')
                ->assertSee('Luas lingkaran adalah pi kali r kuadrat.')
                ->assertSee('Kursus Matematika')
                ->assertSee('Geometri Dasar →')
                // Ekspor (unduhan) tidak diuji: cukup tombol & URL-nya.
                ->assertPresent("a[href='/catatan/ekspor/txt']")
                ->assertPresent("a[href='/catatan/ekspor/pdf']");
        });

        $this->assertDatabaseHas('material_notes', ['user_id' => $pelajar->id, 'material_id' => $materialId]);
    }

    public function testCatatanKosongDitolakDenganPesanValidasi(): void
    {
        [$pelajar, $materialId] = $this->context();

        $this->browse(function (Browser $browser) use ($pelajar, $materialId) {
            // Kosong: browser menahan form (atribut required).
            $browser->loginAs($pelajar)
                ->visit("/materi/{$materialId}")
                ->press('Simpan Catatan')
                ->assertPathIs("/materi/{$materialId}")
                ->assertDontSee('Catatan berhasil disimpan.');
            $this->assertTrue($browser->script("return document.getElementById('note-new').validity.valueMissing;")[0]);

            // Kosong (hanya spasi) yang lolos ke server: ditolak dengan pesan di bawah field.
            $this->removeHtmlValidation($browser, '#note-new');
            $browser->type('#note-new', '   ')
                ->press('Simpan Catatan')
                ->waitForText('Isi catatan wajib diisi.')
                ->assertVisible('#note-new-error')
                ->assertSee('Belum ada catatan untuk materi ini.');
        });

        $this->assertDatabaseCount('material_notes', 0);
    }

    public function testCatatanTepatBatasDiterimaDanBatasPlusSatuDitolak(): void
    {
        [$pelajar, $materialId] = $this->context();
        $tepat = str_repeat('a', self::MAX);
        $lebih = str_repeat('b', self::MAX + 1);

        $this->browse(function (Browser $browser) use ($pelajar, $materialId, $tepat, $lebih) {
            $counter = "form[action='/materi/{$materialId}/catatan'] [data-note-count]";

            // Batas + 1 dengan validasi HTML aktif: browser memotong ketikan menjadi 5000 karakter.
            $browser->loginAs($pelajar)
                ->visit("/materi/{$materialId}")
                ->type('#note-new', $lebih);
            $this->assertSame(self::MAX, $browser->script("return document.getElementById('note-new').value.length;")[0]);

            // Tepat batas: 5000 karakter diterima.
            $browser->type('#note-new', $tepat)
                ->waitForTextIn($counter, self::MAX.' / '.self::MAX.' karakter')
                ->press('Simpan Catatan')
                ->waitForText('Catatan berhasil disimpan.')
                ->assertSee('1 catatan');

            // Batas + 1 yang lolos ke server (maxlength dihapus): ditolak.
            $this->removeHtmlValidation($browser, '#note-new');
            $browser->type('#note-new', $lebih)
                ->waitForTextIn($counter, (self::MAX + 1).' / '.self::MAX.' karakter')
                ->assertAttributeContains($counter, 'class', 'is-over')
                ->press('Simpan Catatan')
                ->waitForText('Isi catatan maksimal '.self::MAX.' karakter.')
                ->assertSee('1 catatan');
        });

        $this->assertDatabaseCount('material_notes', 1);
        $this->assertSame(self::MAX, mb_strlen(DB::table('material_notes')->value('body')));
    }

    public function testMengubahCatatanLaluIsiBaruTampil(): void
    {
        [$pelajar, $materialId] = $this->context();
        $noteId = $this->note($pelajar, $materialId, 'Isi catatan lama');

        $this->browse(function (Browser $browser) use ($pelajar, $materialId, $noteId) {
            $browser->loginAs($pelajar)
                ->visit("/materi/{$materialId}")
                ->assertSee('Isi catatan lama')
                ->click('[data-note-edit]')
                ->waitFor("#note-edit-{$noteId}")
                ->type("#note-edit-{$noteId}", 'Isi catatan baru setelah diubah')
                ->press('Perbarui Catatan')
                ->waitForText('Catatan berhasil diperbarui.')
                ->assertSeeIn('.note-list', 'Isi catatan baru setelah diubah')
                ->assertDontSeeIn('.note-list', 'Isi catatan lama');
        });

        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Isi catatan baru setelah diubah']);
    }

    public function testMenghapusCatatanDenganKonfirmasiLaluHilangDariDaftar(): void
    {
        [$pelajar, $materialId] = $this->context();
        $noteId = $this->note($pelajar, $materialId, 'Catatan yang akan dihapus');

        $this->browse(function (Browser $browser) use ($pelajar, $noteId) {
            $browser->loginAs($pelajar)
                ->visit('/catatan')
                ->assertSee('Catatan yang akan dihapus')
                // Dialog dibatalkan: catatan tetap ada.
                ->press('Hapus Catatan')
                ->waitForDialog()
                ->assertDialogOpened('Yakin ingin menghapus catatan ini?')
                ->dismissDialog()
                ->assertSee('Catatan yang akan dihapus');
            $this->assertDatabaseHas('material_notes', ['id' => $noteId]);

            // Dialog diterima: catatan terhapus.
            $browser->press('Hapus Catatan')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForText('Catatan berhasil dihapus.')
                ->assertPathIs('/catatan')
                ->assertDontSee('Catatan yang akan dihapus')
                ->assertSee('Belum ada catatan belajar.');
        });

        $this->assertDatabaseMissing('material_notes', ['id' => $noteId]);
    }

    public function testPinCatatanPindahKeAtasDanLepasPinMengembalikannya(): void
    {
        [$pelajar, $materialId] = $this->context();
        $lama = $this->note($pelajar, $materialId, 'Catatan pertama yang lama', ['created_at' => now()->subDay(), 'updated_at' => now()->subDay()]);
        $this->note($pelajar, $materialId, 'Catatan kedua yang terbaru');

        $this->browse(function (Browser $browser) use ($pelajar, $lama) {
            $browser->loginAs($pelajar)->visit('/catatan');
            // Tanpa pin: catatan terbaru di urutan teratas.
            $this->assertSame('Catatan kedua yang terbaru', $this->textsOf($browser, '.note-card .note-body')[0]);

            $browser->within("form[action='/catatan/{$lama}/pin']", fn (Browser $form) => $form->press('Pin'))
                ->waitForText('Catatan berhasil di-pin.')
                ->assertPresent('.note-card:first-child.is-pinned')
                ->assertPresent('.note-card:first-child .note-pin-flag');
            $this->assertSame('Catatan pertama yang lama', $this->textsOf($browser, '.note-card .note-body')[0]);

            $browser->within("form[action='/catatan/{$lama}/pin']", fn (Browser $form) => $form->press('Lepas Pin'))
                ->waitForText('Pin catatan dilepas.')
                ->assertMissing('.note-card.is-pinned');
            $this->assertSame('Catatan kedua yang terbaru', $this->textsOf($browser, '.note-card .note-body')[0]);
        });
    }

    public function testPencarianDanFilterKursusMateriCatatan(): void
    {
        [$pelajar, $materialId, $courseId] = $this->context();
        $courseLain = $this->publishedCourse('Kursus Fisika', 'Institusi Fisika');
        $materiLain = $this->material($courseLain, 'Hukum Newton');
        $this->enroll($pelajar, $courseLain);
        $this->note($pelajar, $materialId, 'Teorema Pythagoras untuk segitiga siku-siku');
        $this->note($pelajar, $materiLain, 'Gaya sama dengan massa kali percepatan');

        $this->browse(function (Browser $browser) use ($pelajar, $courseLain, $materiLain) {
            $browser->loginAs($pelajar)
                ->visit('/catatan')
                ->assertSee('2 catatan')
                // Pencarian isi catatan.
                ->type('q', 'Pythagoras')
                ->press('Terapkan Filter')
                ->waitForLocation('/catatan')
                ->assertQueryStringHas('q', 'Pythagoras')
                ->assertSee('Teorema Pythagoras')
                ->assertDontSee('massa kali percepatan')
                ->assertSee('Ekspor mengikuti pencarian dan filter yang sedang aktif.')
                // Filter kursus.
                ->clear('q')
                ->select('kursus', "course-{$courseLain}")
                ->press('Terapkan Filter')
                ->waitForText('1 catatan')
                ->assertSee('massa kali percepatan')
                ->assertDontSee('Teorema Pythagoras')
                // Filter materi.
                ->select('materi', (string) $materiLain)
                ->press('Terapkan Filter')
                ->waitForLocation('/catatan')
                ->assertQueryStringHas('materi', (string) $materiLain)
                ->assertSee('massa kali percepatan')
                // Hasil kosong.
                ->type('q', 'kata-yang-tidak-ada')
                ->press('Terapkan Filter')
                ->waitForText('Tidak ada catatan yang cocok.')
                ->assertDontSee('massa kali percepatan')
                ->clickLink('Reset')
                ->assertPathIs('/catatan')
                ->assertSee('2 catatan');
        });
    }

    public function testPelajarLainTidakMelihatDanTidakDapatMengubahCatatanPemilik(): void
    {
        [$pemilik, $materialId] = $this->context('Budi Pemilik');
        $lain = $this->learner('Dewi Lain');
        $this->enroll($lain, DB::table('materials')->where('id', $materialId)->value('program_id'));
        $noteId = $this->note($pemilik, $materialId, 'Rahasia catatan milik Budi');

        $this->browse(function (Browser $browser) use ($lain, $materialId, $noteId) {
            $browser->loginAs($lain)
                ->visit('/catatan')
                ->assertDontSee('Rahasia catatan milik Budi')
                ->assertSee('Belum ada catatan belajar.')
                ->visit("/materi/{$materialId}")
                ->assertSee('Belum ada catatan untuk materi ini.')
                ->assertDontSee('Rahasia catatan milik Budi');

            // Tidak ada URL GET untuk satu catatan; yang tersedia hanya PUT/DELETE /catatan/{id}.
            // Pelajar lain yang memaksa mengubah lewat form tiruan mendapat 404.
            $this->submitForgedForm($browser, 'PUT', "/catatan/{$noteId}", ['body' => 'Diubah orang lain']);
            $browser->waitForText('Catatan tidak ditemukan atau bukan milik Anda.')
                ->assertSee('404');

            $browser->visit("/materi/{$materialId}");
            $this->submitForgedForm($browser, 'DELETE', "/catatan/{$noteId}");
            $browser->waitForText('Catatan tidak ditemukan atau bukan milik Anda.')
                ->assertSee('404');
        });

        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Rahasia catatan milik Budi']);
    }

    public function testPenghitungKarakterBerubahSaatMengetik(): void
    {
        [$pelajar, $materialId] = $this->context();
        $hampir = (int) (self::MAX * 0.9);

        $this->browse(function (Browser $browser) use ($pelajar, $materialId, $hampir) {
            $counter = "form[action='/materi/{$materialId}/catatan'] [data-note-count]";
            $browser->loginAs($pelajar)
                ->visit("/materi/{$materialId}")
                ->assertSeeIn($counter, '0 / '.self::MAX.' karakter')
                ->type('#note-new', 'Halo')
                ->waitForTextIn($counter, '4 / '.self::MAX.' karakter')
                ->append('#note-new', ' dunia')
                ->waitForTextIn($counter, '10 / '.self::MAX.' karakter')
                ->assertAttributeDoesntContain($counter, 'class', 'is-near')
                // 90% batas: penghitung diberi tanda hampir penuh.
                ->type('#note-new', str_repeat('c', $hampir))
                ->waitForTextIn($counter, $hampir.' / '.self::MAX.' karakter')
                ->assertAttributeContains($counter, 'class', 'is-near')
                ->clear('#note-new')
                ->type('#note-new', 'x')
                ->waitForTextIn($counter, '1 / '.self::MAX.' karakter');
        });
    }

    public function testRegresiJalurModulCatatanLamaDitolakDanDashboardTanpaKartuGanda(): void
    {
        [$pelajar, $materialId] = $this->context();
        $noteId = $this->note($pelajar, $materialId, 'Catatan asli');

        $this->browse(function (Browser $browser) use ($pelajar, $materialId, $noteId) {
            $browser->loginAs($pelajar)
                ->visit('/modul/catatan')
                ->assertSee('Halaman ini hanya untuk melihat data.')
                ->assertMissing("form[action^='/modul/catatan']");

            $this->submitForgedForm($browser, 'POST', '/modul/catatan', ['material_id' => $materialId, 'body' => 'Lewat jalur lama']);
            $browser->waitForText('Gunakan halaman Catatan Belajar (/catatan)')->assertSee('405');

            $browser->visit('/modul/catatan');
            $this->submitForgedForm($browser, 'PUT', "/modul/catatan/{$noteId}", ['body' => '']);
            $browser->waitForText('Gunakan halaman Catatan Belajar (/catatan)')->assertSee('405');

            // Dashboard: hanya satu menu "Catatan Belajar" khusus, tanpa kartu generik "Catatan belajar".
            $browser->visit('/dashboard')
                ->assertMissing("a[href='/modul/catatan']");
            $this->assertSame(['Catatan Belajar'], $this->textsOf($browser, "a[href='/catatan']"));
        });

        $this->assertDatabaseCount('material_notes', 1);
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan asli']);
    }
}
