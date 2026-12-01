<?php

namespace Tests;

use App\Services\MathLab;
use PHPUnit\Framework\TestCase;

class MathLabTest extends TestCase
{
    public function test_generated_stages_have_valid_answers(): void
    {
        foreach (array_keys(MathLab::SKILLS) as $skill) {
            for ($i = 0; $i < 100; $i++) {
                $problem = MathLab::generate($skill);
                $this->assertNotEmpty($problem['stages']);
                foreach ($problem['stages'] as $step) {
                    $answer = $step['expected'];
                    if ($step['kind'] === 'cells') {
                        $start = $step['mode'] === 'remove' ? 0 : $step['painted'];
                        $answer = $answer[0] ? range($start, $start + $answer[0] - 1) : [];
                    }
                    $this->assertTrue(MathLab::correct($step, $answer), $skill.' '.json_encode($step));
                }
            }
        }
    }

    public function test_fraction_equivalence_and_zero_denominator(): void
    {
        $step = ['kind' => 'fraction', 'expected' => [1, 6], 'exact' => false];
        $this->assertTrue(MathLab::correct($step, [2, 12]));
        $this->assertFalse(MathLab::correct($step, [1, 0]));
        $step['exact'] = true;
        $this->assertFalse(MathLab::correct($step, [2, 12]));
    }

    public function test_subtraction_cannot_remove_unpainted_cells_or_duplicates(): void
    {
        $step = ['kind' => 'cells', 'expected' => [1], 'mode' => 'remove', 'parts' => 6, 'painted' => 2];
        $this->assertTrue(MathLab::correct($step, [1]));
        $this->assertFalse(MathLab::correct($step, [2]));
        $step['expected'] = [2];
        $this->assertFalse(MathLab::correct($step, [1, 1]));
    }
}
