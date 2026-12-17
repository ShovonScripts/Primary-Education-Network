<?php

namespace Tests\Feature\Resource;

use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ResourceWorkflowTest extends TestCase
{
    public function test_public_can_view_resources_page(): void
    {
        $response = $this->get(route('resources'));
        $response->assertStatus(200);
    }

    public function test_public_can_view_published_resource(): void
    {
        $resource = Resource::factory()->published()->create();

        $response = $this->get(route('resources.show', $resource));
        $response->assertStatus(200);
    }

    public function test_member_can_view_resources(): void
    {
        $this->loginAsMember();
        $response = $this->get(route('member.resources'));
        $response->assertStatus(200);
    }

    public function test_admin_can_create_resource(): void
    {
        $this->loginAsAdmin();

        $file = UploadedFile::fake()->create('document.pdf', 1024);

        $response = $this->post(route('admin.resources.store'), [
            'title' => 'Test Resource',
            'description' => 'Test description',
            'category_id' => ResourceCategory::first()->id,
            'resource_type' => 'pdf',
            'file' => $file,
            'author' => 'Test Author',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('resources', ['title' => 'Test Resource']);
    }

    public function test_admin_can_publish_resource(): void
    {
        $admin = $this->loginAsAdmin();
        $resource = Resource::factory()->create();

        $response = $this->post(route('admin.resources.publish', $resource));

        $response->assertRedirect();
        $this->assertTrue($resource->fresh()->is_published);
    }

    public function test_admin_can_unpublish_resource(): void
    {
        $admin = $this->loginAsAdmin();
        $resource = Resource::factory()->published()->create();

        $response = $this->post(route('admin.resources.unpublish', $resource));

        $response->assertRedirect();
        $this->assertFalse($resource->fresh()->is_published);
    }
}
