<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function adminOnly(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index()
    {
        return Quiz::withCount(['questions', 'attempts'])->orderByDesc('created_at')->get()->map(fn ($q) => [
            'id' => $q->id, 'title' => $q->title, 'description' => $q->description, 'category' => $q->category,
            'time_limit' => $q->time_limit, 'pass_score' => $q->pass_score, 'status' => $q->status,
            'questions_count' => $q->questions_count, 'attempts_count' => $q->attempts_count,
            'avg' => (int) round($q->attempts()->where('status', 'completed')->avg('score') ?? 0),
        ]);
    }

    public function show(Quiz $quiz)
    {
        return ['quiz' => $quiz, 'questions' => $quiz->questions];
    }

    public function store(Request $request)
    {
        $this->adminOnly($request);
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'time_limit' => 'integer|min:0',
            'pass_score' => 'integer|min:0|max:100',
        ]);
        return Quiz::create([...$data, 'description' => $data['description'] ?? '', 'created_by' => $request->user()->id]);
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->adminOnly($request);
        $quiz->update($request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'time_limit' => 'integer|min:0',
            'pass_score' => 'integer|min:0|max:100',
            'status' => 'required|in:draft,published',
        ]));
        return ['ok' => true];
    }

    public function destroy(Request $request, Quiz $quiz)
    {
        $this->adminOnly($request);
        foreach ($quiz->attempts as $a) {
            $a->answers()->delete();
        }
        $quiz->attempts()->delete();
        $quiz->questions()->delete();
        $quiz->delete();
        return ['ok' => true];
    }

    public function addQuestion(Request $request, Quiz $quiz)
    {
        $this->adminOnly($request);
        $data = $request->validate([
            'type' => 'required|in:multiple,text',
            'prompt' => 'required|string',
            'options' => 'nullable|array',
            'correct_index' => 'nullable|integer',
            'correct_text' => 'nullable|string',
            'points' => 'integer|min:1',
        ]);
        return $quiz->questions()->create([
            'type' => $data['type'],
            'prompt' => $data['prompt'],
            'options' => $data['type'] === 'multiple' ? array_values($data['options'] ?? []) : null,
            'correct_index' => $data['correct_index'] ?? 0,
            'correct_text' => $data['correct_text'] ?? '',
            'points' => $data['points'] ?? 1,
            'position' => $quiz->questions()->count(),
        ]);
    }

    public function deleteQuestion(Request $request, Question $question)
    {
        $this->adminOnly($request);
        $question->delete();
        return ['ok' => true];
    }
}
