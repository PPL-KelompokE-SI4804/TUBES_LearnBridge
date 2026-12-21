<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Course;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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

        $query = $this->buildCommentsQuery($user, $tab, $search, $threadId);
        $comments = ($sort === 'oldest' ? $query->oldest('id') : $query->latest('id'))
            ->paginate(8)
            ->withQueryString();

        $recommendableCourses = $this->getRecommendableCourses();

        return view('comments.index', [
            'comments' => $comments,
            'availableThreads' => $this->getAvailableThreads($user),
            'recommendableCourses' => $recommendableCourses,
            'topRatedCourses' => $recommendableCourses->take(3),
            'summary' => $this->buildSummary($user),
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

        $courseId = $this->normalizeCourseId($validated['recommended_course_id'] ?? null);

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

        return redirect()->route('comments.index')->with('status', $message);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::findOrFail($id);
        abort_unless($comment->canBeEditedBy($request->user()), 403, 'Anda tidak memiliki izin mengubah komentar ini.');

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
            'recommended_course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ], [
            'body.required' => 'Isi komentar wajib diisi.',
            'body.min' => 'Isi komentar minimal 3 karakter.',
        ]);

        $comment->update([
            'body' => trim($validated['body']),
            'recommended_course_id' => $this->normalizeCourseId($validated['recommended_course_id'] ?? null),
        ]);

        return redirect()->route('comments.index')->with('status', 'Komentar berhasil diperbarui.');
    }

    public function moderate(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::findOrFail($id);
        $user = $request->user();

        if ($user->role === 'admin') {
            return $this->moderateByAdmin($request, $comment);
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

        return redirect()->route('comments.index')->with('status', 'Komentar berhasil ditandai untuk ditinjau oleh Admin.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $comment = ForumComment::with('thread:id,user_id')->findOrFail($id);
        abort_unless($comment->canBeDeletedBy($request->user()), 403, 'Anda tidak memiliki izin menghapus komentar ini.');

        $comment->delete();

        return redirect()->route('comments.index')->with('status', 'Komentar berhasil dihapus.');
    }

    private function buildCommentsQuery(User $user, string $tab, string $search, int $threadId): Builder
    {
        $query = ForumComment::with([
            'user:id,name,role',
            'thread:id,title,body,status,user_id',
            'recommendedCourse:id,title',
        ]);

        if ($user->role !== 'admin') {
            $query->where('status', '!=', 'hidden')
                ->whereHas('thread', fn (Builder $q) => $q->where('status', 'visible'));
        }

        $this->applyTabFilter($query, $user, $tab);
        $this->applySearchFilter($query, $search);

        if ($threadId > 0) {
            $query->where('discussion_id', $threadId);
        }

        return $query;
    }

    private function applyTabFilter(Builder $query, User $user, string $tab): void
    {
        match ($tab) {
            'mine' => $query->where('user_id', $user->id),
            'recommended' => $query->whereNotNull('recommended_course_id'),
            'incoming' => $query->where('user_id', '!=', $user->id)
                ->whereHas('thread', fn (Builder $t) => $t->where('user_id', $user->id)),
            'flagged' => $user->role === 'admin'
                ? $query->whereIn('status', ['flagged', 'hidden'])
                : null,
            default => null,
        };
    }

    private function applySearchFilter(Builder $query, string $search): void
    {
        if (!filled($search)) {
            return;
        }

        $query->where(function (Builder $q) use ($search) {
            $q->where('body', 'like', "%{$search}%")
                ->orWhereHas('thread', fn (Builder $t) => $t->where('title', 'like', "%{$search}%"))
                ->orWhereHas('recommendedCourse', fn (Builder $c) => $c->where('title', 'like', "%{$search}%"));
        });
    }

    private function getAvailableThreads(User $user): Collection
    {
        return ForumThread::query()
            ->when($user->role !== 'admin', fn (Builder $q) => $q->where('status', 'visible'))
            ->latest('id')
            ->get(['id', 'title', 'status']);
    }

    private function getRecommendableCourses(): Collection
    {
        $coursesQuery = Course::query()->select(['courses.id', 'courses.title']);

        if (!$this->hasReviewsTableColumns()) {
            return $coursesQuery->latest('courses.id')->get();
        }

        return $coursesQuery
            ->leftJoin('reviews', function ($join) {
                $join->on('reviews.program_id', '=', 'courses.id')
                    ->where('reviews.program_type', '=', 'course');
            })
            ->selectRaw('COALESCE(ROUND(AVG(reviews.rating), 1), 0) as avg_rating')
            ->selectRaw('COUNT(reviews.id) as reviews_count')
            ->groupBy('courses.id', 'courses.title')
            ->orderByDesc('avg_rating')
            ->orderByDesc('reviews_count')
            ->get();
    }

    private function hasReviewsTableColumns(): bool
    {
        return Schema::hasTable('reviews')
            && Schema::hasColumn('reviews', 'program_type')
            && Schema::hasColumn('reviews', 'program_id');
    }

    private function buildSummary(User $user): array
    {
        return [
            'total_comments' => ForumComment::count(),
            'my_comments' => ForumComment::where('user_id', $user->id)->count(),
            'with_recommendation' => ForumComment::whereNotNull('recommended_course_id')->count(),
            'flagged_comments' => ForumComment::whereIn('status', ['flagged', 'hidden'])->count(),
        ];
    }

    private function moderateByAdmin(Request $request, ForumComment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:visible,flagged,hidden'],
            'moderation_note' => ['nullable', 'string', 'max:255'],
        ]);

        $comment->update([
            'status' => $validated['status'],
            'moderation_note' => $validated['moderation_note'] ?? $this->resolveModerationNote($validated['status'], $comment),
        ]);

        return redirect()
            ->route('comments.index')
            ->with('status', 'Status moderasi komentar diubah menjadi ' . strtoupper($validated['status']) . '.');
    }

    private function resolveModerationNote(string $status, ForumComment $comment): ?string
    {
        return match ($status) {
            'hidden' => 'Disembunyikan oleh Admin',
            'flagged' => $comment->moderation_note ?: 'Ditandai oleh Admin',
            default => null,
        };
    }

    private function normalizeCourseId(mixed $value): ?int
    {
        return !empty($value) ? (int) $value : null;
    }
}
