<?php

namespace Tests\Browser;

use App\Models\Certificate;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Tests\Browser\Concerns\LearnBridgeData;
use Tests\DuskTestCase;

/**
 * PBI 14 - Sertifikat (pengujian E2E dengan Laravel Dusk).
 *
 * FITUR YANG DIUJI
 * - Penerbitan sertifikat oleh Admin di /admin/sertifikat (kode LB-<tahun>-XXXXX + QR).
 * - Sertifikat Saya milik Pelajar (/sertifikat-saya) beserta tombol Unduh PDF / Cetak.
 * - Verifikasi publik tanpa login (/certificates/verify/{kode}).
 * - Pencabutan sertifikat dengan alasan dan dialog konfirmasi.
 * - Pencarian & filter status daftar sertifikat Admin.
 *
 * PEMBAGIAN KASUS UJI (equivalence partitioning)
 * - Valid       : pendaftaran memenuhi syarat diterbitkan; kode terdaftar diverifikasi "Valid / Terbit";
 *                 pencabutan dengan alasan berhasil.
 * - Tidak valid : pendaftaran belum memenuhi syarat ditolak backend; kode asal-asalan "Tidak Ditemukan";
 *                 kode salah format ditolak; alasan pencabutan kosong ditolak.
 * - Tidak berhak: Pelajar & Institusi membuka /admin/sertifikat -> 403; tamu -> diarahkan ke /login;
 *                 Pelajar tidak melihat sertifikat pelajar lain.
 *
 * KONDISI BATAS (boundary value)
 * - Kode verifikasi: kosong (spasi) ditolak; tepat 64 karakter (Certificate::CODE_MAX_LENGTH) diterima
 *   formatnya; 65 karakter ditolak; beda huruf besar/kecil dianggap tidak ditemukan.
 * - Alasan pencabutan: kosong ditolak (browser & server); tepat 2000 karakter (aturan max:2000) diterima;
 *   2001 karakter ditolak server.
 *
 * PELAKU: Admin, Pelajar (pemilik), Pelajar lain, Institusi, tamu (tanpa login).
 *
 * Unduhan PDF tidak diuji di browser headless: cukup dipastikan tombol & URL-nya benar.
 */
class CertificateTest extends DuskTestCase
{
    use DatabaseTruncation;
    use LearnBridgeData;

    public function testAdminMenerbitkanSertifikatUntukPendaftaranYangMemenuhiSyarat(): void
    {
        $admin = $this->admin();
        $lulus = $this->learner('Budi Lulus');
        $enrollmentId = $this->qualifiedEnrollment($lulus, 'Kursus Laravel Dasar');
        // Pendaftaran yang materinya belum selesai tidak boleh muncul di pilihan.
        $belum = $this->learner('Citra Belum Selesai');
        $courseBelum = $this->publishedCourse('Kursus Belum Tuntas', 'Institusi Lain');
        $this->material($courseBelum);
        $enrollmentBelum = $this->enroll($belum, $courseBelum);

        $this->browse(function (Browser $browser) use ($admin, $lulus, $enrollmentId, $enrollmentBelum) {
            $browser->loginAs($admin)
                ->visit('/admin/sertifikat')
                ->assertSee('Terbitkan Sertifikat')
                ->assertSee('Pendaftaran memenuhi syarat (1)')
                ->assertSelectHasOption('enrollment_id', (string) $enrollmentId)
                ->assertSelectMissingOption('enrollment_id', (string) $enrollmentBelum)
                ->select('enrollment_id', (string) $enrollmentId)
                ->press('Terbitkan Sertifikat')
                ->waitForText('berhasil diterbitkan')
                ->assertPathIs('/admin/sertifikat');

            $code = DB::table('certificates')->where('user_id', $lulus->id)->value('verification_code');
            $this->assertNotNull($code);
            $this->assertMatchesRegularExpression('/^LB-'.now()->format('Y').'-[A-Z0-9]{5}$/', $code);

            $browser->assertSee("Sertifikat dengan kode {$code} berhasil diterbitkan.")
                ->assertSeeIn('.cert-table', $code)
                ->assertSeeIn('.cert-table', 'Budi Lulus')
                ->assertPresent('.cert-table .cert-badge.is-valid')
                // Setelah terbit, pendaftaran itu tidak lagi bisa dipilih (cegah sertifikat ganda).
                ->assertSee('Belum ada pendaftaran yang memenuhi syarat kelulusan.');
        });
    }

