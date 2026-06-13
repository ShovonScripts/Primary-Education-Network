<?php

namespace Tests\Unit\Models;

use App\Models\Resource;
use App\Models\ResourceDownload;
use Tests\TestCase;

class ResourceDownloadTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $download = ResourceDownload::factory()->create();
        $this->assertInstanceOf(ResourceDownload::class, $download);
    }

    public function test_downloaded_at_cast_returns_carbon_instance(): void
    {
        $download = ResourceDownload::factory()->create(['downloaded_at' => now()]);
        $this->assertInstanceOf(\Carbon\Carbon::class, $download->downloaded_at);
    }

    public function test_resource_relationship_returns_belongs_to(): void
    {
        $download = ResourceDownload::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $download->resource());
    }

    public function test_resource_relationship_returns_parent_resource(): void
    {
        $resource = Resource::factory()->create();
        $download = ResourceDownload::factory()->create(['resource_id' => $resource->id]);
        $this->assertInstanceOf(Resource::class, $download->resource);
        $this->assertEquals($resource->id, $download->resource->id);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $download = ResourceDownload::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $download->user());
    }

    public function test_user_relationship_returns_downloader_user(): void
    {
        $member = $this->createMember();
        $download = ResourceDownload::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(\App\Models\User::class, $download->user);
        $this->assertEquals($member->id, $download->user->id);
    }
}