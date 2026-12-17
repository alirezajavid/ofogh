<?php

namespace App\Services;

class MathLab
{
    public const AREA_LEVELS = ['area_1' => 7, 'area_2' => 7, 'area_3' => 5];

    public const COLUMN_LEVELS = [
        'column_1' => 5, 'column_2' => 5, 'column_3' => 5, 'column_4' => 5, 'column_5' => 5,
        'column_6' => 5,
    ];

    public const SKILLS = [
        ...Workshop::SKILLS,
        'column_1' => 'تقسیم ستونی • دسته‌های مساوی',
        'column_2' => 'تقسیم ستونی • باقی‌مانده',
        'column_3' => 'تقسیم ستونی • خارج‌قسمت دورقمی',
        'column_4' => 'تقسیم ستونی • صفر وسط خارج‌قسمت',
        'column_5' => 'تقسیم ستونی • مقسوم‌علیه دورقمی',
        'column_6' => 'تقسیم ستونی • تمرین‌های کتاب',
        'identify' => 'شناخت صورت و مخرج',
        'color' => 'رنگ‌آمیزی کسر',
        'compare' => 'مقایسه کسرها',
        'equivalent' => 'کسرهای مساوی',
        'simplify' => 'ساده کردن کسر',
        'add_same' => 'جمع کسرهای هم‌مخرج',
        'subtract_same' => 'تفریق کسرهای هم‌مخرج',
        'common' => 'هم‌مخرج کردن',
        'add_different' => 'جمع کسرهای غیرهم‌مخرج',
        'subtract_different' => 'تفریق کسرهای غیرهم‌مخرج',
        'independent' => 'تمرین بدون شکل',
        'division' => 'تقسیم و باقی‌مانده',
        'area' => 'ضرب مساحتی',
        'area_1' => 'مرحله اول: دو رقمی در یک رقمی',
        'area_2' => 'مرحله دوم: دو عدد تا ۲۰',
        'area_3' => 'مرحله سوم: تا ۳۰',
    ];

    public const STAGES = [
        ...Workshop::STAGES,
        'divisor' => 'پیدا کردن مقسوم‌علیه',
        'partial_product' => 'ضرب در مقسوم‌علیه',
        'difference' => 'تفریق در تقسیم',
        'bring_down' => 'پایین آوردن رقم بعدی',
        'area_split' => 'شکستن دهگان و یکان',
        'area_part' => 'مساحت قطعه',
        'area_sum' => 'جمع مساحت‌ها',
        'denominator' => 'شناخت مخرج',
        'numerator' => 'شناخت صورت',
        'partition' => 'تقسیم به قسمت‌های مساوی',
        'paint' => 'رنگ‌آمیزی',
        'compare' => 'مقایسه',
        'equivalent' => 'ساخت کسر مساوی',
        'simplify' => 'ساده‌سازی',
        'common' => 'مخرج مشترک',
        'add' => 'افزودن قسمت‌ها',
        'subtract' => 'حذف قسمت‌ها',
        'result' => 'نوشتن جواب',
        'share' => 'تقسیم مساوی',
        'quotient' => 'خارج قسمت',
        'remainder' => 'باقی‌مانده',
    ];

