<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    * { font-family: DejaVu Sans, sans-serif; }
    body { margin: 0; color: #1c2230; font-size: 11px; }
    .bar { height: 8px; background: #0e8f86; }
    .head { padding: 26px 34px 18px; border-bottom: 2px solid #0e8f86; }
    .brand { color: #0e8f86; font-size: 11px; letter-spacing: 3px; font-weight: bold; }
    h1 { font-size: 24px; margin: 6px 0 2px; }
    .sub { color: #6b7280; font-size: 11px; }
    .stats { width: 100%; margin: 16px 34px; border-collapse: collapse; }
    .stats td { width: 33%; padding: 12px 16px; border: 1px solid #e3e7ec; }
    .stats .k { color: #6b7280; font-size: 9px; text-transform: uppercase; letter-spacing: 1px; }
    .stats .v { font-size: 26px; font-weight: bold; color: #0e8f86; }
    table.rows { width: calc(100% - 68px); margin: 8px 34px; border-collapse: collapse; }
    table.rows th { text-align: left; background: #f0f7f6; color: #4b5563; font-size: 9px; text-transform: uppercase; letter-spacing: 0.6px; padding: 9px 10px; border-bottom: 1px solid #cfd9d7; }
    table.rows td { padding: 9px 10px; border-bottom: 1px solid #eef1f4; font-size: 10.5px; }
    .pass { color: #16a34a; font-weight: bold; }
    .fail { color: #e5484d; font-weight: bold; }
    .foot { position: fixed; bottom: 18px; left: 34px; right: 34px; color: #9aa3ad; font-size: 9px; border-top: 1px solid #e3e7ec; padding-top: 6px; }
  </style>
</head>
<body>
  <div class="bar"></div>
  <div class="head">
    <div class="brand">QUIZGEN HR PRO</div>
    <h1>Assessment Results Report</h1>
    <div class="sub">{{ $quizTitle }} &middot; generated {{ $date }}</div>
  </div>

  <table class="stats">
    <tr>
      <td><div class="k">Completed attempts</div><div class="v">{{ $stats['count'] }}</div></td>
      <td><div class="k">Average score</div><div class="v">{{ $stats['avg'] }}%</div></td>
      <td><div class="k">Passed</div><div class="v">{{ $stats['pass'] }} / {{ $stats['count'] }}</div></td>
    </tr>
  </table>

  <table class="rows">
    <thead>
      <tr><th>Employee</th><th>Department</th><th>Quiz</th><th>Score</th><th>Result</th><th>Date</th></tr>
    </thead>
    <tbody>
      @forelse ($rows as $a)
        <tr>
          <td>{{ $a->user->name }}</td>
          <td>{{ $a->user->department ?: '—' }}</td>
          <td>{{ $a->quiz->title }}</td>
          <td>{{ $a->score }}% ({{ $a->correct_count }}/{{ $a->total }})</td>
          <td class="{{ $a->passed ? 'pass' : 'fail' }}">{{ $a->passed ? 'PASS' : 'FAIL' }}</td>
          <td>{{ optional($a->completed_at)->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:#9aa3ad;padding:24px">No completed attempts to report.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="foot">QuizGen HR Pro — confidential assessment report. Pass threshold varies per quiz.</div>
</body>
</html>
