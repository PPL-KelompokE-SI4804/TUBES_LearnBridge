<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookmarkController extends Controller
{
    // PBI 16 - Bookmark kursus: daftar, simpan, dan hapus bookmark milik pelajar.

    public function index()
    {
        $bookmarks = $this->bookmarkQuery()
            ->where('bookmarks.user_id', auth()->id())
            ->where('bookmarks.program_type', 'course')
            ->orderByDesc('bookmarks.id')
            ->get();
        return view('bookmark.index', compact('bookmarks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            ['course_id' => 'required|integer'],
            ['course_id.required' => 'Kursus yang akan disimpan tidak terdeteksi.', 'course_id.integer' => 'Kursus tidak valid.']
        );
        // Kursus harus tayang dan berasal dari institusi aktif.
        $course = $this->publishedCourseQuery()->where('courses.id', $data['course_id'])->first();
        abort_unless($course, 404, 'Kursus tidak ditemukan.');
        // firstOrCreate mencegah duplikasi; identitas bookmark ditentukan oleh
        // kombinasi user_id (dari sesi) dan course_id, bukan dari input pengguna.
        $bookmark = Bookmark::firstOrCreate([
            'user_id' => auth()->id(),
            'program_type' => 'course',
            'program_id' => $course->id,
        ]);
        $message = $bookmark->wasRecentlyCreated
            ? 'Kursus berhasil disimpan ke daftar bookmark Anda.'
            : 'Kursus sudah ada di daftar bookmark Anda.';
        return back()->with('success', $message);
    }

    public function destroy(int $id)
    {
        // Kepemilikan divalidasi dari user_id sesi, bukan dari input pengguna.
        $bookmark = Bookmark::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('program_type', 'course')
            ->firstOrFail();
        $bookmark->delete();
        return back()->with('success', 'Bookmark berhasil dihapus.');
    }

    private function publishedCourseQuery()
    {
        return DB::table('courses')
            ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->where('courses.status', 'published')
            ->where('institutions.is_active', true);
    }

    private function bookmarkQuery()
    {
        return DB::table('bookmarks')
            ->join('courses', 'courses.id', '=', 'bookmarks.program_id')
            ->leftJoin('categories', 'categories.id', '=', 'courses.category_id')
            ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->leftJoin('reviews', function ($join) {
                $join->on('reviews.program_id', '=', 'courses.id')->where('reviews.program_type', 'course');
            })
            ->select(
                'bookmarks.id as bookmark_id',
                'courses.id as course_id',
                'courses.title',
                'categories.name as category_name',
                'institutions.name as institution_name',
                DB::raw('AVG(reviews.rating) as rating'),
                DB::raw('COUNT(reviews.id) as review_count')
            )
            ->groupBy('bookmarks.id', 'courses.id', 'courses.title', 'categories.name', 'institutions.name');
    }
}
