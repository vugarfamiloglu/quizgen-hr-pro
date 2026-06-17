<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->role === 'admin' ? $this->admin() : $this->employee($request->user()->id);
    }

    private function admin(): array
    {
        $count = Attempt::where('status', 'completed')->count();
        $avg = (int) round(Attempt::where('status', 'completed')->avg('score') ?? 0);
        $passed = Attempt::where('status', 'completed')->where('passed', true)->count();

        $perQuiz = Quiz::orderByDesc('created_at')->take(8)->get()->map(fn ($q) => [
            'title' => $q->title,
            'avg' => (int) round($q->attempts()->where('status', 'completed')->avg('score') ?? 0),
            'attempts' => $q->attempts()->where('status', 'completed')->count(),
        ])->filter(fn ($r) => $r['attempts'] > 0)->values();

        $buckets = ['0–49' => 0, '50–69' => 0, '70–89' => 0, '90–100' => 0];
        foreach (Attempt::where('status', 'completed')->pluck('score') as $s) {
            if ($s < 50) $buckets['0–49']++;
            elseif ($s < 70) $buckets['50–69']++;
            elseif ($s < 90) $buckets['70–89']++;
            else $buckets['90–100']++;
        }

        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->startOfMonth()->subMonths($i);
            $trend[] = ['label' => $m->format('M'), 'count' => Attempt::where('status', 'completed')->whereBetween('completed_at', [$m, (clone $m)->addMonth()])->count()];
        }

        $recent = Attempt::where('status', 'completed')->with(['user', 'quiz'])->orderByDesc('completed_at')->limit(6)->get()->map(fn ($a) => [
            'name' => $a->user->name, 'quiz' => $a->quiz->title, 'score' => $a->score, 'passed' => $a->passed, 'completed_at' => $a->completed_at,
        ]);

        return [
            'role' => 'admin',
            'quizzes' => Quiz::count(),
            'employees' => User::where('role', 'employee')->count(),
            'attempts' => $count,
            'avg' => $avg,
            'passRate' => $count ? (int) round($passed / $count * 100) : 0,
            'perQuiz' => $perQuiz,
            'distribution' => collect($buckets)->map(fn ($v, $k) => ['label' => $k, 'count' => $v])->values(),
            'trend' => $trend,
            'recent' => $recent,
        ];
    }

    private function employee(int $uid): array
    {
        $base = fn () => Attempt::where('user_id', $uid);
        return [
            'role' => 'employee',
            'assigned' => $base()->count(),
            'completed' => $base()->where('status', 'completed')->count(),
            'pending' => $base()->where('status', 'assigned')->count(),
            'avg' => (int) round($base()->where('status', 'completed')->avg('score') ?? 0),
            'passed' => $base()->where('passed', true)->count(),
        ];
    }
}
