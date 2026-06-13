<?php

namespace Tests\Unit\Enums;

use App\Enums\OpinionStatus;
use Tests\TestCase;

class OpinionStatusTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (OpinionStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_color(): void
    {
        foreach (OpinionStatus::cases() as $case) {
            $this->assertNotEmpty($case->color());
            $this->assertIsString($case->color());
        }
    }

    public function test_draft_to_published_workflow(): void
    {
        $this->assertEquals('draft', OpinionStatus::Draft->value);
        $this->assertEquals('pending', OpinionStatus::Pending->value);
        $this->assertEquals('approved', OpinionStatus::Approved->value);
        $this->assertEquals('published', OpinionStatus::Published->value);
        $this->assertEquals('rejected', OpinionStatus::Rejected->value);
    }
}
