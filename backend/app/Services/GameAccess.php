<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class GameAccess
{
    public const LABELS = [
        'multiplication' => 'جدول ضرب', 'division' => 'بازی تقسیم‌ها',
        'factory' => 'کارخانه ضرب', 'estimate' => 'شهر تقریب',
        'columns' => 'تقسیم ستونی', 'area' => 'کاشی‌کار مدرسه', 'fractions' => 'کسرها',
        'map' => 'نقشه‌خوانی', 'punctuation' => 'نشانه‌های نگارشی',
        'social' => 'مطالعات اجتماعی | از غار تا شهر',
        'prediction' => 'حدس و پیش‌بینی', 'energy' => 'انرژی‌ها', 'electricity' => 'برق و مدار',
    ];

    public static function labGame(string $skill): string
    {
        return match (true) {
            str_starts_with($skill, 'mul_') => 'factory',
            str_starts_with($skill, 'est_') => 'estimate',
            str_starts_with($skill, 'area') => 'area',
            str_starts_with($skill, 'column_') => 'columns',
            $skill === 'division' => 'division',
            default => 'fractions',
        };
    }

    public static function settings(int $teacher): array
    {
        $flags = array_fill_keys(array_keys(self::LABELS), true);
        $flags['multiplication'] = false;
        foreach (DB::table('teacher_games')->where('teacher_id', $teacher)->get() as $row) {
            if (isset(self::LABELS[$row->game])) $flags[$row->game] = (bool) $row->enabled;
        }
        return $flags;
    }

    public static function check(int $teacher, string $game): void
    {
        if (!(self::settings($teacher)[$game] ?? false)) {
            abort(response()->json(['errors' => ['game' => ['این بازی فعلاً غیرفعال است.']]], 403));
        }
    }
}
