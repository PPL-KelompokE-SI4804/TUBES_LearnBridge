<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LmsBootcampCourseTest extends TestCase
{
    use RefreshDatabase;

    private function createInstitution(string $name = 'Akademi Uji', string $status = 'approved'): array
    {
        $user = User::factory()->create(['role' => 'institusi', 'name' => $name]);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $user->id,
            'name' => $name,
            'verification_status' => $status,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$user, $institutionId];
    }

    public function test_dashboard_only_displays_in_progress_published_programs_while_keeping_modules(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$instUser, $instId] = $this->createInstitution('Akademi Satu');
        $learner = User::factory()->create(['role' => 'pelajar']);

        $publishedCourse = DB::table('courses')->insertGetId([
            'institution_id' => $instId, 'title' => 'Kursus Aktif', 'status' => 'published', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('courses')->insert([
            ['institution_id' => $instId, 'title' => 'Kursus Draft Tersembunyi', 'status' => 'draft', 'created_at' => now(), 'updated_at' => now()],
            ['institution_id' => $instId, 'title' => 'Kursus Arsip Tersembunyi', 'status' => 'archived', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $publishedBootcamp = DB::table('bootcamps')->insertGetId([
            'institution_id' => $instId, 'title' => 'Bootcamp Aktif', 'status' => 'published', 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('bootcamps')->insert([
            ['institution_id' => $instId, 'title' => 'Bootcamp Draft Tersembunyi', 'status' => 'draft', 'created_at' => now(), 'updated_at' => now()],
            ['institution_id' => $instId, 'title' => 'Bootcamp Arsip Tersembunyi', 'status' => 'archived', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('enrollments')->insert([
            ['user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $publishedCourse, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $learner->id, 'program_type' => 'bootcamp', 'program_id' => $publishedBootcamp, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);

        foreach ([$admin, $instUser, $learner] as $user) {
            $this->actingAs($user)->get('/dashboard')
                ->assertOk()
                ->assertSee('Kursus Aktif')
                ->assertSee('Bootcamp Aktif')
                ->assertDontSee('Kursus Draft Tersembunyi')
                ->assertDontSee('Kursus Arsip Tersembunyi')
                ->assertDontSee('Bootcamp Draft Tersembunyi')
                ->assertDontSee('Bootcamp Arsip Tersembunyi');
        }

        // Existing module cards remain intact on dashboard for admin & institution
        $this->actingAs($admin)->get('/dashboard')
            ->assertSee('Akun pengguna')
            ->assertSee('Sertifikat')
            ->assertSee('+ Tambah Bootcamp');
        $this->actingAs($instUser)->get('/dashboard')
            ->assertSee('Pengumuman')
            ->assertSee('+ Tambah Bootcamp');
    }

    public function test_admin_and_institution_can_create_bootcamps_but_institution_cannot_edit_other_institution(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$instA, $instAId] = $this->createInstitution('Institusi A');
        [$instB, $instBId] = $this->createInstitution('Institusi B');

        $this->actingAs($instA)->post('/modul/bootcamp', [
            'title' => 'Bootcamp Milik A',
            'description' => 'Materi bertahap A',
            'status' => 'published',
            'passing_score' => 75,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/modul/bootcamp', [
            'institution_id' => $instBId,
            'title' => 'Bootcamp Milik B',
            'description' => 'Dibuat admin untuk B',
            'status' => 'published',
            'passing_score' => 70,
        ])->assertRedirect();

        $bootcampA = DB::table('bootcamps')->where('title', 'Bootcamp Milik A')->first();
        $bootcampB = DB::table('bootcamps')->where('title', 'Bootcamp Milik B')->first();
        $this->assertNotNull($bootcampA);
        $this->assertSame($instAId, (int) $bootcampA->institution_id);
        $this->assertNotNull($bootcampB);
        $this->assertSame($instBId, (int) $bootcampB->institution_id);

        $this->actingAs($admin)->get('/modul/kursus')
            ->assertOk()
            ->assertSee('class="blue-panel-screen"', false)
            ->assertDontSee('<div class="grid">', false);
        $this->actingAs($instA)->get('/modul/bootcamp')
            ->assertOk()
            ->assertSee('class="blue-panel-screen"', false)
            ->assertDontSee('<div class="grid">', false);
        $this->actingAs($admin)->get('/modul/materi')
            ->assertOk()
            ->assertSee('class="blue-panel-screen"', false)
            ->assertDontSee('<div class="grid">', false);

        // Institution A can edit its own bootcamp
        $this->actingAs($instA)->put("/modul/bootcamp/{$bootcampA->id}", [
            'title' => 'Bootcamp Milik A Updated',
            'status' => 'published',
            'passing_score' => 80,
        ])->assertRedirect();
        $this->assertDatabaseHas('bootcamps', ['id' => $bootcampA->id, 'title' => 'Bootcamp Milik A Updated']);

        // Institution A cannot view/edit/delete Institution B's bootcamp or add/edit materials on it
        $this->actingAs($instA)->get("/bootcamp/{$bootcampB->id}")->assertForbidden();
        $this->actingAs($instA)->put("/modul/bootcamp/{$bootcampB->id}", ['title' => 'Diretas'])->assertNotFound();
        $this->actingAs($instA)->delete("/modul/bootcamp/{$bootcampB->id}")->assertNotFound();
        $this->actingAs($instA)->post("/bootcamp/{$bootcampB->id}/materi", [
            'section_number' => 1,
            'section_title' => 'Week 1',
            'title' => 'Materi Ilegal',
            'body' => 'Tidak boleh masuk',
        ])->assertForbidden();
    }

    public function test_admin_and_owner_can_upload_documents_and_video_simultaneously_and_learner_unlocks_sequentially(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        [$instUser, $instId] = $this->createInstitution('Institusi Pemilik');
        [$otherInst] = $this->createInstitution('Institusi Lain');
        $learner = User::factory()->create(['role' => 'pelajar']);

        $bootcampId = DB::table('bootcamps')->insertGetId([
            'institution_id' => $instId,
            'title' => 'Bootcamp Fullstack',
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('enrollments')->insert([
            'user_id' => $learner->id,
            'program_type' => 'bootcamp',
            'program_id' => $bootcampId,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Institution owner uploads PPTX/PDF document + MP4 video in Week 1 Material 1
        $this->actingAs($instUser)->post("/bootcamp/{$bootcampId}/materi", [
            'section_number' => 1,
            'section_title' => 'Week 1 — Fundamental',
            'position' => 1,
            'title' => 'Materi 1: Pengenalan',
            'body' => 'Silakan baca slide dan tonton video.',
            'attachment' => UploadedFile::fake()->create('modul-1.pptx', 300, 'application/vnd.openxmlformats-officedocument.presentationml.presentation'),
            'video' => UploadedFile::fake()->create('rekaman-1.mp4', 500, 'video/mp4'),
            'source_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])->assertRedirect();

        // Admin adds Week 2 Material 2 with DOCX
        $this->actingAs($admin)->post("/bootcamp/{$bootcampId}/materi", [
            'section_number' => 2,
            'section_title' => 'Week 2 — Praktik',
            'position' => 1,
            'title' => 'Materi 2: Implementasi',
            'body' => 'Kerjakan studi kasus minggu kedua.',
            'attachment' => UploadedFile::fake()->create('tugas-2.docx', 200, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertRedirect();

        $m1 = DB::table('materials')->where('title', 'Materi 1: Pengenalan')->first();
        $m2 = DB::table('materials')->where('title', 'Materi 2: Implementasi')->first();
        $this->assertNotNull($m1->file_path);
        $this->assertNotNull($m1->video_path);
        Storage::disk('local')->assertExists($m1->file_path);
        Storage::disk('local')->assertExists($m1->video_path);

        // Other institution cannot edit or delete Material 1
        $this->actingAs($otherInst)->put("/bootcamp/{$bootcampId}/materi/{$m1->id}", [
            'section_number' => 1, 'section_title' => 'Hacked', 'title' => 'Hacked', 'body' => 'Hacked',
        ])->assertForbidden();
        $this->actingAs($otherInst)->delete("/bootcamp/{$bootcampId}/materi/{$m1->id}")->assertForbidden();

        // Learner sees Material 1 unlocked and Material 2 locked
        $this->actingAs($learner)->get("/bootcamp/{$bootcampId}")
            ->assertOk()
            ->assertSee('Materi 1: Pengenalan')
            ->assertSee('Silakan baca slide dan tonton video.')
            ->assertSee('Materi 2: Implementasi')
            ->assertSee('Selesaikan materi sebelumnya untuk membuka materi ini.')
            ->assertDontSee('Kerjakan studi kasus minggu kedua.');

        $this->actingAs($learner)->get("/materi/{$m1->id}/berkas")->assertOk();
        $this->actingAs($learner)->get("/materi/{$m1->id}/berkas?kind=video")->assertOk();
        $this->actingAs($learner)->get("/materi/{$m2->id}")->assertForbidden();
        $this->actingAs($learner)->get("/materi/{$m2->id}/berkas")->assertForbidden();

        // Learner marks Material 1 complete -> Material 2 unlocks!
        $this->actingAs($learner)->post("/bootcamp/{$bootcampId}/materi/{$m1->id}/complete")->assertRedirect();

        $this->actingAs($learner)->get("/bootcamp/{$bootcampId}")
            ->assertOk()
            ->assertSee('Kerjakan studi kasus minggu kedua.');
        $this->actingAs($learner)->get("/materi/{$m2->id}")->assertOk();
        $this->actingAs($learner)->get("/materi/{$m2->id}/berkas")->assertOk();

        // Admin edits Material 2 title
        $this->actingAs($admin)->put("/bootcamp/{$bootcampId}/materi/{$m2->id}", [
            'section_number' => 2,
            'section_title' => 'Week 2 — Praktik Lanjutan',
            'position' => 1,
            'title' => 'Materi 2: Implementasi Revisi',
            'body' => 'Kerjakan studi kasus minggu kedua.',
        ])->assertRedirect();
        $this->assertDatabaseHas('materials', ['id' => $m2->id, 'title' => 'Materi 2: Implementasi Revisi']);
    }

    public function test_course_lms_page_enforces_ownership_and_allows_material_management(): void
    {
        Storage::fake('local');
        [$instA, $instAId] = $this->createInstitution('Institusi Course A');
        [$instB] = $this->createInstitution('Institusi Course B');
        $learner = User::factory()->create(['role' => 'pelajar']);

        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $instAId,
            'title' => 'Kursus UI/UX',
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('enrollments')->insert([
            'user_id' => $learner->id,
            'program_type' => 'course',
            'program_id' => $courseId,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($instA)->post("/course/{$courseId}/materi", [
            'section_number' => 1,
            'section_title' => 'Modul 1 — Riset',
            'position' => 1,
            'title' => 'User Interview',
            'body' => 'Panduan wawancara pengguna.',
            'attachment' => UploadedFile::fake()->create('panduan.pdf', 150, 'application/pdf'),
        ])->assertRedirect();

        $materialId = DB::table('materials')->where('program_type', 'course')->where('program_id', $courseId)->value('id');
        $this->actingAs($instB)->get("/course/{$courseId}")->assertForbidden();
        $this->actingAs($instB)->put("/course/{$courseId}/materi/{$materialId}", [
            'section_number' => 1, 'section_title' => 'X', 'title' => 'X', 'body' => 'X',
        ])->assertForbidden();

        $this->actingAs($learner)->get("/course/{$courseId}")
            ->assertOk()
            ->assertSee('Kursus UI/UX')
            ->assertSee('User Interview')
            ->assertSee('Panduan wawancara pengguna.');

        $this->actingAs($learner)->post("/course/{$courseId}/materi/{$materialId}/complete")->assertRedirect();
        $this->assertDatabaseHas('material_progress', [
            'user_id' => $learner->id,
            'material_id' => $materialId,
            'completed' => true,
        ]);
    }
}
