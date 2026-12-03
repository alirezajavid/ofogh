<?php

namespace App\Http\Controllers;

use App\Jobs\RenderWorksheet;
use App\Services\Puzzle;
use App\Services\GameScores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TeacherController extends Controller
{
    public function session(Request $request): array
    {
        return ['teacher' => $request->user()?->only('name', 'email'), 'csrf' => csrf_token()];
    }

    public function login(Request $request): array
    {
        $request->mergeIfMissing(['username' => $request->input('email')]);
        $data = $request->validate(['username' => 'required|string|max:255', 'password' => 'required|string|max:512']);
        $login = strtolower(trim($data['username']));
        $credentials = str_contains($login, '@')
            ? ['email' => $login, 'username' => null]
            : ['username' => $login];

        if (!Auth::attempt($credentials + ['password' => $data['password']])) {
            throw ValidationException::withMessages(['username' => 'نام کاربری یا رمز درست نیست.']);
        }
        $request->session()->regenerate();

        return $this->session($request);
    }

    public function logout(Request $request): array
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->session($request);
    }

    private function roster(Request $request)
    {
        return DB::table('students')->where('teacher_id', $request->user()->id);
    }

    public function students(Request $request): array
    {
        return $this->roster($request)->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'nickname', 'token'])->map(function ($student) {
            $student->play_url = '/play/'.$student->token;
            unset($student->token);
            return $student;
        })->all();
    }

    public function saveStudent(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:60', 'last_name' => 'required|string|max:60', 'nickname' => 'required|string|max:60',
        ]);
        if ($id) {
            $student = $this->roster($request)->where('id', $id);
            $student->firstOrFail();
            $student->update($data);
        } else {
            $id = DB::table('students')->insertGetId($data + ['teacher_id' => $request->user()->id, 'token' => bin2hex(random_bytes(24))]);
        }

        return $data + ['id' => $id];
    }

    public function deleteStudent(Request $request, int $id): array
    {
        $request->validate(['confirm' => 'required|accepted']);
        DB::transaction(function () use ($request, $id) {
            $student = $this->roster($request)->where('id', $id)->lockForUpdate()->firstOrFail();
            $this->roster($request)->where('id', $student->id)->delete();
        });
        return ['deleted' => true];
    }

    public function resetHistory(Request $request, ?int $id = null): array
    {
        $request->validate(['confirm' => 'required|accepted']);
        return DB::transaction(function () use ($request, $id) {
            $roster = $this->roster($request);
            if ($id !== null) {
                $roster->where('id', $id);
            }
            $ids = $roster->orderBy('id')->lockForUpdate()->pluck('id');
            abort_if($id !== null && $ids->isEmpty(), 404);
            foreach (['rounds', 'map_runs', 'lab_questions', 'quiz_runs'] as $table) {
                DB::table($table)->whereIn('student_id', $ids)->delete();
            }
            return ['reset' => true, 'students' => $ids->count()];
        });
    }

    public function makeWorksheet(Request $request, Puzzle $generator): array
    {
        $data = $request->validate([
            'phrase' => 'required|string|max:240', 'multiply_percent' => 'required|integer|between:0,100',
            'bases' => 'required_if:multiply_percent,100|array|max:8', 'bases.*' => 'integer|distinct|between:2,9',
            'dividend_min' => 'required|integer|between:10,999', 'dividend_max' => 'required|integer|between:10,999|gte:dividend_min',
            'divisor_min' => 'required|integer|between:2,9', 'divisor_max' => 'required|integer|between:2,9|gte:divisor_min',
        ]);
        if ($data['multiply_percent'] > 0 && empty($data['bases'])) {
            throw ValidationException::withMessages(['bases' => 'حداقل یک پایه ضرب انتخاب کن.']);
        }
        $students = $this->roster($request)->orderBy('last_name')->get(['first_name', 'last_name', 'nickname', 'token']);
        if ($students->isEmpty()) {
            throw ValidationException::withMessages(['students' => 'اول حداقل یک دانش‌آموز به کلاس اضافه کن.']);
        }
        $puzzle = $generator->make($data);
        $id = DB::table('worksheets')->insertGetId([
            'teacher_id' => $request->user()->id, 'puzzle' => json_encode($puzzle, JSON_THROW_ON_ERROR),
            'students' => $students->toJson(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        RenderWorksheet::dispatch($id);

        return ['id' => $id, 'multiplications' => $puzzle['multiplications'], 'total' => $puzzle['total']];
    }

    private function ownedWorksheet(Request $request, int $id): object
    {
        return DB::table('worksheets')->where('teacher_id', $request->user()->id)->where('id', $id)->firstOrFail();
    }

    public function worksheet(Request $request, int $id): array
    {
        return ['status' => $this->ownedWorksheet($request, $id)->status];
    }

    public function download(Request $request, int $id)
    {
        abort_unless($this->ownedWorksheet($request, $id)->status === 'ready', 404);

        return Storage::disk('local')->download("worksheets/$id.pdf", "ofogh-$id.pdf");
    }

    public function skillReports(Request $request): array
    {
        return GameScores::forStudents($this->students($request), $request->user()->id);
    }

    public function reports(Request $request): array
    {
        $students = $this->students($request);
        $ids = array_column($students, 'id');
        $rounds = DB::table('rounds')->whereIn('student_id', $ids)->orderBy('id')->get();
        $attempts = DB::table('attempts')->whereIn('round_id', $rounds->pluck('id'))->whereNotNull('outcome')
            ->orderBy('position')->get(['round_id', 'factor', 'multiplier', 'review', 'answer', 'outcome', 'elapsed_ms'])
            ->groupBy('round_id');
        $sessions = $rounds->groupBy('student_id');
        foreach ($students as $student) {
            $student->sessions = $sessions->get($student->id, collect())->map(function ($round) use ($attempts) {
                $round->attempts = $attempts->get($round->id, collect());
                return $round;
            })->values();
        }

        return $students;
    }
}
