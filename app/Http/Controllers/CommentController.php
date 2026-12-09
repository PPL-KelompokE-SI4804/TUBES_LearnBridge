<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Course;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = (string) $request->query('tab', 'all');
        $search = (string) $request->query('search', '');
        $sort = (string) $request->query('sort', 'latest');
        $threadId = $request->integer('thread_id');

        $query = ForumComment::with([
            'user:id,name,role',
            'thread:id,title,body,status,user_id',
            'recommendedCourse:id,title',
        ]);

        if ($user->role !== 'admin') {
            $query->where('status', '!=', 'hidden')
                ->whereHas('thread', fn ($q) => $q->where('status', 'visible'));
        }

        if ($tab === 'mine') {
            $query->where('user_id', $user->id);
        } elseif ($tab === 'recommended') {
            $query->whereNotNull('recommended_course_id');
        } elseif ($tab === 'incoming') {
            $query->where('user_id', '!=', $user->id)
                ->whereHas('thread', fn ($t) => $t->where('user_id', $user->id));
        } elseif ($tab === 'flagged' && $user->role === 'admin') {
            $query->whereIn('status', ['flagged', 'hidden']);
        }

        if ($threadId > 0) {
            $query->where('discussion_id', $threadId);
        }

        if (filled($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")
                    ->orWhereHas('thread', fn ($t) => $t->where('title', 'like', "%{$search}%"))
                    ->orWhereHas('recommendedCourse', fn ($c) => $c->where('title', 'like', "%{$search}%"));
            });
        }

        $comments = ($sort === 'oldest' ? $query->oldest('id') : $query->latest('id'))
            ->paginate(8)
            ->withQueryString();

        $availableThreads = ForumThread::query()
            ->when($user->role !== 'admin', fn ($q) => $q->where('status', 'visible'))
            ->latest('id')
            ->get(['id', 'title', 'status']);

        // Ambil daftar kursus beserta rating & jumlah ulasan dari PBI 19 (reviews)
        $coursesQuery = Course::query()->select(['courses.id', 'courses.title']);

        if (Schema::hasTable('reviews') && Schema::hasColumn('reviews', 'course_id')) {
            $coursesQuery
                ->leftJoin('reviews', 'reviews.course_id', '=', 'courses.id')
                ->selectRaw('COALESCE(ROUND(AVG(reviews.rating), 1), 0) as avg_rating')
                ->selectRaw('COUNT(reviews.id) as reviews_count')
                ->groupBy('courses.id', 'courses.title')
                ->orderByDesc('avg_rating')
                ->orderByDesc('reviews_count');
        } elseif (
            Schema::hasTable('reviews')
            && Schema::hasColumn('reviews', 'reviewable_id')
            && Schema::hasColumn('reviews', 'reviewable_type')
        ) {
            $coursesQuery
                ->leftJoin('reviews', function ($join) {
                    $join->on('reviews.reviewable_id', '=', 'courses.id')
                        ->where('reviews.reviewable_type', '=', Course::class);
                })
                ->selectRaw('COALESCE(ROUND(AVG(reviews.rating), 1), 0) as avg_rating')
                ->selectRaw('COUNT(reviews.id) as reviews_count')
                ->groupBy('courses.id', 'courses.title')
                ->orderByDesc('avg_rating')
                ->orderByDesc('reviews_count');
        } else {
            $coursesQuery->latest('courses.id');
        }

        $recommendableCourses = $coursesQuery->get();
        $topRatedCourses = $recommendableCourses->take(3);

        $summary = [
            'total_comments' => ForumComment::count(),
            'my_comments' => ForumComment::where('user_id', $user->id)->count(),
            'with_recommendation' => ForumComment::whereNotNull('recommended_course_id')->count(),
            'flagged_comments' => ForumComment::whereIn('status', ['flagged', 'hidden'])->count(),
        ];

        return view('comments.index', [
            'comments' => $comments,
            'availableThreads' => $availableThreads,
            'recommendableCourses' => $recommendableCourses,
            'topRatedCourses' => $topRatedCourses,
            'summary' => $summary,
            'tab' => $tab,
            'search' => $search,
            'sort' => $sort,
            'selectedThreadId' => $threadId,
        ]);
    }

    public function store(StoreCommentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $thread = ForumThread::findOrFail((int) $validated['discussion_id']);

        if ($thread->status !== 'visible' && $request->user()->role !== 'admin') {
            return redirect()
                ->route('comments.index')
                ->withErrors(['body' => 'Komentar tidak dapat dikirim pada diskusi yang ditutup atau disembunyikan.']);
        }

        $courseId = !empty($validated['recommended_course_id'])
            ? (int) $validated['recommended_course_id']
            : null;

        ForumComment::create([
            'discussion_id' => $thread->id,
            'recommended_course_id' => $courseId,
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
            'status' => 'visible',
        ]);

        $message = $courseId
            ? 'Komentar beserta rekomendasi kursus berhasil dikirim ke topik "' . $thread->title . '".'
            : 'Komentar baru berhasil dikirim ke topik "' . $thread->title . '".';

        return redirect()
            ->route('comments.index')
            ->with('status', $message);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::findOrFail($id);

        if (!$comment->canBeEditedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin mengubah komentar ini.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
            'recommended_course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ], [
            'body.required' => 'Isi komentar wajib diisi.',
            'body.min' => 'Isi komentar minimal 3 karakter.',
        ]);

        $comment->update([
            'body' => trim($validated['body']),
            'recommended_course_id' => !empty($validated['recommended_course_id'])
                ? (int) $validated['recommended_course_id']
                : null,
        ]);

        return redirect()
            ->route('comments.index')
            ->with('status', 'Komentar berhasil diperbarui.');
    }

    public function moderate(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::findOrFail($id);
        $user = $request->user();

        if ($user->role === 'admin') {
            $validated = $request->validate([
                'status' => ['required', 'in:visible,flagged,hidden'],
                'moderation_note' => ['nullable', 'string', 'max:255'],
            ]);

            $defaultNote = match ($validated['status']) {
                'hidden' => 'Disembunyikan oleh Admin',
                'flagged' => $comment->moderation_note ?: 'Ditandai oleh Admin',
                default => null,
            };

            $comment->update([
                'status' => $validated['status'],
                'moderation_note' => $validated['moderation_note'] ?? $defaultNote,
            ]);

            return redirect()
                ->route('comments.index')
                ->with('status', 'Status moderasi komentar diubah menjadi ' . strtoupper($validated['status']) . '.');
        }

        if ((int) $comment->user_id === (int) $user->id) {
            return redirect()
                ->route('comments.index')
                ->withErrors(['body' => 'Anda tidak perlu menandai komentar Anda sendiri.']);
        }

        $comment->update([
            'status' => 'flagged',
            'moderation_note' => 'Ditandai oleh ' . $user->name . ' untuk ditinjau admin',
        ]);

        return redirect()
            ->route('comments.index')
            ->with('status', 'Komentar berhasil ditandai untuk ditinjau oleh Admin.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::with('thread:id,user_id')->findOrFail($id);

        if (!$comment->canBeDeletedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin menghapus komentar ini.');
        }

        $comment->delete();

        return redirect()
            ->route('comments.index')
            ->with('status', 'Komentar berhasil dihapus.');
    }
}