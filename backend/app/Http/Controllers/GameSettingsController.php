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

    public function manifest(string $token): \Illuminate\Http\JsonResponse
    {
        $student = DB::table('students')->where('token', $token)->firstOrFail(['first_name']);
        $name = trim($student->first_name);
        $home = '/play/'.$token;

        return response()->json([
            'id' => $home,
            'start_url' => $home,
            'scope' => $home,
            'name' => 'مدرسه افق – '.$name,
            'short_name' => 'افق – '.$name,
            'lang' => 'fa',
            'dir' => 'rtl',
            'display' => 'standalone',
            'background_color' => '#f0f6f5',
            'theme_color' => '#7955b7',
            'icons' => [
                ['src' => '/ofogh-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/ofogh-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/ofogh-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, [
            'Content-Type' => 'application/manifest+json',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function student(string $token): array
    {
        $student = DB::table('students')->where('token', $token)->firstOrFail();
        return GameAccess::settings($student->teacher_id);
    }
}
