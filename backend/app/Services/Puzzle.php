<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class Puzzle
{
    private const MAX_PHRASE_CHARACTERS = 35;
    private const ALPHABET = 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهیآ';
    private int $searches = 0;

    public function make(array $settings): array
    {
        $phrase = $settings['phrase'];
        $allowedCharacters = '/\A['.self::ALPHABET.'\p{Z}\x09-\x0D\x{0085}\x{200C}]*\z/u';
        if (preg_match($allowedCharacters, $phrase) !== 1) {
            throw ValidationException::withMessages(['phrase' => 'جملهٔ رمز نمی‌تواند کاراکتر غیر فارسی داشته باشد.']);
        }

        if (preg_match_all('/[^\p{Z}\x09-\x0D\x{0085}]/u', $phrase) > self::MAX_PHRASE_CHARACTERS) {
            throw ValidationException::withMessages(['phrase' => 'جملهٔ مخفی حداکثر ۳۵ کاراکتر بدون احتساب فاصله‌ها دارد.']);
        }

        $phrase = str_replace("\u{200C}", '', $phrase);
        $words = preg_split('/\s+/u', trim($phrase), -1, PREG_SPLIT_NO_EMPTY);
        $characters = preg_split('//u', implode('', $words), -1, PREG_SPLIT_NO_EMPTY);
        $alphabet = preg_split('//u', self::ALPHABET, -1, PREG_SPLIT_NO_EMPTY);
        if (!$characters) {
            throw ValidationException::withMessages(['phrase' => 'جملهٔ مخفی باید دست‌کم یک حرف فارسی داشته باشد.']);
        }

        $multiplications = $divisions = [];
        foreach ($settings['bases'] ?? [] as $base) {
            for ($factor = 2; $factor <= 9; $factor++) {
                $multiplications[$base * $factor][] = [$base, '×', $factor];
            }
        }
        for ($a = $settings['dividend_min']; $a <= $settings['dividend_max']; $a++) {
            for ($b = $settings['divisor_min']; $b <= $settings['divisor_max']; $b++) {
                if ($a >= $b) {
                    $divisions[intdiv($a, $b)][] = [$a, '÷', $b];
                }
            }
        }
        $counts = array_count_values($characters);
        arsort($counts);
        $letters = array_keys($counts);
        $goal = (int) round(count($characters) * $settings['multiply_percent'] / 100);
        $this->searches = 0;
        $assigned = $this->assign($letters, $counts, $goal, $multiplications, $divisions);
        if (!$assigned) {
            throw ValidationException::withMessages(['phrase' => 'برای این جمله و درصد انتخابی کد یکتا کافی نیست. پایه‌های ضرب یا بازهٔ تقسیم را بیشتر کن.']);
        }
        $rows = [];
        foreach ($words as $word) {
            $problems = [];
            foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) as $letter) {
                [$code, $count] = $assigned[$letter];
                $choices = $count > 0 ? $multiplications[$code] : $divisions[$code];
                $assigned[$letter][1]--;
                $problems[] = $choices[array_rand($choices)];
            }
            $rows[] = array_chunk($problems, 7);
        }
        $key = [];
        $spare = 1;
        foreach ($alphabet as $letter) {
            if ($letter === 'آ' && !isset($assigned[$letter])) {
                continue;
            }
            if (isset($assigned[$letter])) {
                $key[$letter] = $assigned[$letter][0];
                continue;
            }
            while (in_array($spare, array_column($assigned, 0), true)) {
                $spare++;
            }
            $key[$letter] = $spare++;
        }
        $exampleLetter = array_key_first($key);
        foreach ($key as $letter => $code) {
            if (!isset($assigned[$letter])) {
                $exampleLetter = $letter;
                break;
            }
        }

        return ['rows' => $rows, 'key' => $key, 'multiplications' => $goal,
            'total' => count($characters), 'example' => [$exampleLetter, $key[$exampleLetter]]];
    }

    private function assign(array $letters, array $counts, int $goal, array $multiply, array $divide, array $assigned = [], array $used = []): ?array
    {
        if (++$this->searches > 30000) {
            return null;
        }
        if (!$letters) {
            return $goal === 0 ? $assigned : null;
        }
        $letter = array_shift($letters);
        $count = $counts[$letter];
        $remaining = array_sum(array_intersect_key($counts, array_flip($letters)));
        $products = array_keys($multiply + $divide);
        usort($products, fn ($a, $b) => (int) isset($multiply[$b], $divide[$b]) <=> (int) isset($multiply[$a], $divide[$a]));
        foreach ($products as $code) {
            if (isset($used[$code])) {
                continue;
            }
            $min = max(isset($divide[$code]) ? 0 : $count, $goal - $remaining);
            $max = min(isset($multiply[$code]) ? $count : 0, $goal);
            for ($n = $max; $n >= $min; $n--) {
                $match = $this->assign($letters, $counts, $goal - $n, $multiply, $divide, $assigned + [$letter => [$code, $n]], $used + [$code => true]);
                if ($match) {
                    return $match;
                }
            }
        }

        return null;
    }
}