    public function testBackendMenolakPenerbitanUntukPendaftaranYangBelumMemenuhiSyarat(): void
    {
        $admin = $this->admin();
        $this->qualifiedEnrollment($this->learner('Budi Lulus'), 'Kursus Laravel Dasar');
        $belum = $this->learner('Citra Belum Selesai');
        $course = $this->publishedCourse('Kursus Belum Tuntas', 'Institusi Lain');
        $this->material($course);
        $enrollmentBelum = $this->enroll($belum, $course);

        $this->browse(function (Browser $browser) use ($admin, $enrollmentBelum) {
            $browser->loginAs($admin)->visit('/admin/sertifikat');
            // Meniru manipulasi dropdown lewat DevTools: menambah opsi pendaftaran yang belum lulus.
            $browser->script("const o = document.createElement('option'); o.value = '{$enrollmentBelum}'; o.textContent = 'Dimanipulasi'; document.getElementById('enrollment_id').appendChild(o);");
            $browser->select('enrollment_id', (string) $enrollmentBelum)
                ->press('Terbitkan Sertifikat')
                ->waitForText('Materi program belum diselesaikan seluruhnya.')
                ->assertPathIs('/admin/sertifikat')
                ->assertVisible('.cert-field-error');
        });

        $this->assertSame(0, DB::table('certificates')->where('user_id', $belum->id)->count());
    }

    public function testPelajarHanyaMelihatSertifikatMiliknya(): void
    {
        $admin = $this->admin();
        $pemilik = $this->learner('Budi Pemilik');
        $lain = $this->learner('Dewi Lain');
        $milikku = $this->issueCertificate($this->qualifiedEnrollment($pemilik, 'Kursus Laravel Dasar'), $admin);
        $milikLain = $this->issueCertificate($this->qualifiedEnrollment($lain, 'Kursus Desain Grafis'), $admin);

        $this->browse(function (Browser $browser) use ($pemilik, $milikku, $milikLain) {
            $browser->loginAs($pemilik)
                ->visit('/sertifikat-saya')
                ->assertSee('Daftar sertifikat')
                ->assertSee('1 sertifikat')
                ->assertSee($milikku->verification_code)
                ->assertSee('Kursus Laravel Dasar')
                ->assertPresent('.cert-card .cert-badge.is-valid')
                ->assertDontSee($milikLain->verification_code)
                ->assertDontSee('Kursus Desain Grafis')
                ->assertDontSee('Dewi Lain')
                // Unduhan PDF tidak diuji di headless: cukup tombol dan URL-nya benar.
                ->assertSeeLink('Unduh PDF')
                ->assertPresent("a[href='/sertifikat/{$milikku->id}/pdf']")
                ->assertPresent("a[href='/sertifikat/{$milikku->id}/cetak']")
                ->assertMissing("a[href='/sertifikat/{$milikLain->id}/pdf']");
        });
    }

    public function testVerifikasiPublikKodeValidDanTidakDitemukanTanpaLogin(): void
    {
        $certificate = $this->issueCertificate($this->qualifiedEnrollment($this->learner('Budi Lulus'), 'Kursus Laravel Dasar'), $this->admin());
        $code = $certificate->verification_code;

        $this->browse(function (Browser $browser) use ($code) {
            // Tamu: tidak ada loginAs.
            $browser->visit('/certificates/verify/'.$code)
                ->assertPathIs('/certificates/verify/'.$code)
                ->assertSee('Valid / Terbit')
                ->assertSee('Sertifikat valid')
                ->assertSee('Budi Lulus')
                ->assertSee('Kursus Laravel Dasar');

            // Lewat form "Periksa kode lain": kode asal-asalan.
            $browser->type('code', 'LB-2000-ZZZZZ')
                ->press('Periksa Keaslian')
                ->waitForLocation('/certificates/verify/LB-2000-ZZZZZ')
                ->assertSee('Sertifikat tidak ditemukan')
                ->assertDontSee('Sertifikat valid');

            // Batas: kode sama tetapi huruf kecil harus dianggap tidak ditemukan.
            $browser->visit('/certificates/verify/'.strtolower($code))
                ->assertSee('Sertifikat tidak ditemukan')
                ->assertDontSee('Sertifikat valid');
        });
    }

