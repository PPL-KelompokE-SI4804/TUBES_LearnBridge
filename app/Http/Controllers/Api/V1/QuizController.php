<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // PBI 12 - Pengelolaan kuis oleh institusi dan peninjauan kuis oleh admin.

    public function store(Request $request, int $materialId): JsonResponse
    {
        $data = $request->validate($this->quizRules());

        $material = Material::find($materialId);
        abort_unless($material, 404, 'Materi tidak ditemukan.');
        abort_unless(in_array($request->user()->role, ['admin', 'institusi'], true), 403);
        if (!$request->user()->isAdmin()) $this->institutionId($request, true);
        // Institusi hanya membuat kuis pada materi program miliknya (aturan Material::canBeViewedBy).
        abort_unless($material->canBeViewedBy($request->user()), 404, 'Materi tidak ditemukan pada program institusi Anda.');

        $data['material_id'] = $material->id;
        $data['status'] = 'active';
        $data['passing_score'] ??= 70;
        $quiz = Quiz::create($data);

        return response()->json(['message' => 'Kuis berhasil dibuat.', 'data' => $this->serializeQuiz($quiz, true)], 201);
    }

    public function indexForInstitution(Request $request): JsonResponse
    {
        $quizzes = Quiz::query()
            ->whereIn('material_id', $this->ownedMaterialIds($request))
            ->when($request->filled('material_id'), fn ($query) => $query->where('material_id', (int) $request->input('material_id')))
            ->with('material')->withCount('questions')->latest('id')->get();

        return response()->json(['data' => $quizzes->map(fn (Quiz $quiz) => $this->serializeQuiz($quiz))]);
    }

    public function showForInstitution(Request $request, int $id): JsonResponse
    {
        return response()->json(['data' => $this->serializeQuiz($this->ownedQuiz($request, $id), true)]);
    }

    public function updateForInstitution(Request $request, int $id): JsonResponse
    {
        $quiz = $this->ownedQuiz($request, $id);
        $quiz->update($request->validate($this->quizRules(true)));

        return response()->json(['message' => 'Kuis berhasil diperbarui.', 'data' => $this->serializeQuiz($quiz->refresh(), true)]);
    }

    public function destroyForInstitution(Request $request, int $id): JsonResponse
    {
        $quiz = $this->ownedQuiz($request, $id);
        abort_if($this->attemptCount($quiz->id) > 0, 409, 'Kuis tidak dapat dihapus karena sudah memiliki hasil pengerjaan peserta.');

        // Soal ikut dihapus; dilakukan eksplisit agar sama di MySQL dan SQLite.
        DB::transaction(function () use ($quiz) {
            $quiz->questions()->delete();
            $quiz->delete();
        });

        return response()->json(['message' => 'Kuis beserta seluruh soalnya berhasil dihapus.']);
    }

    public function indexForAdmin(Request $request): JsonResponse
    {
        $quizzes = Quiz::query()
            ->when($request->filled('material_id'), fn ($query) => $query->where('material_id', (int) $request->input('material_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->with('material')->withCount('questions')->latest('id')->get();

        return response()->json(['data' => $quizzes->map(fn (Quiz $quiz) => $this->serializeQuiz($quiz))]);
    }

    public function showForAdmin(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::find($id);
        abort_unless($quiz, 404, 'Kuis tidak ditemukan.');

        return response()->json(['data' => $this->serializeQuiz($quiz, true)]);
    }

    public function updateStatusByAdmin(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::find($id);
        abort_unless($quiz, 404, 'Kuis tidak ditemukan.');
        $quiz->update($request->validate(['status' => ['required', 'in:active,restricted,flagged']]));

        return response()->json(['message' => 'Status kuis berhasil diperbarui.', 'data' => $this->serializeQuiz($quiz->refresh(), true)]);
    }

    public function showForLearner(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::find($id);
        abort_unless($quiz, 404, 'Kuis tidak ditemukan.');
        abort_unless($quiz->material?->canBeViewedBy($request->user()), 403, 'Daftar program terlebih dahulu untuk mengerjakan kuis ini.');
        abort_unless($quiz->status === 'active', 403, 'Kuis ini sedang tidak tersedia untuk dikerjakan.');

        $attempts = DB::table('quiz_attempts')->where('quiz_id', $quiz->id)->where('user_id', $request->user()->id)
            ->orderBy('submitted_at')->get(['id', 'score', 'submitted_at']);

        return response()->json(['data' => $this->serializeQuiz($quiz) + [
            'attempts_count' => $attempts->count(),
            'attempts_remaining' => $quiz->attempt_limit === null ? null : max(0, $quiz->attempt_limit - $attempts->count()),
            'best_score' => $attempts->max('score'),
            'attempts' => $attempts->map(fn (object $attempt) => [
                'id' => $attempt->id,
                'score' => (int) $attempt->score,
                'submitted_at' => Carbon::parse($attempt->submitted_at)->toISOString(),
            ])->values(),
            // Pelajar menerima soal tanpa kunci jawaban.
            'questions' => $quiz->questions->map(fn (Question $question) => $question->toApiArray(false))->values(),
        ]]);
    }

    private function quizRules(bool $partial = false): array
    {
        return [
            'title' => [$partial ? 'sometimes' : 'required', 'string', 'max:180'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'passing_score' => [$partial ? 'sometimes' : 'nullable', 'integer', 'min:0', 'max:100'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'attempt_limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    private function institutionId(Request $request, bool $mustBeApproved = false): int
    {
        $institution = DB::table('institutions')->where('user_id', $request->user()->id)->first();
        abort_unless($institution, 403, 'Akun institusi belum memiliki profil institusi.');
        if ($mustBeApproved) abort_unless($institution->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin sebelum membuat kuis.');

        return $institution->id;
    }

    private function ownedMaterialIds(Request $request): Collection
    {
        $institutionId = $this->institutionId($request);

        return DB::table('materials')->where(fn ($query) => $query
            ->where(fn ($part) => $part->where('program_type', 'course')->whereIn('program_id', DB::table('courses')->where('institution_id', $institutionId)->select('id')))
            ->orWhere(fn ($part) => $part->where('program_type', 'bootcamp')->whereIn('program_id', DB::table('bootcamps')->where('institution_id', $institutionId)->select('id'))))
            ->pluck('id');
    }

    private function ownedQuiz(Request $request, int $id): Quiz
    {
        abort_unless(in_array($request->user()->role, ['admin', 'institusi'], true), 403);
        $quiz = Quiz::find($id);
        // Kuis institusi lain diperlakukan seperti tidak ada (aturan Material::canBeViewedBy).
        abort_unless($quiz && $quiz->material?->canBeViewedBy($request->user()), 404, 'Kuis tidak ditemukan.');

        return $quiz;
    }

    private function attemptCount(int $quizId): int
    {
        return DB::table('quiz_attempts')->where('quiz_id', $quizId)->count();
    }

    private function serializeQuiz(Quiz $quiz, bool $withQuestions = false): array
    {
        $material = $quiz->material;
        $program = $this->programOf($material);

        return [
            'id' => $quiz->id,
            'title' => $quiz->title,
            'instructions' => $quiz->instructions,
            'passing_score' => $quiz->passing_score,
            'duration_minutes' => $quiz->duration_minutes,
            'attempt_limit' => $quiz->attempt_limit,
            'status' => $quiz->status,
            'material' => ['id' => $material?->id, 'title' => $material?->title],
            'program' => [
                'type' => $material?->program_type,
                'id' => $material?->program_id,
                'title' => $program?->title,
                'institution_name' => $program?->institution_name,
            ],
            'questions_count' => $quiz->questions_count ?? $quiz->questions()->count(),
            'attempts_count' => $this->attemptCount($quiz->id),
            'created_at' => $quiz->created_at?->toISOString(),
            'updated_at' => $quiz->updated_at?->toISOString(),
        ] + ($withQuestions ? ['questions' => $quiz->questions->map(fn (Question $question) => $question->toApiArray())->values()] : []);
    }

    private function programOf(?Material $material): ?object
    {
        if (! $material) return null;
        $table = $material->program_type === 'bootcamp' ? 'bootcamps' : 'courses';

        return DB::table($table)->join('institutions', 'institutions.id', '=', $table.'.institution_id')
            ->where($table.'.id', $material->program_id)
            ->select($table.'.title', 'institutions.name as institution_name')->first();
    }
}