    public static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a;
    }

    private static function step(string $key, string $kind, string $prompt, array $expected, string $hint, array $visual = []): array
    {
        return compact('key', 'kind', 'prompt', 'expected', 'hint') + $visual;
    }

    private static function bar(int $parts, int $painted): array
    {
        return compact('parts', 'painted');
    }

    public static function generate(string $skill): array
    {
        if (isset(Workshop::SKILLS[$skill])) {
            $count = Workshop::LEVELS[GameAccess::labGame($skill)][$skill];
            return Workshop::generate($skill, random_int(0, $count - 1));
        }
        if (isset(self::COLUMN_LEVELS[$skill])) return LongDivision::generate($skill);
        $d = random_int(3, 6);
        $a = random_int(1, $d - 1);
        $b = random_int(1, $d - 1);
        $e = $d;
        $stages = [];
        $expression = "$a/$d";
        $number = fn ($key, $prompt, $answer, $hint, $visual = []) => self::step($key, 'number', $prompt, [$answer], $hint, $visual);
        $paint = fn ($key, $prompt, $answer, $parts, $painted = 0, $mode = 'add') => self::step(
            $key, 'cells', $prompt, [$answer],
            $mode === 'remove' ? 'فقط از خانه‌های رنگی بردار؛ هر خانه یک قسمت از کل شکل است.' : 'هر خانه یک قسمت مساوی از کل شکل است. تعداد خانه‌ها را بشمار.',
            compact('parts', 'painted', 'mode')
        );
        $fraction = fn ($key, $prompt, $n, $den, $hint, $visual = [], $exact = false) => self::step($key, 'fraction', $prompt, [$n, $den], $hint, $visual + ['exact' => $exact]);
        $partition = fn ($key, $prompt, $parts, $hint, $visual = []) => self::step($key, 'partition', $prompt, [$parts], $hint, $visual);

        switch ($skill) {
            case 'identify':
                $expression = '';
                $visual = ['bars' => [self::bar($d, $a)]];
                $stages[] = $number('denominator', 'کل شکل چند قسمت مساوی دارد؟', $d, 'همه قسمت‌ها را بشمار، حتی قسمت‌های بدون رنگ.', $visual);
                $stages[] = $number('numerator', 'چند قسمت رنگی است؟', $a, 'فقط قسمت‌های رنگی را بشمار.', $visual);
                $stages[] = $fraction('result', 'کسر قسمت رنگی را بنویس.', $a, $d, 'صورت تعداد رنگی و مخرج تعداد همه قسمت‌هاست.', $visual, true);
                break;
            case 'color':
                $stages[] = $partition('partition', 'شکل را به تعداد قسمت‌های مساوی تقسیم کن.', $d, 'به عدد زیر خط کسر (مخرج) نگاه کن.');
                $stages[] = $paint('paint', 'به تعداد صورت کسر، خانه‌ها را رنگ کن.', $a, $d);
                break;
            case 'compare':
                $e = random_int(2, 8);
                $b = random_int(1, $e - 1);
                $expression = "$a/$d ? $b/$e";
                $comparison = ($a * $e <=> $b * $d) + 1;
                $stages[] = self::step('compare', 'compare', 'کدام کسر بزرگ‌تر است؟ علامت درست را انتخاب کن.', [$comparison], 'دو شکل هم‌اندازه‌اند؛ مقدار رنگی را مقایسه کن.', ['bars' => [self::bar($d, $a), self::bar($e, $b)]]);
                break;
            case 'equivalent':
                $d = random_int(2, 4);
                $a = random_int(1, $d - 1);
                $factor = random_int(2, 3);
                $e = $d * $factor;
                $expression = "$a/$d = ?/$e";
                $stages[] = $paint('paint', 'شکل دوم را طوری رنگ کن که با کسر اول برابر باشد.', $a * $factor, $e);
                $stages[0]['bars'] = [self::bar($d, $a)];
                $stages[] = $fraction('equivalent', 'کسر شکل دوم را بنویس.', $a * $factor, $e, 'صورت و مخرج هر دو به یک نسبت بزرگ‌تر می‌شوند.', ['bars' => [self::bar($d, $a), self::bar($e, $a * $factor)]], true);
                break;
            case 'simplify':
                $base = random_int(2, 5);
                $a = random_int(1, $base - 1);
                $factor = random_int(2, 3);
                $n = $a * $factor;
                $d = $base * $factor;
                $g = self::gcd($n, $d);
                $expression = "$n/$d = ?";
                $stages[] = $partition('simplify', 'شکل دوم را به کمترین تعداد قسمت مساوی تقسیم کن که همان مقدار رنگی قابل نمایش باشد.', intdiv($d, $g), 'صورت و مخرج را بر بزرگ‌ترین عدد مشترک تقسیم کن.', ['bars' => [self::bar($d, $n)]]);
                $stages[] = $paint('paint', 'همان مقدار از شکل دوم را رنگ کن.', intdiv($n, $g), intdiv($d, $g));
                $stages[1]['bars'] = [self::bar($d, $n)];
                $stages[] = $fraction('result', 'ساده‌ترین کسر را بنویس.', intdiv($n, $g), intdiv($d, $g), 'صورت و مخرج دیگر نباید مقسوم‌علیه مشترک بزرگ‌تر از یک داشته باشند.', ['bars' => [self::bar(intdiv($d, $g), intdiv($n, $g))]], true);
                break;
            case 'area':
            case 'area_1':
            case 'area_2':
            case 'area_3':
                [$rows, $cols] = match ($skill) {
                    'area_1' => [random_int(10, 20), random_int(1, 9)],
                    'area_2' => [random_int(10, 20), random_int(10, 20)],
                    'area_3' => [random_int(20, 30), random_int(10, 20)],
                    default => [random_int(1, 3)*10+random_int(1, 9), random_int(1, 3)*10+random_int(1, 9)],
                };
                $r = intdiv($rows, 10) * 10 ?: $rows;
                $c = intdiv($cols, 10) * 10 ?: $cols;
                $expression = "$rows × $cols";
                $visual = compact('rows', 'cols');
                if ($r < $rows) {
                    $stages[] = self::step('area_split', 'area_cut', 'روی مرز دهگان ردیف‌ها بزن.', [$r], 'دهگان عدد ردیف‌ها را پیدا کن.', $visual + ['axis' => 'row']);
                }
                $visual['rowCut'] = $r;
                if ($c < $cols) {
                    $stages[] = self::step('area_split', 'area_cut', 'روی مرز دهگان ستون‌ها بزن.', [$c], 'دهگان عدد ستون‌ها را پیدا کن.', $visual + ['axis' => 'col']);
                }
                $visual['colCut'] = $c;
                $parts = [[$r, $c], [$r, $cols-$c], [$rows-$r, $c], [$rows-$r, $cols-$c]];
                $count = 0;
                foreach ($parts as $i => [$height, $width]) {
                    if (!$height || !$width) continue;
                    $count++;
                    $stages[] = self::areaPart($visual + ['active' => $i]);
                }
                if ($count > 1) {
                    $stages[] = $number('area_sum', 'حالا همه کاشی‌ها را با هم جمع کن.', $rows*$cols, 'حاصل ضرب قطعه‌ها را با هم جمع کن.', $visual + ['active' => 4]);
                }
                break;
            case 'division':
                $groups = random_int(2, 5);
                $total = $groups * random_int(2, 4) + random_int(0, $groups - 1);
                $quotient = intdiv($total, $groups);
                $remainder = $total % $groups;
                $expression = "$total ÷ $groups = ?";
                $visual = compact('total', 'groups');
                $stages[] = self::step('share', 'share', 'آب‌نبات‌ها را به طور مساوی بین ظرف‌ها پخش کن؛ باقی‌مانده باید از تعداد ظرف‌ها کمتر باشد.', array_fill(0, $groups, $quotient), 'به هر ظرف یکی بده و دور بعد را تکرار کن؛ هیچ ظرفی نباید بیشتر از بقیه داشته باشد.', $visual);
                $visual['distributed'] = $quotient;
                $stages[] = $number('quotient', 'به هر ظرف چند آب‌نبات رسید؟', $quotient, 'تعداد آب‌نبات‌های یک ظرف را بشمار.', $visual);
                $stages[] = $number('remainder', 'چند آب‌نبات بیرون ظرف‌ها ماند؟', $remainder, 'آب‌نبات‌های تقسیم‌نشده را بشمار؛ ممکن است صفر باشد.', $visual);
                break;
            default:
                $different = in_array($skill, ['common', 'add_different', 'subtract_different', 'independent'], true);
                if ($different) {
                    [$d, $e] = [[2, 3], [2, 4], [3, 6], [3, 4], [4, 8], [2, 6]][random_int(0, 5)];
                    $a = random_int(1, $d - 1);
                    $b = random_int(1, $e - 1);
                }
                $subtract = str_starts_with($skill, 'subtract') || ($skill === 'independent' && random_int(0, 1));
                if ($subtract && $a * $e < $b * $d) {
                    [$a, $b, $d, $e] = [$b, $a, $e, $d];
                }
                $lcm = intdiv($d * $e, self::gcd($d, $e));
                $x = $a * intdiv($lcm, $d);
                $y = $b * intdiv($lcm, $e);
                if (!$subtract && $x + $y > $lcm && $skill !== 'common') {
                    // Stay within one whole for the area model.
                    $a = $b = 1;
                    $x = intdiv($lcm, $d);
                    $y = intdiv($lcm, $e);
                }
                $result = $subtract ? $x - $y : $x + $y;
                $op = $subtract ? '−' : '+';
                $expression = $skill === 'common' ? "$a/$d , $b/$e" : "$a/$d $op $b/$e = ?";
                if ($skill === 'independent') {
                    $stages[] = $fraction('result', 'بدون شکل جواب را بنویس؛ کسر مساوی هم پذیرفته می‌شود.', $result, $lcm, 'اول مخرج‌ها را یکی کن، سپس صورت‌ها را جمع یا کم کن.');
                    break;
                }
                if ($skill !== 'common') {
                    $stages[] = $partition('partition', 'برای کسر اول، مستطیل را تقسیم کن.', $d, 'مخرج کسر اول را بخوان.');
                    $stages[] = $paint('paint', 'کسر اول را رنگ کن.', $a, $d);
                }
                if ($different) {
                    $stages[] = $partition('common', 'کمترین مخرج مشترک را پیدا کن و شکل را دوباره تقسیم کن.', $lcm, 'عددی پیدا کن که بر هر دو مخرج بخش‌پذیر باشد.', ['bars' => [self::bar($d, $a), self::bar($e, $b)]]);
                    $stages[] = $fraction('equivalent', 'کسر اول را با مخرج مشترک بنویس.', $x, $lcm, 'هر قسمت قدیمی به قسمت‌های کوچک‌تر مساوی تبدیل شده است.', ['bars' => [self::bar($d, $a), self::bar($lcm, $x)]], true);
                    $stages[] = $fraction('equivalent', 'حالا کسر دوم را با همان مخرج بنویس.', $y, $lcm, 'تعداد قسمت‌های رنگی شکل دوم را بشمار.', ['bars' => [self::bar($e, $b), self::bar($lcm, $y)]], true);
                }
                if ($skill !== 'common') {
                    $stages[] = $paint($subtract ? 'subtract' : 'add', $subtract ? 'به اندازه کسر دوم از کل مستطیل، قسمت‌های رنگی را حذف کن.' : 'به اندازه کسر دوم، قسمت‌های جدید را رنگ کن.', $y, $lcm, $x, $subtract ? 'remove' : 'add');
                    $stages[] = $fraction('result', 'کسر حاصل را بنویس؛ کسر مساوی هم پذیرفته می‌شود.', $result, $lcm, 'قسمت‌های رنگی باقی‌مانده را بر تعداد کل قسمت‌ها بنویس.', ['bars' => [self::bar($lcm, $result)]]);
                }
        }

        return compact('expression', 'stages');
    }

    // Rebuild saved product-only steps from the original cuts when a game resumes.
    public static function areaPart(array $visual): array
    {
        $i = $visual['active'];
        $height = $i >= 2 ? $visual['rows'] - $visual['rowCut'] : $visual['rowCut'];
        $width = $i % 2 ? $visual['cols'] - $visual['colCut'] : $visual['colCut'];
        return self::step('area_part', 'area_product', 'ضرب و حاصلش را در قسمت مشخص‌شده بنویس.',
            [$height, $width, $height * $width],
            "این قسمت $height ردیف و $width ستون دارد. تعداد ردیف‌ها را در تعداد ستون‌ها ضرب کن.", $visual);
    }

    public static function correct(array $stage, array $answer): bool
    {
        $expected = $stage['expected'];
        if (($stage['kind'] ?? '') === 'axis') {
            return array_is_list($answer) && count($answer) === 1 && is_int($answer[0])
                && $answer[0] >= 0 && $answer[0] <= 4000 && abs($answer[0] - $expected[0]) <= 100;
        }
        if (isset(Workshop::STAGES[$stage['key'] ?? ''])) return $answer === $expected;
        if (!array_is_list($answer) || array_filter($answer, fn ($v) => !is_int($v) || $v < 0 || $v > (in_array($stage['key'] ?? '', ['area_part', 'area_sum'], true) ? 10000 : 100))) {
            return false;
        }
        if ($stage['kind'] === 'area_product') {
            return $answer === $expected || $answer === [$expected[1], $expected[0], $expected[2]];
        }
        if ($stage['kind'] === 'cells') {
            if (count($answer) !== $expected[0] || count(array_unique($answer)) !== count($answer)) {
                return false;
            }
            foreach ($answer as $cell) {
                if ($cell >= $stage['parts'] || ($stage['mode'] === 'remove' ? $cell >= $stage['painted'] : $cell < $stage['painted'])) {
                    return false;
                }
            }
            return true;
        }
        if ($stage['kind'] === 'fraction' && !$stage['exact']) {
            return count($answer) === 2 && $answer[1] > 0 && $answer[0] * $expected[1] === $answer[1] * $expected[0];
        }
        return $answer === $expected;
    }
}
