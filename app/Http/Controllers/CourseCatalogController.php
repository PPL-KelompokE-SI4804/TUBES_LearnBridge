<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CourseCatalogController extends Controller
{
    // PBI 16 - Halaman katalog dan detail kursus untuk tombol bookmark.

    public function index()
    {
        $courses = $this->publishedCourseQuery()->orderByDesc('courses.id')->get();
        $bookmarkedIds = collect();
        if (auth()->check() && auth()->user()->role === 'pelajar') {
            $bookmarkedIds = DB::table('bookmarks')
                ->where('user_id', auth()->id())
                ->where('program_type', 'course')
                ->whereIn('program_id', $courses->pluck('id'))
                ->pluck('id', 'program_id');
        }
        return view('katalog', compact('courses', 'bookmarkedIds'));
    }

    public function show(int $id)
    {
        $course = $this->publishedCourseQuery()->where('courses.id', $id)->first();
        abort_unless($course, 404, 'Kursus tidak ditemukan.');
        $rating = DB::table('reviews')
            ->where('program_type', 'course')
            ->where('program_id', $id)
            ->selectRaw('AVG(rating) as average, COUNT(*) as total')
            ->first();
        $bookmarkId = null;
        $isEnrolled = false;
        if (auth()->check() && auth()->user()->role === 'pelajar') {
            $bookmarkId = DB::table('bookmarks')
                ->where('user_id', auth()->id())
                ->where('program_type', 'course')
                ->where('program_id', $id)
                ->value('id');
            $isEnrolled = DB::table('enrollments')
                ->where('user_id', auth()->id())
                ->where('program_type', 'course')
                ->where('program_id', $id)
                ->where('status', 'active')
                ->exists();
        }
        return view('kursus.show', compact('course', 'rating', 'bookmarkId', 'isEnrolled'));
    }

    private function publishedCourseQuery()
    {
        return DB::table('courses')
            ->leftJoin('categories', 'categories.id', '=', 'courses.category_id')
            ->join('institutions', 'institutions.id', '=', 'courses.institution_id')
            ->select(
                'courses.id',
                'courses.institution_id',
                'courses.title',
                'courses.description',
                'courses.thumbnail',
                'categories.name as category_name',
                'institutions.name as institution_name'
            )
            ->where('courses.status', 'published')
            ->where('institutions.is_active', true);
    }
}
