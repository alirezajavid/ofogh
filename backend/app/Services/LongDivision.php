<?php

namespace App\Services;

class LongDivision
{
    public static function generate(string $skill): array
    {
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

    public static function problem(int $n, int $d, bool $baskets): array
    {
        $digits = (string) $n;
        $quotient = (string) intdiv($n, $d);
        $start = strlen($digits) - strlen($quotient);
        $board = [
            'dividend' => $digits, 'divisor' => '', 'quotient' => '',
            'rows' => [], 'end' => $start,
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

        $half = intdiv($d, 2);
        $other = $d - $half;
        $write('divisor', $d,
            $baskets ? "می‌خواهیم $n سیب را بین این سبدها مساوی پخش کنیم. تعداد سبدها را در جای مقسوم‌علیه بنویس."
                : "تعداد گروه‌ها برابر مجموع $half و $other است. مقسوم‌علیه را از سمت چپ بنویس.",
            $baskets ? 'هر سبد یک گروه است. سبدها را یکی‌یکی بشمار.' : "برای پیدا کردن تعداد گروه‌ها، $half و $other را جمع کن.");

        $part = (int) substr($digits, 0, $start + 1);
        for ($i = $start; $i < strlen($digits); $i++) {
            $board['end'] = $i;
            $factor = intdiv($part, $d);
            $product = $factor * $d;
            $rest = $part - $product;
            $last = $i === strlen($digits) - 1;
            $write('quotient', $factor, "در $part چند دستهٔ $d تایی جا می‌شود؟",
                $part < $d ? 'وقتی حتی یک دسته هم جا نمی‌شود، در خارج‌قسمت صفر بنویس.'
                    : "بزرگ‌ترین مضرب $d را پیدا کن که از $part بیشتر نشود.", $i - $start);

            $board['rows'][] = ['minus' => true, 'cells' => array_fill(0, strlen($digits), '')];
            $write('partial_product', $product, "حاصل ضرب $factor در $d را از یکان بنویس.",
                'رقمی را که در خارج‌قسمت نوشتی در مقسوم‌علیه ضرب کن. از کادر رنگی شروع کن.',
                $i + 1 - strlen((string) $product), true);

            $board['rows'][] = ['minus' => false, 'cells' => array_fill(0, strlen($digits), '')];
            $write($last ? 'remainder' : 'difference', $rest,
                $last ? "از $part عدد $product را کم کن و باقی‌مانده را از یکان بنویس."
                    : "از $part عدد $product را کم کن و حاصل را بنویس.",
                "تفریق کن. عددی که می‌ماند باید از $d کوچک‌تر باشد.", $i + 1 - strlen((string) $rest), true);
            if (!$last) {
                $write('bring_down', (int) $digits[$i + 1], 'رقم بعدی مقسوم را پایین بیاور.',
                    'به رقم رنگی بالای تقسیم نگاه کن و همان را کنار حاصل تفریق بنویس.', $i + 1);
                $part = $rest * 10 + (int) $digits[$i + 1];
            }
        }

        return ['expression' => "$n ÷ $d", 'stages' => $stages, 'solution' => $board];
    }
}
