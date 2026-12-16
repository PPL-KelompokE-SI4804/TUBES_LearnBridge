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
        if ($user->role === 'institusi') {
            $canCreate = $user->institution?->verification_status === 'approved';
            $materials = Material::orderBy('title')->get()->filter(fn ($m) => $m->canBeViewedBy($user));
            foreach ($materials as $material) {
                $material->program_title = DB::table($material->program_type === 'bootcamp' ? 'bootcamps' : 'courses')->where('id', $material->program_id)->value('title');
            }
        }
        return view('kuis.index', compact('quizzes', 'materials', 'canCreate'));
    }

    public function store(Request $request, QuizController $api)
    {
        $request->validate(['material_id' => 'required|integer|exists:materials,id']);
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
