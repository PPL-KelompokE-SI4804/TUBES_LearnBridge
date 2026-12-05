<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MaterialProgressController extends Controller
{
    // PBI 11 - Pencatatan progres belajar per materi oleh pelajar.

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'completed' => ['nullable', 'boolean'],
        ]);

        $material = $this->accessibleMaterial($request, (int) $data['material_id']);
        abort_if($this->progressOf($request, $material->id)->exists(), 409, 'Catatan progres untuk materi ini sudah ada.');

        $progress = MaterialProgress::create([
            'user_id' => $request->user()->id,
            'material_id' => $material->id,
        ] + $this->progressValues($data));

        return response()->json([
            'message' => 'Catatan progres berhasil dibuat.',
            'data' => $this->serializeProgress($material, $progress),
        ], 201);
    }

    public function courseProgress(Request $request, int $courseId): JsonResponse
    {
        return $this->programProgress($request, 'course', $courseId);
    }

    public function bootcampProgress(Request $request, int $bootcampId): JsonResponse
    {
        return $this->programProgress($request, 'bootcamp', $bootcampId);
    }

    public function show(Request $request, int $materialId): JsonResponse
    {
        $material = $this->accessibleMaterial($request, $materialId);

        return response()->json([
            'data' => $this->serializeProgress($material, $this->progressOf($request, $material->id)->first()),
        ]);
    }

    public function update(Request $request, int $materialId): JsonResponse
    {
        $material = $this->accessibleMaterial($request, $materialId);
        $data = $request->validate([
            'percent' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:100'],
            'completed' => ['sometimes', 'nullable', 'boolean'],
        ]);
        if (! array_key_exists('percent', $data) && ! array_key_exists('completed', $data)) {
            abort(422, 'Isi persentase atau tanda selesai untuk memperbarui progres.');
        }

        // Progres adalah riwayat belajar. Jika belum ada catatan, PATCH membuatnya
        // agar pelajar cukup memakai satu titik ini selama belajar.
        $progress = $this->progressOf($request, $material->id)->first()
            ?? MaterialProgress::create(['user_id' => $request->user()->id, 'material_id' => $material->id]);
        $progress->update($this->progressValues($data, $progress));

        return response()->json([
            'message' => 'Progres belajar berhasil diperbarui.',
            'data' => $this->serializeProgress($material, $progress->refresh()),
        ]);
    }

    private function programProgress(Request $request, string $programType, int $programId): JsonResponse
    {
        $programTable = $programType === 'bootcamp' ? 'bootcamps' : 'courses';
        $program = DB::table($programTable)->where('id', $programId)->where('status', 'published')
            ->whereIn('institution_id', DB::table('institutions')->where('is_active', true)->select('id'))
            ->first(['id', 'title']);
        abort_unless($program, 404, 'Program pembelajaran tidak ditemukan.');

        $enrollment = DB::table('enrollments')->where('user_id', $request->user()->id)->where('status', 'active')
            ->where('program_type', $programType)->where('program_id', $programId)->first();
        abort_unless($enrollment, 403, 'Daftar program terlebih dahulu untuk melihat progres belajar.');

        $progress = MaterialProgress::where('user_id', $request->user()->id)
            ->whereIn('material_id', Material::where('program_type', $programType)->where('program_id', $programId)->select('id'))
            ->get()->keyBy('material_id');
        $materials = Material::where('program_type', $programType)->where('program_id', $programId)
            ->orderBy('position')->orderBy('id')->get()
            ->map(fn (Material $material) => $this->serializeProgress($material, $progress->get($material->id)));

        return response()->json(['data' => [
            'program_type' => $programType,
            'program_id' => $program->id,
            'program_title' => $program->title,
            'enrolled_at' => $enrollment->enrolled_at ? Carbon::parse($enrollment->enrolled_at)->toISOString() : null,
            'materials_total' => $materials->count(),
            'materials_completed' => $materials->where('completed', true)->count(),
            'percent' => $materials->count() ? (int) round($materials->avg('percent')) : 0,
            'completed' => $materials->isNotEmpty() && $materials->where('completed', false)->isEmpty(),
            'materials' => $materials->values(),
        ]]);
    }

    private function accessibleMaterial(Request $request, int $materialId): Material
    {
        $material = Material::find($materialId);
        abort_unless($material, 404, 'Materi tidak ditemukan.');
        // Aturan akses sama dengan membuka materi (Material::canBeViewedBy): pelajar
        // harus terdaftar aktif pada program terbit yang institusinya masih aktif.
        abort_unless($material->canBeViewedBy($request->user()), 403, 'Daftar program terlebih dahulu untuk mencatat progres materi ini.');

        return $material;
    }

    private function progressOf(Request $request, int $materialId)
    {
        return MaterialProgress::where('user_id', $request->user()->id)->where('material_id', $materialId);
    }

    private function progressValues(array $data, ?MaterialProgress $current = null): array
    {
        // Penanda selesai eksplisit menang: materi dinyatakan 100% selesai.
        if (! empty($data['completed'])) {
            return ['percent' => 100, 'completed' => true];
        }

        // Tanpa penanda eksplisit, persentase yang menentukan status selesai.
        $percent = (int) ($data['percent'] ?? $current?->percent ?? 0);

        return ['percent' => $percent, 'completed' => $percent >= 100];
    }

    private function serializeProgress(Material $material, ?MaterialProgress $progress): array
    {
        return [
            'id' => $progress?->id,
            'material_id' => $material->id,
            'material_title' => $material->title,
            'position' => $material->position,
            'program_type' => $material->program_type,
            'program_id' => $material->program_id,
            'percent' => (int) ($progress?->percent ?? 0),
            'completed' => (bool) ($progress?->completed ?? false),
            'updated_at' => $progress?->updated_at?->toISOString(),
        ];
    }
}