    public function testVerifikasiPublikKondisiBatasKodeKosongDanPanjangKode(): void
    {
        $this->browse(function (Browser $browser) {
            // Kosong: browser menahan form (atribut required) sehingga halaman tidak berpindah.
            $browser->visit('/certificates/verify')
                ->assertSee('Masukkan kode sertifikat')
                ->press('Periksa Keaslian')
                ->assertPathIs('/certificates/verify')
                ->assertQueryStringMissing('code');
            $this->assertTrue($browser->script("return document.getElementById('code').validity.valueMissing;")[0]);

            // Kosong yang lolos ke server (hanya spasi) ditolak dengan pesan jelas.
            $browser->visit('/certificates/verify?code=%20%20')
                ->assertSee('Kode sertifikat tidak dapat diperiksa')
                ->assertSee('Kode sertifikat wajib diisi.');

            // Tepat batas: 64 karakter (Certificate::CODE_MAX_LENGTH) formatnya diterima, hasilnya tidak ditemukan.
            $tepat = 'LB-'.str_repeat('A', Certificate::CODE_MAX_LENGTH - 3);
            $this->assertSame(64, strlen($tepat));
            $browser->visit('/certificates/verify/'.$tepat)
                ->assertSee('Sertifikat tidak ditemukan')
                ->assertDontSee('Kode sertifikat maksimal');

            // Batas + 1: 65 karakter ditolak.
            $browser->visit('/certificates/verify/'.$tepat.'B')
                ->assertSee('Kode sertifikat tidak dapat diperiksa')
                ->assertSee('Kode sertifikat maksimal 64 karakter.');

            // Karakter tidak sah (spasi di tengah) lewat form tanpa validasi HTML.
            $browser->visit('/certificates/verify');
            $this->removeHtmlValidation($browser, '#code');
            $browser->type('code', 'LB 2026 ABCDE')
                ->press('Periksa Keaslian')
                ->waitForText('Format kode sertifikat tidak valid')
                ->assertSee('Kode sertifikat tidak dapat diperiksa');
        });
    }

    public function testAlasanPencabutanKosongDanMelebihiBatasDitolak(): void
    {
        $admin = $this->admin();
        $certificate = $this->issueCertificate($this->qualifiedEnrollment($this->learner('Budi Lulus'), 'Kursus Laravel Dasar'), $admin);
        $reason = "#reason-{$certificate->id}";

        $this->browse(function (Browser $browser) use ($admin, $certificate, $reason) {
            $browser->loginAs($admin)
                ->visit('/admin/sertifikat')
                ->click('summary.cert-btn.is-danger')
                ->waitFor($reason)
                // Kosong: validasi browser (required) menahan form sebelum dialog konfirmasi muncul.
                ->press('Konfirmasi Pencabutan')
                ->assertPathIs('/admin/sertifikat');
            $this->assertTrue($browser->script("return document.querySelector('{$reason}').validity.valueMissing;")[0]);

            // Kosong yang lolos ke server: dialog diterima, server menolak dengan pesan validasi.
            $this->removeHtmlValidation($browser, $reason);
            $browser->press('Konfirmasi Pencabutan')
                ->waitForDialog()
                ->assertDialogOpened("Cabut sertifikat {$certificate->verification_code} milik Budi Lulus? Tindakan ini tidak dapat dibatalkan.")
                ->acceptDialog()
                ->waitForText('Alasan pencabutan wajib diisi.')
                ->assertVisible("#reason-error-{$certificate->id}");

            // Batas + 1: 2001 karakter ditolak server (form langsung terbuka kembali karena error).
            $this->removeHtmlValidation($browser, $reason);
            $browser->type($reason, str_repeat('x', 2001))
                ->press('Konfirmasi Pencabutan')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForText('Alasan pencabutan maksimal 2000 karakter.');
        });

        $this->assertDatabaseHas('certificates', ['id' => $certificate->id, 'status' => 'aktif', 'revoked_at' => null]);
    }

