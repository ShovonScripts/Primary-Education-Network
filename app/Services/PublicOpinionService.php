<?php

namespace App\Services;

use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class PublicOpinionService
{
    private const CACHE_TTL = 300;

    public function getFeaturedOpinion(): ?Opinion
    {
        return Cache::remember('public_featured_opinion', self::CACHE_TTL, function () {
            return Opinion::published()
                ->featured()
                ->with(['author', 'category'])
                ->latest('published_at')
                ->first();
        });
    }

    public function getLatestOpinions(int $perPage = 12, ?int $categoryId = null, ?int $authorId = null, ?string $search = null)
    {
        $query = Opinion::published()
            ->with(['author', 'category']);

        if ($categoryId) {
            $query->byCategory($categoryId);
        }

        if ($authorId) {
            $query->byAuthor($authorId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->orderBy('published_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getPopularOpinions(int $limit = 5)
    {
        return Cache::remember('public_popular_opinions', self::CACHE_TTL, function () use ($limit) {
            return Opinion::published()
                ->with(['author', 'category'])
                ->popular()
                ->orderBy('published_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getCategoriesWithCounts()
    {
        return Cache::remember('public_categories_with_counts', self::CACHE_TTL, function () {
            return OpinionCategory::where('is_active', true)
                ->withCount(['opinions' => fn ($q) => $q->published()])
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function getFeaturedAuthors(int $limit = 4)
    {
        return Cache::remember('public_featured_authors', self::CACHE_TTL, function () use ($limit) {
            return User::whereHas('opinions', fn ($q) => $q->published())
                ->withCount(['opinions' => fn ($q) => $q->published()])
                ->with(['teacherProfile', 'district', 'division'])
                ->orderByDesc('opinions_count')
                ->limit($limit)
                ->get();
        });
    }

    public function getStats(): array
    {
        return Cache::remember('public_opinion_stats', self::CACHE_TTL, function () {
            return [
                'totalOpinions' => Opinion::published()->count(),
                'activeAuthors' => User::whereHas('opinions', fn ($q) => $q->published())
                    ->distinct()
                    ->count('id'),
            ];
        });
    }

    public function getBestPost(): ?Opinion
    {
        return Cache::remember('public_best_opinion', self::CACHE_TTL, function () {
            return Opinion::published()
                ->with(['author', 'category'])
                ->popular()
                ->orderBy('published_at', 'desc')
                ->first();
        });
    }

    public function getRelatedOpinions(Opinion $opinion, int $limit = 3)
    {
        $related = collect();

        if ($opinion->category_id) {
            $related = Opinion::published()
                ->sameCategory($opinion->category_id)
                ->exclude($opinion->id)
                ->with(['author', 'category'])
                ->orderBy('published_at', 'desc')
                ->limit($limit)
                ->get();
        }

        if ($related->count() < $limit) {
            $authorRelated = Opinion::published()
                ->sameAuthor($opinion->user_id)
                ->exclude($opinion->id)
                ->with(['author', 'category'])
                ->orderBy('published_at', 'desc')
                ->limit($limit - $related->count())
                ->get();

            $existingIds = $related->pluck('id');
            $related = $related->merge(
                $authorRelated->reject(fn ($o) => $existingIds->contains($o->id))
            );
        }

        if ($related->count() < $limit) {
            $fill = Opinion::published()
                ->exclude($opinion->id)
                ->when($opinion->category_id, fn ($q) => $q->where('category_id', '!=', $opinion->category_id))
                ->where('user_id', '!=', $opinion->user_id)
                ->with(['author', 'category'])
                ->inRandomOrder()
                ->limit($limit - $related->count())
                ->get();

            $related = $related->merge($fill);
        }

        return $related;
    }
}
