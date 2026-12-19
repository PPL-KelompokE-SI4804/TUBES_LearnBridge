<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FeatureErrorPages;
use App\Models\Bookmark;
use App\Models\BookmarkFolder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookmarkController extends Controller
{
    // PBI 16 - Bookmark kursus: daftar, koleksi, catatan, simpan, dan hapus.
    use FeatureErrorPages;

    private const FOLDER_MESSAGES = [
        'nama.required' => 'Nama folder wajib diisi.',
        'nama.string' => 'Nama folder harus berupa teks.',
        'nama.max' => 'Nama folder maksimal 50 karakter.',
        'nama.unique' => 'Folder dengan nama tersebut sudah ada. Gunakan nama lain.',
    ];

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
        ], [
            'q.string' => 'Kata kunci pencarian tidak valid.',
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'sort.in' => 'Pilihan urutan bookmark tidak valid.',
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
        // Kursus draf/diarsipkan atau dari institusi nonaktif diperlakukan sama dengan kursus yang tidak ada.
        $this->failUnless($course, 404, 'Kursus tidak ditemukan atau belum tayang, sehingga tidak dapat disimpan ke bookmark.');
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
            ->where('program_type', 'course')->first();
        $this->failUnless($bookmark, 404, 'Bookmark tidak ditemukan atau bukan milik Anda. Mungkin sudah dihapus sebelumnya.');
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
            'ids.min' => 'Pilih minimal satu bookmark untuk dihapus.',
            'ids.*.integer' => 'Bookmark terpilih tidak valid.',
            'ids.*.distinct' => 'Bookmark yang sama terpilih lebih dari sekali.',
            'ids.*.exists' => 'Bookmark terpilih tidak ditemukan.',
        ]);

        $ids = array_map('intval', $data['ids']);
        $owned = Bookmark::whereIn('id', $ids)->where('user_id', auth()->id())->where('program_type', 'course');
        $this->failUnless((clone $owned)->count() === count($ids), 403, 'Anda hanya dapat menghapus bookmark milik Anda. Tidak ada bookmark yang dihapus.');

        $deleted = $owned->delete();
        return back()->with('success', "{$deleted} bookmark berhasil dihapus.");
    }

    public function storeFolder(Request $request)
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', Rule::unique('bookmark_folders', 'nama')->where('user_id', auth()->id())]], self::FOLDER_MESSAGES);
        try {
            BookmarkFolder::create(['user_id' => auth()->id(), 'nama' => $data['nama']]);
        } catch (UniqueConstraintViolationException $e) {
            // Dua permintaan bersamaan lolos validasi unique; index unik (user_id, nama) menolak yang kedua.
            report($e);
            return back()->withInput()->withErrors(['nama' => self::FOLDER_MESSAGES['nama.unique']]);
        }
        return back()->with('success', 'Folder berhasil dibuat.');
    }

    public function updateFolder(Request $request, int $id)
    {
        $folder = $this->ownedFolder($id);
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', Rule::unique('bookmark_folders', 'nama')->where('user_id', auth()->id())->ignore($folder->id)]], self::FOLDER_MESSAGES);
        try {
            $folder->update(['nama' => $data['nama']]);
        } catch (UniqueConstraintViolationException $e) {
            report($e);
            return back()->withInput()->withErrors(['nama' => self::FOLDER_MESSAGES['nama.unique']]);
        }
        return back()->with('success', 'Nama folder berhasil diubah.');
    }

    public function destroyFolder(int $id)
    {
        $folder = $this->ownedFolder($id);
        $folder->delete();
        return back()->with('success', 'Folder berhasil dihapus. Bookmark di dalamnya tetap tersimpan.');
    }

    public function moveToFolder(Request $request, int $id)
    {
        $bookmark = $this->ownedBookmark($id);
        $data = $request->validate(['folder_id' => ['nullable', 'integer']], [
            'folder_id.integer' => 'Folder tujuan tidak valid.',
        ]);
        if (!empty($data['folder_id'])) {
            $this->ownedFolder((int) $data['folder_id'], 'Folder tujuan tidak ditemukan. Mungkin folder sudah dihapus.');
        }
        $bookmark->update(['folder_id' => $data['folder_id'] ?? null]);
        return back()->with('success', 'Folder bookmark berhasil diperbarui.');
    }

    public function updateNote(Request $request, int $id)
    {
        $bookmark = $this->ownedBookmark($id);
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']], [
            'catatan.string' => 'Catatan bookmark harus berupa teks.',
            'catatan.max' => 'Catatan bookmark maksimal 500 karakter.',
        ]);
        $bookmark->update(['catatan' => $data['catatan'] ?? null]);
        return back()->with('success', 'Catatan bookmark berhasil diperbarui.');
    }

    // Kepemilikan dibandingkan sebagai integer: driver database dapat mengembalikan kolom angka sebagai string.
    private function ownedBookmark(int $id): Bookmark
    {
        $bookmark = Bookmark::where('program_type', 'course')->find($id);
        $this->failUnless($bookmark, 404, 'Bookmark tidak ditemukan. Mungkin sudah dihapus sebelumnya.');
        $this->failUnless((int) $bookmark->user_id === (int) auth()->id(), 403, 'Anda hanya dapat mengubah bookmark milik Anda.');
        return $bookmark;
    }

    private function ownedFolder(int $id, string $notFound = 'Folder tidak ditemukan. Mungkin sudah dihapus sebelumnya.'): BookmarkFolder
    {
        $folder = BookmarkFolder::find($id);
        $this->failUnless($folder, 404, $notFound);
        $this->failUnless((int) $folder->user_id === (int) auth()->id(), 403, 'Anda hanya dapat menggunakan folder milik Anda.');
        return $folder;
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
