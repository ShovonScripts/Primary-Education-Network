<?php

namespace Tests\Unit\Enums;

use App\Enums\ResourceType;
use Tests\TestCase;

class ResourceTypeTest extends TestCase
{
    public function test_all_cases_have_label(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertIsString($case->label());
        }
    }

    public function test_all_cases_have_color(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertNotEmpty($case->color());
            $this->assertIsString($case->color());
        }
    }

    public function test_all_cases_have_icon(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertNotEmpty($case->icon());
            $this->assertIsString($case->icon());
        }
    }

    public function test_pdf_mimes(): void
    {
        $this->assertStringContainsString('pdf', ResourceType::PDF->mimes());
    }

    public function test_image_max_size(): void
    {
        $this->assertGreaterThan(0, ResourceType::Image->maxSize());
    }

    public function test_mimes_returns_string(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertIsString($case->mimes());
        }
    }

    public function test_max_size_returns_int(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertIsInt($case->maxSize());
        }
    }
}