    public function testAdminMencabutSertifikatLaluVerifikasiDicabutDanTombolPdfHilang(): void
    {
        $admin = $this->admin();
        $pemilik = $this->learner('Budi Lulus');
        $certificate = $this->issueCertificate($this->qualifiedEnrollment($pemilik, 'Kursus Laravel Dasar'), $admin);
        $code = $certificate->verification_code;
        $alasan = str_repeat('Data nilai keliru. ', 105).'Tepat batas.';
        $alasan = Str::limit($alasan, 2000, '');
        $this->assertSame(2000, mb_strlen($alasan));

        $this->browse(function (Browser $adminBrowser, Browser $pelajarBrowser) use ($admin, $pemilik, $certificate, $code, $alasan) {
            // Sebelum dicabut: pelajar melihat tombol Unduh PDF.
            $pelajarBrowser->loginAs($pemilik)
                ->visit('/sertifikat-saya')
                ->assertSeeLink('Unduh PDF');

            // Pembatalan dialog: tidak ada yang berubah.
            $adminBrowser->loginAs($admin)
                ->visit('/admin/sertifikat')
                ->click('summary.cert-btn.is-danger')
                ->waitFor("#reason-{$certificate->id}")
                ->type("#reason-{$certificate->id}", 'Batal dicabut')
                ->press('Konfirmasi Pencabutan')
                ->waitForDialog()
                ->dismissDialog()
                ->assertPathIs('/admin/sertifikat');
            $this->assertDatabaseHas('certificates', ['id' => $certificate->id, 'status' => 'aktif']);

            // Tepat batas: alasan 2000 karakter diterima.
            $adminBrowser->type("#reason-{$certificate->id}", $alasan)
                ->press('Konfirmasi Pencabutan')
                ->waitForDialog()
                ->acceptDialog()
                ->waitForText("Sertifikat {$code} telah dicabut.")
                ->assertPresent('.cert-table .cert-badge.is-revoked')
                ->assertSeeIn('.cert-table', 'Alasan: Data nilai keliru.')
                ->assertMissing("a[href='/sertifikat/{$certificate->id}/pdf']");

            // Verifikasi publik (tamu) menampilkan Dicabut beserta alasannya.
            $adminBrowser->logout()
                ->visit('/certificates/verify/'.$code)
                ->assertSee('Sertifikat telah dicabut')
                ->assertSee('Data nilai keliru.')
                ->assertDontSee('Sertifikat valid');

            // Pelajar: badge Dicabut, alasan tampil, tombol Unduh PDF hilang.
            $pelajarBrowser->refresh()
                ->assertPresent('.cert-card .cert-badge.is-revoked')
                ->assertSee('Alasan pencabutan:')
                ->assertDontSee('Unduh PDF')
                ->assertMissing("a[href='/sertifikat/{$certificate->id}/pdf']");
        });

        $this->assertDatabaseHas('certificates', ['id' => $certificate->id, 'status' => 'dicabut']);
    }

    public function testPelajarDanInstitusiDitolakSertaTamuDiarahkanKeLogin(): void
    {
        $pelajar = $this->learner();
        $this->publishedCourse('Kursus Uji', 'Institusi Uji');
        $institusi = DB::table('users')->where('role', 'institusi')->first();

        $this->browse(function (Browser $browser) use ($pelajar, $institusi) {
            $browser->loginAs($pelajar)
                ->visit('/admin/sertifikat')
                ->assertSee('403')
                ->assertSee('Anda tidak memiliki hak akses.')
                ->assertDontSee('Terbitkan Sertifikat');

            $browser->loginAs($institusi->id)
                ->visit('/admin/sertifikat')
                ->assertSee('403')
                ->assertSee('Anda tidak memiliki hak akses.');

            $browser->logout()
                ->visit('/admin/sertifikat')
                ->assertPathIs('/login')
                ->assertSee('Masuk ke akunmu');
        });
    }

