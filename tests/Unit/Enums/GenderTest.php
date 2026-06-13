<?php

namespace Tests\Unit\Enums;

use App\Enums\Gender;
use Tests\TestCase;

class GenderTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (Gender::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_male_case(): void
    {
        $this->assertEquals('male', Gender::Male->value);
        $this->assertNotEmpty(Gender::Male->label());
    }
}
