<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\GameSettingsController;
use App\Http\Middleware\CheckGame;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\MathLabController;
use App\Http\Controllers\MapGameController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::prefix('api')->group(function () {
    Route::get('assets/bnazanin.ttf', function () {
        $path = Storage::disk('local')->path('fonts/BNazanin.ttf');
        abort_unless(is_file($path) && is_readable($path), 404);

        return response()->file($path, [
            'Content-Type' => 'font/ttf',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    });

    Route::get('session', [TeacherController::class, 'session']);
    Route::post('login', [TeacherController::class, 'login'])->middleware('throttle:8,1');
    Route::middleware('auth')->group(function () {
        Route::get('games', [GameSettingsController::class, 'index']);
        Route::put('games', [GameSettingsController::class, 'update']);
        Route::post('logout', [TeacherController::class, 'logout']);
        Route::get('students', [TeacherController::class, 'students']);
        Route::post('students', [TeacherController::class, 'saveStudent']);
        Route::delete('students/history', [TeacherController::class, 'resetHistory']);
        Route::delete('students/{id}/history', [TeacherController::class, 'resetHistory'])->whereNumber('id');
        Route::delete('students/{id}', [TeacherController::class, 'deleteStudent'])->whereNumber('id');
        Route::put('students/{id}', [TeacherController::class, 'saveStudent'])->whereNumber('id');
        Route::post('worksheets', [TeacherController::class, 'makeWorksheet'])->middleware('throttle:8,1');
        Route::get('worksheets/{id}', [TeacherController::class, 'worksheet'])->whereNumber('id');
        Route::get('worksheets/{id}/pdf', [TeacherController::class, 'download'])->whereNumber('id');
        Route::get('map-levels', [MapGameController::class, 'teacherLevels']);
        Route::post('map-levels', [MapGameController::class, 'saveLevel']);
        Route::put('map-levels/{id}', [MapGameController::class, 'saveLevel'])->whereNumber('id');
        Route::get('lab/reports', [MathLabController::class, 'reports']);
        Route::get('skill-reports', [TeacherController::class, 'skillReports']);
        Route::get('reports', [TeacherController::class, 'reports']);
    });
    Route::prefix('play/{token}')->where(['token' => '[a-f0-9]{48}'])->middleware('throttle:180,1')->group(function () {
        Route::get('manifest.webmanifest', [GameSettingsController::class, 'manifest']);
        Route::get('games', [GameSettingsController::class, 'student']);
        Route::post('quiz/start', [QuizController::class, 'start']);
        Route::post('quiz/answer', [QuizController::class, 'answer']);
        Route::get('lab', [MathLabController::class, 'home']);
        Route::post('lab/start', [MathLabController::class, 'start']);
        Route::post('lab/answer', [MathLabController::class, 'answer']);
        Route::post('lab/hint', [MathLabController::class, 'hint']);
        Route::get('map', [MapGameController::class, 'gameLevels'])->middleware(CheckGame::class.':map');
        Route::post('map/levels/{level}', [MapGameController::class, 'prepare'])->whereNumber('level')->middleware(CheckGame::class.':map');
        Route::post('map/runs/{run}/start', [MapGameController::class, 'start'])->whereNumber('run')->middleware(CheckGame::class.':map');
        Route::post('map/runs/{run}/finish', [MapGameController::class, 'finish'])->whereNumber('run')->middleware(CheckGame::class.':map');
        Route::get('/', [GameController::class, 'home']);
        Route::post('start', [GameController::class, 'start'])->middleware(CheckGame::class.':multiplication');
        Route::post('next', [GameController::class, 'next'])->middleware(CheckGame::class.':multiplication');
        Route::post('answer', [GameController::class, 'answer'])->middleware(CheckGame::class.':multiplication');
        Route::post('stop', [GameController::class, 'stop']);
    });
});
