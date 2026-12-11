<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class GameScores
{
    private static function result(int $correct, int $total, int $points, ?int $minimum = 5): array
    {
        $percent = $total ? (int) round(100 * $correct / $total) : null;
        return compact('correct', 'total', 'points', 'percent') + [
            'status' => $minimum === null ? 'progress' : ($total < $minimum ? 'insufficient' : ($percent >= 85 ? 'strong' : ($percent >= 65 ? 'learning' : 'practice'))),
        ];
    }

    public static function forStudents($students, int $teacher): array
    {
        $ids = collect($students)->pluck('id');
        $multiplication = DB::table('attempts')->join('rounds', 'rounds.id', '=', 'attempts.round_id')
            ->whereIn('student_id', $ids)->whereNotNull('outcome')
            ->selectRaw("student_id, COUNT(*) AS total, SUM(CASE WHEN outcome = 'correct' THEN 1 ELSE 0 END) AS correct")
            ->groupBy('student_id')->get()->keyBy('student_id');
        $lab = DB::table('lab_events')->join('lab_questions', 'lab_questions.id', '=', 'lab_events.lab_question_id')
            ->whereIn('student_id', $ids)
            ->selectRaw("student_id, skill, COUNT(*) AS total, SUM(CASE WHEN outcome = 'correct' THEN 1 ELSE 0 END) AS correct")
            ->groupBy('student_id', 'skill')->get()->groupBy('student_id');
        $quizzes = DB::table('quiz_answers')->join('quiz_runs', 'quiz_runs.id', '=', 'quiz_answers.quiz_run_id')
            ->whereIn('student_id', $ids)
            ->selectRaw('student_id, game, COUNT(*) AS total, SUM(CASE WHEN correct = 1 THEN 1 ELSE 0 END) AS correct')
            ->groupBy('student_id', 'game')->get()->groupBy('student_id');
        $maps = DB::table('map_runs')->join('map_levels', 'map_levels.id', '=', 'map_runs.map_level_id')
            ->whereIn('student_id', $ids)->where('map_levels.teacher_id', $teacher)->whereNotNull('elapsed_ms')
            ->selectRaw('student_id, COUNT(DISTINCT map_level_id) AS visited, SUM(points) AS points, COUNT(*) AS runs')
            ->groupBy('student_id')->get()->keyBy('student_id');
        $destinations = DB::table('map_levels')->where('teacher_id', $teacher)->count();
        $out = [];
        foreach ($students as $student) {
            $m = $multiplication->get($student->id);
            $l = $lab->get($student->id, collect());
            $q = $quizzes->get($student->id, collect())->keyBy('game');
            $map = $maps->get($student->id);
            $games = [];
            $games['multiplication'] = self::result((int) ($m->correct ?? 0), (int) ($m->total ?? 0), (int) ($m->correct ?? 0));
            foreach (['fractions', 'division', 'area'] as $name) {
                $items = $l->filter(fn ($row) => $name === 'area' ? str_starts_with($row->skill, 'area') : ($name === 'fractions' ? $row->skill !== 'division' && !str_starts_with($row->skill, 'area') : $row->skill === $name));
                $correct = (int) $items->sum('correct');
                $games[$name] = self::result($correct, (int) $items->sum('total'), $correct);
            }
            foreach (['prediction','energy','electricity','punctuation'] as $name) {
                $row = $q->get($name);
                $correct = (int) ($row->correct ?? 0);
                $games[$name] = self::result($correct, (int) ($row->total ?? 0), $correct);
            }
            $games['map'] = self::result((int) ($map->visited ?? 0), $destinations, (int) ($map->points ?? 0), null) + ['runs' => (int) ($map->runs ?? 0)];
            $subjects = [];
            foreach (['math' => ['multiplication','fractions','division','area'], 'science' => ['prediction','energy','electricity'], 'literature' => ['punctuation']] as $subject => $keys) {
                $items = collect($keys)->map(fn ($key) => $games[$key]);
                $subjects[$subject] = self::result((int) $items->sum('correct'), (int) $items->sum('total'), (int) $items->sum('points'));
            }
            $subjects['map'] = $games['map'];
            $out[] = ['id' => $student->id, 'first_name' => $student->first_name, 'last_name' => $student->last_name, 'nickname' => $student->nickname,
                'points' => (int) collect($games)->sum('points'), 'subjects' => $subjects, 'games' => $games];
        }
        return $out;
    }

    public static function total(object $student): int
    {
        return self::forStudents([$student], $student->teacher_id)[0]['points'];
    }
}
