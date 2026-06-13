<?php

namespace Tests\Feature\Member;

use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceControllerTest extends TestCase
{
    // Index tests
    public function test_authenticated_member_can_access_resources_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.resources'));

        $response->assertStatus(200);
        $response->assertViewIs('member.resources.index');
    }

    public function test_guest_is_redirected_to_login_for_index(): void
    {
        $response = $this->get(route('member.resources'));

        $response->assertRedirect(route('login'));
    }

    public function test_resources_index_shows_downloads_and_recent_resources(): void
    {
        $member = $this->loginAsMember();
        Resource::factory()->published()->count(3)->create();

        $response = $this->get(route('member.resources'));

        $response->assertStatus(200);
        $response->assertViewHas('downloads');
        $response->assertViewHas('recentResources');
    }

    // Download tests
    public function test_member_can_download_published_resource(): void
    {
        Storage::fake('public');
        
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create([
            'file' => 'resources/test-file.pdf',
            'resource_type' => \App\Enums\ResourceType::PDF,
        ]);
        
        Storage::disk('public')->put('resources/test-file.pdf', 'fake pdf content');

        $response = $this->post(route('member.resources.download', $resource));

        $response->assertStatus(200);
        $this->assertDatabaseHas('resource_downloads', [
            'resource_id' => $resource->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_download_records_download_count(): void
    {
        Storage::fake('public');
        
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create([
            'file' => 'resources/test-file.pdf',
            'download_count' => 0,
        ]);
        
        Storage::disk('public')->put('resources/test-file.pdf', 'fake pdf content');

        $this->post(route('member.resources.download', $resource));

        $resource->refresh();
        $this->assertEquals(1, $resource->download_count);
    }

    public function test_member_cannot_download_unpublished_resource(): void
    {
        $member = $this->loginAsMember();
        $resource = Resource::factory()->create(['is_published' => false]);

        $response = $this->post(route('member.resources.download', $resource));

        $response->assertStatus(403);
    }

    public function test_download_creates_download_record(): void
    {
        Storage::fake('public');
        
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create([
            'file' => 'resources/test-file.pdf',
        ]);
        
        Storage::disk('public')->put('resources/test-file.pdf', 'fake pdf content');

        $this->post(route('member.resources.download', $resource));

        $this->assertDatabaseHas('resource_downloads', [
            'resource_id' => $resource->id,
            'user_id' => $member->id,
            'ip_address' => '127.0.0.1',
        ]);
    }

    public function test_guest_cannot_download_resource(): void
    {
        $resource = Resource::factory()->published()->create();

        $response = $this->post(route('member.resources.download', $resource));

        $response->assertRedirect(route('login'));
    }

    public function test_download_returns_404_when_file_missing(): void
    {
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create([
            'file' => null,
        ]);

        $response = $this->post(route('member.resources.download', $resource));

        $response->assertStatus(404);
    }

    public function test_video_resource_redirects_to_url(): void
    {
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create([
            'resource_type' => \App\Enums\ResourceType::Video,
            'file_url' => 'https://example.com/video.mp4',
        ]);

        $response = $this->post(route('member.resources.download', $resource));

        $response->assertRedirect('https://example.com/video.mp4');
    }

    public function test_member_can_view_own_download_history(): void
    {
        $member = $this->loginAsMember();
        $resource = Resource::factory()->published()->create();
        ResourceDownload::create([
            'resource_id' => $resource->id,
            'user_id' => $member->id,
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->get(route('member.resources'));

        $response->assertStatus(200);
        $response->assertViewHas('downloads');
    }

    public function test_member_only_sees_own_downloads(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $resource = Resource::factory()->published()->create();
        
        ResourceDownload::create([
            'resource_id' => $resource->id,
            'user_id' => $otherUser->id,
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->get(route('member.resources'));

        $response->assertStatus(200);
        $downloads = $response->viewData('downloads');
        $this->assertEquals(0, $downloads->total());
    }
}