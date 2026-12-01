<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MapGameController extends Controller
{
    private function student(string $token)
    {
        return DB::table('students')->where('token', $token);
    }

    private function levels(int $teacher)
    {
        return DB::table('map_levels')->where('teacher_id', $teacher)->orderBy('id');
    }

    public function teacherLevels(Request $request): array
    {
        $teacher = $request->user()->id;
        $records = DB::table('map_runs as runs')
            ->join('map_levels as levels', 'levels.id', '=', 'runs.map_level_id')
            ->join('students', 'students.id', '=', 'runs.student_id')
            ->where('levels.teacher_id', $teacher)
            ->where('students.teacher_id', $teacher)
            ->whereNotNull('runs.elapsed_ms')
            ->groupBy('levels.id', 'students.id', 'students.first_name', 'students.last_name')
            ->orderBy('elapsed_ms')
            ->get([
                'levels.id as level', 'students.id as student', 'students.first_name', 'students.last_name',
                DB::raw('MIN(runs.elapsed_ms) as elapsed_ms'), DB::raw('MAX(runs.points) as points'),
            ])->groupBy('level');

        return $this->levels($teacher)->get()->each(function ($level) use ($records) {
            $level->records = $records->get($level->id, collect());
        })->all();
    }

    public function saveLevel(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'destination' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'origin_lat' => 'required|numeric|between:35.4,36',
            'target_lat' => 'required|numeric|between:35.4,36',
            'origin_lng' => 'required|numeric|between:50.9,51.9',
            'target_lng' => 'required|numeric|between:50.9,51.9',
            'radius' => 'required|integer|between:25,300',
        ]);
        if ($this->distance($data['origin_lat'], $data['origin_lng'], $data['target_lat'], $data['target_lng']) <= (int) $data['radius']) {
            throw ValidationException::withMessages(['origin_lat' => 'نقطه مبدا را بیرون از محدوده مقصد انتخاب کنید.']);
        }
        $teacher = $request->user()->id;
        if ($id === null) {
            $id = DB::table('map_levels')->insertGetId($data + ['teacher_id' => $teacher]);
        } else {
            $level = $this->levels($teacher)->where('id', $id);
            $level->firstOrFail();
            $level->update($data);
        }

        return ['id' => $id];
    }

    public function gameLevels(string $token): array
    {
        $student = $this->student($token)->firstOrFail();
        $records = DB::table('map_runs')->where('student_id', $student->id)->whereNotNull('elapsed_ms')
            ->groupBy('map_level_id')->get(['map_level_id', DB::raw('MIN(elapsed_ms) as elapsed_ms'), DB::raw('MAX(points) as points')])
            ->keyBy('map_level_id');

        $available = true;
        $levels = $this->levels($student->teacher_id)->get(['id', 'destination'])->map(function ($level) use ($records, &$available) {
            $level->record = $records->get($level->id);
            $level->locked = !$available;
            if ($level->record === null) {
                $available = false;
            }
            return $level;
        });

        return ['nickname' => $student->nickname, 'levels' => $levels];
    }

    public function prepare(string $token, int $level): array
    {
        return DB::transaction(function () use ($token, $level) {
            $student = $this->student($token)->lockForUpdate()->firstOrFail();
            $levels = $this->levels($student->teacher_id);
            $stage = (clone $levels)->where('id', $level)->firstOrFail();
            $visited = DB::table('map_runs')->where('student_id', $student->id)
                ->whereNotNull('elapsed_ms')->select('map_level_id');
            abort_if($levels->where('id', '<', $level)->whereNotIn('id', $visited)->exists(), 403);

            // Reopening a stage starts a fresh attempt. Successful records remain available.
            $runs = DB::table('map_runs')->where('student_id', $student->id)->whereNull('elapsed_ms');
            $runs->delete();
            $id = DB::table('map_runs')->insertGetId([
                'student_id' => $student->id, 'map_level_id' => $level,
                'target_lat' => $stage->target_lat, 'target_lng' => $stage->target_lng, 'radius' => $stage->radius,
            ]);

            return ['run' => $id, 'destination' => $stage->destination, 'address' => $stage->address,
                'origin' => [(float) $stage->origin_lat, (float) $stage->origin_lng],
                'target' => [(float) $stage->target_lat, (float) $stage->target_lng], 'radius' => (int) $stage->radius];
        });
    }

    public function start(string $token, int $run): array
    {
        return DB::transaction(function () use ($token, $run) {
            $attempt = $this->attempt($token, $run);
            if ($attempt->started_at === null) {
                DB::table('map_runs')->where('id', $run)->update(['started_at' => now()->format('Y-m-d H:i:s.v')]);
            }

            return ['started' => true];
        });
    }

    public function finish(Request $request, string $token, int $run): array
    {
        $point = $request->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180']);

        return DB::transaction(function () use ($token, $run, $point) {
            $attempt = $this->attempt($token, $run);
            if ($attempt->elapsed_ms !== null) {
                return ['found' => true, 'elapsed_ms' => (int) $attempt->elapsed_ms, 'points' => (int) $attempt->points];
            }
            abort_unless($attempt->started_at, 409);
            if ($this->distance($point['lat'], $point['lng'], $attempt->target_lat, $attempt->target_lng) > $attempt->radius) {
                return ['found' => false];
            }
            $elapsed = max(0, min(4294967295, (int) CarbonImmutable::parse($attempt->started_at)->diffInMilliseconds(now())));
            $points = max(10, 100 - intdiv($elapsed, 1000));
            DB::table('map_runs')->where('id', $run)->update(['elapsed_ms' => $elapsed, 'points' => $points]);

            return ['found' => true, 'elapsed_ms' => $elapsed, 'points' => $points];
        });
    }

    private function attempt(string $token, int $run): object
    {
        $student = $this->student($token)->lockForUpdate()->firstOrFail();

        return DB::table('map_runs')->where('student_id', $student->id)->where('id', $run)->lockForUpdate()->firstOrFail();
    }

    private function distance(float $lat, float $lng, float $targetLat, float $targetLng): float
    {
        $a = sin(deg2rad($targetLat - $lat) / 2) ** 2
            + cos(deg2rad($lat)) * cos(deg2rad($targetLat)) * sin(deg2rad($targetLng - $lng) / 2) ** 2;

        return 12742000 * asin(sqrt(min(1, $a)));
    }
}
