<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    private User $admin;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->createAdmin();
        $this->member = $this->createMember();
    }

    // viewAny
    public function test_view_any_admin_can_view_any(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('viewAny', User::class));
    }

    public function test_view_any_non_admin_cannot_view_any(): void
    {
        $this->assertFalse(Gate::forUser($this->member)->allows('viewAny', User::class));
    }

    // view
    public function test_view_admin_can_view_any(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('view', $this->member));
    }

    public function test_view_self_can_view_own(): void
    {
        $this->assertTrue(Gate::forUser($this->member)->allows('view', $this->member));
    }

    public function test_view_non_admin_cannot_view_other(): void
    {
        $other = $this->createMember(['email' => 'other@test.com']);

        $this->assertFalse(Gate::forUser($this->member)->allows('view', $other));
    }

    // create
    public function test_create_anyone_can_create(): void
    {
        $this->assertTrue(Gate::forUser($this->member)->allows('create', User::class));
        $this->assertTrue(Gate::forUser($this->admin)->allows('create', User::class));
    }

    // update
    public function test_update_admin_can_update_any(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('update', $this->member));
    }

    public function test_update_self_can_update_own(): void
    {
        $this->assertTrue(Gate::forUser($this->member)->allows('update', $this->member));
    }

    public function test_update_non_admin_cannot_update_other(): void
    {
        $other = $this->createMember(['email' => 'other@test.com']);

        $this->assertFalse(Gate::forUser($this->member)->allows('update', $other));
    }

    // delete
    public function test_delete_admin_can_delete_other(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('delete', $this->member));
    }

    public function test_delete_admin_cannot_delete_admin_self(): void
    {
        $this->assertFalse(Gate::forUser($this->admin)->allows('delete', $this->admin));
    }

    public function test_delete_non_admin_cannot_delete(): void
    {
        $other = $this->createMember(['email' => 'other@test.com']);

        $this->assertFalse(Gate::forUser($this->member)->allows('delete', $other));
    }

    // approve
    public function test_approve_admin_can_approve(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('approve', User::class));
    }

    public function test_approve_non_admin_cannot_approve(): void
    {
        $this->assertFalse(Gate::forUser($this->member)->allows('approve', User::class));
    }

    // suspend
    public function test_suspend_admin_can_suspend(): void
    {
        $this->assertTrue(Gate::forUser($this->admin)->allows('suspend', User::class));
    }

    public function test_suspend_non_admin_cannot_suspend(): void
    {
        $this->assertFalse(Gate::forUser($this->member)->allows('suspend', User::class));
    }
}
