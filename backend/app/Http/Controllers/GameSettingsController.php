<?php

namespace App\Http\Controllers;

use App\Services\GameAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GameSettingsController extends Controller
{
    public function index(Request $request): array
    {
        return ['labels' => GameAccess::LABELS, 'enabled' => GameAccess::settings($request->user()->id)];
    }

    public function update(Request $request): array
    {
        $data = $request->validate([
            'game' => ['required', Rule::in(array_keys(GameAccess::LABELS))],
            'enabled' => 'required|boolean',
        ]);
        DB::table('teacher_games')->upsert(
            [['teacher_id' => $request->user()->id] + $data], ['teacher_id', 'game'], ['enabled']
        );
        return $this->index($request);
    }

    public function student(string $token): array
    {
        $student = DB::table('students')->where('token', $token)->firstOrFail();
        return GameAccess::settings($student->teacher_id);
    }
}
