<?php

namespace App\Http\Controllers;

use App\Services\GameAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    // Answer keys follow the versioned, fixed question order in the student games.
    public const KEYS = [
        'prediction' => ['0','1','2','0','1','2','0','1'],
        'electricity' => ['1','0','2','1','0','2','1','0','2','1','0','2'],
        'energy' => ['0','1','2','0','1','2','0','1','2','0'],
        'punctuation' => ['.','؟','!','،',':','.','؟','!','،','،',':','«','»','.','؟','!','،','؛',':','؟','«','»',':','،'],
    ];

    public function start(Request $request, string $token): array
    {
        $data = $request->validate(['game' => ['required', Rule::in(array_keys(self::KEYS))]]);
        return DB::transaction(function () use ($token, $data) {
            $student = DB::table('students')->where('token', $token)->lockForUpdate()->firstOrFail();
            GameAccess::check($student->teacher_id, $data['game']);
            $id = DB::table('quiz_runs')->insertGetId(['student_id' => $student->id, 'game' => $data['game'], 'created_at' => now()]);
            return ['run' => $id];
        });
    }

    public function answer(Request $request, string $token): array
    {
        $data = $request->validate(['run' => 'required|integer|min:1', 'position' => 'required|integer|min:0', 'answer' => 'required|string|max:10']);
        return DB::transaction(function () use ($token, $data) {
            $student = DB::table('students')->where('token', $token)->lockForUpdate()->firstOrFail();
            $run = DB::table('quiz_runs')->where('student_id', $student->id)->where('id', $data['run'])->lockForUpdate()->firstOrFail();
            GameAccess::check($student->teacher_id, $run->game);
            $key = self::KEYS[$run->game];
            $position = (int) $data['position'];
            abort_unless(array_key_exists($position, $key), 422);
            $choices = $run->game === 'punctuation' ? ['.','،','؟','!',':','؛','«','»'] : ['0','1','2'];
            abort_unless(in_array($data['answer'], $choices, true), 422);
            $answers = DB::table('quiz_answers')->where('quiz_run_id', $run->id);
            $existing = (clone $answers)->where('position', $position)->first();
            if ($existing) {
                return ['correct' => (bool) $existing->correct, 'answer' => $existing->answer];
            }
            abort_unless($position === $answers->count(), 409);
            $correct = $data['answer'] === $key[$position];
            DB::table('quiz_answers')->insert(['quiz_run_id' => $run->id, 'position' => $position, 'answer' => $data['answer'], 'correct' => $correct, 'created_at' => now()]);
            return ['correct' => $correct, 'answer' => $data['answer']];
        });
    }
}
