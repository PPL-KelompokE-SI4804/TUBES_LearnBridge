<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForumThreadController extends Controller
{
    public function index(Request $request): JsonResponse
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
            ->sortByFilter($request->query('sort'))
            ->paginate((int) $request->integer('per_page', 15));

        $statistics = [
            'total_visible' => ForumThread::visible()->count(),
            'total_archived' => ForumThread::archived()->count(),
            'total_today' => ForumThread::visible()->whereDate('created_at', now()->toDateString())->count(),
            'active_contributors' => ForumThread::visible()->distinct('user_id')->count('user_id'),
        ];

        return response()->json([
            'message' => 'Daftar diskusi forum berhasil diambil.',
            'statistics' => $statistics,
            'data' => $threads,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'body' => ['required', 'string', 'min:15', 'max:10000'],
            'status' => ['nullable', 'in:visible,hidden,archived'],
        ], [
            'title.required' => 'Judul topik diskusi wajib diisi.',
            'title.min' => 'Judul topik diskusi minimal 5 karakter.',
            'title.max' => 'Judul topik diskusi maksimal 180 karakter.',
            'body.required' => 'Isi diskusi wajib diisi.',
            'body.min' => 'Isi diskusi minimal 15 karakter agar jelas konteks pertanyaannya.',
        ]);

        $thread = ForumThread::create([
            'user_id' => $user->id,
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'status' => ($user->role === 'admin' && !empty($validated['status']))
                ? $validated['status']
                : 'visible',
        ]);

        return response()->json([
            'message' => 'Topik diskusi berhasil dibuat.',
            'data' => $thread->load('user:id,name,role'),
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $thread = ForumThread::with([
            'user:id,name,role',
            'comments.user:id,name,role',
        ])->withCount('comments')->findOrFail($id);

        if ($thread->status !== 'visible' && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Diskusi tidak ditemukan atau sedang disembunyikan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail diskusi berhasil diambil.',
            'data' => $thread,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $thread = ForumThread::findOrFail($id);
        $user = $request->user();

        if (!$thread->canBeEditedBy($user)) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin mengubah topik diskusi ini.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:5', 'max:180'],
            'body' => ['sometimes', 'required', 'string', 'min:15', 'max:10000'],
            'status' => ['sometimes', 'required', 'in:visible,hidden,archived'],
        ], [
            'title.required' => 'Judul topik diskusi tidak boleh kosong.',
            'title.min' => 'Judul topik diskusi minimal 5 karakter.',
            'body.required' => 'Isi diskusi tidak boleh kosong.',
            'body.min' => 'Isi diskusi minimal 15 karakter.',
            'status.in' => 'Status moderasi harus visible, hidden, atau archived.',
        ]);

        $payload = [];
        if (array_key_exists('title', $validated)) {
            $payload['title'] = trim($validated['title']);
        }
        if (array_key_exists('body', $validated)) {
            $payload['body'] = trim($validated['body']);
        }
        if ($user->role === 'admin' && array_key_exists('status', $validated)) {
            $payload['status'] = $validated['status'];
        }

        $thread->update($payload);

        return response()->json([
            'message' => 'Topik diskusi berhasil diperbarui.',
            'data' => $thread->fresh(['user:id,name,role']),
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $thread = ForumThread::findOrFail($id);

        if (!$thread->canBeModeratedBy($request->user())) {
            return response()->json([
                'message' => 'Hanya admin yang dapat memoderasi status diskusi.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:visible,hidden,archived'],
        ]);

        $thread->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status moderasi diskusi berhasil diperbarui.',
            'data' => $thread->fresh(['user:id,name,role']),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $thread = ForumThread::findOrFail($id);

        if (!$thread->canBeEditedBy($request->user())) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin menghapus topik diskusi ini.',
            ], 403);
        }

        DB::transaction(function () use ($thread) {
            $thread->comments()->delete();
            $thread->delete();
        });

        return response()->json([
            'message' => 'Topik diskusi berhasil dihapus.',
        ]);
    }
}