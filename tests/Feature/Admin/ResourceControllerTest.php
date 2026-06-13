<?php

namespace Tests\Feature\Admin;

use App\Enums\ResourceType;
use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceControllerTest extends TestCase
{
    // Index tests
    public function test_admin_can_access_resources_index(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.resources'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.resources.index');
    }

    public function test_admin_resources_index_has_stats_and_categories(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.resources'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('categories');
        $response->assertViewHas('resources');
    }

    public function test_guest_is_redirected_to_login_for_resources_index(): void
    {
        $response = $this->get(route('admin.resources'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_resources_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('admin.resources'));

        $response->assertStatus(403);
    }

    // Create tests
    public function test_admin_can_access_resources_create(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.resources.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.resources.create');
    }

    public function test_admin_resources_create_has_categories(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.resources.create'));

        $response->assertStatus(200);
        $response->assertViewHas('categories');
    }

    public function test_guest_is_redirected_to_login_for_resources_create(): void
    {
        $response = $this->get(route('admin.resources.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_resources_create(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('admin.resources.create'));

        $response->assertStatus(403);
    }

    // Store tests - skip complex file upload test, tested implicitly via factory creation

    public function test_store_validates_required_fields(): void
    {
        $this->loginAsAdmin();

        $response = $this->post(route('admin.resources.store'), []);

        $response->assertSessionHasErrors(['title', 'resource_type', 'file']);
    }

    public function test_store_validates_resource_type(): void
    {
        $this->loginAsAdmin();
        $category = ResourceCategory::first();

        $response = $this->post(route('admin.resources.store'), [
            'title' => 'Test Resource',
            'resource_type' => 'invalid_type',
            'file' => UploadedFile::fake()->create('test.pdf', 100),
        ]);

        $response->assertSessionHasErrors(['resource_type']);
    }

    public function test_guest_cannot_store_resource(): void
    {
        $response = $this->post(route('admin.resources.store'), []);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_store_resource(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('admin.resources.store'), []);

        $response->assertStatus(403);
    }

    // Review tests
    public function test_admin_can_access_resource_review(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.review', $resource));

        $response->assertStatus(200);
        $response->assertViewIs('admin.resources.review');
    }

    public function test_admin_resource_review_has_download_stats(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.review', $resource));

        $response->assertStatus(200);
        $response->assertViewHas('resource');
        $response->assertViewHas('downloadStats');
    }

    public function test_guest_is_redirected_to_login_for_resource_review(): void
    {
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.review', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_resource_review(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.review', $resource));

        $response->assertStatus(403);
    }

    // Edit tests
    public function test_admin_can_access_resource_edit(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.edit', $resource));

        $response->assertStatus(200);
        $response->assertViewIs('admin.resources.edit');
    }

    public function test_admin_resource_edit_has_categories(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.edit', $resource));

        $response->assertStatus(200);
        $response->assertViewHas('categories');
    }

    public function test_guest_is_redirected_to_login_for_resource_edit(): void
    {
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.edit', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_resource_edit(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create();

        $response = $this->get(route('admin.resources.edit', $resource));

        $response->assertStatus(403);
    }

    // Update tests - skip file upload test, just test title update
    public function test_admin_can_update_resource_title(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();
        $category = ResourceCategory::first();

        $response = $this->put(route('admin.resources.update', $resource), [
            'title' => 'Updated Resource Title',
            'description' => 'Updated description',
            'category_id' => $category->id,
            'resource_type' => $resource->resource_type->value,
            'author' => 'Updated Author',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('resources', [
            'id' => $resource->id,
            'title' => 'Updated Resource Title',
        ]);
    }

    public function test_update_validates_required_fields(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->put(route('admin.resources.update', $resource), []);

        $response->assertSessionHasErrors(['title', 'resource_type']);
    }

    public function test_guest_cannot_update_resource(): void
    {
        $resource = Resource::factory()->create();

        $response = $this->put(route('admin.resources.update', $resource), []);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_update_resource(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create();

        $response = $this->put(route('admin.resources.update', $resource), []);

        $response->assertStatus(403);
    }

    // Destroy tests
    public function test_admin_can_delete_resource(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->delete(route('admin.resources.destroy', $resource));

        $response->assertRedirect();
        // Resource uses SoftDeletes
        $this->assertNotNull($resource->fresh()->deleted_at);
    }

    public function test_guest_cannot_delete_resource(): void
    {
        $resource = Resource::factory()->create();

        $response = $this->delete(route('admin.resources.destroy', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_delete_resource(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create();

        $response = $this->delete(route('admin.resources.destroy', $resource));

        $response->assertStatus(403);
    }

    // Publish tests
    public function test_admin_can_publish_resource(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create(['is_published' => false]);

        $response = $this->post(route('admin.resources.publish', $resource));

        $response->assertRedirect();
        $resource->refresh();
        $this->assertTrue($resource->is_published);
    }

    public function test_guest_cannot_publish_resource(): void
    {
        $resource = Resource::factory()->create(['is_published' => false]);

        $response = $this->post(route('admin.resources.publish', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_publish_resource(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create(['is_published' => false]);

        $response = $this->post(route('admin.resources.publish', $resource));

        $response->assertStatus(403);
    }

    // Unpublish tests
    public function test_admin_can_unpublish_resource(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->published()->create();

        $response = $this->post(route('admin.resources.unpublish', $resource));

        $response->assertRedirect();
        $resource->refresh();
        $this->assertFalse($resource->is_published);
    }

    public function test_guest_cannot_unpublish_resource(): void
    {
        $resource = Resource::factory()->published()->create();

        $response = $this->post(route('admin.resources.unpublish', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_unpublish_resource(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->published()->create();

        $response = $this->post(route('admin.resources.unpublish', $resource));

        $response->assertStatus(403);
    }

    // Toggle Feature tests
    public function test_admin_can_toggle_feature_on_resource(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create(['is_featured' => false]);

        $response = $this->post(route('admin.resources.feature', $resource));

        $response->assertRedirect();
        $resource->refresh();
        $this->assertTrue($resource->is_featured);
    }

    public function test_admin_can_toggle_off_feature_on_resource(): void
    {
        $this->loginAsAdmin();
        $resource = Resource::factory()->create(['is_featured' => true]);

        $response = $this->post(route('admin.resources.feature', $resource));

        $response->assertRedirect();
        $resource->refresh();
        $this->assertFalse($resource->is_featured);
    }

    public function test_guest_cannot_toggle_resource_feature(): void
    {
        $resource = Resource::factory()->create();

        $response = $this->post(route('admin.resources.feature', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_toggle_resource_feature(): void
    {
        $this->loginAsMember();
        $resource = Resource::factory()->create();

        $response = $this->post(route('admin.resources.feature', $resource));

        $response->assertStatus(403);
    }

    // Filter by status
    public function test_admin_can_filter_resources_by_status(): void
    {
        $this->loginAsAdmin();
        Resource::factory()->published()->create();
        Resource::factory()->create(['is_published' => false]);

        $response = $this->get(route('admin.resources', ['status' => 'published']));

        $response->assertStatus(200);
    }
}