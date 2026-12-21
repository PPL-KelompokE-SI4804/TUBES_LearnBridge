<?php

namespace Tests\Browser;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Pbi19ReviewRatingTest extends DuskTestCase
{
    private function getOrCreateInstitutionId(string $suffix): int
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

        return (int) $institutionId;
    }

    private function createSampleCourse(string $suffix): Course
    {
        $institutionId = $this->getOrCreateInstitutionId($suffix);

        $course = new Course();
        $course->title = 'Kursus Fullstack Dusk ' . $suffix;

        if (Schema::hasColumn($course->getTable(), 'status')) {
            $course->status = 'published';
        }
        if (Schema::hasColumn($course->getTable(), 'description')) {
            $course->description = 'Deskripsi kursus untuk pengujian ulasan dan rating.';
        }
        if (Schema::hasColumn($course->getTable(), 'institution_id')) {
            $course->institution_id = $institutionId;
        }

        $course->save();

        return $course;
    }

    private function createSampleBootcamp(string $suffix): int
    {
        $institutionId = $this->getOrCreateInstitutionId($suffix);

        $data = [
            'title' => 'Bootcamp Intensif Dusk ' . $suffix,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('bootcamps', 'status')) {
            $data['status'] = 'published';
        }
        if (Schema::hasColumn('bootcamps', 'description')) {
            $data['description'] = 'Deskripsi bootcamp untuk pengujian ulasan dan rating.';
        }
        if (Schema::hasColumn('bootcamps', 'institution_id')) {
            $data['institution_id'] = $institutionId;
        }

        return (int) DB::table('bootcamps')->insertGetId($data);
    }

    public function test_tamu_tanpa_login_diarahkan_ke_login_saat_akses_modul_ulasan(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                    ->visit('/modul/ulasan')
                    ->assertPathIs('/login');
        });
    }

    public function test_pelajar_dapat_memberikan_ulasan_dan_rating_pada_kursus(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();
        $course = $this->createSampleCourse($uid);
        $isiUlasan = 'Materi kursus sangat mudah dipahami dan aplikatif ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $course, $isiUlasan) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'course')
                    ->select('#program_id_select', (string) $course->id)
                    ->click('form[action$="/modul/ulasan"] .rv-star-btn[data-value="5"]')
                    ->type('#review_body', $isiUlasan)
                    ->press('Kirim Ulasan & Rating')
                    ->waitForText($isiUlasan)
                    ->assertSee($isiUlasan)
                    ->assertSee($course->title)
                    ->assertSee('★★★★★');
        });
    }

    public function test_pelajar_dapat_memberikan_ulasan_dan_rating_pada_bootcamp(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();
        $bootcampId = $this->createSampleBootcamp($uid);
        $isiUlasan = 'Mentoring bootcamp sangat intensif dan membantu karier ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $bootcampId, $isiUlasan) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'bootcamp')
                    ->select('#program_id_select', (string) $bootcampId)
                    ->click('form[action$="/modul/ulasan"] .rv-star-btn[data-value="4"]')
                    ->type('#review_body', $isiUlasan)
                    ->press('Kirim Ulasan & Rating')
                    ->waitForText($isiUlasan)
                    ->assertSee($isiUlasan)
                    ->assertSee('★★★★☆');
        });
    }

    public function test_validasi_gagal_jika_rating_belum_dipilih_atau_ulasan_terlalu_pendek(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();
        $course = $this->createSampleCourse($uid);

        $this->browse(function (Browser $browser) use ($pelajar, $course) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'course')
                    ->select('#program_id_select', (string) $course->id)
                    ->type('#review_body', 'Pendek')
                    ->press('Kirim Ulasan & Rating')
                    ->waitFor('.rv-alert-error')
                    ->assertPresent('.rv-alert-error');
        });
    }

    public function test_pelajar_dapat_memfilter_berdasarkan_bintang_dan_mencari_ulasan(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();
        $course = $this->createSampleCourse($uid);

        $ulasan5 = 'Ulasan bintang lima terbaik ' . $uid;
        $ulasan2 = 'Ulasan bintang dua kurang ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $course, $uid, $ulasan5, $ulasan2) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'course')
                    ->select('#program_id_select', (string) $course->id)
                    ->click('form[action$="/modul/ulasan"] .rv-star-btn[data-value="5"]')
                    ->type('#review_body', $ulasan5)
                    ->press('Kirim Ulasan & Rating')
                    ->waitForText($ulasan5);

            $pelajar2 = User::factory()->create(['role' => 'pelajar']);

            $browser->loginAs($pelajar2)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'course')
                    ->select('#program_id_select', (string) $course->id)
                    ->click('form[action$="/modul/ulasan"] .rv-star-btn[data-value="2"]')
                    ->type('#review_body', $ulasan2)
                    ->press('Kirim Ulasan & Rating')
                    ->waitForText($ulasan2)
                    ->visit('/modul/ulasan?rating=5')
                    ->type('.rv-filter-bar input[name="search"]', $uid)
                    ->press('Terapkan')
                    ->waitForText($ulasan5)
                    ->assertSee($ulasan5)
                    ->assertDontSee($ulasan2);
        });
    }

    public function test_pemilik_dapat_mengedit_dan_menghapus_ulasannya(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        $uid = uniqid();
        $course = $this->createSampleCourse($uid);

        $ulasanAwal = 'Ulasan awal sebelum diedit ' . $uid;
        $ulasanBaru = 'Ulasan sudah diperbarui via Dusk ' . $uid;

        $this->browse(function (Browser $browser) use ($pelajar, $course, $ulasanAwal, $ulasanBaru) {
            $browser->loginAs($pelajar)
                    ->visit('/modul/ulasan')
                    ->select('#program_type_select', 'course')
                    ->select('#program_id_select', (string) $course->id)
                    ->click('form[action$="/modul/ulasan"] .rv-star-btn[data-value="3"]')
                    ->type('#review_body', $ulasanAwal)
                    ->press('Kirim Ulasan & Rating')
                    ->waitForText($ulasanAwal)
                    ->visit('/modul/ulasan?tab=mine')
                    ->waitForText($ulasanAwal)
                    ->click('.rv-review-card button[data-toggle-edit]')
                    ->waitFor('.rv-edit-panel:not([hidden])')
                    ->click('.rv-edit-panel:not([hidden]) .rv-star-btn[data-value="5"]')
                    ->clear('.rv-edit-panel:not([hidden]) textarea[name="body"]')
                    ->type('.rv-edit-panel:not([hidden]) textarea[name="body"]', $ulasanBaru)
                    ->click('.rv-edit-panel:not([hidden]) button[type="submit"]')
                    ->waitForText($ulasanBaru)
                    ->assertSee($ulasanBaru)
                    ->assertSee('★★★★★')
                    ->press('Hapus')
                    ->waitFor('#lbDeleteModal.is-open')
                    ->click('#lbConfirmDeleteBtn')
                    ->waitUntilMissingText($ulasanBaru)
                    ->assertDontSee($ulasanBaru);
        });
    }
}
