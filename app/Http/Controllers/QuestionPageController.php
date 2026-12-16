<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Http\Controllers\Api\V1\QuestionController;
use Illuminate\Http\Request;

class QuestionPageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['admin', 'institusi']),
            403
        );

        $quizzes = Quiz::with('material', 'questions')
            ->latest('id')
            ->get()
            ->filter(fn ($quiz) =>
                $quiz->material?->canBeViewedBy($user)
            );

        $questions = $quizzes->flatMap(
            fn ($quiz) => $quiz->questions
        );

        $editing = null;

        if ($request->filled('edit')) {
            abort_unless(in_array($user->role, ['admin', 'institusi'], true), 403);

            $editing = $questions->firstWhere(
                'id', (int) $request->input('edit')
            );

            abort_unless($editing, 404);
        }

        return view('soal.index', compact(
            'quizzes', 'questions', 'editing'
        ));
    }

    public function store(
        Request $request,
        QuestionController $api
    ) {
        abort_unless(
            in_array($request->user()->role, ['admin', 'institusi'], true),
            403
        );

        $request->validate([
            'quiz_id' => 'required|integer|exists:quizzes,id',
        ]);

        $api->store(
            $request,
            (int) $request->input('quiz_id')
        );

        return redirect()->route('soal.index')
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        int $id,
        QuestionController $api
    ) {
        abort_unless(
            in_array($request->user()->role, ['admin', 'institusi'], true),
            403
        );

        $api->updateForInstitution($request, $id);

        return redirect()->route('soal.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(
        Request $request,
        int $id,
        QuestionController $api
    ) {
        abort_unless(
            in_array($request->user()->role, ['admin', 'institusi'], true),
            403
        );

        try {
            $api->destroyForInstitution($request, $id);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            if ($e->getStatusCode() === 409) {
                return redirect()->route('soal.index')
                    ->withErrors([
                        'delete' => $e->getMessage(),
                    ]);
            }
        
            throw $e;
        }
        
        return redirect()->route('soal.index')
            ->with('success', 'Soal berhasil dihapus.');
    }
}
