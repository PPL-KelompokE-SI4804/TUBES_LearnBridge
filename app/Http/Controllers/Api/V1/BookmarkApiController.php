<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

// PBI 16 - API bookmark kursus milik pengguna login. Bookmark hanya menyimpan referensi
// kursus, jadi tidak ada endpoint update. {courseId} selalu dicari bersama user_id login.
class BookmarkApiController extends Controller
{
    // POST /users/me/bookmarks  body: { "courseId": 1 }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['courseId' => 'required|integer|min:1'], [
            'courseId.required' => 'courseId wajib diisi.',
            'courseId.integer' => 'courseId harus berupa angka.',
            'courseId.min' => 'courseId tidak valid.',
        ]);
        // Sama dengan web: hanya kursus tayang dari institusi aktif yang dapat disimpan.
        $courseExists = DB::table('courses')
            ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->where('courses.id', $data['courseId'])
            ->where('courses.status', 'published')
            ->where('institutions.is_active', true)
            ->exists();
        if (! $courseExists) {
            return response()->json(['message' => 'Kursus tidak ditemukan.'], 404);
        }

        $attributes = ['user_id' => $request->user()->id, 'program_type' => 'course', 'program_id' => (int) $data['courseId']];
        try {
            $bookmark = Bookmark::firstOrCreate($attributes);
        } catch (UniqueConstraintViolationException) {
            // Permintaan bersamaan: unique index mencegah duplikat, kembalikan data yang sudah ada.
            $bookmark = Bookmark::where($attributes)->firstOrFail();
        }

        $created = $bookmark->wasRecentlyCreated;

        return response()->json([
            'message' => $created ? 'Kursus berhasil disimpan ke bookmark.' : 'Kursus sudah ada di bookmark Anda.',
            'data' => $this->serialize($this->mine($request)->where('bookmarks.id', $bookmark->id)->first()),
        ], $created ? 201 : 200);
    }

    // GET /users/me/bookmarks
    public function index(Request $request): JsonResponse
    {
        $bookmarks = $this->mine($request)->orderByDesc('bookmarks.created_at')->orderByDesc('bookmarks.id')->get();

        return response()->json(['data' => $bookmarks->map(fn ($row) => $this->serialize($row))->values()]);
    }

    // GET /users/me/bookmarks/{courseId}: cek apakah kursus ada di bookmark.
    public function show(Request $request, int $courseId): JsonResponse
    {
        $bookmark = $this->mine($request)->where('bookmarks.program_id', $courseId)->first();
        if (! $bookmark) {
            return response()->json(['message' => 'Kursus tidak ada di bookmark Anda.', 'bookmarked' => false], 404);
        }

        return response()->json(['bookmarked' => true, 'data' => $this->serialize($bookmark)]);
    }

    // DELETE /users/me/bookmarks/{courseId}: kursusnya sendiri tidak ikut terhapus.
    public function destroy(Request $request, int $courseId): JsonResponse|Response
    {
        $deleted = Bookmark::where('user_id', $request->user()->id)
            ->where('program_type', 'course')
            ->where('program_id', $courseId)
            ->delete();
        if ($deleted === 0) {
            return response()->json(['message' => 'Kursus tidak ada di bookmark Anda.'], 404);
        }

        return response()->noContent();
    }

    private function mine(Request $request)
    {
        return DB::table('bookmarks')
            ->leftJoin('courses', 'courses.id', '=', 'bookmarks.program_id')
            ->leftJoin('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->where('bookmarks.user_id', $request->user()->id)
            ->where('bookmarks.program_type', 'course')
            ->select('bookmarks.id', 'bookmarks.program_id', 'bookmarks.created_at',
                'courses.title as course_title', 'courses.status as course_status', 'institutions.name as institution_name');
    }

    private function serialize(object $row): array
    {
        return [
            'id' => (int) $row->id,
            'course_id' => (int) $row->program_id,
            'created_at' => $row->created_at ? \Illuminate\Support\Carbon::parse($row->created_at)->toISOString() : null,
            'course' => $row->course_title !== null ? [
                'id' => (int) $row->program_id,
                'title' => $row->course_title,
                'status' => $row->course_status,
                'institution' => $row->institution_name,
            ] : null,
        ];
    }
}
