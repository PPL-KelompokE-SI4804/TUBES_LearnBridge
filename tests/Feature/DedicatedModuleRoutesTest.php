<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// PBI 14, 15, 16 - Jalur tulis generik /modul/{sertifikat|catatan|bookmark} ditutup (405);
// fitur khusus (/admin/sertifikat, /catatan, /bookmark) tetap berjalan normal.
class DedicatedModuleRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    // Kursus tayang dengan satu materi; pelajar terdaftar dan sudah menyelesaikan materinya.
    private function context(): array
    {
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id, 'name' => 'Institusi Uji', 'verification_status' => 'approved',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'institution_id' => $institutionId, 'title' => 'Kursus Uji', 'status' => 'published',
            'passing_score' => 70, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $materialId = DB::table('materials')->insertGetId([
            'program_type' => 'course', 'program_id' => $courseId, 'title' => 'Materi Uji',
            'body' => 'Isi materi.', 'position' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $learner = User::factory()->create(['role' => 'pelajar']);
        $enrollmentId = DB::table('enrollments')->insertGetId([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
            'status' => 'active', 'enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('material_progress')->insert([
            'user_id' => $learner->id, 'material_id' => $materialId, 'completed' => true, 'percent' => 100,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return [$learner, $courseId, $materialId, $enrollmentId];
    }

    public function test_jalur_tulis_generik_tiga_modul_ditolak_405_untuk_admin_dan_pelajar(): void
    {
        [$learner, $courseId, $materialId] = $this->context();
        $admin = User::factory()->create(['role' => 'admin']);
        $certificateId = DB::table('certificates')->insertGetId([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId,
            'verification_code' => 'LB-2026-AAAAA', 'qr_path' => 'certificates/LB-2026-AAAAA.svg',
            'status' => 'aktif', 'issued_by' => $admin->id, 'issued_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $noteId = DB::table('material_notes')->insertGetId([
            'user_id' => $learner->id, 'material_id' => $materialId, 'body' => 'Catatan asli', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $bookmarkId = DB::table('bookmarks')->insertGetId([
            'user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $targets = [
            'sertifikat' => [$certificateId, ['user_id' => $learner->id, 'program_type' => 'course', 'program_id' => $courseId]],
            'catatan' => [$noteId, ['material_id' => $materialId, 'body' => '']],
            'bookmark' => [$bookmarkId, ['program_type' => 'bootcamp', 'program_id' => 999]],
        ];

        foreach ([$admin, $learner] as $user) {
            foreach ($targets as $module => [$id, $payload]) {
                $this->actingAs($user)->post("/modul/{$module}", $payload)->assertStatus(405);
                $this->actingAs($user)->put("/modul/{$module}/{$id}", $payload)->assertStatus(405);
                $this->actingAs($user)->delete("/modul/{$module}/{$id}")->assertStatus(405);
            }
        }

        // Pesan berbahasa Indonesia mengarahkan ke halaman khusus.
        $this->actingAs($admin)->deleteJson("/modul/sertifikat/{$certificateId}")
            ->assertStatus(405)->assertJsonPath('message', 'Gunakan halaman Penerbitan Sertifikat (/admin/sertifikat) untuk menerbitkan atau mencabut sertifikat.');

        // Tidak ada data yang berubah.
        $this->assertDatabaseCount('certificates', 1);
        $this->assertDatabaseHas('certificates', ['id' => $certificateId, 'revoked_at' => null, 'revocation_reason' => null, 'status' => 'aktif']);
        $this->assertDatabaseCount('material_notes', 1);
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan asli']);
        $this->assertDatabaseCount('bookmarks', 1);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmarkId]);
    }

    public function test_halaman_baca_generik_tidak_menampilkan_aksi_tulis(): void
    {
        [$learner] = $this->context();
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['catatan', 'bookmark', 'sertifikat'] as $module) {
            $this->actingAs($learner)->get("/modul/{$module}")
                ->assertOk()
                ->assertSee('Halaman ini hanya untuk melihat data.')
                ->assertDontSee('action="/modul/'.$module.'"', false)
                ->assertDontSee('action="/modul/'.$module.'/', false);
        }
        $this->actingAs($admin)->get('/modul/sertifikat')
            ->assertOk()
            ->assertSee('href="/admin/sertifikat"', false)
            ->assertDontSee('action="/modul/sertifikat', false);
    }

    public function test_fitur_khusus_tetap_berjalan_normal(): void
    {
        [$learner, $courseId, $materialId, $enrollmentId] = $this->context();
        $admin = User::factory()->create(['role' => 'admin']);

        // PBI 14 - terbitkan dan cabut lewat /admin/sertifikat (CertificateService).
        $this->actingAs($admin)->post('/admin/sertifikat', ['enrollment_id' => $enrollmentId])
            ->assertRedirect()->assertSessionHasNoErrors();
        $certificate = DB::table('certificates')->where('user_id', $learner->id)->first();
        $this->assertNotNull($certificate);
        $this->assertMatchesRegularExpression('/^LB-\d{4}-[A-Z0-9]{5}$/', $certificate->verification_code);
        $this->actingAs($admin)->post("/admin/sertifikat/{$certificate->id}/cabut", ['reason' => 'Data keliru'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('certificates', ['id' => $certificate->id, 'status' => 'dicabut', 'revocation_reason' => 'Data keliru']);

        // PBI 15 - tulis, ubah, hapus catatan lewat MaterialNoteController.
        $this->actingAs($learner)->post("/materi/{$materialId}/catatan", ['body' => 'Catatan baru'])->assertRedirect();
        $noteId = DB::table('material_notes')->where('user_id', $learner->id)->value('id');
        $this->actingAs($learner)->put("/catatan/{$noteId}", ['body' => 'Catatan diubah'])->assertRedirect();
        $this->assertDatabaseHas('material_notes', ['id' => $noteId, 'body' => 'Catatan diubah']);
        $this->actingAs($learner)->delete("/catatan/{$noteId}")->assertRedirect();
        $this->assertDatabaseMissing('material_notes', ['id' => $noteId]);

        // PBI 16 - simpan dan hapus bookmark lewat BookmarkController.
        $this->actingAs($learner)->post('/bookmark', ['course_id' => $courseId])->assertRedirect();
        $bookmarkId = DB::table('bookmarks')->where('user_id', $learner->id)->value('id');
        $this->assertNotNull($bookmarkId);
        $this->actingAs($learner)->delete("/bookmark/{$bookmarkId}")->assertRedirect();
        $this->assertDatabaseCount('bookmarks', 0);
    }
}
