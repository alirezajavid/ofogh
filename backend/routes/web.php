<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    Route::get('session', [TeacherController::class, 'session']);
    Route::post('login', [TeacherController::class, 'login'])->middleware('throttle:8,1');
    Route::middleware('auth')->group(function () {
        Route::post('logout', [TeacherController::class, 'logout']);
        Route::get('students', [TeacherController::class, 'students']);
        Route::post('students', [TeacherController::class, 'saveStudent']);
        Route::put('students/{id}', [TeacherController::class, 'saveStudent'])->whereNumber('id');
        Route::post('worksheets', [TeacherController::class, 'makeWorksheet'])->middleware('throttle:8,1');
        Route::get('worksheets/{id}', [TeacherController::class, 'worksheet'])->whereNumber('id');
        Route::get('worksheets/{id}/pdf', [TeacherController::class, 'download'])->whereNumber('id');
        Route::get('reports', [TeacherController::class, 'reports']);
    });
    Route::prefix('play/{token}')->where(['token' => '[a-f0-9]{48}'])->middleware('throttle:180,1')->group(function () {
        Route::get('/', [GameController::class, 'home']);
        Route::post('start', [GameController::class, 'start']);
        Route::post('next', [GameController::class, 'next']);
        Route::post('answer', [GameController::class, 'answer']);
        Route::post('stop', [GameController::class, 'stop']);
    });
});
