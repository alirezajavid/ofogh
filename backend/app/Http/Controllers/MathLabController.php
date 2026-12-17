<?php

namespace App\Http\Controllers;

use App\Services\GameAccess;
use App\Services\MathLab;
use App\Services\LongDivision;
use App\Services\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MathLabController extends Controller
{
    private function student(string $token)
    {
        return DB::table('students')->where('token', $token);
    }

    private function workshopLevels(int $studentId): array
    {
        $levels = Workshop::LEVELS;
        $helped = DB::table('lab_questions')->where('student_id', $studentId)
            ->whereIn('skill', array_keys(Workshop::SKILLS))->whereNotNull('completed_at')
            ->where('review', false)->where('had_help', true)->distinct()->pluck('skill');
        foreach ($helped as $skill) {
            $levels[GameAccess::labGame($skill)][$skill] += 2;
        }
        return $levels;
    }

    public function home(string $token): array
    {
        $student = $this->student($token)->firstOrFail();
        $progress = DB::table('lab_questions')->where('student_id', $student->id)
            ->whereNotNull('completed_at')->selectRaw('skill, COUNT(*) AS completed')
            ->groupBy('skill')->pluck('completed', 'skill');
        return ['first_name' => $student->first_name, 'nickname' => $student->nickname, 'skills' => MathLab::SKILLS, 'progress' => $progress, 'columnLevels' => MathLab::COLUMN_LEVELS, 'workshops' => $this->workshopLevels($student->id)];
    }

    private function currentStep(array $step): array
    {
        return $step['key'] === 'area_part' && $step['kind'] === 'number'
            ? MathLab::areaPart($step) : $step;
    }

    private function state(object $question): array
    {
        $problem = json_decode($question->problem, true, 512, JSON_THROW_ON_ERROR);
        $index = (int) $question->stage;
        $finished = $question->completed_at !== null;
        $step = $finished ? null : $this->currentStep($problem['stages'][$index]);
        if ($step) {
            unset($step['expected'], $step['hint'], $step['exact']);
        }
        return [
            'id' => $question->id, 'skill' => $question->skill, 'expression' => ($step['key'] ?? null) === 'divisor' ? '' : $problem['expression'],
            'solution' => $finished ? ($problem['solution'] ?? null) : null,
            'index' => $index, 'total' => count($problem['stages']), 'step' => $step,
            'finished' => $finished, 'review' => (bool) $question->review,
            'improved' => $finished && $question->review && !$question->had_help,
        ];
    }

    public function start(Request $request, string $token): array
    {
        $data = $request->validate(['skill' => ['required', Rule::in(array_keys(MathLab::SKILLS))]]);
        return DB::transaction(function () use ($token, $data) {
            $student = $this->student($token)->lockForUpdate()->firstOrFail();
            $query = DB::table('lab_questions')->where('student_id', $student->id)->where('skill', $data['skill']);
            $game = GameAccess::labGame($data['skill']);
            GameAccess::check($student->teacher_id, $game);
            $levels = isset(MathLab::COLUMN_LEVELS[$data['skill']]) ? MathLab::COLUMN_LEVELS : MathLab::AREA_LEVELS;
            if (isset(Workshop::LEVELS[$game])) $levels = $this->workshopLevels($student->id)[$game];
            $limit = $levels[$data['skill']] ?? null;
            if ($limit !== null) {
                foreach ($levels as $skill => $required) {
                    if ($skill === $data['skill']) break;
                    abort_if(DB::table('lab_questions')->where('student_id', $student->id)
                        ->where('skill', $skill)->whereNotNull('completed_at')->count() < $required, 422, 'اول مرحله قبلی را کامل کن.');
                }
                if ((clone $query)->whereNotNull('completed_at')->count() >= $limit) {
                    return $this->state((clone $query)->whereNotNull('completed_at')->latest('id')->first());
                }
            }
            $active = (clone $query)->whereNull('completed_at')->latest('id')->first();
            if ($active) {
                return $this->state($active);
            }

            // Alternate fresh problems with the latest unresolved difficulty for a problem.
            $last = (clone $query)->whereNotNull('completed_at')->latest('id')->first();
            $review = null;
            if ($limit === null && $last && !$last->review) {
                $latestIds = (clone $query)->whereNotNull('completed_at')->selectRaw('MAX(id) AS id')->groupBy('problem_key');
                $review = DB::table('lab_questions')->whereIn('id', $latestIds)->where('had_help', true)->oldest('id')->first();
            }
            if (isset(Workshop::LEVELS[$game])) {
                $base = Workshop::LEVELS[$game][$data['skill']];
                $position = (clone $query)->whereNotNull('completed_at')->count();
                if ($position >= $base) {
                    // Prioritize difficult questions, then a different exercise in the same skill.
                    $review = (clone $query)->where('review', false)->whereNotNull('completed_at')
                        ->orderByDesc('had_help')->orderBy('id')->offset($position - $base)->firstOrFail();
                    $generated = null;
                } else {
                    $generated = Workshop::generate($data['skill'], $position);
                }
            } elseif ($data['skill'] === 'column_6') {
                $position = (clone $query)->whereNotNull('completed_at')->count();
                [$n, $d] = LongDivision::PRACTICE[$position];
                $generated = LongDivision::problem($n, $d, false, true);
            } elseif ($limit !== null) {
                $previous = (clone $query)->pluck('problem')->map(fn ($json) => json_decode($json, true)['expression'])->all();
                do {
                    $generated = MathLab::generate($data['skill']);
                } while (in_array($generated['expression'], $previous, true));
            } else {
                $generated = MathLab::generate($data['skill']);
            }
            $problem = $review ? $review->problem : json_encode($generated, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $id = DB::table('lab_questions')->insertGetId([
                'student_id' => $student->id, 'skill' => $data['skill'], 'problem' => $problem,
                'problem_key' => $review ? $review->problem_key : hash('sha256', $problem),
                'review' => (bool) $review, 'created_at' => now(), 'updated_at' => now(),
            ]);
            return $this->state(DB::table('lab_questions')->find($id));
        });
    }

    private function act(Request $request, string $token, bool $hint): array
    {
        $rules = ['id' => 'required|integer|min:1', 'index' => 'required|integer|min:0'];
        if (!$hint) {
            $rules += ['answer' => 'present|array|max:24', 'answer.*' => 'integer|between:0,100000'];
        }
        $data = $request->validate($rules);
        return DB::transaction(function () use ($token, $data, $hint) {
            $student = $this->student($token)->lockForUpdate()->firstOrFail();
            $query = DB::table('lab_questions')->where('student_id', $student->id)->where('id', $data['id']);
            $q = (clone $query)->lockForUpdate()->firstOrFail();
            GameAccess::check($student->teacher_id, GameAccess::labGame($q->skill));
            if ($q->completed_at || (int) $q->stage !== (int) $data['index']) {
                return $this->state($q) + ['feedback' => 'resume'];
            }
            $problem = json_decode($q->problem, true, 512, JSON_THROW_ON_ERROR);
            $step = $this->currentStep($problem['stages'][$q->stage]);
            $answer = $hint ? null : array_map('intval', $data['answer']);
            $correct = !$hint && MathLab::correct($step, $answer);
            $outcome = $hint ? 'hint' : ($correct ? 'correct' : 'wrong');
            DB::table('lab_events')->insert([
                'lab_question_id' => $q->id, 'stage' => $q->stage, 'stage_key' => $step['key'],
                'outcome' => $outcome, 'answer' => $hint ? null : json_encode($answer, JSON_THROW_ON_ERROR),
                'created_at' => now(),
            ]);
            $update = ['updated_at' => now()];
            if ($correct) {
                $update['stage'] = $q->stage + 1;
                if ($update['stage'] === count($problem['stages'])) {
                    $update['completed_at'] = now();
                }
            } else {
                $update['had_help'] = true;
            }
            $query->update($update);
            return $this->state($query->first()) + ['feedback' => $outcome, 'hint' => $hint ? $step['hint'] : null];
        });
    }

    public function answer(Request $request, string $token): array
    {
        return $this->act($request, $token, false);
    }

    public function hint(Request $request, string $token): array
    {
        return $this->act($request, $token, true);
    }

    public function reports(Request $request): array
    {
        $students = DB::table('students')->where('teacher_id', $request->user()->id)
            ->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'nickname', 'token']);
        $ids = $students->pluck('id');
        $summary = DB::table('lab_questions')->whereIn('student_id', $ids)
            ->whereNotNull('completed_at')
            ->selectRaw('student_id, skill, COUNT(*) AS completed, SUM(CASE WHEN had_help = 0 THEN 1 ELSE 0 END) AS independent, SUM(CASE WHEN review = 1 AND had_help = 0 THEN 1 ELSE 0 END) AS improved')
            ->groupBy('student_id', 'skill')->get()->groupBy('student_id');
        $details = DB::table('lab_events')->join('lab_questions', 'lab_questions.id', '=', 'lab_events.lab_question_id')
            ->whereIn('student_id', $ids)->selectRaw('student_id, skill, stage_key, outcome, COUNT(*) AS total')
            ->groupBy('student_id', 'skill', 'stage_key', 'outcome')->get()->groupBy('student_id');
        foreach ($students as $student) {
            $student->url = '/play/'.$student->token.'/lab';
            unset($student->token);
            $student->summary = $summary->get($student->id, collect())->values();
            $student->details = $details->get($student->id, collect())->values();
        }
        return ['skills' => MathLab::SKILLS, 'stages' => MathLab::STAGES, 'students' => $students];
    }
}
