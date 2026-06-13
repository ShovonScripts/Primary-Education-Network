<?php

namespace Tests\Unit\Enums;

use App\Enums\ActivityType;
use Tests\TestCase;

class ActivityTypeTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (ActivityType::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_icon(): void
    {
        foreach (ActivityType::cases() as $case) {
            $this->assertNotEmpty($case->icon());
            $this->assertIsString($case->icon());
        }
    }

    public function test_case_values_are_strings(): void
    {
        foreach (ActivityType::cases() as $case) {
            $this->assertIsString($case->value);
        }
    }
}
