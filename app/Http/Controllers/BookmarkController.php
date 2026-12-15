<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\BookmarkFolder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookmarkController extends Controller
{
    // PBI 16 - Bookmark kursus: daftar, koleksi, catatan, simpan, dan hapus.

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['recent', 'oldest', 'title'])],
            'folder' => ['nullable', function ($attribute, $value, $fail) {
                if ($value !== 'none' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $fail('Folder yang dipilih tidak valid.');
                }
            }],
        ]);

        $query = $this->bookmarkQuery()
            ->where('bookmarks.user_id', auth()->id())
            ->where('bookmarks.program_type', 'course');

        if (!empty($filters['q'])) {
            $keyword = '%'.$filters['q'].'%';
            $query->where(function ($search) use ($keyword) {
                $search->where('courses.title', 'like', $keyword)
                    ->orWhere('institutions.name', 'like', $keyword)
                    ->orWhere('bookmarks.catatan', 'like', $keyword);
            });
        }

        if (($filters['folder'] ?? null) === 'none') {
            $query->whereNull('bookmarks.folder_id');
        } elseif (!empty($filters['folder'])) {
            $query->where('bookmarks.folder_id', $filters['folder'])
                ->whereExists(function ($folder) {
                    $folder->selectRaw('1')->from('bookmark_folders')
                        ->whereColumn('bookmark_folders.id', 'bookmarks.folder_id')
                        ->where('bookmark_folders.user_id', auth()->id());
                });
        }

        match ($filters['sort'] ?? 'recent') {
            'oldest' => $query->orderBy('bookmarks.created_at')->orderBy('bookmarks.id'),
            'title' => $query->orderBy('courses.title')->orderBy('bookmarks.id'),
            default => $query->orderByDesc('bookmarks.created_at')->orderByDesc('bookmarks.id'),
        };

        $bookmarks = $query->paginate(9)->withQueryString();
        $folders = BookmarkFolder::where('user_id', auth()->id())->orderBy('nama')->get();
        $totalBookmarks = Bookmark::countForUser(auth()->id());

        return view('bookmark.index', compact('bookmarks', 'folders', 'filters', 'totalBookmarks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            ['course_id' => 'required|integer'],
            ['course_id.required' => 'Kursus yang akan disimpan tidak terdeteksi.', 'course_id.integer' => 'Kursus tidak valid.']
        );
        $course = $this->publishedCourseQuery()->where('courses.id', $data['course_id'])->first();
        abort_unless($course, 404, 'Kursus tidak ditemukan.');
        $bookmark = Bookmark::firstOrCreate([
            'user_id' => auth()->id(), 'program_type' => 'course', 'program_id' => $course->id,
        ]);
        $message = $bookmark->wasRecentlyCreated
            ? 'Kursus berhasil disimpan ke daftar bookmark Anda.'
            : 'Kursus sudah ada di daftar bookmark Anda.';
        return back()->with('success', $message);
    }

    public function destroy(int $id)
    {
        $bookmark = Bookmark::where('id', $id)->where('user_id', auth()->id())
            ->where('program_type', 'course')->firstOrFail();
        $bookmark->delete();
        return back()->with('success', 'Bookmark berhasil dihapus.');
    }

    // Hapus massal: hanya bookmark milik pengguna login. Bila ada id milik orang lain, seluruh permintaan ditolak.
    public function destroyMany(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', 'exists:bookmarks,id'],
        ], [
            'ids.required' => 'Pilih minimal satu bookmark untuk dihapus.',
            'ids.array' => 'Data bookmark terpilih tidak valid.',
            'ids.*.integer' => 'Bookmark terpilih tidak valid.',
            'ids.*.exists' => 'Bookmark terpilih tidak ditemukan.',
        ]);

        $ids = array_map('intval', $data['ids']);
        $owned = Bookmark::whereIn('id', $ids)->where('user_id', auth()->id())->where('program_type', 'course');
        abort_unless((clone $owned)->count() === count($ids), 403);

        $deleted = $owned->delete();
        return back()->with('success', "{$deleted} bookmark berhasil dihapus.");
    }

    public function storeFolder(Request $request)
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', Rule::unique('bookmark_folders', 'nama')->where('user_id', auth()->id())]]);
        BookmarkFolder::create(['user_id' => auth()->id(), 'nama' => $data['nama']]);
        return back()->with('success', 'Folder berhasil dibuat.');
    }

    public function updateFolder(Request $request, int $id)
    {
        $folder = BookmarkFolder::findOrFail($id);
        abort_unless($folder->user_id === auth()->id(), 403);
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', Rule::unique('bookmark_folders', 'nama')->where('user_id', auth()->id())->ignore($folder->id)]]);
        $folder->update($data);
        return back()->with('success', 'Nama folder berhasil diubah.');
    }

    public function destroyFolder(int $id)
    {
        $folder = BookmarkFolder::findOrFail($id);
        abort_unless($folder->user_id === auth()->id(), 403);
        $folder->delete();
        return back()->with('success', 'Folder berhasil dihapus. Bookmark di dalamnya tetap tersimpan.');
    }

    public function moveToFolder(Request $request, int $id)
    {
        $bookmark = Bookmark::where('program_type', 'course')->findOrFail($id);
        abort_unless($bookmark->user_id === auth()->id(), 403);
        $data = $request->validate(['folder_id' => ['nullable', 'integer']]);
        if (!empty($data['folder_id'])) {
            $folder = BookmarkFolder::findOrFail($data['folder_id']);
            abort_unless($folder->user_id === auth()->id(), 403);
        }
        $bookmark->update(['folder_id' => $data['folder_id'] ?? null]);
        return back()->with('success', 'Folder bookmark berhasil diperbarui.');
    }

    public function updateNote(Request $request, int $id)
    {
        $bookmark = Bookmark::where('program_type', 'course')->findOrFail($id);
        abort_unless($bookmark->user_id === auth()->id(), 403);
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        $bookmark->update(['catatan' => $data['catatan'] ?? null]);
        return back()->with('success', 'Catatan bookmark berhasil diperbarui.');
    }

    private function publishedCourseQuery()
    {
        return DB::table('courses')->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->where('courses.status', 'published')->where('institutions.is_active', true);
    }

    private function bookmarkQuery()
    {
        $reviews = DB::table('reviews')->select('program_id', DB::raw('AVG(rating) as rating'), DB::raw('COUNT(*) as review_count'))
            ->where('program_type', 'course')->groupBy('program_id');

        return DB::table('bookmarks')->join('courses', 'courses.id', '=', 'bookmarks.program_id')
            ->leftJoin('categories', 'categories.id', '=', 'courses.category_id')
            ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->leftJoinSub($reviews, 'course_reviews', fn ($join) => $join->on('course_reviews.program_id', '=', 'courses.id'))
            ->leftJoin('bookmark_folders', 'bookmark_folders.id', '=', 'bookmarks.folder_id')
            ->select('bookmarks.id as bookmark_id', 'bookmarks.catatan', 'bookmarks.folder_id', 'courses.id as course_id',
                'courses.title', 'categories.name as category_name', 'institutions.name as institution_name',
                'course_reviews.rating', 'course_reviews.review_count', 'bookmark_folders.nama as folder_name');
    }
}
