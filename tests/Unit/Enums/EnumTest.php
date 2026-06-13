<?php

namespace Tests\Unit\Enums;

use App\Enums\ActivityType;
use App\Enums\Designation;
use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Enums\Gender;
use App\Enums\OpinionStatus;
use App\Enums\ResourceType;
use App\Enums\Specialization;
use App\Enums\UserStatus;
use Tests\TestCase;

class EnumTest extends TestCase
{
    public function test_activity_type_all_cases_have_label_and_icon(): void
    {
        foreach (ActivityType::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertNotEmpty($case->icon());
        }
    }

    public function test_resource_type_all_cases_have_methods(): void
    {
        foreach (ResourceType::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertNotEmpty($case->color());
            $this->assertNotEmpty($case->icon());
            $this->assertIsString($case->mimes());
            $this->assertIsInt($case->maxSize());
        }
    }

    public function test_event_status_all_cases_have_label_color_icon(): void
    {
        foreach (EventStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertNotEmpty($case->color());
            $this->assertNotEmpty($case->icon());
        }
    }

    public function test_event_registration_status_all_cases(): void
    {
        foreach (EventRegistrationStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertNotEmpty($case->color());
        }
    }

    public function test_opinion_status_all_cases(): void
    {
        foreach (OpinionStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
            $this->assertNotEmpty($case->color());
        }
    }

    public function test_user_status_all_cases(): void
    {
        foreach (UserStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
    }

    public function test_gender_all_cases(): void
    {
        foreach (Gender::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
    }

    public function test_designation_all_cases(): void
    {
        foreach (Designation::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
    }

    public function test_specialization_all_cases(): void
    {
        foreach (Specialization::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
    }

    public function test_resource_type_pdf_mimes(): void
    {
        $this->assertStringContainsString('pdf', ResourceType::PDF->mimes());
    }

    public function test_resource_type_image_max_size(): void
    {
        $this->assertGreaterThan(0, ResourceType::Image->maxSize());
    }
}
