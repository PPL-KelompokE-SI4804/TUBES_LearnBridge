<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ForumCommentController extends Controller
{
    public function index(Request $request, int $threadId): JsonResponse
    {
        $thread = ForumThread::findOrFail($threadId);
        $user = $request->user();

        if ($thread->status !== 'visible' && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Topik diskusi tidak ditemukan atau sedang disembunyikan.',
            ], 404);
        }

        $comments = ForumComment::with('user:id,name,role')
            ->forThread($thread->id)
            ->search($request->query('search'))
            ->sortByOrder($request->query('sort', 'oldest'))
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json([
            'message' => 'Daftar komentar diskusi berhasil diambil.',
            'thread_id' => $thread->id,
            'thread_title' => $thread->title,
            'thread_status' => $thread->status,
            'total_replies' => ForumComment::forThread($thread->id)->count(),
            'data' => $comments,
        ]);
    }

    public function store(Request $request, int $threadId): JsonResponse
    {
        $thread = ForumThread::findOrFail($threadId);
        $user = $request->user();

        if ($thread->status !== 'visible' && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Komentar tidak dapat ditambahkan pada diskusi yang diarsipkan atau disembunyikan.',
            ], 422);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
        ], [
            'body.required' => 'Isi komentar wajib diisi.',
            'body.min' => 'Isi komentar minimal 3 karakter.',
            'body.max' => 'Isi komentar maksimal 3.000 karakter.',
        ]);

        $comment = ForumComment::create([
            'discussion_id' => $thread->id,
            'user_id' => $user->id,
            'body' => trim($validated['body']),
        ]);

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan ke diskusi.',
            'data' => $comment->load('user:id,name,role'),
        ], 201);
    }

    public function show(Request $request, int $threadId, int $commentId): JsonResponse
    {
        $thread = ForumThread::findOrFail($threadId);

        if ($thread->status !== 'visible' && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Topik diskusi tidak tersedia.',
            ], 404);
        }

        $comment = ForumComment::with('user:id,name,role')
            ->forThread($thread->id)
            ->findOrFail($commentId);

        return response()->json([
            'message' => 'Detail komentar berhasil diambil.',
            'data' => $comment,
        ]);
    }

    public function update(Request $request, int $threadId, int $commentId): JsonResponse
    {
        $thread = ForumThread::findOrFail($threadId);
        $comment = ForumComment::forThread($thread->id)->findOrFail($commentId);
        $user = $request->user();

        if (!$comment->canBeEditedBy($user)) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin mengubah komentar ini.',
            ], 403);
        }

        if ($thread->status === 'archived' && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Komentar pada diskusi yang sudah diarsipkan tidak dapat diubah.',
            ], 422);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:3000'],
        ], [
            'body.required' => 'Isi komentar tidak boleh kosong.',
            'body.min' => 'Isi komentar minimal 3 karakter.',
            'body.max' => 'Isi komentar maksimal 3.000 karakter.',
        ]);

        $comment->update([
            'body' => trim($validated['body']),
        ]);

        return response()->json([
            'message' => 'Komentar berhasil diperbarui.',
            'data' => $comment->fresh(['user:id,name,role']),
        ]);
    }

    public function destroy(Request $request, int $threadId, int $commentId): JsonResponse
    {
        $thread = ForumThread::findOrFail($threadId);
        $comment = ForumComment::with('thread:id,user_id')
            ->forThread($thread->id)
            ->findOrFail($commentId);

        if (!$comment->canBeDeletedBy($request->user())) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin menghapus komentar ini.',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Komentar berhasil dihapus.',
        ]);
    }
}