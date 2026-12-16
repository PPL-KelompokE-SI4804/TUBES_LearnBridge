<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    // PBI 13 - Pengelolaan soal dan opsi jawaban oleh institusi, peninjauan oleh admin.

    public function store(Request $request, int $quizId): JsonResponse
    {
        $quiz = $this->ownedQuiz($request, $quizId);
        $this->assertApprovedInstitution($request);
        $data = $request->validate($this->questionRules());

        // Soal wajib memiliki opsi dan kunci jawaban yang menunjuk salah satu opsinya.
        $data['options'] = $this->normalizeOptions($data['options']);
        abort_unless(isset($data['options'][$data['correct_option']]), 422, 'Kunci jawaban harus menunjuk nomor salah satu opsi (mulai dari 0).');
        abort_if(($data['type'] ?? 'multiple_choice') === 'true_false' && count($data['options']) !== 2, 422, 'Soal benar/salah harus memiliki tepat dua opsi.');

        // Soal baru ditempatkan di akhir kuis.
        $data['quiz_id'] = $quiz->id;
        $data['type'] ??= 'multiple_choice';
        $data['points'] ??= 1;
        $data['sort_order'] ??= (int) $quiz->questions()->max('sort_order') + 1;
        $question = Question::create($data);

        return response()->json(['message' => 'Soal berhasil dibuat.', 'data' => $question->toApiArray()], 201);
    }

    public function indexForInstitution(Request $request, int $quizId): JsonResponse
    {
        $quiz = $this->ownedQuiz($request, $quizId);

        return response()->json(['data' => $quiz->questions->map(fn (Question $question) => $question->toApiArray())->values()]);
    }

    public function showForInstitution(Request $request, int $id): JsonResponse
    {
        return response()->json(['data' => $this->ownedQuestion($request, $id)->toApiArray()]);
    }

    public function updateForInstitution(Request $request, int $id): JsonResponse
    {
        $question = $this->ownedQuestion($request, $id);
        $data = $request->validate($this->questionRules(true));

        // Jika opsi diganti tanpa menyertakan kunci jawaban, kunci lama harus tetap menunjuk opsi yang ada.
        $options = array_key_exists('options', $data) ? $this->normalizeOptions($data['options']) : $question->options;
        $correctOption = $data['correct_option'] ?? $question->correct_option;
        abort_unless(isset($options[$correctOption]), 422, 'Kunci jawaban harus menunjuk nomor salah satu opsi (mulai dari 0).');
        abort_if(($data['type'] ?? $question->type) === 'true_false' && count($options) !== 2, 422, 'Soal benar/salah harus memiliki tepat dua opsi.');
        if (array_key_exists('options', $data)) $data['options'] = $options;

        $question->update($data);

        return response()->json(['message' => 'Soal berhasil diperbarui.', 'data' => $question->refresh()->toApiArray()]);
    }

    public function destroyForInstitution(Request $request, int $id): JsonResponse
    {
        $question = $this->ownedQuestion($request, $id);
        abort_if(DB::table('quiz_attempts')->where('quiz_id', $question->quiz_id)->exists(), 409, 'Soal tidak dapat dihapus karena kuisnya sudah memiliki hasil pengerjaan peserta.');

        $question->delete();

        return response()->json(['message' => 'Soal berhasil dihapus.']);
    }

    public function indexForAdmin(Request $request): JsonResponse
    {
        $questions = Question::query()
            ->when($request->filled('quiz_id'), fn ($query) => $query->where('quiz_id', (int) $request->input('quiz_id')))
            ->with('quiz.material')->orderBy('quiz_id')->orderBy('sort_order')->orderBy('id')->get();

        return response()->json(['data' => $questions->map(fn (Question $question) => $this->withContext($question))]);
    }

    public function showForAdmin(Request $request, int $id): JsonResponse
    {
        $question = Question::with('quiz.material')->find($id);
        abort_unless($question, 404, 'Soal tidak ditemukan.');

        return response()->json(['data' => $this->withContext($question)]);
    }

    private function questionRules(bool $partial = false): array
    {
        // Catatan: rule tidak boleh digabung dengan tanda "|" di dalam elemen array.
        $required = $partial ? ['sometimes', 'required'] : ['required'];
        $optional = $partial ? ['sometimes'] : ['nullable'];

        return [
            'prompt' => [...$required, 'string', 'max:5000'],
            'type' => ['nullable', 'in:multiple_choice,true_false'],
            'options' => [...$required, 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:1000'],
            'correct_option' => [...$required, 'integer', 'min:0'],
            'points' => [...$optional, 'integer', 'min:1', 'max:100'],
            'sort_order' => [...$optional, 'integer', 'min:0'],
        ];
    }

    private function normalizeOptions(mixed $options): array
    {
        return array_values(array_map(fn ($option) => trim((string) $option), is_array($options) ? $options : []));
    }

    private function assertApprovedInstitution(Request $request): void
    {
        if ($request->user()->isAdmin()) return;
        $institution = DB::table('institutions')->where('user_id', $request->user()->id)->first();
        abort_unless($institution, 403, 'Akun institusi belum memiliki profil institusi.');
        abort_unless($institution->verification_status === 'approved', 403, 'Institusi harus diverifikasi admin sebelum membuat soal.');
    }

    private function ownedQuiz(Request $request, int $id): Quiz
    {
        abort_unless(in_array($request->user()->role, ['admin', 'institusi'], true), 403);
        $quiz = Quiz::find($id);
        // Kuis institusi lain diperlakukan seperti tidak ada (aturan Material::canBeViewedBy).
        abort_unless($quiz && $quiz->material?->canBeViewedBy($request->user()), 404, 'Kuis tidak ditemukan.');

        return $quiz;
    }

    private function ownedQuestion(Request $request, int $id): Question
    {
        $question = Question::find($id);
        abort_unless($question && $this->ownedQuiz($request, $question->quiz_id), 404, 'Soal tidak ditemukan.');

        return $question;
    }

    private function withContext(Question $question): array
    {
        $material = $question->quiz?->material;

        // Jawaban benar tetap ditampilkan karena halaman khusus admin untuk peninjauan.
        return $question->toApiArray() + [
            'quiz' => ['id' => $question->quiz?->id, 'title' => $question->quiz?->title, 'status' => $question->quiz?->status],
            'material' => ['id' => $material?->id, 'title' => $material?->title],
        ];
    }
}
