<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    /** Admin assigns a quiz to one or more employees. */
    public function assign(Request $request, Quiz $quiz)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $ids = $request->validate(['user_ids' => 'required|array'])['user_ids'];
        foreach ($ids as $uid) {
            Attempt::firstOrCreate(
                ['quiz_id' => $quiz->id, 'user_id' => $uid],
                ['status' => 'assigned', 'total' => $quiz->questions()->count()],
            );
        }
        return ['ok' => true, 'assigned' => count($ids)];
    }

    /** Employee — my assigned + completed quizzes. */
    public function mine(Request $request)
    {
        return Attempt::where('user_id', $request->user()->id)->with('quiz')->orderByDesc('created_at')->get()->map(fn ($a) => [
            'id' => $a->id, 'status' => $a->status, 'score' => $a->score, 'passed' => $a->passed,
            'completed_at' => $a->completed_at,
            'quiz' => [
                'id' => $a->quiz->id, 'title' => $a->quiz->title, 'category' => $a->quiz->category,
                'pass_score' => $a->quiz->pass_score, 'time_limit' => $a->quiz->time_limit,
                'questions' => $a->quiz->questions()->count(),
            ],
        ]);
    }

    /** Get a quiz to take — questions without the answer key. */
    public function take(Request $request, Quiz $quiz)
    {
        $user = $request->user();
        Attempt::firstOrCreate(
            ['quiz_id' => $quiz->id, 'user_id' => $user->id],
            ['status' => 'assigned', 'total' => $quiz->questions()->count()],
        );
        return [
            'quiz' => [
                'id' => $quiz->id, 'title' => $quiz->title, 'description' => $quiz->description,
                'category' => $quiz->category, 'time_limit' => $quiz->time_limit, 'pass_score' => $quiz->pass_score,
            ],
            'questions' => $quiz->questions->map(fn ($q) => [
                'id' => $q->id, 'type' => $q->type, 'prompt' => $q->prompt, 'options' => $q->options, 'points' => $q->points,
            ]),
        ];
    }

    /** Submit answers and auto-grade. */
    public function submit(Request $request, Quiz $quiz)
    {
        $user = $request->user();
        $answers = $request->validate(['answers' => 'required|array'])['answers'];
        $attempt = Attempt::firstOrCreate(['quiz_id' => $quiz->id, 'user_id' => $user->id], ['status' => 'assigned']);
        $attempt->answers()->delete();

        $questions = $quiz->questions;
        $totalPoints = 0;
        $earned = 0;
        $correct = 0;
        $byId = collect($answers)->keyBy('question_id');

        foreach ($questions as $q) {
            $totalPoints += $q->points;
            $a = $byId->get($q->id, []);
            $sel = $a['selected_index'] ?? null;
            $txt = trim($a['answer_text'] ?? '');
            if ($q->type === 'multiple') {
                $isCorrect = $sel !== null && (int) $sel === (int) $q->correct_index;
            } else {
                $isCorrect = $q->correct_text !== '' && str_contains(mb_strtolower($txt), mb_strtolower($q->correct_text));
            }
            if ($isCorrect) {
                $correct++;
                $earned += $q->points;
            }
            $attempt->answers()->create([
                'question_id' => $q->id, 'selected_index' => $sel, 'answer_text' => $txt ?: null,
                'is_correct' => $isCorrect, 'points_awarded' => $isCorrect ? $q->points : 0,
            ]);
        }

        $score = $totalPoints ? (int) round($earned / $totalPoints * 100) : 0;
        $attempt->update([
            'status' => 'completed', 'score' => $score, 'correct_count' => $correct,
            'total' => $questions->count(), 'passed' => $score >= $quiz->pass_score, 'completed_at' => now(),
        ]);
        return ['score' => $score, 'passed' => $attempt->passed, 'correct' => $correct, 'total' => $questions->count(), 'pass_score' => $quiz->pass_score];
    }

    /** Admin — result report rows. */
    public function results(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $query = Attempt::where('status', 'completed')->with(['user', 'quiz'])->orderByDesc('completed_at');
        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->quiz_id);
        }
        return $query->get()->map(fn ($a) => [
            'id' => $a->id, 'score' => $a->score, 'passed' => $a->passed, 'correct_count' => $a->correct_count,
            'total' => $a->total, 'completed_at' => $a->completed_at,
            'user' => ['name' => $a->user->name, 'department' => $a->user->department],
            'quiz' => ['title' => $a->quiz->title, 'category' => $a->quiz->category, 'pass_score' => $a->quiz->pass_score],
        ]);
    }
}
