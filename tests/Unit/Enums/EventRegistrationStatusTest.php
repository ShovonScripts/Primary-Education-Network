<?php

namespace Tests\Unit\Enums;

use App\Enums\EventRegistrationStatus;
use Tests\TestCase;

class EventRegistrationStatusTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (EventRegistrationStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_color(): void
    {
        foreach (EventRegistrationStatus::cases() as $case) {
            $this->assertNotEmpty($case->color());
            $this->assertIsString($case->color());
        }
    }

    public function test_registered_case(): void
    {
        $this->assertEquals('registered', EventRegistrationStatus::Registered->value);
    }
}
