<?php

namespace Tests;

use App\Services\GameAccess;
use App\Services\MathLab;
use App\Services\Workshop;
use PHPUnit\Framework\TestCase;

class WorkshopTest extends TestCase
{
    public function test_all_exercises_and_digits(): void
    {
        foreach (Workshop::LEVELS as $game => $levels) {
            foreach ($levels as $skill => $count) {
                $this->assertSame($game, GameAccess::labGame($skill));
                for ($i=0; $i<$count; $i++) {
                    $exercise = Workshop::generate($skill,$i);
                    $result = $exercise['solution'];
                    foreach ($exercise['stages'] as $s) {
                        $this->assertTrue(isset(MathLab::STAGES[$s['key']]));
                        $this->assertTrue(MathLab::correct($s,$s['expected']));
                        $this->assertFalse(MathLab::correct($s,[]));
                        if ($s['kind']==='digit') {
                            $this->assertSame('', $s['board']['rows'][$s['row']][$s['slot']]);
                            $this->assertSame($s['expected'][0], (int)$result['rows'][$s['row']][$s['slot']]);
                        }
                    }
                    if ($game==='factory') {
                        $rows = $result['rows'];
                        $this->assertSame($result['a']*$result['b'], (int)implode('',end($rows)));
                    } elseif (isset($result['near'])) {
                        $this->assertSame((int)round($result['number']/$result['unit'])*$result['unit'],$result['near']);
                    }
                }
            }
        }
    }

    public function test_axis_tolerance_and_carry(): void
    {
        $axis = Workshop::generate('est_5',0)['stages'][0];
        $this->assertTrue(MathLab::correct($axis,[1300]));
        $this->assertFalse(MathLab::correct($axis,[1400]));
        $steps = Workshop::generate('mul_4',0)['stages'];
        $this->assertSame(6,$steps[3]['carry']);
        $this->assertSame([4],$steps[3]['expected']);
    }
}
