<?php

namespace Tests\Unit\Services;

use App\Events\UserRegistered;
use App\Services\RegistrationService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrationServiceTest extends TestCase
{
    public function test_register_creates_user(): void
    {
        Event::fake([UserRegistered::class]);

        $service = app(RegistrationService::class);
        $user = $service->register([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'mobile' => '01712345678',
            'gender' => 'male',
            'school' => 'Test School',
            'designation' => 'assistant_teacher',
            'division_id' => 1,
            'district_id' => 1,
            'upazila_id' => 1,
        ]);

        $this->assertNotNull($user->id);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertTrue($user->hasRole('member'));
        $this->assertNotNull($user->teacherProfile);

        Event::assertDispatched(UserRegistered::class);
    }
}
