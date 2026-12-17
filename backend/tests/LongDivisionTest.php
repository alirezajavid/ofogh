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
        $this->assertSame([8,1,8,0,1,0,0,1,7,2,6,1,1], array_column(array_column($steps, 'expected'), 0));
        $this->assertSame('102', $problem['solution']['quotient']);
        $this->assertSame('', $steps[0]['board']['divisor']);
        $this->assertSame('1', $steps[5]['board']['quotient']);
        $this->assertSame('bring_down', $steps[4]['key']);
        $this->assertSame('remainder', $steps[12]['key']);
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
