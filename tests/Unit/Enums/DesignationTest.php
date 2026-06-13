<?php

namespace Tests\Unit\Enums;

use App\Enums\Designation;
use Tests\TestCase;

class DesignationTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (Designation::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_case_values_are_strings(): void
    {
        foreach (Designation::cases() as $case) {
            $this->assertIsString($case->value);
        }
    }
}
