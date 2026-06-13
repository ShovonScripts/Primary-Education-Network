<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    public function test_email_verification_screen_redirects_unverified_user(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        $response = $this->get(route('verification.notice'));
        $response->assertRedirect();
        $response->assertSessionHas('warning');
    }

    public function test_email_can_be_verified(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        Event::fake([Verified::class]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->get($verificationUrl);

        $response->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        Event::assertDispatched(Verified::class);
    }

    public function test_verification_email_can_be_resent(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        $response = $this->post(route('verification.send'));

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_already_verified_user_is_redirected(): void
    {
        $user = $this->createMember();
        $this->actingAs($user);

        $response = $this->get(route('verification.notice'));
        $response->assertRedirect(route('member.dashboard'));
    }
}
