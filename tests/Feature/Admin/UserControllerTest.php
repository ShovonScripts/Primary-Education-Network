<?php

namespace Tests\Feature\Admin;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    // Index tests
    public function test_admin_can_access_members_index(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.members'));

        $response->assertStatus(200);
    }

    public function test_guest_is_redirected_to_login_for_members_index(): void
    {
        $response = $this->get(route('admin.members'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_members_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('admin.members'));

        $response->assertStatus(403);
    }

    // Approve tests
    public function test_admin_can_approve_pending_member(): void
    {
        $this->loginAsAdmin();
        $pendingUser = User::factory()->pending()->create();
        $pendingUser->assignRole('member');

        $response = $this->post(route('admin.members.approve', $pendingUser));

        $response->assertRedirect();
        $pendingUser->refresh();
        $this->assertEquals(UserStatus::Active, $pendingUser->status);
    }

    public function test_guest_cannot_approve_member(): void
    {
        $pendingUser = User::factory()->pending()->create();

        $response = $this->post(route('admin.members.approve', $pendingUser));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_approve_member(): void
    {
        $this->loginAsMember();
        $pendingUser = User::factory()->pending()->create();

        $response = $this->post(route('admin.members.approve', $pendingUser));

        $response->assertStatus(403);
    }

    // Reject tests
    public function test_admin_can_reject_pending_member(): void
    {
        $this->loginAsAdmin();
        $pendingUser = User::factory()->pending()->create();
        $pendingUser->assignRole('member');

        $response = $this->post(route('admin.members.reject', $pendingUser), [
            'reason' => 'Incomplete profile information',
        ]);

        $response->assertRedirect();
        $pendingUser->refresh();
        $this->assertEquals(UserStatus::Rejected, $pendingUser->status);
    }

    public function test_admin_can_reject_pending_member_without_reason(): void
    {
        $this->loginAsAdmin();
        $pendingUser = User::factory()->pending()->create();
        $pendingUser->assignRole('member');

        $response = $this->post(route('admin.members.reject', $pendingUser));

        $response->assertRedirect();
        $pendingUser->refresh();
        $this->assertEquals(UserStatus::Rejected, $pendingUser->status);
    }

    public function test_guest_cannot_reject_member(): void
    {
        $pendingUser = User::factory()->pending()->create();

        $response = $this->post(route('admin.members.reject', $pendingUser));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_reject_member(): void
    {
        $this->loginAsMember();
        $pendingUser = User::factory()->pending()->create();

        $response = $this->post(route('admin.members.reject', $pendingUser));

        $response->assertStatus(403);
    }

    // Suspend tests
    public function test_admin_can_suspend_active_member(): void
    {
        $this->loginAsAdmin();
        $member = User::factory()->create();
        $member->assignRole('member');

        $response = $this->post(route('admin.members.suspend', $member), [
            'reason' => 'Violation of terms of service',
        ]);

        $response->assertRedirect();
        $member->refresh();
        $this->assertEquals(UserStatus::Suspended, $member->status);
    }

    public function test_admin_can_suspend_member_without_reason(): void
    {
        $this->loginAsAdmin();
        $member = User::factory()->create();
        $member->assignRole('member');

        $response = $this->post(route('admin.members.suspend', $member));

        $response->assertRedirect();
        $member->refresh();
        $this->assertEquals(UserStatus::Suspended, $member->status);
    }

    public function test_guest_cannot_suspend_member(): void
    {
        $member = User::factory()->create();

        $response = $this->post(route('admin.members.suspend', $member));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_suspend_member(): void
    {
        $this->loginAsMember();
        $member = User::factory()->create();

        $response = $this->post(route('admin.members.suspend', $member));

        $response->assertStatus(403);
    }

    // Destroy tests
    public function test_admin_can_delete_non_admin_member(): void
    {
        $this->loginAsAdmin();
        $member = User::factory()->create();
        $member->assignRole('member');

        $response = $this->delete(route('admin.members.destroy', $member));

        $response->assertRedirect();
        // User uses SoftDeletes, so check deleted_at is set
        $this->assertNotNull($member->fresh()->deleted_at);
    }

    public function test_admin_cannot_delete_another_admin(): void
    {
        $admin = $this->loginAsAdmin();
        $otherAdmin = User::factory()->create();
        $otherAdmin->assignRole('admin');

        $response = $this->delete(route('admin.members.destroy', $otherAdmin));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        // Other admin should NOT be soft deleted
        $this->assertNull($otherAdmin->fresh()->deleted_at);
    }

    public function test_guest_cannot_delete_member(): void
    {
        $member = User::factory()->create();

        $response = $this->delete(route('admin.members.destroy', $member));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_delete_member(): void
    {
        $this->loginAsMember();
        $member = User::factory()->create();

        $response = $this->delete(route('admin.members.destroy', $member));

        $response->assertStatus(403);
    }

    // Filter by status
    public function test_admin_can_filter_members_by_status(): void
    {
        $this->loginAsAdmin();
        User::factory()->pending()->create();
        User::factory()->suspended()->create();

        $response = $this->get(route('admin.members', ['status' => 'pending']));

        $response->assertStatus(200);
    }

    // Search
    public function test_admin_can_search_members(): void
    {
        $this->loginAsAdmin();
        User::factory()->create(['name' => 'Test Member Name']);

        $response = $this->get(route('admin.members', ['search' => 'Test Member']));

        $response->assertStatus(200);
    }
}
