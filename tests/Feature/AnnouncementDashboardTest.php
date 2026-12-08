<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AnnouncementDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_published_announcements_for_each_role_and_hides_drafts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $institutionUser = User::factory()->create(['role' => 'institusi']);
        $student = User::factory()->create(['role' => 'pelajar']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $institutionUser->id,
            'name' => 'Akademi Cakrawala',
            'verification_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->createAnnouncement($admin, [
            'title' => 'Informasi untuk semua',
            'body' => 'Pengumuman umum yang bisa dibaca semua role.',
            'audience' => 'all',
            'type' => 'platform',
        ]);
        $this->createAnnouncement($admin, [
            'title' => 'Informasi khusus pelajar',
            'body' => 'Pengumuman yang hanya ditujukan untuk pelajar.',
            'audience' => 'pelajar',
            'type' => 'platform',
        ]);
        $this->createAnnouncement($institutionUser, [
            'title' => 'Informasi khusus institusi',
            'body' => 'Pengumuman yang hanya ditujukan untuk institusi.',
            'audience' => 'institusi',
            'type' => 'institution',
            'institution_id' => $institutionId,
        ]);
        $this->createAnnouncement($admin, [
            'title' => 'Draft rahasia',
            'body' => 'Konten draft tidak boleh muncul di dashboard.',
            'audience' => 'all',
            'type' => 'platform',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->actingAs($student)->get('/dashboard')
            ->assertOk()
            ->assertSee('Informasi untuk semua')
            ->assertSee('Informasi khusus pelajar')
            ->assertDontSee('Informasi khusus institusi')
            ->assertDontSee('Draft rahasia');

        $this->actingAs($institutionUser)->get('/dashboard')
            ->assertOk()
            ->assertSee('Informasi untuk semua')
            ->assertSee('Informasi khusus institusi')
            ->assertSee('Akademi Cakrawala')
            ->assertDontSee('Informasi khusus pelajar')
            ->assertDontSee('Draft rahasia');

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Informasi untuk semua')
            ->assertSee('Informasi khusus pelajar')
            ->assertSee('Informasi khusus institusi')
            ->assertDontSee('Draft rahasia');
    }

    private function createAnnouncement(User $author, array $overrides = []): void
    {
        Announcement::create($overrides + [
            'user_id' => $author->id,
            'type' => 'platform',
            'title' => 'Pengumuman tes',
            'body' => 'Isi pengumuman tes.',
            'audience' => 'all',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);
    }
}
