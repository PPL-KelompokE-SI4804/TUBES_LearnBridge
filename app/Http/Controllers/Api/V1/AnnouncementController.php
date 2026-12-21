<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAnnouncementRequest;
use App\Http\Requests\Api\V1\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Institution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    private const INSTITUTION_NOT_FOUND_MESSAGE = 'Profil institusi tidak ditemukan.';

    public function storeForInstitution(StoreAnnouncementRequest $request): JsonResponse
    {
        // $institution = $this->institutionFor($request);
        // if (! $institution) {
        //     return $this->institutionNotFoundResponse();
        // }

        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        }
        unset($data['image']);

        $announcement = Announcement::create($data + [
            'user_id' => $request->user()->id,
            'institution_id' => $institution->id,
            'type' => 'institution',
            'audience' => $request->validated('audience', 'all'),
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Pengumuman institusi berhasil dibuat sebagai draft.',
            'data' => $this->serializeAnnouncement($announcement),
        ], 201);
    }

    public function storeForAdmin(StoreAnnouncementRequest $request): JsonResponse
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        }
        unset($data['image']);

        $announcement = Announcement::create($data + [
            'user_id' => $request->user()->id,
            'institution_id' => null,
            'type' => 'platform',
            'audience' => $request->validated('audience', 'all'),
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Pengumuman platform berhasil dibuat sebagai draft.',
            'data' => $this->serializeAnnouncement($announcement),
        ], 201);
    }

    public function indexMine(Request $request): JsonResponse
    {
        $announcements = Announcement::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereIn('audience', ['all', $request->user()->role])
            ->latest('published_at')
            ->get();

        return response()->json([
            'data' => $announcements->map(fn (Announcement $announcement) => $this->serializeAnnouncement($announcement)),
        ]);
    }

    public function indexForInstitution(Request $request): JsonResponse
    {
        $institution = $this->institutionFor($request);
        if (! $institution) {
            return $this->institutionNotFoundResponse();
        }

        $announcements = $this->institutionAnnouncements($institution, $request)
            ->latest('id')
            ->get();

        return response()->json([
            'data' => $announcements->map(fn (Announcement $announcement) => $this->serializeAnnouncement($announcement)),
        ]);
    }

    public function indexForAdmin(): JsonResponse
    {
        $announcements = Announcement::latest('id')->get();

        return response()->json([
            'data' => $announcements->map(fn (Announcement $announcement) => $this->serializeAnnouncement($announcement)),
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $announcement = Announcement::find($id);
        if (! $announcement || ! $this->canView($request, $announcement)) {
            return response()->json(['message' => 'Pengumuman tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $this->serializeAnnouncement($announcement)]);
    }

    public function updateForInstitution(UpdateAnnouncementRequest $request, int $id): JsonResponse
    {
        $institution = $this->institutionFor($request);
        if (! $institution) {
            return $this->institutionNotFoundResponse();
        }

        $announcement = $this->institutionAnnouncements($institution, $request)->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman institusi tidak ditemukan.'], 404);
        }

        $data = $request->validated();
        $oldImagePath = $announcement->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }
        unset($data['image'], $data['remove_image']);
        if ($data === []) {
            return response()->json(['message' => 'Tidak ada atribut pengumuman yang dapat diperbarui.'], 422);
        }

        $announcement->update($data);
        if ($oldImagePath && $oldImagePath !== $announcement->image_path) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return response()->json([
            'message' => 'Pengumuman berhasil diperbarui.',
            'data' => $this->serializeAnnouncement($announcement->refresh()),
        ]);
    }

    public function updateForAdmin(UpdateAnnouncementRequest $request, int $id): JsonResponse
    {
        $announcement = Announcement::where('type', 'platform')->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman platform tidak ditemukan.'], 404);
        }

        $data = $request->validated();
        $oldImagePath = $announcement->image_path;
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('announcements', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }
        unset($data['image'], $data['remove_image']);
        if ($data === []) {
            return response()->json(['message' => 'Tidak ada atribut pengumuman yang dapat diperbarui.'], 422);
        }

        $announcement->update($data);
        if ($oldImagePath && $oldImagePath !== $announcement->image_path) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return response()->json([
            'message' => 'Pengumuman berhasil diperbarui.',
            'data' => $this->serializeAnnouncement($announcement->refresh()),
        ]);
    }

    public function publishForInstitution(Request $request, int $id): JsonResponse
    {
        $institution = $this->institutionFor($request);
        if (! $institution) {
            return $this->institutionNotFoundResponse();
        }

        $announcement = $this->institutionAnnouncements($institution, $request)->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman institusi tidak ditemukan.'], 404);
        }

        return $this->publish($announcement);
    }

    public function publishForAdmin(int $id): JsonResponse
    {
        $announcement = Announcement::where('type', 'platform')->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman platform tidak ditemukan.'], 404);
        }

        return $this->publish($announcement);
    }

    public function destroyForInstitution(Request $request, int $id): JsonResponse
    {
        $institution = $this->institutionFor($request);
        if (! $institution) {
            return $this->institutionNotFoundResponse();
        }

        $announcement = $this->institutionAnnouncements($institution, $request)->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman institusi tidak ditemukan.'], 404);
        }

        $announcement->delete();
        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }

        return response()->json(['message' => 'Pengumuman institusi berhasil dihapus.']);
    }

    public function destroyForAdmin(int $id): JsonResponse
    {
        $announcement = Announcement::where('type', 'platform')->find($id);
        if (! $announcement) {
            return response()->json(['message' => 'Pengumuman platform tidak ditemukan.'], 404);
        }

        $announcement->delete();
        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }

        return response()->json(['message' => 'Pengumuman platform berhasil dihapus.']);
    }

    private function institutionNotFoundResponse(): JsonResponse
    {
        return response()->json(['message' => self::INSTITUTION_NOT_FOUND_MESSAGE], 404);
    }

    private function institutionFor(Request $request): ?Institution
    {
        return Institution::where('user_id', $request->user()->id)->first();
    }

    private function institutionAnnouncements(Institution $institution, Request $request): Builder
    {
        return Announcement::where('type', 'institution')
            ->where('institution_id', $institution->id)
            ->where('user_id', $request->user()->id);
    }

    private function publish(Announcement $announcement): JsonResponse
    {
        if ($announcement->status !== 'published') {
            $announcement->update([
                'status' => 'published',
                'published_at' => now(),
            ]);
        }

        return response()->json([
            'message' => 'Pengumuman berhasil diterbitkan.',
            'data' => $this->serializeAnnouncement($announcement->refresh()),
        ]);
    }

    private function canView(Request $request, Announcement $announcement): bool
    {
        if ($request->user()->role === 'admin') {
            return true;
        }

        if ($request->user()->role === 'institusi') {
            $institution = $this->institutionFor($request);
            if ($institution
                && $announcement->type === 'institution'
                && (int) $announcement->institution_id === (int) $institution->id
                && (int) $announcement->user_id === (int) $request->user()->id) {
                return true;
            }
        }

        return $announcement->status === 'published'
            && $announcement->published_at !== null
            && $announcement->published_at->lte(now())
            && in_array($announcement->audience, ['all', $request->user()->role], true);
    }

    private function serializeAnnouncement(Announcement $announcement): array
    {
        return [
            'id' => $announcement->id,
            'user_id' => $announcement->user_id,
            'institution_id' => $announcement->institution_id,
            'type' => $announcement->type,
            'title' => $announcement->title,
            'body' => $announcement->body,
            'image_path' => $announcement->image_path,
            'image_url' => $announcement->image_url,
            'audience' => $announcement->audience,
            'status' => $announcement->status,
            'published_at' => $announcement->published_at?->toISOString(),
            'created_at' => $announcement->created_at?->toISOString(),
            'updated_at' => $announcement->updated_at?->toISOString(),
        ];
    }
}
