<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\V1\QuizController;
use Symfony\Component\HttpKernel\Exception\HttpException;

class QuizPageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $quizzes = Quiz::with('material')
            ->withCount('questions')
            ->latest('id')
            ->get()
            ->filter(function ($quiz) use ($user) {
                return $quiz->material?->canBeViewedBy($user);
            });

        if ($user->role === 'pelajar') {
            $quizzes = $quizzes->where('status', 'active');
        }

        $materials = collect();
        $canCreate = false;
        if (in_array($user->role, ['admin', 'institusi'], true)) {
            $canCreate = $user->isAdmin() || $user->institution?->verification_status === 'approved';
            $materials = Material::orderBy('title')->get()->filter(fn ($m) => $m->canBeViewedBy($user));
            if ($request->filled('program_type') && $request->filled('program_id')) {
                $request->validate(['program_type' => 'in:course,bootcamp', 'program_id' => 'integer|min:1']);
                $materials = $materials->where('program_type', $request->input('program_type'))->where('program_id', (int) $request->input('program_id'));
            }
            foreach ($materials as $material) {
                $material->program_title = DB::table($material->program_type === 'bootcamp' ? 'bootcamps' : 'courses')->where('id', $material->program_id)->value('title');
            }
        }
        return view('kuis.index', compact('quizzes', 'materials', 'canCreate'));
    }

    public function store(Request $request, QuizController $api)
    {
        $request->validate(['material_id' => 'required|integer|exists:materials,id']);
        if ($request->filled('program_type') || $request->filled('program_id')) {
            $request->validate(['program_type' => 'required|in:course,bootcamp', 'program_id' => 'required|integer|min:1']);
            abort_unless(Material::whereKey($request->input('material_id'))->where('program_type', $request->input('program_type'))->where('program_id', $request->input('program_id'))->exists(), 422);
        }
        $api->store($request, (int) $request->input('material_id'));
        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil dibuat.');
    }

    public function update(Request $request, int $id, QuizController $api)
    {
        $api->updateForInstitution($request, $id);
        return redirect()->route('kuis.show', $id)->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id, QuizController $api)
    {
        try {
            $api->destroyForInstitution($request, $id);
        } catch (HttpException $e) {
            if ($e->getStatusCode() === 409) return back()->withErrors(['delete' => $e->getMessage()]);
            throw $e;
        }
        return redirect()->route('kuis.index')->with('success', 'Kuis berhasil dihapus.');
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();

        $quiz = Quiz::with('material', 'questions')
            ->findOrFail($id);

        abort_unless(
            $quiz->material?->canBeViewedBy($user),
            403
        );

        $attempts = collect();

        if ($user->role === 'pelajar') {
            abort_unless($quiz->status === 'active', 403);

            $attempts = DB::table('quiz_attempts')
                ->where('quiz_id', $id)
                ->where('user_id', $user->id)
                ->latest('submitted_at')
                ->get();
        }

        return view('kuis.show', compact('quiz', 'attempts'));
    }
}
