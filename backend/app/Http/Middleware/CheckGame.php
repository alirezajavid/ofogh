<?php

namespace App\Http\Middleware;

use App\Services\GameAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckGame
{
    public function handle(Request $request, Closure $next, string $game)
    {
        $student = DB::table('students')->where('token', $request->route('token'))->firstOrFail();
        GameAccess::check($student->teacher_id, $game);
        return $next($request);
    }
}
