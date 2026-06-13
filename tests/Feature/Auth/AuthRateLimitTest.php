<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRateLimitTest extends TestCase
{
    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create([
            'email' => 'ratelimit@example.com',
            'password' => Hash::make('password'),
        ]);

        for ($i = 0; $i < 6; $i++) {
            $response = $this->postJson(route('login'), [
                'email' => $user->email,
                'password' => 'wrong',
            ]);
        }

        $response->assertStatus(429);
    }

    public function test_registration_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Rate Limit',
            'email' => 'ratelimit-register@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'mobile' => '01712345678',
            'dob' => now()->subYears(25)->format('Y-m-d'),
            'gender' => 'male',
            'school' => 'Test School',
            'designation' => 'assistant_teacher',
            'division_id' => 1,
            'district_id' => 1,
            'upazila_id' => 1,
            'agree' => true,
        ];

        for ($i = 0; $i < 4; $i++) {
            $response = $this->postJson(route('register'), array_merge($payload, [
                'email' => "ratelimit-{$i}@example.com",
                'mobile' => '017' . str_pad((string)(12345678 + $i), 8, '0'),
            ]));
        }

        $response->assertStatus(429);
    }
}
