<?php

namespace Database\Seeders;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'HR Admin', 'email' => 'admin@quizgen.test', 'password' => Hash::make('Quiz1234!'),
            'role' => 'admin', 'department' => 'People',
        ]);

        $people = [
            ['Aysel Mammadova', 'aysel@quizgen.test', 'Engineering'],
            ['David Chen', 'david@quizgen.test', 'Engineering'],
            ['Lena Fischer', 'lena@quizgen.test', 'Finance'],
            ['Omar Farid', 'omar@quizgen.test', 'Operations'],
            ['Sara Quinn', 'sara@quizgen.test', 'Sales'],
            ['Nina Patel', 'nina@quizgen.test', 'Support'],
        ];
        $employees = collect($people)->map(fn ($p) => User::create([
            'name' => $p[0], 'email' => $p[1], 'password' => Hash::make('Quiz1234!'), 'role' => 'employee', 'department' => $p[2],
        ]));

        // [title, category, pass, time, questions[[type, prompt, options, correct_index, correct_text, points]]]
        $quizData = [
            ['Information Security Basics', 'Security', 70, 10, [
                ['multiple', 'What should you do with a suspicious email attachment?', ['Open it', 'Report it to IT', 'Forward it', 'Reply'], 1, '', 1],
                ['multiple', 'Which is the strongest password?', ['12345678', 'password', 'A long unique passphrase', 'qwerty'], 2, '', 1],
                ['multiple', 'MFA adds security by…', ['Hiding the password', 'Requiring a second factor', 'Speeding up login', 'Encrypting the screen'], 1, '', 1],
                ['text', 'Name the practice of tricking users into revealing credentials.', null, 0, 'phishing', 1],
            ]],
            ['Workplace Compliance', 'Compliance', 75, 12, [
                ['multiple', 'Personal data must be kept…', ['Forever', 'Only as long as necessary', 'For 10 years', 'Until requested'], 1, '', 1],
                ['multiple', 'A conflict of interest should be…', ['Hidden', 'Disclosed', 'Ignored', 'Encouraged'], 1, '', 1],
                ['text', 'What document outlines acceptable workplace behaviour? (three words)', null, 0, 'code of conduct', 1],
            ]],
            ['Customer Service Excellence', 'Sales', 70, 8, [
                ['multiple', 'The first step in handling a complaint is to…', ['Argue', 'Listen actively', 'Transfer the call', 'End the call'], 1, '', 1],
                ['multiple', 'Empathy means…', ['Agreeing always', 'Understanding the customer', 'Giving discounts', 'Talking more'], 1, '', 1],
                ['multiple', 'A good service follow-up is…', ['Never needed', 'Timely and helpful', 'Automated only', 'Optional'], 1, '', 1],
            ]],
            ['Leadership Fundamentals', 'Leadership', 70, 10, [
                ['multiple', 'Good feedback is…', ['Vague', 'Specific and timely', 'Only negative', 'Public always'], 1, '', 1],
                ['multiple', 'Delegation means…', ['Doing everything', 'Assigning ownership with support', 'Micromanaging', 'Ignoring tasks'], 1, '', 1],
                ['text', 'A regular manager–report check-in is called a… (number colon number)', null, 0, '1:1', 1],
            ]],
            ['Onboarding Essentials', 'Onboarding', 60, 6, [
                ['multiple', 'Where do you request software access?', ['Sticky note', 'The IT portal', 'DM the CEO', 'Nowhere'], 1, '', 1],
                ['multiple', 'Company values should guide…', ['Nothing', 'Daily decisions', 'Only HR', 'Lunch'], 1, '', 1],
            ]],
        ];

        $quizzes = collect($quizData)->map(function ($q) use ($admin) {
            $quiz = Quiz::create(['title' => $q[0], 'category' => $q[1], 'pass_score' => $q[2], 'time_limit' => $q[3], 'description' => 'Employee assessment for '.$q[1].'.', 'created_by' => $admin->id]);
            foreach ($q[4] as $i => $qq) {
                $quiz->questions()->create([
                    'type' => $qq[0], 'prompt' => $qq[1], 'options' => $qq[2], 'correct_index' => $qq[3],
                    'correct_text' => $qq[4], 'points' => $qq[5], 'position' => $i,
                ]);
            }
            return $quiz;
        });

        $employees->values()->each(function ($emp, $ei) use ($quizzes) {
            $picks = $quizzes->values()->filter(fn ($q, $qi) => ($qi + $ei) % 2 === 0 || $qi === $ei % $quizzes->count());
            $picks->values()->each(function ($quiz, $idx) use ($emp, $ei) {
                $complete = ($ei + $idx) % 3 !== 2;
                $total = $quiz->questions->count();
                $attempt = Attempt::create([
                    'quiz_id' => $quiz->id, 'user_id' => $emp->id,
                    'status' => $complete ? 'completed' : 'assigned', 'total' => $total,
                ]);
                if (! $complete) {
                    return;
                }
                $correct = min($total, max(1, (int) round($total * (0.55 + (($ei * 7 + $idx * 3) % 5) * 0.1))));
                $earned = 0;
                $points = 0;
                foreach ($quiz->questions as $qi => $q) {
                    $points += $q->points;
                    $ok = $qi < $correct;
                    if ($ok) {
                        $earned += $q->points;
                    }
                    $attempt->answers()->create([
                        'question_id' => $q->id,
                        'selected_index' => $q->type === 'multiple' ? ($ok ? $q->correct_index : ($q->correct_index + 1) % 4) : null,
                        'answer_text' => $q->type === 'text' ? ($ok ? $q->correct_text : 'n/a') : null,
                        'is_correct' => $ok, 'points_awarded' => $ok ? $q->points : 0,
                    ]);
                }
                $score = $points ? (int) round($earned / $points * 100) : 0;
                $when = now()->subDays((($ei + $idx) % 6) * 28 + 2);
                $attempt->update([
                    'score' => $score, 'correct_count' => $correct, 'passed' => $score >= $quiz->pass_score,
                    'completed_at' => $when, 'created_at' => $when,
                ]);
            });
        });
    }
}
