<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_replace_and_remove_announcement_image_from_web(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/modul/pengumuman', [
            'title' => 'Pengumuman dengan banner',
            'body' => 'Isi pengumuman.',
            'audience' => 'all',
            'status' => 'published',
            'image' => $this->fakePng('banner-awal.png'),
        ])->assertRedirect();

        $announcement = Announcement::firstOrFail();
        $oldPath = $announcement->image_path;
        Storage::disk('public')->assertExists($oldPath);
        $this->get('/modul/pengumuman/'.$announcement->id)
            ->assertOk()
            ->assertSee('Banner Pengumuman dengan banner');

        $this->actingAs($admin)->from('/modul/pengumuman')->post('/modul/pengumuman/'.$announcement->id, [
            '_method' => 'PUT',
            'title' => 'Pengumuman dengan banner',
            'body' => 'Isi pengumuman diperbarui.',
            'audience' => 'all',
            'image' => $this->fakePng('banner-baru.png'),
        ])->assertRedirect('/modul/pengumuman');

        $announcement->refresh();
        $newPath = $announcement->image_path;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)->from('/modul/pengumuman')->post('/modul/pengumuman/'.$announcement->id, [
            '_method' => 'PUT',
            'title' => 'Pengumuman dengan banner',
            'body' => 'Isi pengumuman diperbarui.',
            'audience' => 'all',
            'remove_image' => '1',
        ])->assertRedirect('/modul/pengumuman');

        $announcement->refresh();
        $this->assertNull($announcement->image_path);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_can_upload_and_delete_announcement_image_through_api(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $headers = [
            'Authorization' => 'Basic '.base64_encode($admin->email.':password'),
            'Accept' => 'application/json',
        ];

        $response = $this->withHeaders($headers)->post('/api/v1/admin/announcements', [
            'title' => 'API banner',
            'body' => 'Pengumuman dari API.',
            'image' => $this->fakePng('api-banner.png'),
        ])->assertCreated()->assertJsonPath('data.type', 'platform');

        $announcementId = $response->json('data.id');
        $imagePath = $response->json('data.image_path');
        $this->assertNotEmpty($imagePath);
        $this->assertNotEmpty($response->json('data.image_url'));
        Storage::disk('public')->assertExists($imagePath);

        $updateResponse = $this->withHeaders($headers)->patch('/api/v1/admin/announcements/'.$announcementId, [
            'image' => $this->fakePng('api-banner-baru.png'),
        ])->assertOk();
        $updatedImagePath = $updateResponse->json('data.image_path');
        $this->assertNotSame($imagePath, $updatedImagePath);
        Storage::disk('public')->assertMissing($imagePath);
        Storage::disk('public')->assertExists($updatedImagePath);

        $this->withHeaders($headers)->delete('/api/v1/admin/announcements/'.$announcementId)
            ->assertOk();
        $this->assertDatabaseMissing('announcements', ['id' => $announcementId]);
        Storage::disk('public')->assertMissing($updatedImagePath);
    }

    private function fakePng(string $name): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+nm2kAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $content);
    }
}
