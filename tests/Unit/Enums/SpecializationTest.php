<?php

namespace Tests\Unit\Enums;

use App\Enums\Specialization;
use Tests\TestCase;

class SpecializationTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (Specialization::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_case_values_are_strings(): void
    {
        foreach (Specialization::cases() as $case) {
            $this->assertIsString($case->value);
        }
    }
}
