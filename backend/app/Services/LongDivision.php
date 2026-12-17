<?php

namespace App\Services;

class LongDivision
{
    // The final set moves from one-digit quotients to hundreds, in order.
    public const PRACTICE = [[69, 23], [128, 32], [485, 22], [675, 21], [4531, 21]];

    public static function generate(string $skill): array
    {
        if ($skill === 'column_6') {
            [$n, $d] = self::PRACTICE[array_rand(self::PRACTICE)];
            return self::problem($n, $d, false, true);
        }
        $d = $skill === 'column_5' ? random_int(11, 24) : random_int(2, 9);
        $q = match ($skill) {
            'column_1', 'column_2' => random_int((int) ceil(10 / $d), 9),
            'column_3' => random_int(10, intdiv(99, $d)),
            'column_4' => random_int(1, intdiv(999, $d * 100)) * 100 + random_int(1, 9),
            'column_5' => random_int(10, 39),
        };
        $r = match ($skill) {
            'column_1' => 0,
            'column_2' => random_int(1, $d - 1),
            default => random_int(0, min($d - 1, ($skill === 'column_3' ? 99 : 999) - $d * $q)),
        };
        return self::problem($d * $q + $r, $d, $skill === 'column_1');
    }

    public static function problem(int $n, int $d, bool $baskets, bool $given = false): array
    {
        $digits = (string) $n;
        $quotient = (string) intdiv($n, $d);
        $start = strlen($digits) - strlen($quotient);
        $board = [
            'dividend' => $digits, 'divisor' => $given ? (string) $d : '', 'quotient' => '',
            'rows' => [], 'end' => $start, 'places' => strlen($quotient), 'terms' => [],
        ];
        $stages = [];
        // Each snapshot contains only the digits already earned by the student.
        $write = function (string $key, int $value, string $prompt, string $hint, int $offset = 0, bool $reverse = false)
            use (&$board, &$stages, $baskets, $d) {
            $chars = str_split((string) $value);
            $positions = array_keys($chars);
            if ($reverse) $positions = array_reverse($positions);
            foreach ($positions as $position) {
                $stages[] = [
                    'key' => $key, 'kind' => 'division_digit', 'expected' => [(int) $chars[$position]],
                    'prompt' => $prompt, 'hint' => $hint, 'board' => $board,
                    'slot' => $offset + $position,
                    'baskets' => $key === 'divisor' && $baskets ? $d : 0,
                ];
                if ($key === 'divisor' || $key === 'quotient') {
                    $board[$key] .= $chars[$position];
                } else {
                    $board['rows'][count($board['rows']) - 1]['cells'][$offset + $position] = $chars[$position];
                }
            }
        };

        if (!$given) {
            $half = intdiv($d, 2);
            $other = $d - $half;
            $write('divisor', $d,
                $baskets ? "می‌خواهیم $n سیب را بین این سبدها مساوی پخش کنیم. تعداد سبدها را در جای مقسوم‌علیه بنویس."
                    : "تعداد گروه‌ها برابر مجموع $half و $other است. مقسوم‌علیه را از سمت چپ بنویس.",
                $baskets ? 'هر سبد یک گروه است. سبدها را یکی‌یکی بشمار.' : "برای پیدا کردن تعداد گروه‌ها، $half و $other را جمع کن.");
        }

        // Subtract whole place-value products. For 485 / 22 this is 440 then 44.
        $remaining = $n;
        $names = [1 => 'یکان', 10 => 'دهگان', 100 => 'صدگان', 1000 => 'هزارگان'];
        for ($i = $start; $i < strlen($digits); $i++) {
            $board['end'] = $i;
            $place = 10 ** (strlen($digits) - $i - 1);
            $name = $names[$place];
            $group = $d * $place;
            $factor = intdiv($remaining, $group);
            $term = $factor * $place;
            $product = $term * $d;
            $rest = $remaining - $product;
            $last = $place === 1;
            $prompt = $last ? "در $remaining چند دستهٔ $d تایی جا می‌شود؟ رقم یکان را بنویس."
                : "برای {$name}، هر بار $place دستهٔ $d تایی را در نظر بگیر. چند بار در $remaining جا می‌شود؟";
            $write('quotient', $factor, $prompt,
                $factor === 0 ? "حتی یک گروه $group تایی هم جا نمی‌شود. در $name صفر بنویس."
                    : "برای $name ببین بزرگ‌ترین مضرب $group که از $remaining بیشتر نمی‌شود، چند برابر $group است.",
                $i - $start);
            $board['terms'][] = $term;
            // Keep an interior zero in the quotient without a redundant subtraction.
            if (!$last && !$factor) continue;

            $board['rows'][] = ['minus' => true, 'cells' => array_fill(0, strlen($digits), '')];
            $write('partial_product', $product, "حاصل ضرب $term در $d را از یکان بنویس.",
                $last ? "رقم یکان خارج‌قسمت را در $d ضرب کن."
                    : "رقم $factor در $name یعنی $term. اول $factor را در $d ضرب کن و بعد حاصل را $place برابر کن.",
                strlen($digits) - strlen((string) $product), true);

            $board['rows'][] = ['minus' => false, 'cells' => array_fill(0, strlen($digits), '')];
            $write($last ? 'remainder' : 'difference', $rest,
                $last ? "از $remaining عدد $product را کم کن و باقی‌مانده را از یکان بنویس."
                    : "از $remaining عدد $product را کم کن. از یکان شروع کن.",
                $last ? "باقی‌مانده باید از $d کوچک‌تر باشد."
                    : "یکان را از یکان و دهگان را از دهگان کم کن. حاصل باید از $group کوچک‌تر باشد.",
                strlen($digits) - strlen((string) $rest), true);
            $remaining = $rest;
        }

        return ['expression' => "$n ÷ $d", 'stages' => $stages, 'solution' => $board];
    }
}
