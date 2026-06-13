<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_registration_page_loads(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'mobile' => '01712345678',
            'dob' => now()->subYears(30)->format('Y-m-d'),
            'gender' => 'male',
            'school' => 'Test School',
            'designation' => 'assistant_teacher',
            'division_id' => 1,
            'district_id' => 1,
            'upazila_id' => 1,
            'agree' => true,
        ]);

        $response->assertJson([
            'success' => true,
            'redirect' => route('member.dashboard'),
        ]);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_registration_requires_validation(): void
    {
        $response = $this->post(route('register'), []);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'mobile']);
    }

    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'duplicate@example.com']);

        $response = $this->post(route('register'), [
            'name' => 'Test',
            'email' => 'duplicate@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'mobile' => '01712345678',
            'gender' => 'male',
            'school' => 'Test',
            'designation' => 'assistant_teacher',
        ]);

        $response->assertSessionHasErrors(['email']);
    }
}
