<?php

namespace Tests\Unit\Services;

use App\Enums\Designation;
use App\Enums\Specialization;
use App\Models\User;
use App\Services\ProfileCompletionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileCompletionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ProfileCompletionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProfileCompletionService();
    }

    protected function createMinimalUser(): User
    {
        $user = User::factory()->create([
            'name' => '',
            'email' => '',
            'mobile' => '',
            'dob' => null,
            'gender' => null,
            'school' => '',
            'designation' => null,
            'division_id' => null,
            'district_id' => null,
            'upazila_id' => null,
            'bio' => '',
            'specialization' => null,
            'photo' => '',
            'email_verified_at' => null,
        ]);

        $user->assignRole('member');

        return $user;
    }

    public function test_returns_zero_for_user_with_no_fields(): void
    {
        $user = $this->createMinimalUser();

        $percentage = $this->service->calculate($user);

        $this->assertEquals(0, $percentage);
    }

    public function test_returns_ten_percent_for_verified_email_only(): void
    {
        $user = $this->createMinimalUser();
        $user->email_verified_at = now();
        $user->save();

        $percentage = $this->service->calculate($user);

        // Verification is worth 10%
        $this->assertEquals(10, $percentage);
    }

    public function test_returns_correct_percentage_for_required_fields_only(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->mobile = '1234567890';
        $user->dob = '1990-01-01';
        $user->gender = 'male';
        $user->email_verified_at = now();
        $user->save();

        // Required fields: 5 fields worth 40% total (8% each) = 40%
        // Verification: 10%
        // Total should be 50%
        $percentage = $this->service->calculate($user);

        $this->assertEquals(50, $percentage);
    }

    public function test_returns_correct_percentage_for_all_profile_fields(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->mobile = '1234567890';
        $user->dob = '1990-01-01';
        $user->gender = 'male';
        $user->school = 'Test School';
        $user->designation = Designation::AssistantTeacher;
        $user->division_id = 1;
        $user->district_id = 1;
        $user->upazila_id = 1;
        $user->email_verified_at = now();
        $user->save();

        // Required fields (40%) + Profile fields (35%) + Verification (10%) = 85%
        $percentage = $this->service->calculate($user);

        $this->assertEquals(85, $percentage);
    }

    public function test_returns_hundred_percent_for_fully_completed_profile(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->mobile = '1234567890';
        $user->dob = '1990-01-01';
        $user->gender = 'male';
        $user->school = 'Test School';
        $user->designation = Designation::AssistantTeacher;
        $user->division_id = 1;
        $user->district_id = 1;
        $user->upazila_id = 1;
        $user->bio = 'Test bio';
        $user->specialization = Specialization::PrimaryEducation;
        $user->photo = 'photo.jpg';
        $user->email_verified_at = now();
        $user->save();

        $percentage = $this->service->calculate($user);

        $this->assertEquals(100, $percentage);
    }

    public function test_get_missing_fields_returns_all_required_and_profile_fields_when_empty(): void
    {
        $user = $this->createMinimalUser();

        $missing = $this->service->getMissingFields($user);

        $this->assertIsArray($missing);
        $this->assertContains('name', $missing);
        $this->assertContains('email', $missing);
        $this->assertContains('mobile', $missing);
        $this->assertContains('dob', $missing);
        $this->assertContains('gender', $missing);
        $this->assertContains('school', $missing);
        $this->assertContains('designation', $missing);
        $this->assertContains('division_id', $missing);
        $this->assertContains('district_id', $missing);
        $this->assertContains('upazila_id', $missing);
    }

    public function test_get_missing_fields_returns_empty_when_all_filled(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->mobile = '1234567890';
        $user->dob = '1990-01-01';
        $user->gender = 'male';
        $user->school = 'Test School';
        $user->designation = Designation::AssistantTeacher;
        $user->division_id = 1;
        $user->district_id = 1;
        $user->upazila_id = 1;
        $user->save();

        $missing = $this->service->getMissingFields($user);

        $this->assertIsArray($missing);
        $this->assertEmpty($missing);
    }

    public function test_get_missing_fields_returns_partial_list(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->save();

        $missing = $this->service->getMissingFields($user);

        $this->assertIsArray($missing);
        $this->assertContains('mobile', $missing);
        $this->assertContains('dob', $missing);
        $this->assertContains('gender', $missing);
        $this->assertContains('school', $missing);
        $this->assertNotContains('name', $missing);
        $this->assertNotContains('email', $missing);
    }

    public function test_percentage_does_not_exceed_hundred(): void
    {
        $user = $this->createMinimalUser();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->mobile = '1234567890';
        $user->dob = '1990-01-01';
        $user->gender = 'male';
        $user->school = 'Test School';
        $user->designation = Designation::AssistantTeacher;
        $user->division_id = 1;
        $user->district_id = 1;
        $user->upazila_id = 1;
        $user->bio = 'Test bio';
        $user->specialization = Specialization::PrimaryEducation;
        $user->photo = 'photo.jpg';
        $user->email_verified_at = now();
        $user->save();

        $percentage = $this->service->calculate($user);

        $this->assertLessThanOrEqual(100, $percentage);
    }
}