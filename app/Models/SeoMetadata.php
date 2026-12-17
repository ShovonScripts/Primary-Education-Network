<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Cache;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected static function booted(): void
    {
        $clear = static function (self $seo): void {
            if ($seo->page_key) {
                Cache::forget("seo:page:{$seo->page_key}");
            }
        };
        static::saved($clear);
        static::deleted($clear);
    }

    protected $fillable = [
        'page_key',
        'seoable_type',
        'seoable_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'robots',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'twitter_card',
        'json_ld',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForPage($query, string $pageKey)
    {
        return $query->where('page_key', $pageKey);
    }

    public function getMetaTitleAttribute($value): ?string
    {
        return $value;
    }
}
