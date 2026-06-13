<?php

namespace Tests\Unit\Enums;

use App\Enums\EventStatus;
use Tests\TestCase;

class EventStatusTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (EventStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_color(): void
    {
        foreach (EventStatus::cases() as $case) {
            $this->assertNotEmpty($case->color());
            $this->assertIsString($case->color());
        }
    }

    public function test_all_cases_have_icon(): void
    {
        foreach (EventStatus::cases() as $case) {
            $this->assertNotEmpty($case->icon());
            $this->assertIsString($case->icon());
        }
    }
}
