<?php

namespace Tests\Unit\Enums;

use App\Enums\UserStatus;
use Tests\TestCase;

class UserStatusTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (UserStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_color(): void
    {
        foreach (UserStatus::cases() as $case) {
            $this->assertNotEmpty($case->color());
            $this->assertIsString($case->color());
        }
    }

    public function test_active_case(): void
    {
        $this->assertEquals('active', UserStatus::Active->value);
        $this->assertEquals('success', UserStatus::Active->color());
    }
}
