<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceDownload;
use Illuminate\Support\Facades\Cache;

class PublicResourceService
{
    private const CACHE_TTL = 300;

    public function getPublishedResources(int $perPage = 12, ?int $categoryId = null, ?string $type = null, ?string $search = null)
    {
        $query = Resource::published()
            ->with(['category:id,name,slug', 'uploader:id,name']);

        if ($categoryId) {
            $query->byCategory($categoryId);
        }

        if ($type) {
            $query->byType($type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getFeaturedResources(int $limit = 6)
    {
        return Cache::remember('public_featured_resources', self::CACHE_TTL, function () use ($limit) {
            return Resource::published()
                ->featured()
                ->with(['category:id,name,slug'])
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getPopularResources(int $limit = 5)
    {
        return Cache::remember('public_popular_resources', self::CACHE_TTL, function () use ($limit) {
            return Resource::published()
                ->with(['category:id,name,slug'])
                ->popular()
                ->limit($limit)
                ->get();
        });
    }

    public function getLatestResources(int $limit = 8)
    {
        return Cache::remember('public_latest_resources', self::CACHE_TTL, function () use ($limit) {
            return Resource::published()
                ->with(['category:id,name,slug'])
                ->recent()
                ->limit($limit)
                ->get();
        });
    }

    public function getCategoriesWithCounts()
    {
        return Cache::remember('public_resource_categories', self::CACHE_TTL, function () {
            return ResourceCategory::where('is_active', true)
                ->withCount(['resources' => fn ($q) => $q->published()])
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function getStats(): array
    {
        return Cache::remember('public_resource_stats', self::CACHE_TTL, function () {
            return [
                'totalResources' => Resource::published()->count(),
                'totalDownloads' => ResourceDownload::count(),
                'totalCategories' => ResourceCategory::where('is_active', true)->count(),
            ];
        });
    }
}
