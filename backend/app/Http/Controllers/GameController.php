<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    private const LIMIT_MS = 10000;

    private function student(string $token): object
    {
        return DB::table('students')->where('token', $token)->firstOrFail();
    }

    public function home(string $token): array
    {
        $student = $this->student($token);
        $score = $this->history($student->id)->where('outcome', 'correct')->count();

        return ['nickname' => $student->nickname, 'score' => $score, 'progress' => $this->progress($student->id)];
    }

    private function history(int $studentId)
    {
        return DB::table('attempts')->join('rounds', 'rounds.id', '=', 'attempts.round_id')
            ->where('rounds.student_id', $studentId);
    }

    private const STAGES = [[2, 3], [4, 5], [6, 7], [8, 9]];

    private function progress(int $studentId): array
    {
        $history = $this->history($studentId)->whereNotNull('outcome')
            ->orderByDesc('attempts.id')->get(['factor', 'multiplier', 'outcome'])
            ->groupBy(fn ($a) => "$a->factor:$a->multiplier");
        $stages = [];
        foreach (self::STAGES as $index => $factors) {
            $mastered = 0;
            foreach ($factors as $factor) {
                foreach (range(1, 9) as $multiplier) {
                    $last = $history->get("$factor:$multiplier", collect())->take(2)->pluck('outcome');
                    if ($last->count() === 2 && $last->every(fn ($o) => $o === 'correct')) {
                        $mastered++;
                    }
                }
            }
            $stages[] = ['level' => $index + 1, 'factors' => $factors, 'mastered' => $mastered, 'total' => count($factors) * 9];
        }
        $current = collect($stages)->first(fn ($s) => $s['mastered'] < $s['total']);
        return ['stages' => $stages, 'level' => $current['level'] ?? count(self::STAGES), 'complete' => !$current];
    }

    public function start(string $token): array
    {
        return DB::transaction(function () use ($token) {
            $student = DB::table('students')->where('token', $token)->lockForUpdate()->firstOrFail();
            DB::table('rounds')->where('student_id', $student->id)->whereNull('ended_at')->update(['ended_at' => now()]);
            $history = $this->history($student->id)->whereNotNull('outcome')
                ->orderByDesc('attempts.id')->get(['factor', 'multiplier', 'outcome'])->groupBy(fn ($a) => "$a->factor:$a->multiplier");

            $review = $fresh = $practiced = [];
            $progress = $this->progress($student->id);
            foreach (self::STAGES[$progress['level'] - 1] as $factor) {
                foreach (range(1, 9) as $multiplier) {
                    $previous = $history->get("$factor:$multiplier", collect())->pluck('outcome');
                    $needsReview = $previous->take(2)->contains(fn ($outcome) => $outcome !== 'correct');
                    if (!$progress['complete'] && $previous->take(2)->count() === 2 && !$needsReview) {
                        continue;
                    }
                    $question = compact('factor', 'multiplier') + ['review' => $needsReview];
                    if ($needsReview) {
                        $review[] = $question;
                    } elseif ($previous->isEmpty()) {
                        $fresh[] = $question;
                    } else {
                        $practiced[] = $question;
                    }
                }
            }
            shuffle($review);
            shuffle($fresh);
            shuffle($practiced);
            $id = DB::table('rounds')->insertGetId(['student_id' => $student->id, 'started_at' => now()]);
            foreach (array_merge($review, $fresh, $practiced) as $index => $question) {
                DB::table('attempts')->insert($question + ['round_id' => $id, 'position' => $index + 1]);
            }

            return ['round' => $id, 'level' => $progress['level'], 'total' => count($review) + count($fresh) + count($practiced)];
        });
    }

    private function withRound(Request $request, string $token, callable $action): array
    {
        $data = $request->validate(['round' => 'required|integer|min:1']);
        $student = $this->student($token);

        return DB::transaction(function () use ($student, $data, $action) {
            // Keep lock order consistent with creation, including two tabs on the same phone.
            DB::table('students')->where('id', $student->id)->lockForUpdate()->firstOrFail();
            $round = DB::table('rounds')->where('student_id', $student->id)
                ->where('id', $data['round'])->lockForUpdate()->firstOrFail();

            return $action($round, $student);
        });
    }

    private function elapsed(object $attempt): int
    {
        return max(0, (int) CarbonImmutable::parse($attempt->shown_at)->diffInMilliseconds(now()));
    }

    public function next(Request $request, string $token): array
    {
        return $this->withRound($request, $token, function ($round, $student) {
            if ($round->ended_at) {
                return ['finished' => true, 'progress' => $this->progress($student->id)];
            }
            $pending = DB::table('attempts')->where('round_id', $round->id)->whereNull('outcome')->orderBy('position');
            $attempt = $pending->first();
            if ($attempt && $attempt->shown_at && $this->elapsed($attempt) >= self::LIMIT_MS) {
                DB::table('attempts')->where('id', $attempt->id)->update(['outcome' => 'timeout', 'elapsed_ms' => self::LIMIT_MS]);
                $attempt = $pending->first();
            }
            if (!$attempt) {
                DB::table('rounds')->where('id', $round->id)->update(['ended_at' => now()]);
                return ['finished' => true, 'progress' => $this->progress($student->id)];
            }
            if (!$attempt->shown_at) {
                $attempt->shown_at = now()->format('Y-m-d H:i:s.v');
                DB::table('attempts')->where('id', $attempt->id)->update(['shown_at' => $attempt->shown_at]);
            }

            return [
                'id' => $attempt->id, 'factor' => $attempt->factor, 'multiplier' => $attempt->multiplier,
                'position' => $attempt->position, 'remaining_ms' => max(0, self::LIMIT_MS - $this->elapsed($attempt)),
            ];
        });
    }

    public function answer(Request $request, string $token): array
    {
        $data = $request->validate(['question' => 'required|integer|min:1', 'answer' => 'present|nullable|integer|between:0,99']);

        return $this->withRound($request, $token, function ($round, $student) use ($data) {
            $attempt = DB::table('attempts')->where('round_id', $round->id)->whereNotNull('shown_at')->where('id', $data['question'])->firstOrFail();
            $product = $attempt->factor * $attempt->multiplier;
            if ($attempt->outcome === null) {
                abort_if($round->ended_at, 409);
                $elapsed = $this->elapsed($attempt);
                abort_if($data['answer'] === null && $elapsed < self::LIMIT_MS, 409);
                $attempt->outcome = $elapsed >= self::LIMIT_MS ? 'timeout' : ((int) $data['answer'] === $product ? 'correct' : 'wrong');
                DB::table('attempts')->where('id', $attempt->id)->update([
                    'outcome' => $attempt->outcome,
                    'answer' => $attempt->outcome === 'timeout' ? null : $data['answer'],
                    'elapsed_ms' => min(self::LIMIT_MS, $elapsed),
                ]);
            }
            $previous = $this->history($student->id)->where('rounds.id', '!=', $round->id)
                ->where('factor', $attempt->factor)->where('multiplier', $attempt->multiplier)
                ->whereNotNull('outcome')->orderByDesc('attempts.id')->value('outcome');

            return [
                'outcome' => $attempt->outcome, 'product' => $product,
                'improved' => $attempt->outcome === 'correct' && in_array($previous, ['wrong', 'timeout'], true),
                'score' => $this->history($student->id)->where('outcome', 'correct')->count(),
            ];
        });
    }

    public function stop(Request $request, string $token): array
    {
        return $this->withRound($request, $token, function ($round) {
            DB::table('rounds')->where('id', $round->id)->whereNull('ended_at')->update(['ended_at' => now()]);
            return ['finished' => true];
        });
    }
}