    public function testLoginLewatFormLaluMembukaPenerbitanSertifikat(): void
    {
        // Satu-satunya skenario yang login lewat form /login (sisanya memakai loginAs()).
        $admin = $this->admin(['email' => 'admin.dusk@learnbridge.test']);

        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'admin.dusk@learnbridge.test')
                ->type('password', 'password')
                ->press('Masuk ke LearnBridge')
                ->waitForLocation('/dashboard')
                ->clickLink('Penerbitan Sertifikat')
                ->assertPathIs('/admin/sertifikat')
                ->assertSee('Terbitkan Sertifikat');
        });
    }

    public function testPencarianDanFilterStatusDaftarSertifikatAdmin(): void
    {
        $admin = $this->admin();
        $aktif = $this->issueCertificate($this->qualifiedEnrollment($this->learner('Budi Aktif'), 'Kursus Laravel Dasar'), $admin);
        $dicabut = $this->issueCertificate($this->qualifiedEnrollment($this->learner('Dewi Dicabut'), 'Kursus Desain Grafis'), $admin);
        app(\App\Services\CertificateService::class)->revoke($dicabut, 'Data keliru');

        $this->browse(function (Browser $browser) use ($admin, $aktif, $dicabut) {
            $browser->loginAs($admin)
                ->visit('/admin/sertifikat')
                ->assertSee('2 sertifikat')
                ->assertDontSeeLink('Reset');

            // Cari berdasarkan kode.
            $browser->type('q', $aktif->verification_code)
                ->press('Terapkan')
                ->waitForLocation('/admin/sertifikat')
                ->assertQueryStringHas('q', $aktif->verification_code)
                ->assertSeeIn('.cert-table', 'Budi Aktif')
                // Pelajar yang sertifikatnya dicabut boleh diterbitkan ulang, jadi namanya tetap ada di
                // dropdown penerbitan; yang diperiksa hanya tabel hasil pencarian.
                ->assertDontSeeIn('.cert-table', 'Dewi Dicabut')
                ->assertSeeLink('Reset');

            // Filter status Dicabut.
            $browser->clear('q')
                ->select('status', 'dicabut')
                ->press('Terapkan')
                ->waitForLocation('/admin/sertifikat')
                ->assertQueryStringHas('status', 'dicabut')
                ->assertSeeIn('.cert-table', 'Dewi Dicabut')
                ->assertDontSeeIn('.cert-table', 'Budi Aktif');

            // Hasil kosong + Reset.
            $browser->type('q', 'tidak-ada-kode-ini')
                ->press('Terapkan')
                ->waitForText('Tidak ada sertifikat yang cocok.')
                ->assertMissing('.cert-table')
                ->clickLink('Reset')
                ->assertPathIs('/admin/sertifikat')
                ->assertQueryStringMissing('q')
                ->assertSeeIn('.cert-table', 'Budi Aktif')
                ->assertSeeIn('.cert-table', 'Dewi Dicabut');
        });
    }

    public function testRegresiJalurModulSertifikatLamaTidakMenjadiJalanPintas(): void
    {
        $admin = $this->admin();
        $pelajar = $this->learner('Budi Lulus');
        $enrollmentId = $this->qualifiedEnrollment($pelajar, 'Kursus Laravel Dasar');
        $courseId = DB::table('enrollments')->where('id', $enrollmentId)->value('program_id');

        $this->browse(function (Browser $browser) use ($admin, $pelajar, $courseId) {
            // Halaman baca generik tidak punya form tulis.
            $browser->loginAs($admin)
                ->visit('/modul/sertifikat')
                ->assertSee('Halaman ini hanya untuk melihat data.')
                ->assertMissing("form[action^='/modul/sertifikat']");

            // Aksi tulis yang dipaksa dari browser ditolak 405 dengan pesan pengarah.
            $this->submitForgedForm($browser, 'POST', '/modul/sertifikat', [
                'user_id' => $pelajar->id, 'program_type' => 'course', 'program_id' => $courseId,
            ]);
            $browser->waitForText('Gunakan halaman Penerbitan Sertifikat (/admin/sertifikat)')
                ->assertSee('405');

            // Dashboard: tidak ada kartu/tautan generik "Sertifikat" ganda, hanya menu khusus.
            $browser->visit('/dashboard')
                ->assertMissing("a[href='/modul/sertifikat']")
                ->assertPresent("a[href='/admin/sertifikat']");
            $this->assertCount(1, $this->textsOf($browser, "a[href='/admin/sertifikat']"));

            $browser->loginAs($pelajar)
                ->visit('/dashboard')
                ->assertMissing("a[href='/modul/sertifikat']");
            $this->assertCount(1, $this->textsOf($browser, "a[href='/sertifikat-saya']"));
        });

        $this->assertDatabaseCount('certificates', 0);
    }
}
