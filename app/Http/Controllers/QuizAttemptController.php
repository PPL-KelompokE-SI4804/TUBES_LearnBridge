<?php
namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    private function accessible(Request $request, int $id): Quiz
    {
        $quiz = Quiz::with('material', 'questions')->findOrFail($id);
        abort_unless($request->user()->role === 'pelajar' && $quiz->status === 'active' && $quiz->material?->canBeViewedBy($request->user()), 403);
        return $quiz;
    }
    private function key(Request $request, int $id): string
    {
        return 'learner_quiz_'.$request->user()->id.'_'.$id;
    }
    private function countAttempts(Request $request, int $id): int
    {
        return DB::table('quiz_attempts')->where('quiz_id', $id)->where('user_id', $request->user()->id)->count();
    }
    private function fingerprint(Quiz $quiz): string
    {
        return hash('sha256', json_encode([$quiz->duration_minutes, $quiz->questions->map->getAttributes()->all()]));
    }
    public function start(Request $request, int $id)
    {
        $quiz = $this->accessible($request, $id);
        if ($quiz->questions->isEmpty() || ($quiz->attempt_limit !== null && $this->countAttempts($request, $id) >= $quiz->attempt_limit)) {
            return redirect()->route('kuis.show', $id)->withErrors(['quiz'=>'Kuis belum tersedia atau batas percobaan tercapai.']);
        }
        $key = $this->key($request, $id);
        if (!$request->session()->has($key)) {
            $request->session()->put($key, ['deadline'=>$quiz->duration_minutes ? now()->timestamp + 60*$quiz->duration_minutes : null, 'fingerprint'=>$this->fingerprint($quiz)]);
        }
        return redirect()->route('kuis.work', $id);
    }
    public function work(Request $request, int $id)
    {
        $quiz = $this->accessible($request, $id);
        $state = $request->session()->get($this->key($request, $id));
        if (!$state) return redirect()->route('kuis.show', $id);
        return view('kuis.work', compact('quiz', 'state'));
    }
    public function submit(Request $request, int $id)
    {
        $quiz = $this->accessible($request, $id);
        $key = $this->key($request, $id);
        $state = $request->session()->get($key);
        if (!$state) return redirect()->route('kuis.show', $id)->withErrors(['quiz'=>'Mulai kuis terlebih dahulu.']);
        $answers = $request->validate(['answers'=>'sometimes|array','answers.*'=>'integer|min:0'])['answers'] ?? [];
        $result = DB::transaction(function () use ($request, $id, $state, $answers) {
            DB::table('quizzes')->where('id', $id)->lockForUpdate()->first();
            $quiz = $this->accessible($request, $id);
            if ($quiz->attempt_limit !== null && $this->countAttempts($request, $id) >= $quiz->attempt_limit) return null;
            if ($quiz->questions->isEmpty() || $state['fingerprint'] !== $this->fingerprint($quiz)) return null;
            $expired = $state['deadline'] !== null && now()->timestamp > $state['deadline'] + 3;
            $saved = []; $earned = 0; $total = 0;
            foreach ($quiz->questions as $q) {
                $total += $q->points;
                if (!$expired && isset($answers[$q->id]) && array_key_exists((int)$answers[$q->id], $q->options)) {
                    $saved[$q->id] = (int)$answers[$q->id];
                    if ($saved[$q->id] === $q->correct_option) $earned += $q->points;
                }
            }
            $score = (int)round(100*$earned/max(1,$total));
            DB::table('quiz_attempts')->insert(['quiz_id'=>$id,'user_id'=>$request->user()->id,'score'=>$score,'answers'=>json_encode($saved),'submitted_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
            return ['score'=>$score,'expired'=>$expired];
        });
        $request->session()->forget($key);
        if ($result === null) return redirect()->route('kuis.show', $id)->withErrors(['quiz'=>'Kuis berubah atau batas percobaan tercapai.']);
        return redirect()->route('kuis.show', $id)->with('success', ($result['expired'] ? 'Waktu habis; jawaban terlambat tidak dinilai. ' : 'Kuis berhasil dikumpulkan. ').'Nilai Anda: '.$result['score']);
    }
}
