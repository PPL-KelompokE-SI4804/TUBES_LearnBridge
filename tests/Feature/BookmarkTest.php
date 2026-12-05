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
        $categoryId = DB::table('categories')->insertGetId(['name' => 'Kategori Uji', 'created_at' => now(), 'updated_at' => now()]);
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
}
