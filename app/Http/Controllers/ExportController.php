<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function results(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $query = Attempt::where('status', 'completed')->with(['user', 'quiz'])->orderByDesc('completed_at');
        $quizTitle = 'All quizzes';
        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->quiz_id);
            $quizTitle = Quiz::find($request->quiz_id)?->title ?? $quizTitle;
        }
        $rows = $query->get();
        $stats = [
            'count' => $rows->count(),
            'avg' => (int) round($rows->avg('score') ?? 0),
            'pass' => $rows->where('passed', true)->count(),
        ];

        $pdf = Pdf::loadView('reports.results', [
            'rows' => $rows, 'quizTitle' => $quizTitle, 'stats' => $stats, 'date' => now()->format('d M Y'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('quiz-results-report.pdf');
    }
}
