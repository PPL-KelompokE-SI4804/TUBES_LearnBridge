<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BookmarkTest extends TestCase
{
    use RefreshDatabase;

    private function learner(): User
    {
        return User::factory()->create(['role' => 'pelajar']);
    }

    private function publishedCourse(array $attributes = []): int
    {
        $user = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $user->id, 'name' => 'Institusi Uji', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('categories')->insertOrIgnore(['name' => 'Kategori Uji', 'created_at' => now(), 'updated_at' => now()]);
        $categoryId = DB::table('categories')->where('name', 'Kategori Uji')->value('id');
        return DB::table('courses')->insertGetId($attributes + [
            'institution_id' => $institutionId, 'category_id' => $categoryId, 'title' => 'Kursus Uji',
            'description' => 'Deskripsi kursus uji.', 'status' => 'published', 'passing_score' => 70,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_pelajar_dapat_menyimpan_dan_melihat_bookmark(): void
    {
        $courseId = $this->publishedCourse();
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $this->assertDatabaseCount('bookmarks', 1);
        $this->assertDatabaseHas('bookmarks', ['user_id' => $pelajar->id, 'program_type' => 'course', 'program_id' => $courseId]);

        $this->actingAs($pelajar)->get('/bookmark')
            ->assertOk()
            ->assertSee('Kursus Uji')
            ->assertSee('Kategori Uji')
            ->assertSee('Institusi Uji')
            ->assertSee('Lihat Detail')
            ->assertSee('Hapus Bookmark');

        // Status tombol di katalog menyesuaikan: tombol Bookmark berubah menjadi Hapus Bookmark.
        $this->actingAs($pelajar)->get('/katalog')
            ->assertOk()
            ->assertSee('Kursus Uji')
            ->assertSee('Hapus Bookmark')
            ->assertDontSee('>Bookmark</button>', false);
    }

    public function test_bookmark_duplikat_tidak_dapat_dibuat_dua_kali(): void
    {
        $courseId = $this->publishedCourse();
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();

        $this->assertDatabaseCount('bookmarks', 1);
    }

    public function test_pelajar_dapat_menghapus_bookmark_miliknya(): void
    {
        $courseId = $this->publishedCourse();
        $pelajar = $this->learner();
        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $bookmarkId = DB::table('bookmarks')->where('user_id', $pelajar->id)->value('id');

        $this->actingAs($pelajar)->delete("/bookmark/{$bookmarkId}")->assertRedirect();
        $this->assertDatabaseCount('bookmarks', 0);

        $this->actingAs($pelajar)->get('/katalog')
            ->assertOk()
            ->assertSee('>Bookmark</button>', false)
            ->assertDontSee('Hapus Bookmark');
    }

    public function test_pelajar_tidak_dapat_menghapus_bookmark_pengguna_lain(): void
    {
        $courseId = $this->publishedCourse();
        $pemilik = $this->learner();
        $penggunaLain = $this->learner();
        $this->actingAs($pemilik)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $bookmarkId = DB::table('bookmarks')->where('user_id', $pemilik->id)->value('id');

        $this->actingAs($penggunaLain)->delete("/bookmark/{$bookmarkId}")->assertNotFound();
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId, 'user_id' => $pemilik->id]);
    }

    public function test_tamu_tidak_dapat_mengakses_fitur_bookmark(): void
    {
        $this->get('/bookmark')->assertRedirect('/login');
        $this->post('/bookmark', ['course_id' => 1])->assertRedirect('/login');
        $this->delete('/bookmark/1')->assertRedirect('/login');
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_role_selain_pelajar_ditolak(): void
    {
        $courseId = $this->publishedCourse();
        $admin = User::factory()->create(['role' => 'admin']);
        $institusi = User::factory()->create(['role' => 'institusi']);

        foreach ([$admin, $institusi] as $user) {
            $this->actingAs($user)->get('/bookmark')->assertForbidden();
            $this->actingAs($user)->post('/bookmark', ['course_id' => $courseId])->assertForbidden();
            $this->actingAs($user)->delete('/bookmark/1')->assertForbidden();
        }
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_tombol_bookmark_tidak_tampil_untuk_tamu_dan_non_pelajar(): void
    {
        $courseId = $this->publishedCourse();

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Kursus Uji')
            ->assertSee('Lihat Detail')
            ->assertDontSee('>Bookmark</button>', false)
            ->assertDontSee('Hapus Bookmark');

        $this->get("/kursus/{$courseId}")
            ->assertOk()
            ->assertSee('Kursus Uji')
            ->assertDontSee('>Bookmark</button>', false)
            ->assertDontSee('Hapus Bookmark');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/katalog')->assertDontSee('>Bookmark</button>', false);
        $this->actingAs($admin)->get("/kursus/{$courseId}")->assertDontSee('>Bookmark</button>', false);
    }

    public function test_detail_kursus_menampilkan_tombol_bookmark_untuk_pelajar(): void
    {
        $courseId = $this->publishedCourse();
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->get("/kursus/{$courseId}")
            ->assertOk()
            ->assertSee('Kursus Uji')
            ->assertSee('Institusi Uji')
            ->assertSee('>Bookmark</button>', false);

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $this->actingAs($pelajar)->get("/kursus/{$courseId}")
            ->assertOk()
            ->assertSee('Hapus Bookmark')
            ->assertDontSee('>Bookmark</button>', false);
    }

    public function test_bookmark_hanya_dapat_dibuat_untuk_kursus_tayang(): void
    {
        $courseId = $this->publishedCourse(['title' => 'Kursus Draft', 'status' => 'draft']);
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertNotFound();
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_daftar_bookmark_kosong_menampilkan_kondisi_kosong(): void
    {
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->get('/bookmark')
            ->assertOk()
            ->assertSee('Belum ada bookmark');
    }

    public function test_daftar_bookmark_menampilkan_rating_kursus(): void
    {
        $courseId = $this->publishedCourse();
        $pelajar = $this->learner();
        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        DB::table('reviews')->insert([
            ['user_id' => $pelajar->id, 'program_type' => 'course', 'program_id' => $courseId, 'rating' => 4, 'body' => 'Bagus', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => User::factory()->create(['role' => 'pelajar'])->id, 'program_type' => 'course', 'program_id' => $courseId, 'rating' => 5, 'body' => 'Mantap', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($pelajar)->get('/bookmark')
            ->assertOk()
            ->assertSee('4.5 / 5.0');
    }

    public function test_pencarian_dan_sortir_hanya_mengembalikan_bookmark_milik_sendiri(): void
    {
        $mine = $this->learner();
        $other = $this->learner();
        $first = $this->publishedCourse(['title' => 'Alpha Belajar']);
        $second = $this->publishedCourse(['title' => 'Zeta Belajar']);
        $private = $this->publishedCourse(['title' => 'Khusus Pengguna Lain']);
        foreach ([[$mine, $first], [$mine, $second], [$other, $private]] as [$user, $course]) {
            DB::table('bookmarks')->insert(['user_id' => $user->id, 'program_type' => 'course', 'program_id' => $course, 'created_at' => now(), 'updated_at' => now()]);
        }
        $mineBookmark = DB::table('bookmarks')->where('user_id', $mine->id)->where('program_id', $second)->first();
        DB::table('bookmarks')->where('id', $mineBookmark->id)->update(['catatan' => 'Promosi untuk saya']);

        $this->actingAs($mine)->get('/bookmark?q=Promosi&sort=title')
            ->assertOk()->assertSee('Zeta Belajar')->assertDontSee('Alpha Belajar');
        $this->actingAs($mine)->get('/bookmark?sort=title')
            ->assertOk()->assertSeeInOrder(['Alpha Belajar', 'Zeta Belajar'])->assertDontSee('Khusus Pengguna Lain');
    }

    public function test_pagination_bookmark_mempertahankan_query_string(): void
    {
        $user = $this->learner();
        for ($i = 1; $i <= 10; $i++) {
            $course = $this->publishedCourse(['title' => 'Kursus Pagination '.$i]);
            DB::table('bookmarks')->insert(['user_id' => $user->id, 'program_type' => 'course', 'program_id' => $course, 'created_at' => now()->addSeconds($i), 'updated_at' => now()]);
        }
        $this->actingAs($user)->get('/bookmark?q=Pagination&sort=oldest')
            ->assertOk()->assertSee('Menampilkan 1-9 dari 10 kursus')
            ->assertSee('q=Pagination')->assertSee('sort=oldest')->assertSee('page=2');
    }

    public function test_crud_folder_hanya_dapat_dilakukan_pemiliknya(): void
    {
        $owner = $this->learner();
        $other = $this->learner();
        $this->actingAs($owner)->post('/bookmark/folder', ['nama' => 'Belajar'])->assertRedirect();
        $folderId = DB::table('bookmark_folders')->where('user_id', $owner->id)->value('id');
        $this->actingAs($other)->put("/bookmark/folder/{$folderId}", ['nama' => 'Diubah'])->assertForbidden();
        $this->actingAs($other)->delete("/bookmark/folder/{$folderId}")->assertForbidden();
        $this->actingAs($owner)->put("/bookmark/folder/{$folderId}", ['nama' => 'Kursus'])->assertRedirect();
        $this->assertDatabaseHas('bookmark_folders', ['id' => $folderId, 'nama' => 'Kursus']);
    }

    public function test_bookmark_tidak_dapat_dipindah_ke_folder_pengguna_lain(): void
    {
        $course = $this->publishedCourse();
        $owner = $this->learner();
        $other = $this->learner();
        DB::table('bookmarks')->insert(['user_id' => $owner->id, 'program_type' => 'course', 'program_id' => $course, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('bookmark_folders')->insert(['user_id' => $other->id, 'nama' => 'Folder lain', 'created_at' => now(), 'updated_at' => now()]);
        $bookmarkId = DB::table('bookmarks')->where('user_id', $owner->id)->value('id');
        $folderId = DB::table('bookmark_folders')->where('user_id', $other->id)->value('id');

        $this->actingAs($owner)->patch("/bookmark/{$bookmarkId}/folder", ['folder_id' => $folderId])->assertForbidden();
        $this->actingAs($other)->patch("/bookmark/{$bookmarkId}/folder", ['folder_id' => null])->assertForbidden();
    }

    public function test_menghapus_folder_membuat_bookmark_tanpa_folder(): void
    {
        $user = $this->learner();
        $course = $this->publishedCourse();
        $folder = DB::table('bookmark_folders')->insertGetId(['user_id' => $user->id, 'nama' => 'Simpan', 'created_at' => now(), 'updated_at' => now()]);
        $bookmark = DB::table('bookmarks')->insertGetId(['user_id' => $user->id, 'program_type' => 'course', 'program_id' => $course, 'folder_id' => $folder, 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($user)->delete("/bookmark/folder/{$folder}")->assertRedirect();
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark, 'folder_id' => null]);
    }

    public function test_catatan_bookmark_hanya_dapat_diubah_pemilik(): void
    {
        $owner = $this->learner();
        $other = $this->learner();
        $course = $this->publishedCourse();
        DB::table('bookmarks')->insert(['user_id' => $owner->id, 'program_type' => 'course', 'program_id' => $course, 'created_at' => now(), 'updated_at' => now()]);
        $bookmarkId = DB::table('bookmarks')->where('user_id', $owner->id)->value('id');

        $this->actingAs($owner)->put("/bookmark/{$bookmarkId}/catatan", ['catatan' => 'Tinjau kembali'])->assertRedirect();
        $this->actingAs($other)->put("/bookmark/{$bookmarkId}/catatan", ['catatan' => 'Tidak boleh'])->assertForbidden();
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId, 'catatan' => 'Tinjau kembali']);
    }

    public function test_tamu_ditolak_dari_semua_operasi_folder_dan_catatan(): void
    {
        $this->post('/bookmark/folder', ['nama' => 'Tamu'])->assertRedirect('/login');
        $this->put('/bookmark/folder/1', ['nama' => 'Tamu'])->assertRedirect('/login');
        $this->delete('/bookmark/folder/1')->assertRedirect('/login');
        $this->patch('/bookmark/1/folder', ['folder_id' => null])->assertRedirect('/login');
        $this->put('/bookmark/1/catatan', ['catatan' => 'Tamu'])->assertRedirect('/login');
    }

    private function bookmarkFor(User $user, int $courseId): int
    {
        return DB::table('bookmarks')->insertGetId([
            'user_id' => $user->id, 'program_type' => 'course', 'program_id' => $courseId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_hapus_massal_hanya_menghapus_bookmark_milik_sendiri(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner();
        $courseA = $this->publishedCourse(['title' => 'Kursus A']);
        $courseB = $this->publishedCourse(['title' => 'Kursus B']);
        $courseC = $this->publishedCourse(['title' => 'Kursus C']);
        $a = $this->bookmarkFor($pelajar, $courseA);
        $b = $this->bookmarkFor($pelajar, $courseB);
        $sisa = $this->bookmarkFor($pelajar, $courseC);
        $milikLain = $this->bookmarkFor($lain, $courseA);

        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', ['ids' => [$a, $b]])
            ->assertRedirect('/bookmark')
            ->assertSessionHas('success', '2 bookmark berhasil dihapus.');

        $this->assertDatabaseMissing('bookmarks', ['id' => $a]);
        $this->assertDatabaseMissing('bookmarks', ['id' => $b]);
        $this->assertDatabaseHas('bookmarks', ['id' => $sisa]);
        $this->assertDatabaseHas('bookmarks', ['id' => $milikLain, 'user_id' => $lain->id]);
        // Kursus tidak ikut terhapus.
        $this->assertDatabaseHas('courses', ['id' => $courseA]);
        $this->assertDatabaseHas('courses', ['id' => $courseB]);
    }

    public function test_hapus_massal_dengan_id_milik_orang_lain_ditolak_dan_tidak_menghapus_apa_pun(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner();
        $courseId = $this->publishedCourse();
        $milikSendiri = $this->bookmarkFor($pelajar, $courseId);
        $milikLain = $this->bookmarkFor($lain, $courseId);

        $this->actingAs($pelajar)->delete('/bookmark', ['ids' => [$milikSendiri, $milikLain]])->assertForbidden();
        $this->actingAs($pelajar)->delete('/bookmark', ['ids' => [$milikLain]])->assertForbidden();

        $this->assertDatabaseHas('bookmarks', ['id' => $milikLain, 'user_id' => $lain->id]);
        $this->assertDatabaseHas('bookmarks', ['id' => $milikSendiri, 'user_id' => $pelajar->id]);
    }

    public function test_hapus_massal_memvalidasi_input_ids(): void
    {
        $pelajar = $this->learner();

        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', [])->assertSessionHasErrors('ids');
        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', ['ids' => 'bukan-array'])->assertSessionHasErrors('ids');
        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', ['ids' => [999999]])->assertSessionHasErrors('ids.0');
    }

    public function test_tamu_dan_non_pelajar_ditolak_dari_hapus_massal(): void
    {
        $pelajar = $this->learner();
        $bookmarkId = $this->bookmarkFor($pelajar, $this->publishedCourse());

        $this->delete('/bookmark', ['ids' => [$bookmarkId]])->assertRedirect('/login');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->delete('/bookmark', ['ids' => [$bookmarkId]])->assertForbidden();

        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId]);
    }

    public function test_jumlah_bookmark_tampil_di_halaman_bookmark_dan_dashboard(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner();
        $this->bookmarkFor($pelajar, $this->publishedCourse(['title' => 'Kursus A']));
        $this->bookmarkFor($pelajar, $this->publishedCourse(['title' => 'Kursus B']));
        $this->bookmarkFor($lain, $this->publishedCourse(['title' => 'Kursus C']));

        $this->assertSame(2, \App\Models\Bookmark::countForUser($pelajar->id));
        $this->actingAs($pelajar)->get('/bookmark')->assertOk()->assertSee('2 bookmark tersimpan')->assertSee('Hapus Terpilih');
        $this->actingAs($pelajar)->get('/dashboard')->assertOk()->assertSee('2 bookmark');
        $this->actingAs($lain)->get('/dashboard')->assertOk()->assertSee('1 bookmark');
    }

    public function test_dashboard_tidak_menampilkan_kartu_generik_dobel_pbi_14_15_16(): void
    {
        $this->actingAs($this->learner())->get('/dashboard')
            ->assertOk()
            ->assertSee('Bookmark Saya')
            ->assertSee('Catatan Belajar')
            ->assertSee('Sertifikat Saya')
            ->assertSee('Katalog Kursus')
            ->assertDontSee('Buka dan kelola bookmark LearnBridge.')
            ->assertDontSee('Buka dan kelola catatan belajar LearnBridge.')
            ->assertDontSee('Buka dan kelola sertifikat LearnBridge.')
            ->assertDontSee('href="/modul/bookmark"', false)
            ->assertDontSee('href="/modul/catatan"', false)
            ->assertDontSee('href="/modul/sertifikat"', false);

        // Admin tetap punya jalan masuk sertifikat lewat kartu Penerbitan Sertifikat.
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/dashboard')
            ->assertOk()
            ->assertSee('Penerbitan Sertifikat')
            ->assertSee('href="/admin/sertifikat"', false)
            ->assertDontSee('href="/modul/sertifikat"', false);
    }

    // ===== PBI 16: error handling & pesan validasi =====

    public function test_kursus_belum_tayang_atau_tidak_ada_tidak_dapat_disimpan(): void
    {
        $pelajar = $this->learner();
        $draft = $this->publishedCourse(['status' => 'draft']);

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $draft])
            ->assertNotFound()->assertSee('Kursus tidak ditemukan atau belum tayang, sehingga tidak dapat disimpan ke bookmark.');
        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => 999999])->assertNotFound();
        $this->actingAs($pelajar)->from('/katalog')->post('/bookmark', [])
            ->assertSessionHasErrors(['course_id' => 'Kursus yang akan disimpan tidak terdeteksi.']);
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_simpan_bookmark_dua_kali_tidak_error_dan_tidak_dobel(): void
    {
        $pelajar = $this->learner();
        $courseId = $this->publishedCourse();

        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $this->actingAs($pelajar)->post('/bookmark', ['course_id' => $courseId])
            ->assertRedirect()->assertSessionHas('success', 'Kursus sudah ada di daftar bookmark Anda.');
        $this->assertSame(1, DB::table('bookmarks')->where('user_id', $pelajar->id)->count());
    }

    public function test_validasi_folder_berbahasa_indonesia_dengan_isian_lama(): void
    {
        $pelajar = $this->learner();
        $this->bookmarkFor($pelajar, $this->publishedCourse());
        $this->actingAs($pelajar)->post('/bookmark/folder', ['nama' => 'Belajar']);

        $this->actingAs($pelajar)->from('/bookmark')->post('/bookmark/folder', ['form_key' => 'folder-baru', 'nama' => ''])
            ->assertSessionHasErrors(['nama' => 'Nama folder wajib diisi.']);
        $this->actingAs($pelajar)->from('/bookmark')->post('/bookmark/folder', ['form_key' => 'folder-baru', 'nama' => 'Belajar'])
            ->assertSessionHasErrors(['nama' => 'Folder dengan nama tersebut sudah ada. Gunakan nama lain.']);
        $longName = str_repeat('f', 51);
        $this->actingAs($pelajar)->from('/bookmark')->followingRedirects()
            ->post('/bookmark/folder', ['form_key' => 'folder-baru', 'nama' => $longName])
            ->assertOk()
            ->assertSee('id="folder-baru-error"', false)
            ->assertSee('Nama folder maksimal 50 karakter.')
            ->assertSee('value="'.$longName.'"', false);
        $this->assertSame(1, DB::table('bookmark_folders')->where('user_id', $pelajar->id)->count());
    }

    public function test_nama_folder_bentrok_bersamaan_tidak_menjadi_error_500(): void
    {
        $pelajar = $this->learner();
        \Illuminate\Support\Facades\Exceptions::fake();
        // Simulasi permintaan lain yang menyimpan nama sama tepat setelah validasi unique lolos.
        \App\Models\BookmarkFolder::creating(function ($folder) {
            DB::table('bookmark_folders')->insert([
                'user_id' => $folder->user_id, 'nama' => $folder->nama, 'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        $this->actingAs($pelajar)->from('/bookmark')->post('/bookmark/folder', ['nama' => 'Kembar'])
            ->assertRedirect('/bookmark')
            ->assertSessionHasErrors(['nama' => 'Folder dengan nama tersebut sudah ada. Gunakan nama lain.']);
        \Illuminate\Support\Facades\Exceptions::assertReported(\Illuminate\Database\UniqueConstraintViolationException::class);
        $this->assertSame(1, DB::table('bookmark_folders')->where('user_id', $pelajar->id)->where('nama', 'Kembar')->count());
    }

    public function test_folder_dan_bookmark_tidak_ada_atau_milik_orang_lain(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner();
        $bookmarkId = $this->bookmarkFor($pelajar, $this->publishedCourse());
        $folderLain = DB::table('bookmark_folders')->insertGetId(['user_id' => $lain->id, 'nama' => 'Milik Lain', 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($pelajar)->put("/bookmark/folder/{$folderLain}", ['nama' => 'Ambil'])
            ->assertForbidden()->assertSee('Anda hanya dapat menggunakan folder milik Anda.');
        $this->actingAs($pelajar)->delete("/bookmark/folder/{$folderLain}")
            ->assertForbidden()->assertSee('Anda hanya dapat menggunakan folder milik Anda.');
        $this->actingAs($pelajar)->delete('/bookmark/folder/999999')
            ->assertNotFound()->assertSee('Folder tidak ditemukan. Mungkin sudah dihapus sebelumnya.');
        $this->actingAs($pelajar)->patch("/bookmark/{$bookmarkId}/folder", ['folder_id' => 999999])
            ->assertNotFound()->assertSee('Folder tujuan tidak ditemukan. Mungkin folder sudah dihapus.');
        $this->actingAs($pelajar)->patch("/bookmark/{$bookmarkId}/folder", ['folder_id' => $folderLain])->assertForbidden();
        $this->actingAs($pelajar)->from('/bookmark')->patch("/bookmark/{$bookmarkId}/folder", ['folder_id' => 'abc'])
            ->assertSessionHasErrors(['folder_id' => 'Folder tujuan tidak valid.']);
        $this->actingAs($lain)->put("/bookmark/{$bookmarkId}/catatan", ['catatan' => 'x'])
            ->assertForbidden()->assertSee('Anda hanya dapat mengubah bookmark milik Anda.');
        $this->actingAs($pelajar)->delete('/bookmark/999999')
            ->assertNotFound()->assertSee('Bookmark tidak ditemukan atau bukan milik Anda.');
        $this->assertDatabaseHas('bookmark_folders', ['id' => $folderLain, 'nama' => 'Milik Lain']);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId, 'folder_id' => null]);
    }

    public function test_hapus_massal_tanpa_pilihan_dobel_dan_milik_orang_lain(): void
    {
        $pelajar = $this->learner();
        $lain = $this->learner();
        $milikSendiri = $this->bookmarkFor($pelajar, $this->publishedCourse(['title' => 'A']));
        $milikLain = $this->bookmarkFor($lain, $this->publishedCourse(['title' => 'B']));

        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', ['ids' => []])
            ->assertSessionHasErrors(['ids' => 'Pilih minimal satu bookmark untuk dihapus.']);
        $this->actingAs($pelajar)->from('/bookmark')->delete('/bookmark', ['ids' => [$milikSendiri, $milikSendiri]])
            ->assertSessionHasErrors(['ids.0' => 'Bookmark yang sama terpilih lebih dari sekali.']);
        $this->actingAs($pelajar)->delete('/bookmark', ['ids' => [$milikSendiri, $milikLain]])
            ->assertForbidden()->assertSee('Anda hanya dapat menghapus bookmark milik Anda. Tidak ada bookmark yang dihapus.');
        $this->assertDatabaseHas('bookmarks', ['id' => $milikSendiri]);
        $this->assertDatabaseHas('bookmarks', ['id' => $milikLain]);
    }

    public function test_catatan_bookmark_terlalu_panjang_pesan_di_kartu_yang_sama(): void
    {
        $pelajar = $this->learner();
        $bookmarkId = $this->bookmarkFor($pelajar, $this->publishedCourse(['title' => 'A']));
        $bookmarkLain = $this->bookmarkFor($pelajar, $this->publishedCourse(['title' => 'B']));
        $tooLong = str_repeat('c', 501);

        $this->actingAs($pelajar)->from('/bookmark')->followingRedirects()
            ->put("/bookmark/{$bookmarkId}/catatan", ['form_key' => 'catatan-'.$bookmarkId, 'catatan' => $tooLong])
            ->assertOk()
            ->assertSee('id="catatan-'.$bookmarkId.'-error"', false)
            ->assertDontSee('id="catatan-'.$bookmarkLain.'-error"', false)
            ->assertSee('Catatan bookmark maksimal 500 karakter.')
            ->assertSee($tooLong);
        $this->assertNull(DB::table('bookmarks')->where('id', $bookmarkId)->value('catatan'));
    }

    public function test_filter_bookmark_tidak_valid_dan_form_cegah_kirim_ganda(): void
    {
        $pelajar = $this->learner();
        $this->bookmarkFor($pelajar, $this->publishedCourse());

        $this->actingAs($pelajar)->from('/bookmark')->get('/bookmark?sort=acak')
            ->assertRedirect('/bookmark')->assertSessionHasErrors(['sort' => 'Pilihan urutan bookmark tidak valid.']);
        $this->actingAs($pelajar)->from('/bookmark')->get('/bookmark?q='.str_repeat('q', 101))
            ->assertSessionHasErrors(['q' => 'Kata kunci pencarian maksimal 100 karakter.']);
        $this->actingAs($pelajar)->get('/bookmark')
            ->assertOk()
            ->assertSee('data-submit-once', false)
            ->assertSee('maxlength="50" required', false)
            ->assertSee('maxlength="500"', false);
    }
}
