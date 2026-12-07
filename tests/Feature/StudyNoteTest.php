<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudyNoteTest extends TestCase
{
    use RefreshDatabase;

    private function learningContext(): array
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi Uji', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $categoryId = DB::table('categories')->insertGetId(['name' => 'Kategori Uji', 'created_at' => now(), 'updated_at' => now()]);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'category_id' => $categoryId, 'title' => 'Kursus Uji',
            'description' => 'Deskripsi kursus uji.', 'status' => 'published', 'passing_score' => 70,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi Uji',
            'body' => 'Isi materi uji.', 'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $pelajar = User::factory()->create(['role' => 'pelajar']);
        DB::table('enrollments')->insert([
            'user_id' => $pelajar->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return [$pelajar, $materialId, $courseId, $institutionUser];
    }

    public function test_pelajar_dapat_membuka_detail_materi_dan_menambah_catatan(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();

        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('Materi Uji')
            ->assertSee('Kursus Uji')
            ->assertSee('Institusi Uji')
            ->assertSee('Catatan Belajar')
            ->assertSee('Belum ada catatan untuk materi ini.');

        // material_id otomatis dari materi yang dibuka pada URL, bukan isian manual.
        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan pertama saya'])
            ->assertRedirect();
        $this->assertDatabaseHas('material_notes', [
            'user_id' => $pelajar->id, 'material_id' => $materialId, 'body' => 'Catatan pertama saya',
        ]);

        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('Catatan pertama saya')
            ->assertSee('Simpan Catatan')
            ->assertSee('Hapus Catatan');
    }

    public function test_isi_catatan_wajib_diisi(): void
    {
        [$pelajar, $materialId] = $this->learningContext();

        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => ''])
            ->assertRedirect()
            ->assertSessionHasErrors(['body' => 'Isi catatan wajib diisi.']);
        $this->assertDatabaseCount('material_notes', 0);
    }

    public function test_pelajar_dapat_mengedit_dan_menghapus_catatan_miliknya(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        DB::table('material_notes')->insert([
            'user_id' => $pelajar->id, 'material_id' => $materialId, 'body' => 'Catatan awal',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $noteId = DB::table('material_notes')->where('user_id', $pelajar->id)->value('id');

        $this->actingAs($pelajar)->put("/catatan/{$noteId}", ['body' => 'Catatan diperbarui'])
            ->assertRedirect();
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan diperbarui']);

        $this->actingAs($pelajar)->delete("/catatan/{$noteId}")
            ->assertRedirect();
        $this->assertDatabaseCount('material_notes', 0);
    }

    public function test_pelajar_tidak_dapat_mengelola_catatan_milik_pengguna_lain(): void
    {
        [$pemilik, $materialId] = $this->learningContext();
        $penggunaLain = User::factory()->create(['role' => 'pelajar']);
        DB::table('material_notes')->insert([
            'user_id' => $pemilik->id, 'material_id' => $materialId, 'body' => 'Catatan rahasia',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $noteId = DB::table('material_notes')->where('user_id', $pemilik->id)->value('id');

        $this->actingAs($penggunaLain)->put("/catatan/{$noteId}", ['body' => 'Diretas'])->assertNotFound();
        $this->actingAs($penggunaLain)->delete("/catatan/{$noteId}")->assertNotFound();
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan rahasia']);

        // Daftar catatan hanya memuat catatan milik sendiri.
        $this->actingAs($penggunaLain)->get('/catatan')
            ->assertOk()
            ->assertDontSee('Catatan rahasia');
        // Pelajar yang tidak terdaftar tidak dapat membuka materi tersebut.
        $this->actingAs($penggunaLain)->get("/materi/{$materialId}")->assertForbidden();
    }

    public function test_pelajar_belum_terdaftar_tidak_dapat_membuka_materi_membuat_catatan(): void
    {
        [, $materialId] = $this->learningContext();
        $pelajarBaru = User::factory()->create(['role' => 'pelajar']);

        $this->actingAs($pelajarBaru)->get("/materi/{$materialId}")->assertForbidden();
        $this->actingAs($pelajarBaru)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan'])
            ->assertForbidden();
        $this->assertDatabaseCount('material_notes', 0);
    }

    public function test_tamu_tidak_dapat_mengakses_fitur_catatan(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        DB::table('material_notes')->insert([
            'user_id' => $pelajar->id, 'material_id' => $materialId, 'body' => 'Catatan awal',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $noteId = DB::table('material_notes')->value('id');

        $this->get("/materi/{$materialId}")->assertRedirect('/login');
        $this->get('/catatan')->assertRedirect('/login');
        $this->post("/materi/{$materialId}/catatan", ['body' => 'Catatan'])->assertRedirect('/login');
        $this->put("/catatan/{$noteId}", ['body' => 'Ubah'])->assertRedirect('/login');
        $this->delete("/catatan/{$noteId}")->assertRedirect('/login');
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan awal']);
    }

    public function test_role_selain_pelajar_tidak_dapat_mengelola_catatan(): void
    {
        [$pelajar, $materialId, $courseId, $institutionUser] = $this->learningContext();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/catatan')->assertForbidden();
        $this->actingAs($institutionUser)->get('/catatan')->assertForbidden();
        $this->actingAs($admin)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan'])->assertForbidden();

        // Admin dan institusi pemilik program tetap dapat membuka detail materi tanpa catatan.
        $this->actingAs($admin)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('Catatan belajar hanya tersedia untuk akun pelajar.');
        $this->actingAs($institutionUser)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('Catatan belajar hanya tersedia untuk akun pelajar.')
            ->assertDontSee('Simpan Catatan');
    }

    public function test_daftar_catatan_kosong_menampilkan_kondisi_kosong(): void
    {
        $pelajar = User::factory()->create(['role' => 'pelajar']);

        $this->actingAs($pelajar)->get('/catatan')
            ->assertOk()
            ->assertSee('Belum ada catatan belajar');
    }

    public function test_daftar_catatan_menampilkan_kursus_dan_materi_dengan_filter(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi Kedua', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $bootcampId = DB::table('bootcamps')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Bootcamp Uji', 'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $bootcampMaterialId = DB::table('materials')->insertGetId([
            'program_type' => 'bootcamp', 'program_id' => $bootcampId, 'title' => 'Materi Bootcamp',
            'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('enrollments')->insert([
            'user_id' => $pelajar->id, 'program_type' => 'bootcamp', 'program_id' => $bootcampId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('material_notes')->insert([
            ['user_id' => $pelajar->id, 'material_id' => $materialId, 'body' => 'Catatan kursus', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $pelajar->id, 'material_id' => $bootcampMaterialId, 'body' => 'Catatan bootcamp', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($pelajar)->get('/catatan')
            ->assertOk()
            ->assertSee('Catatan kursus')
            ->assertSee('Kursus Uji')
            ->assertSee('Materi Uji')
            ->assertSee('Catatan bootcamp')
            ->assertSee('Bootcamp Uji');

        $this->actingAs($pelajar)->get("/catatan?kursus=course-{$courseId}")
            ->assertOk()
            ->assertSee('Catatan kursus')
            ->assertDontSee('Catatan bootcamp');

        $this->actingAs($pelajar)->get("/catatan?kursus=bootcamp-{$bootcampId}")
            ->assertOk()
            ->assertSee('Catatan bootcamp')
            ->assertDontSee('Catatan kursus');

        $this->actingAs($pelajar)->get("/catatan?materi={$materialId}")
            ->assertOk()
            ->assertSee('Catatan kursus')
            ->assertDontSee('Catatan bootcamp');
    }
}
