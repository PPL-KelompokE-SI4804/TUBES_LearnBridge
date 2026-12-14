<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Bootcamp;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = (string) $request->query('tab', 'all');
        $typeFilter = (string) $request->query('program_type', '');
        $ratingFilter = $request->integer('rating');
        $search = (string) $request->query('search', '');
        $sort = (string) $request->query('sort', 'latest');

        $query = Review::with([
            'user:id,name,role',
            'course:id,title',
            'bootcamp:id,title',
        ]);

        if ($tab === 'mine') {
            $query->where('user_id', $user->id);
        } elseif ($tab === 'courses') {
            $query->where('program_type', 'course');
        } elseif ($tab === 'bootcamps') {
            $query->where('program_type', 'bootcamp');
        }

        if (in_array($typeFilter, ['course', 'bootcamp'], true)) {
            $query->where('program_type', $typeFilter);
        }

        if ($ratingFilter >= 1 && $ratingFilter <= 5) {
            $query->where('rating', $ratingFilter);
        }

        if (filled($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhere(function ($sub) use ($search) {
                        $sub->where('program_type', 'course')
                            ->whereHas('course', fn ($c) => $c->where('title', 'like', "%{$search}%"));
                    })
                    ->orWhere(function ($sub) use ($search) {
                        $sub->where('program_type', 'bootcamp')
                            ->whereHas('bootcamp', fn ($b) => $b->where('title', 'like', "%{$search}%"));
                    });
            });
        }

        $query = match ($sort) {
            'highest' => $query->orderByDesc('rating')->latest('id'),
            'lowest' => $query->orderBy('rating')->latest('id'),
            'oldest' => $query->oldest('id'),
            default => $query->latest('id'),
        };

        $reviews = $query->paginate(8)->withQueryString();

        $courses = Course::orderBy('title')->get(['id', 'title']);
        $bootcamps = Bootcamp::orderBy('title')->get(['id', 'title']);

        $courseRatings = Course::query()
            ->leftJoin('reviews', function ($join) {
                $join->on('reviews.program_id', '=', 'courses.id')
                    ->where('reviews.program_type', '=', 'course');
            })
            ->select([
                'courses.id',
                'courses.title',
                DB::raw("'course' as program_type"),
                DB::raw('COALESCE(ROUND(AVG(reviews.rating), 1), 0) as avg_rating'),
                DB::raw('COUNT(reviews.id) as reviews_count'),
            ])
            ->groupBy('courses.id', 'courses.title')
            ->havingRaw('COUNT(reviews.id) > 0')
            ->orderByDesc('avg_rating')
            ->orderByDesc('reviews_count')
            ->take(3)
            ->get();

        $summary = [
            'total_reviews' => Review::count(),
            'my_reviews' => Review::where('user_id', $user->id)->count(),
            'average_rating' => round((float) Review::avg('rating'), 1),
            'five_star_reviews' => Review::where('rating', 5)->count(),
        ];

        return view('reviews.index', [
            'reviews' => $reviews,
            'courses' => $courses,
            'bootcamps' => $bootcamps,
            'topCourses' => $courseRatings,
            'summary' => $summary,
            'tab' => $tab,
            'typeFilter' => $typeFilter,
            'ratingFilter' => $ratingFilter,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $existing = Review::where('user_id', $user->id)
            ->where('program_type', $validated['program_type'])
            ->where('program_id', (int) $validated['program_id'])
            ->first();

        if ($existing) {
            $existing->update([
                'rating' => (int) $validated['rating'],
                'body' => trim($validated['body']),
            ]);

            return redirect()
                ->route('reviews.index')
                ->with('status', 'Ulasan Anda sebelumnya pada program ini telah diperbarui.');
        }

        Review::create([
            'user_id' => $user->id,
            'program_type' => $validated['program_type'],
            'program_id' => (int) $validated['program_id'],
            'rating' => (int) $validated['rating'],
            'body' => trim($validated['body']),
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('status', 'Ulasan & rating berhasil dikirim. Skor rekomendasi kursus telah diperbarui!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $review = Review::findOrFail($id);

        if (!$review->canBeManagedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin mengubah ulasan ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'rating.required' => 'Nilai rating bintang wajib dipilih.',
            'body.required' => 'Isi ulasan wajib diisi.',
            'body.min' => 'Isi ulasan minimal 5 karakter.',
        ]);

        $review->update([
            'rating' => (int) $validated['rating'],
            'body' => trim($validated['body']),
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('status', 'Ulasan & rating berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $review = Review::findOrFail($id);

        if (!$review->canBeManagedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin menghapus ulasan ini.');
        }

        $review->delete();

        return redirect()
            ->route('reviews.index')
            ->with('status', 'Ulasan berhasil dihapus.');
    }
}