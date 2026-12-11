<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\QuizPageController;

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

        return view('kuis.index', compact('quizzes'));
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
