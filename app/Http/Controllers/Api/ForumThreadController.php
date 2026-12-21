<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForumThreadController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $threads = $this->buildThreadQuery($request)
            ->search($request->query('search'))
            ->sortByFilter($request->query('sort'))
            ->paginate((int) $request->integer('per_page', 15));

        return response()->json([
            'message' => 'Daftar diskusi forum berhasil diambil.',
            'statistics' => $this->buildStatistics(),
            'data' => $threads,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $this->validateThreadPayload($request, false);

        $thread = ForumThread::create([
            'user_id' => $user->id,
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'status' => $this->resolveThreadStatus($user, $validated['status'] ?? null),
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

        $validated = $this->validateThreadPayload($request, true);
        $thread->update($this->buildUpdatePayload($user, $validated));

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

    private function buildThreadQuery(Request $request): Builder
    {
        $user = $request->user();
        $query = ForumThread::with('user:id,name,role')->withCount('comments');
        $status = $request->query('status');

        if ($user->role !== 'admin') {
            $query->visible();
        } elseif ($request->filled('status') && in_array($status, ['visible', 'hidden', 'archived'], true)) {
            $query->where('status', $status);
        }

        return $request->boolean('mine') ? $query->byUser($user->id) : $query;
    }

    private function buildStatistics(): array
    {
        return [
            'total_visible' => ForumThread::visible()->count(),
            'total_archived' => ForumThread::archived()->count(),
            'total_today' => ForumThread::visible()->whereDate('created_at', now()->toDateString())->count(),
            'active_contributors' => ForumThread::visible()->distinct('user_id')->count('user_id'),
        ];
    }

    private function validateThreadPayload(Request $request, bool $isUpdate): array
    {
        $prefix = $isUpdate ? ['sometimes', 'required'] : ['required'];
        $statusRules = $isUpdate
            ? ['sometimes', 'required', 'in:visible,hidden,archived']
            : ['nullable', 'in:visible,hidden,archived'];

        return $request->validate([
            'title' => [...$prefix, 'string', 'min:5', 'max:180'],
            'body' => [...$prefix, 'string', 'min:15', 'max:10000'],
            'status' => $statusRules,
        ], [
            'title.required' => $isUpdate ? 'Judul topik diskusi tidak boleh kosong.' : 'Judul topik diskusi wajib diisi.',
            'title.min' => 'Judul topik diskusi minimal 5 karakter.',
            'title.max' => 'Judul topik diskusi maksimal 180 karakter.',
            'body.required' => $isUpdate ? 'Isi diskusi tidak boleh kosong.' : 'Isi diskusi wajib diisi.',
            'body.min' => 'Isi diskusi minimal 15 karakter agar jelas konteks pertanyaannya.',
            'status.in' => 'Status moderasi harus visible, hidden, atau archived.',
        ]);
    }

    private function resolveThreadStatus(User $user, ?string $status): string
    {
        return ($user->role === 'admin' && !empty($status)) ? $status : 'visible';
    }

    private function buildUpdatePayload(User $user, array $validated): array
    {
        $payload = array_filter([
            'title' => isset($validated['title']) ? trim($validated['title']) : null,
            'body' => isset($validated['body']) ? trim($validated['body']) : null,
        ], fn ($value) => $value !== null);

        if ($user->role === 'admin' && isset($validated['status'])) {
            $payload['status'] = $validated['status'];
        }

        return $payload;
    }
}
