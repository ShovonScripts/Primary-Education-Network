<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class AuthMiddlewareTest extends TestCase
{
    public function test_guest_is_redirected_from_member_routes(): void
    {
        $response = $this->get(route('member.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_member_can_access_member_routes(): void
    {
        $this->loginAsMember();
        $response = $this->get(route('member.dashboard'));
        $response->assertStatus(200);
    }

    public function test_guest_can_access_public_routes(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_guest_can_access_login_page(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
    }

    public function test_guest_can_access_register_page(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
    }

    public function test_authenticated_user_is_redirected_from_guest_routes(): void
    {
        $this->loginAsMember();
        $response = $this->get(route('login'));
        $response->assertRedirect();
    }
}
