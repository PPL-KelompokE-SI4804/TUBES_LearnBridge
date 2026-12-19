<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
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

    // ===== PBI 15 lanjutan: pencarian, pin, ekspor, dan draft =====

    private function insertNote(User $user, int $materialId, string $body, array $attributes = []): int
    {
        return DB::table('material_notes')->insertGetId($attributes + [
            'user_id' => $user->id, 'material_id' => $materialId, 'body' => $body,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_pencarian_hanya_mengembalikan_catatan_milik_sendiri(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $this->insertNote($pelajar, $materialId, 'Rumus integral parsial milik saya');
        $this->insertNote($pelajar, $materialId, 'Ringkasan bab dua');
        $this->insertNote($other, $materialId, 'Rumus integral milik orang lain');

        // Berdasarkan isi catatan.
        $this->actingAs($pelajar)->get('/catatan?q=integral')
            ->assertOk()
            ->assertSee('Rumus integral parsial milik saya')
            ->assertDontSee('Ringkasan bab dua')
            ->assertDontSee('Rumus integral milik orang lain');

        // Berdasarkan judul materi (cocok sebagian): seluruh catatan sendiri di materi itu, bukan milik orang lain.
        $this->actingAs($pelajar)->get('/catatan?q=Materi+Uj')
            ->assertOk()
            ->assertSee('Rumus integral parsial milik saya')
            ->assertSee('Ringkasan bab dua')
            ->assertDontSee('Rumus integral milik orang lain');

        // Tidak ada hasil: pesan dan tombol Reset.
        $this->actingAs($pelajar)->get('/catatan?q=tidak-ada-kata-ini')
            ->assertOk()
            ->assertSee('Tidak ada catatan yang cocok')
            ->assertSee('href="/catatan">Reset</a>', false);

        // Validasi: kata kunci maksimal 100 karakter.
        $this->actingAs($pelajar)->from('/catatan')->get('/catatan?q='.str_repeat('a', 101))
            ->assertRedirect('/catatan')
            ->assertSessionHasErrors('q');
    }

    public function test_pin_catatan_hanya_oleh_pemilik(): void
    {
        [$pelajar, $materialId, , $institutionUser] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $noteId = $this->insertNote($pelajar, $materialId, 'Catatan penting');
        $originalUpdatedAt = DB::table('material_notes')->where('id', $noteId)->value('updated_at');

        $this->actingAs($pelajar)->patch("/catatan/{$noteId}/pin", ['pinned' => 1])
            ->assertRedirect()->assertSessionHas('success', 'Catatan berhasil di-pin.');
        $note = DB::table('material_notes')->where('id', $noteId)->first();
        $this->assertTrue((bool) $note->is_pinned);
        $this->assertNotNull($note->pinned_at);
        // Pin bukan perubahan isi, jadi waktu "diubah" tidak bergeser.
        $this->assertSame((string) $originalUpdatedAt, (string) $note->updated_at);

        // Non-pemilik ditolak 403 dan status tidak berubah.
        $this->actingAs($other)->patch("/catatan/{$noteId}/pin", ['pinned' => 0])->assertForbidden();
        $this->actingAs($institutionUser)->patch("/catatan/{$noteId}/pin", ['pinned' => 0])->assertForbidden();
        $this->assertTrue((bool) DB::table('material_notes')->where('id', $noteId)->value('is_pinned'));

        // Validasi input pin.
        $this->actingAs($pelajar)->patch("/catatan/{$noteId}/pin", ['pinned' => 'ya'])->assertSessionHasErrors('pinned');
        $this->actingAs($pelajar)->patch("/catatan/{$noteId}/pin", [])->assertSessionHasErrors('pinned');
        $this->actingAs($pelajar)->patch('/catatan/999999/pin', ['pinned' => 1])->assertNotFound();

        // Lepas pin.
        $this->actingAs($pelajar)->patch("/catatan/{$noteId}/pin", ['pinned' => 0])->assertSessionHas('success', 'Pin catatan dilepas.');
        $note = DB::table('material_notes')->where('id', $noteId)->first();
        $this->assertFalse((bool) $note->is_pinned);
        $this->assertNull($note->pinned_at);

        auth()->logout();
        $this->patch("/catatan/{$noteId}/pin", ['pinned' => 1])->assertRedirect('/login');
    }

    public function test_catatan_yang_di_pin_tampil_paling_atas(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $oldest = $this->insertNote($pelajar, $materialId, 'Catatan paling lama', ['created_at' => now()->subDays(3)]);
        $this->insertNote($pelajar, $materialId, 'Catatan tengah', ['created_at' => now()->subDays(2)]);
        $this->insertNote($pelajar, $materialId, 'Catatan terbaru', ['created_at' => now()->subDay()]);

        $this->actingAs($pelajar)->get('/catatan')->assertSeeInOrder(['Catatan terbaru', 'Catatan tengah', 'Catatan paling lama']);

        $this->actingAs($pelajar)->patch("/catatan/{$oldest}/pin", ['pinned' => 1]);

        $this->actingAs($pelajar)->get('/catatan')
            ->assertSeeInOrder(['Catatan paling lama', 'Catatan terbaru', 'Catatan tengah'])
            ->assertSee('Lepas Pin');
        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSeeInOrder(['Catatan paling lama', 'Catatan terbaru', 'Catatan tengah']);
    }

    public function test_ekspor_txt_hanya_berisi_catatan_milik_sendiri(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $this->insertNote($pelajar, $materialId, "Baris pertama\nBaris kedua tentang integral", ['is_pinned' => true, 'pinned_at' => now()]);
        $this->insertNote($pelajar, $materialId, 'Ringkasan bab dua');
        $this->insertNote($other, $materialId, 'Catatan rahasia orang lain');

        $response = $this->actingAs($pelajar)->get('/catatan/ekspor/txt')->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename="catatan-belajar-', (string) $response->headers->get('Content-Disposition'));
        $content = $response->getContent();
        $this->assertStringContainsString('Materi Uji', $content);
        $this->assertStringContainsString('Baris kedua tentang integral', $content);
        $this->assertStringContainsString('Ringkasan bab dua', $content);
        $this->assertStringContainsString('[PIN]', $content);
        $this->assertStringContainsString('Dibuat', $content);
        $this->assertStringNotContainsString('Catatan rahasia orang lain', $content);

        // Pencarian aktif ikut terbawa ke ekspor.
        $filtered = $this->actingAs($pelajar)->get('/catatan/ekspor/txt?q=integral')->assertOk()->getContent();
        $this->assertStringContainsString('Baris kedua tentang integral', $filtered);
        $this->assertStringNotContainsString('Ringkasan bab dua', $filtered);
        $this->assertStringContainsString('Pencarian   : integral', $filtered);

        // Format selain txt/pdf tidak dikenal.
        $this->actingAs($pelajar)->get('/catatan/ekspor/docx')->assertNotFound();
    }

    public function test_ekspor_pdf_hanya_berisi_catatan_milik_sendiri(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $this->insertNote($pelajar, $materialId, 'Catatan PDF milik saya');
        $this->insertNote($pelajar, $materialId, 'Catatan lain milik saya');
        $this->insertNote($other, $materialId, 'Catatan PDF orang lain');

        // Teks di dalam PDF terkompresi, jadi data yang dikirim ke template diperiksa langsung.
        $captured = null;
        View::composer('catatan.pdf', function ($view) use (&$captured) {
            $captured = $view->getData()['notes'];
        });

        $response = $this->actingAs($pelajar)->get('/catatan/ekspor/pdf?q=PDF')->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertNotNull($captured);
        $this->assertSame(['Catatan PDF milik saya'], $captured->pluck('body')->all());
        $this->assertTrue($captured->every(fn ($note) => $note->material_title === 'Materi Uji'));
    }

    public function test_tamu_dan_non_pelajar_ditolak_fitur_catatan_baru(): void
    {
        [$pelajar, $materialId, , $institutionUser] = $this->learningContext();
        $noteId = $this->insertNote($pelajar, $materialId, 'Catatan uji akses');

        $this->get('/catatan?q=uji')->assertRedirect('/login');
        $this->get('/catatan/ekspor/txt')->assertRedirect('/login');
        $this->get('/catatan/ekspor/pdf')->assertRedirect('/login');
        $this->patch("/catatan/{$noteId}/pin", ['pinned' => 1])->assertRedirect('/login');

        $this->actingAs($institutionUser)->get('/catatan/ekspor/txt')->assertForbidden();
        $this->actingAs($institutionUser)->get('/catatan/ekspor/pdf')->assertForbidden();
    }

    public function test_form_catatan_menyediakan_autosave_draft_per_pengguna_dan_materi(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $noteId = $this->insertNote($pelajar, $materialId, 'Catatan dengan draft');

        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('data-draft-key="m'.$materialId.':baru"', false)
            ->assertSee('data-draft-key="m'.$materialId.':n'.$noteId.'"', false)
            ->assertSee('lb:catatan-draft:u'.$pelajar->id.':', false)
            ->assertSee('Buang Draft')
            ->assertSee('Draft dipulihkan');
    }

    // ===== PBI 15: filter per kursus/materi & penghitung karakter =====

    private function extraCourseMaterial(int $courseId, string $title): int
    {
        return DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => $title,
            'body' => 'Isi materi.', 'position' => 2, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_filter_kursus_dan_materi_hanya_mengembalikan_catatan_milik_sendiri(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $materialDua = $this->extraCourseMaterial($courseId, 'Materi Kedua');
        $this->insertNote($pelajar, $materialId, 'Catatan saya materi satu');
        $this->insertNote($pelajar, $materialDua, 'Catatan saya materi dua');
        $this->insertNote($other, $materialId, 'Catatan orang lain materi satu');

        $this->actingAs($pelajar)->get("/catatan?kursus=course-{$courseId}")
            ->assertOk()
            ->assertSee('Catatan saya materi satu')
            ->assertSee('Catatan saya materi dua')
            ->assertDontSee('Catatan orang lain materi satu');

        $this->actingAs($pelajar)->get("/catatan?kursus=course-{$courseId}&materi={$materialDua}")
            ->assertOk()
            ->assertSee('Catatan saya materi dua')
            ->assertDontSee('Catatan saya materi satu')
            ->assertDontSee('Catatan orang lain materi satu');
    }

    public function test_filter_dapat_digabung_dengan_pencarian(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $materialDua = $this->extraCourseMaterial($courseId, 'Materi Kedua');
        $this->insertNote($pelajar, $materialId, 'Rumus turunan dasar');
        $this->insertNote($pelajar, $materialId, 'Ringkasan bab satu');
        $this->insertNote($pelajar, $materialDua, 'Rumus turunan lanjutan');
        $this->insertNote($other, $materialId, 'Rumus turunan orang lain');

        $this->actingAs($pelajar)->get("/catatan?q=turunan&materi={$materialId}")
            ->assertOk()
            ->assertSee('Rumus turunan dasar')
            ->assertDontSee('Ringkasan bab satu')
            ->assertDontSee('Rumus turunan lanjutan')
            ->assertDontSee('Rumus turunan orang lain');

        $this->actingAs($pelajar)->get("/catatan?q=tidak-ada-kata-ini&kursus=course-{$courseId}")
            ->assertOk()
            ->assertSee('Tidak ada catatan yang cocok')
            ->assertSee('href="/catatan">Reset</a>', false);
    }

    public function test_nilai_filter_harus_milik_pengguna(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $other = User::factory()->create(['role' => 'pelajar']);
        $materialLain = $this->extraCourseMaterial($courseId, 'Materi Orang Lain');
        $this->insertNote($pelajar, $materialId, 'Catatan saya');
        $this->insertNote($other, $materialLain, 'Catatan rahasia orang lain');

        // Materi yang hanya punya catatan orang lain ditolak.
        $this->actingAs($pelajar)->from('/catatan')->get("/catatan?materi={$materialLain}")
            ->assertRedirect('/catatan')->assertSessionHasErrors('materi');
        $this->actingAs($pelajar)->from('/catatan')->get('/catatan?kursus=course-999999')
            ->assertRedirect('/catatan')->assertSessionHasErrors('kursus');
        $this->actingAs($pelajar)->from('/catatan')->get('/catatan?kursus=bukan-format')
            ->assertRedirect('/catatan')->assertSessionHasErrors('kursus');
        // Ekspor memakai validasi yang sama.
        $this->actingAs($pelajar)->from('/catatan')->get("/catatan/ekspor/txt?materi={$materialLain}")
            ->assertRedirect('/catatan')->assertSessionHasErrors('materi');
    }

    public function test_dropdown_filter_hanya_berisi_kursus_dan_materi_yang_memiliki_catatan(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $materialKosong = $this->extraCourseMaterial($courseId, 'Materi Tanpa Catatan');
        $other = User::factory()->create(['role' => 'pelajar']);
        $this->insertNote($pelajar, $materialId, 'Catatan saya');
        $this->insertNote($other, $materialKosong, 'Catatan orang lain');

        $this->actingAs($pelajar)->get('/catatan')
            ->assertOk()
            ->assertSee('value="course-'.$courseId.'"', false)
            ->assertSee('value="'.$materialId.'"', false)
            ->assertDontSee('Materi Tanpa Catatan');
    }

    public function test_form_catatan_menampilkan_penghitung_karakter_dari_aturan_validasi(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $max = \App\Models\MaterialNote::BODY_MAX_LENGTH;
        $this->insertNote($pelajar, $materialId, 'Halo');

        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee("0 / {$max} karakter")
            ->assertSee("4 / {$max} karakter")
            ->assertSee('data-note-max="'.$max.'"', false)
            ->assertSee('maxlength="'.$max.'"', false);

        // Batas penghitung sama dengan batas validasi server.
        $this->actingAs($pelajar)->from("/materi/{$materialId}")
            ->post("/materi/{$materialId}/catatan", ['body' => str_repeat('a', $max + 1)])
            ->assertSessionHasErrors('body');
        $this->actingAs($pelajar)->from("/materi/{$materialId}")
            ->post("/materi/{$materialId}/catatan", ['body' => str_repeat('a', $max)])
            ->assertSessionHasNoErrors();
    }

    // ===== PBI 15: error handling & pesan validasi =====

    public function test_ekspor_tanpa_catatan_kembali_dengan_pesan_khusus(): void
    {
        [$pelajar] = $this->learningContext();

        foreach (['txt', 'pdf'] as $format) {
            $this->actingAs($pelajar)->get("/catatan/ekspor/{$format}")
                ->assertRedirect('/catatan')
                ->assertSessionHasErrors(['ekspor' => 'Belum ada catatan untuk diekspor. Tulis catatan di halaman materi terlebih dahulu.']);
        }
        $this->actingAs($pelajar)->followingRedirects()->get('/catatan/ekspor/txt')
            ->assertOk()->assertSee('Belum ada catatan untuk diekspor.');
    }

    public function test_ekspor_dengan_filter_tanpa_hasil_mendapat_pesan_filter(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan tentang turunan']);

        $this->actingAs($pelajar)->get('/catatan/ekspor/txt?q=tidakada')
            ->assertRedirect('/catatan?q=tidakada')
            ->assertSessionHasErrors(['ekspor' => 'Tidak ada catatan yang cocok dengan pencarian atau filter untuk diekspor. Ubah filter lalu coba lagi.']);
    }

    public function test_ekspor_pdf_gagal_dibuat_kembali_dengan_pesan_dan_dicatat(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan untuk PDF']);
        \Illuminate\Support\Facades\Exceptions::fake();
        \Barryvdh\DomPDF\Facade\Pdf::shouldReceive('loadView')->andThrow(new \RuntimeException('dompdf gagal'));

        $this->actingAs($pelajar)->get('/catatan/ekspor/pdf')
            ->assertRedirect('/catatan')
            ->assertSessionHasErrors(['ekspor' => 'Ekspor PDF gagal dibuat karena kendala sistem. Silakan coba lagi atau gunakan ekspor TXT.']);
        \Illuminate\Support\Facades\Exceptions::assertReported(fn (\RuntimeException $e) => $e->getMessage() === 'dompdf gagal');
        // Ekspor TXT tetap berjalan.
        $this->actingAs($pelajar)->get('/catatan/ekspor/txt')->assertOk();
    }

    public function test_materi_tidak_ada_atau_belum_terdaftar_mendapat_pesan_jelas(): void
    {
        [, $materialId] = $this->learningContext();
        $bukanPeserta = User::factory()->create(['role' => 'pelajar']);

        $this->actingAs($bukanPeserta)->post('/materi/999999/catatan', ['body' => 'Isi'])
            ->assertNotFound()->assertSee('Materi tidak ditemukan. Catatan hanya dapat dibuat pada materi yang tersedia.');
        $this->actingAs($bukanPeserta)->post("/materi/{$materialId}/catatan", ['body' => 'Isi'])
            ->assertForbidden()->assertSee('Daftar program terlebih dahulu untuk membuat catatan pada materi ini.');
        $this->assertDatabaseCount('material_notes', 0);
    }

    public function test_catatan_tidak_ada_atau_milik_orang_lain_dijawab_404_dengan_pesan(): void
    {
        [$pelajar, $materialId, $courseId] = $this->learningContext();
        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => 'Milik pelajar pertama']);
        $noteId = (int) DB::table('material_notes')->value('id');
        $lain = User::factory()->create(['role' => 'pelajar']);
        DB::table('enrollments')->insert([
            'user_id' => $lain->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($lain)->put("/catatan/{$noteId}", ['body' => 'Ubah'])
            ->assertNotFound()->assertSee('Catatan tidak ditemukan atau bukan milik Anda.');
        $this->actingAs($lain)->delete("/catatan/{$noteId}")
            ->assertNotFound()->assertSee('Catatan tidak ditemukan atau bukan milik Anda.');
        $this->actingAs($lain)->patch("/catatan/{$noteId}/pin", ['pinned' => 1])
            ->assertForbidden()->assertSee('Anda hanya dapat menyematkan catatan milik Anda.');
        $this->actingAs($pelajar)->patch('/catatan/999999/pin', ['pinned' => 1])
            ->assertNotFound()->assertSee('Catatan yang akan di-pin tidak ditemukan.');
        $this->actingAs($pelajar)->from('/catatan')->patch("/catatan/{$noteId}/pin", [])
            ->assertSessionHasErrors(['pinned' => 'Status pin catatan wajib dikirim.']);
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Milik pelajar pertama']);
    }

    public function test_edit_gagal_validasi_mempertahankan_isian_dan_pesan_di_form_yang_sama(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $this->actingAs($pelajar)->post("/materi/{$materialId}/catatan", ['body' => 'Isi awal catatan']);
        $noteId = (int) DB::table('material_notes')->value('id');
        $tooLong = str_repeat('b', 5001);

        $this->actingAs($pelajar)->from("/materi/{$materialId}")
            ->put("/catatan/{$noteId}", ['form_key' => 'n'.$noteId, 'body' => $tooLong])
            ->assertRedirect("/materi/{$materialId}")
            ->assertSessionHasErrors(['body' => 'Isi catatan maksimal 5000 karakter.']);

        $page = $this->actingAs($pelajar)->from("/materi/{$materialId}")->followingRedirects()
            ->put("/catatan/{$noteId}", ['form_key' => 'n'.$noteId, 'body' => $tooLong])
            ->assertOk()
            ->assertSee('id="note-edit-'.$noteId.'-error"', false)
            ->assertSee('Isi catatan maksimal 5000 karakter.')
            ->assertSee($tooLong)
            ->assertDontSee('id="note-new-error"', false);
        $this->assertSame(1, substr_count($page->getContent(), $tooLong), 'Isian lama hanya muncul di form edit yang dikirim, bukan di form catatan baru.');
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Isi awal catatan']);

        // Form tulis: isi kosong ditolak dan pesannya tampil di bawah form tulis.
        $this->actingAs($pelajar)->from("/materi/{$materialId}")->followingRedirects()
            ->post("/materi/{$materialId}/catatan", ['form_key' => 'baru', 'body' => ''])
            ->assertOk()
            ->assertSee('id="note-new-error"', false)
            ->assertSee('Isi catatan wajib diisi.');
    }

    public function test_form_catatan_punya_validasi_browser_dan_cegah_kirim_ganda(): void
    {
        [$pelajar, $materialId] = $this->learningContext();
        $this->actingAs($pelajar)->get("/materi/{$materialId}")
            ->assertOk()
            ->assertSee('maxlength="5000" required', false)
            ->assertSee('name="form_key" value="baru"', false)
            ->assertSee('data-submit-once', false);
    }
}
