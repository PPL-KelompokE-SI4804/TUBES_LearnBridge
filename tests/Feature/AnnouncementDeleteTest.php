<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AnnouncementDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_platform_and_institution_announcements_from_list_or_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$institutionUser, $institutionId] = $this->institution();
        $platformAnnouncement = $this->announcement($admin, ['type' => 'platform']);
        $institutionAnnouncement = $this->announcement($institutionUser, [
            'type' => 'institution',
            'institution_id' => $institutionId,
        ]);

        $this->actingAs($admin)
            ->from('/modul/pengumuman/'.$institutionAnnouncement->id)
            ->delete('/modul/pengumuman/'.$institutionAnnouncement->id)
            ->assertRedirect('/modul/pengumuman')
            ->assertSessionHas('success', 'Pengumuman berhasil dihapus.');
        $this->assertDatabaseMissing('announcements', ['id' => $institutionAnnouncement->id]);

        $this->actingAs($admin)->delete('/modul/pengumuman/'.$platformAnnouncement->id)
            ->assertRedirect('/modul/pengumuman');
        $this->assertDatabaseMissing('announcements', ['id' => $platformAnnouncement->id]);
    }

    public function test_institution_can_delete_only_its_own_announcement(): void
    {
        [$institutionUser, $institutionId] = $this->institution();
        [$otherInstitutionUser, $otherInstitutionId] = $this->institution();
        $ownedAnnouncement = $this->announcement($institutionUser, [
            'type' => 'institution',
            'institution_id' => $institutionId,
        ]);
        $otherAnnouncement = $this->announcement($otherInstitutionUser, [
            'type' => 'institution',
            'institution_id' => $otherInstitutionId,
        ]);

        $this->actingAs($institutionUser)
            ->from('/modul/pengumuman/'.$ownedAnnouncement->id)
            ->delete('/modul/pengumuman/'.$ownedAnnouncement->id)
            ->assertRedirect('/modul/pengumuman');
        $this->assertDatabaseMissing('announcements', ['id' => $ownedAnnouncement->id]);

        $this->actingAs($institutionUser)->delete('/modul/pengumuman/'.$otherAnnouncement->id)
            ->assertNotFound();
        $this->assertDatabaseHas('announcements', ['id' => $otherAnnouncement->id]);
    }

    private function institution(): array
    {
        $user = User::factory()->create(['role' => 'institusi']);
        $institutionId = DB::table('institutions')->insertGetId([
            'user_id' => $user->id,
            'name' => 'Institusi Uji',
            'verification_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$user, $institutionId];
    }

    private function announcement(User $author, array $overrides = []): Announcement
    {
        return Announcement::create($overrides + [
            'user_id' => $author->id,
            'type' => 'platform',
            'title' => 'Pengumuman uji',
            'body' => 'Isi pengumuman uji.',
            'audience' => 'all',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
