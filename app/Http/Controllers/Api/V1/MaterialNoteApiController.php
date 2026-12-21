<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialNote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// PBI 15 - API catatan pribadi pada materi. Semua query dibatasi user_id pengguna login,
// sehingga catatan orang lain dijawab 404 (keberadaannya tidak dibocorkan).
class MaterialNoteApiController extends Controller
{
    private const NOTE_NOT_FOUND = 'Catatan tidak ditemukan.';

    // POST /materials/{materialId}/notes
    public function storeForMaterial(Request $request, int $materialId): JsonResponse
    {
        $material = Material::find($materialId);
        if (! $material) {
            return response()->json(['message' => 'Materi tidak ditemukan.'], 404);
        }
        if (! $material->canBeViewedBy($request->user())) {
            return response()->json(['message' => 'Daftar program terlebih dahulu untuk membuat catatan pada materi ini.'], 403);
        }
        $data = $request->validate(MaterialNote::bodyRules(), MaterialNote::bodyMessages());

        $note = MaterialNote::create([
            'user_id' => $request->user()->id,
            'material_id' => $material->id,
            'body' => $data['body'],
        ]);

        return response()->json([
            'message' => 'Catatan berhasil disimpan.',
            'data' => $this->serialize($note->load('material')),
        ], 201);
    }

    // GET /materials/{materialId}/notes
    public function indexForMaterial(Request $request, int $materialId): JsonResponse
    {
        $material = Material::find($materialId);
        if (! $material) {
            return response()->json(['message' => 'Materi tidak ditemukan.'], 404);
        }
        if (! $material->canBeViewedBy($request->user())) {
            return response()->json(['message' => 'Anda tidak memiliki akses ke materi ini.'], 403);
        }

        $notes = $this->mine($request)->where('material_id', $material->id)->get();

        return response()->json(['data' => $notes->map(fn (MaterialNote $note) => $this->serialize($note))->values()]);
    }

    // GET /users/me/material-notes
    public function indexMine(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->mine($request)->get()->map(fn (MaterialNote $note) => $this->serialize($note))->values()]);
    }

    // GET /users/me/material-notes/{id}
    public function showMine(Request $request, int $id): JsonResponse
    {
        $note = $this->mine($request)->find($id);
        if (! $note) {
            return response()->json(['message' => self::NOTE_NOT_FOUND], 404);
        }

        return response()->json(['data' => $this->serialize($note)]);
    }

    // PATCH /users/me/material-notes/{id}
    public function updateMine(Request $request, int $id): JsonResponse
    {
        $note = $this->mine($request)->find($id);
        if (! $note) {
            return response()->json(['message' => self::NOTE_NOT_FOUND], 404);
        }
        $data = $request->validate(MaterialNote::bodyRules(), MaterialNote::bodyMessages());
        $note->update(['body' => $data['body']]);

        return response()->json([
            'message' => 'Catatan berhasil diperbarui.',
            'data' => $this->serialize($note->refresh()->load('material')),
        ]);
    }

    // DELETE /users/me/material-notes/{id}
    public function destroyMine(Request $request, int $id): JsonResponse|\Illuminate\Http\Response
    {
        $note = $this->mine($request)->find($id);
        if (! $note) {
            return response()->json(['message' => self::NOTE_NOT_FOUND], 404);
        }
        $note->delete();

        return response()->noContent();
    }

    // Catatan milik pengguna login; yang di-pin paling atas, lalu yang terbaru.
    private function mine(Request $request): Builder
    {
        return MaterialNote::with('material')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('is_pinned')
            ->orderByDesc('pinned_at')
            ->orderByDesc('id');
    }

    private function serialize(MaterialNote $note): array
    {
        return [
            'id' => $note->id,
            'material_id' => $note->material_id,
            'body' => $note->body,
            'is_pinned' => (bool) $note->is_pinned,
            'pinned_at' => $note->pinned_at?->toISOString(),
            'created_at' => $note->created_at?->toISOString(),
            'updated_at' => $note->updated_at?->toISOString(),
            'material' => $note->material ? [
                'id' => $note->material->id,
                'title' => $note->material->title,
                'program_type' => $note->material->program_type,
                'program_id' => (int) $note->material->program_id,
            ] : null,
        ];
    }
}
