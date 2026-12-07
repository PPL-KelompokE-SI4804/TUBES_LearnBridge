<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ForumThread::with('user:id,name,role')
            ->withCount('comments');

        if ($user->role !== 'admin') {
            $query->visible();
        } elseif ($request->filled('status') && in_array($request->query('status'), ['visible', 'hidden', 'archived'], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->boolean('mine')) {
            $query->byUser($user->id);
        }

        $threads = $query
            ->search($request->query('search'))
            ->sortByFilter($request->query('sort', 'latest'))
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total_threads' => ForumThread::visible()->count(),
            'total_comments' => ForumComment::count(),
            'my_threads' => ForumThread::byUser($user->id)->count(),
            'my_comments' => ForumComment::byUser($user->id)->count(),
        ];

        return view('forum.index', [
            'threads' => $threads,
            'summary' => $summary,
            'search' => (string) $request->query('search', ''),
            'sort' => (string) $request->query('sort', 'latest'),
            'statusFilter' => (string) $request->query('status', ''),
            'mine' => $request->boolean('mine'),
        ]);
    }

    public function storeThread(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
        ], [
            'title.required' => 'Judul diskusi wajib diisi.',
            'title.min' => 'Judul diskusi minimal 5 karakter.',
            'body.required' => 'Isi diskusi wajib diisi.',
            'body.min' => 'Isi diskusi minimal 10 karakter.',
        ]);

        $thread = ForumThread::create([
            'user_id' => $request->user()->id,
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'status' => 'visible',
        ]);

        return redirect()
            ->route('forum.show', $thread->id)
            ->with('status', 'Diskusi forum berhasil dipublikasikan.');
    }

    public function show(Request $request, int $id): View
    {
        $commentSearch = (string) $request->query('comment_search', '');
        $commentSort = (string) $request->query('comment_sort', 'oldest');

        $thread = ForumThread::with([
            'user:id,name,role',
            'comments' => fn ($query) => $query
                ->with('user:id,name,role')
                ->search($commentSearch)
                ->sortByOrder($commentSort),
        ])->withCount('comments')->findOrFail($id);

        if ($thread->status !== 'visible' && $request->user()->role !== 'admin') {
            abort(404, 'Diskusi tidak ditemukan atau sedang disembunyikan.');
        }

        return view('forum.show', [
            'thread' => $thread,
            'commentSearch' => $commentSearch,
            'commentSort' => $commentSort,
        ]);
    }

    public function updateThread(Request $request, int $id): RedirectResponse
    {
        $thread = ForumThread::findOrFail($id);

        if (!$thread->canBeEditedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin mengubah topik diskusi ini.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
            'status' => ['nullable', 'in:visible,hidden,archived'],
        ]);

        $payload = [
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
        ];

        if ($request->user()->role === 'admin' && !empty($validated['status'])) {
            $payload['status'] = $validated['status'];
        }

        $thread->update($payload);

        return redirect()
            ->route('forum.show', $thread->id)
            ->with('status', 'Topik diskusi berhasil diperbarui.');
    }

    public function destroyThread(Request $request, int $id): RedirectResponse
    {
        $thread = ForumThread::findOrFail($id);

        if (!$thread->canBeEditedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin menghapus topik diskusi ini.');
        }

        DB::transaction(function () use ($thread) {
            $thread->comments()->delete();
            $thread->delete();
        });

        return redirect()
            ->route('forum.index')
            ->with('status', 'Topik diskusi beserta seluruh balasannya berhasil dihapus.');
    }

    public function storeComment(Request $request, int $id): RedirectResponse
    {
        $thread = ForumThread::findOrFail($id);

        if ($thread->status !== 'visible' && $request->user()->role !== 'admin') {
            return redirect()
                ->route('forum.show', $thread->id)
                ->withErrors(['body' => 'Diskusi yang diarsipkan tidak dapat menerima balasan baru.']);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
        ], [
            'body.required' => 'Isi balasan komentar wajib diisi.',
            'body.min' => 'Isi balasan minimal 3 karakter.',
            'body.max' => 'Isi balasan maksimal 3.000 karakter.',
        ]);

        ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        return redirect()
            ->route('forum.show', $thread->id)
            ->with('status', 'Balasan komentar berhasil ditambahkan.');
    }

    public function updateComment(Request $request, int $id, int $commentId): RedirectResponse
    {
        $thread = ForumThread::findOrFail($id);
        $comment = ForumComment::forThread($thread->id)->findOrFail($commentId);

        if (!$comment->canBeEditedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin mengubah komentar ini.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
        ]);

        $comment->update(['body' => trim($validated['body'])]);

        return redirect()
            ->route('forum.show', $thread->id)
            ->with('status', 'Komentar balasan berhasil diperbarui.');
    }

    public function destroyComment(Request $request, int $id, int $commentId): RedirectResponse
    {
        $thread = ForumThread::findOrFail($id);
        $comment = ForumComment::with('thread:id,user_id')
            ->forThread($thread->id)
            ->findOrFail($commentId);

        if (!$comment->canBeDeletedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin menghapus komentar ini.');
        }

        $comment->delete();

        return redirect()
            ->route('forum.show', $thread->id)
            ->with('status', 'Komentar balasan berhasil dihapus.');
    }
}