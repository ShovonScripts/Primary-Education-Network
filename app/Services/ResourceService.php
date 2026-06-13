<?php

namespace App\Services;

use App\Events\ResourceDownloaded;
use App\Events\ResourcePublished;
use App\Events\ResourceUploaded;
use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResourceService
{
    public function upload(User $user, array $data, ?Request $request = null): Resource
    {
        $data['user_id'] = $user->id;

        if ($request && $request->hasFile('file')) {
            $file = $request->file('file');
            $data['file'] = $file->store('resources', 'public');
            $data['file_size'] = $file->getSize();
        }

        if ($request && $request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('resources/thumbnails', 'public');
        }

        if (!isset($data['resource_type'])) {
            $data['resource_type'] = 'pdf';
        }

        $resource = new Resource($data);
        $resource->slug = Str::slug($resource->title) . '-' . Str::random(6);
        $resource->save();

        if ($resource->is_published && $resource->published_at === null) {
            $resource->update(['published_at' => now()]);
        }

        event(new ResourceUploaded($resource, $user));

        $this->clearPublicCache();

        return $resource;
    }

    public function update(Resource $resource, array $data, ?Request $request = null): Resource
    {
        if ($request && $request->hasFile('file')) {
            if ($resource->file) {
                Storage::disk('public')->delete($resource->file);
            }
            $file = $request->file('file');
            $data['file'] = $file->store('resources', 'public');
            $data['file_size'] = $file->getSize();
        }

        if ($request && $request->hasFile('thumbnail')) {
            if ($resource->thumbnail) {
                Storage::disk('public')->delete($resource->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('resources/thumbnails', 'public');
        }

        $resource->update($data);

        if ($resource->is_published && $resource->published_at === null) {
            $resource->update(['published_at' => now()]);
        } elseif (!$resource->is_published) {
            $resource->update(['published_at' => null]);
        }

        $this->clearPublicCache();

        return $resource->fresh();
    }

    public function publish(Resource $resource, User $editor): Resource
    {
        $resource->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        $resource = $resource->fresh();

        event(new ResourcePublished($resource, $editor));

        $this->clearPublicCache();

        return $resource;
    }

    public function unpublish(Resource $resource): Resource
    {
        $resource->update([
            'is_published' => false,
            'published_at' => null,
        ]);

        $this->clearPublicCache();

        return $resource->fresh();
    }

    public function toggleFeature(Resource $resource): Resource
    {
        $resource->update(['is_featured' => !$resource->is_featured]);
        return $resource->fresh();
    }

    public function recordDownload(Resource $resource, ?User $user = null, ?string $ip = null): void
    {
        DB::transaction(function () use ($resource, $user, $ip) {
            ResourceDownload::create([
                'resource_id' => $resource->id,
                'user_id' => $user?->id,
                'ip_address' => $ip ?? request()->ip(),
                'downloaded_at' => now(),
            ]);

            $resource->increment('download_count');

            event(new ResourceDownloaded($resource, $user));
        });
    }

    private function clearPublicCache(): void
    {
        Cache::forget('public_featured_resources');
        Cache::forget('public_popular_resources');
        Cache::forget('public_latest_resources');
        Cache::forget('public_resource_categories');
        Cache::forget('public_resource_stats');
    }
}
