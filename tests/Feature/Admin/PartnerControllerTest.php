<?php

namespace Tests\Feature\Admin;

use App\Models\Partner;
use Tests\TestCase;

class PartnerControllerTest extends TestCase
{
    public function test_admin_can_access_partners_index(): void
    {
        $this->loginAsAdmin();

        $this->get(route('admin.partners'))->assertStatus(200);
    }

    public function test_guest_and_non_admin_cannot_access_partners(): void
    {
        $this->get(route('admin.partners'))->assertRedirect(route('login'));

        $this->loginAsMember();
        $this->get(route('admin.partners'))->assertStatus(403);
    }

    public function test_admin_can_create_and_store_partner_with_null_sort_order(): void
    {
        $this->loginAsAdmin();

        $this->get(route('admin.partners.create'))->assertStatus(200);

        $response = $this->post(route('admin.partners.store'), [
            'name' => 'Test Partner Org',
            'url' => 'https://example.org',
            'sort_order' => null,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.partners'));
        $this->assertDatabaseHas('partners', [
            'name' => 'Test Partner Org',
            'url' => 'https://example.org',
            'sort_order' => 0,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_edit_update_toggle_and_delete_partner(): void
    {
        $admin = $this->loginAsAdmin();

        $partner = Partner::create([
            'user_id' => $admin->id,
            'name' => 'Old Partner',
            'url' => 'https://old.example.org',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->get(route('admin.partners.edit', $partner))->assertStatus(200);

        $this->put(route('admin.partners.update', $partner), [
            'name' => 'Updated Partner',
            'url' => 'https://new.example.org',
            'sort_order' => null,
        ])->assertRedirect(route('admin.partners'));

        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'name' => 'Updated Partner',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $this->postJson(route('admin.partners.toggle-active', $partner))
            ->assertStatus(200)
            ->assertJson(['success' => true, 'is_active' => true]);

        $this->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners'));

        $this->assertSoftDeleted('partners', ['id' => $partner->id]);
    }

    public function test_admin_search_redirects_cleanly(): void
    {
        $this->loginAsAdmin();

        $this->get(route('admin.search', ['q' => 'rahim']))
            ->assertRedirect(route('admin.members', ['search' => 'rahim']));

        $this->get(route('admin.search'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
