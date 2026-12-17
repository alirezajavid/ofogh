<?php

namespace Tests;

use App\Services\GameAccess;
use App\Services\LongDivision;
use App\Services\MathLab;
use PHPUnit\Framework\TestCase;

class LongDivisionTest extends TestCase
{
    public function test_digits_include_zero_and_follow_the_written_calculation(): void
    {
        $problem = LongDivision::problem(817, 8, false);
        $steps = $problem['stages'];
        $this->assertSame([8,1,0,0,8,7,1,0,2,6,1,1], array_column(array_column($steps, 'expected'), 0));
        $this->assertSame('102', $problem['solution']['quotient']);
        $this->assertSame([100, 0, 2], $problem['solution']['terms']);
        $this->assertSame('', $steps[0]['board']['divisor']);
        $this->assertSame('1', $steps[7]['board']['quotient']);
        $this->assertSame('10', $steps[8]['board']['quotient']);
        $this->assertSame('remainder', $steps[11]['key']);
    }

    public function test_whole_place_values_are_subtracted_and_aligned(): void
    {
        $this->assertCount(MathLab::COLUMN_LEVELS['column_6'], LongDivision::PRACTICE);
        foreach ([
            [485, 22, [20, 2], ['440', ' 45', ' 44', '  1']],
            [675, 21, [30, 2], ['630', ' 45', ' 42', '  3']],
            [4531, 21, [200, 10, 5], ['4200', ' 331', ' 210', ' 121', ' 105', '  16']],
        ] as [$n, $d, $terms, $rows]) {
            $problem = LongDivision::problem($n, $d, false, true);
            $this->assertSame('quotient', $problem['stages'][0]['key']);
            $this->assertSame($terms, $problem['solution']['terms']);
            $actual = array_map(fn ($row) => implode('', array_map(
                fn ($cell) => $cell === '' ? ' ' : $cell, $row['cells']
            )), $problem['solution']['rows']);
            $this->assertSame($rows, $actual);
        }
    }

    public function test_all_levels_record_one_digit_at_a_time(): void
    {
        foreach (array_keys(MathLab::COLUMN_LEVELS) as $skill) {
            $this->assertSame('columns', GameAccess::labGame($skill));
            for ($k = 0; $k < 50; $k++) {
                $problem = MathLab::generate($skill);
                $board = $problem['solution'];
                $rows = $board['rows'];
                $r = (int) implode('', end($rows)['cells']);
                $d = (int) $board['divisor'];
                $this->assertSame((int) $board['dividend'], (int) $board['quotient'] * $d + $r);
                $this->assertLessThan($d, $r);
                if ($skill === 'column_1') $this->assertSame(0, $r);
                if ($skill === 'column_2') $this->assertGreaterThan(0, $r);
                if ($skill === 'column_4') $this->assertSame('0', $board['quotient'][1]);
                if ($skill === 'column_5') $this->assertGreaterThan(9, $d);
                foreach ($problem['stages'] as $step) {
                    $digit = $step['expected'][0];
                    $this->assertTrue(MathLab::correct($step, [$digit]));
                    $this->assertFalse(MathLab::correct($step, [($digit+1)%10]));
                    $this->assertFalse(MathLab::correct($step, [$digit, 0]));
                }
            }
        }
        $this->assertSame('division', GameAccess::labGame('division'));
        $this->assertSame('area', GameAccess::labGame('area_2'));
        $this->assertSame('fractions', GameAccess::labGame('color'));
    }
}
