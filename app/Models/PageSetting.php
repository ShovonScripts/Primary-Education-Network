<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageSetting extends Model
{
    protected static function booted(): void
    {
        $clear = static fn (self $setting) => Cache::forget("page_settings:{$setting->page_key}");
        static::saved($clear);
        static::deleted($clear);
    }

    protected $table = 'page_settings';

    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_subtitle',
        'hero_description',
        'hero_background',
        'show_hero',
        'show_breadcrumb',
        'layout',
        'sidebar_position',
        'custom_css',
        'custom_js_head',
        'custom_js_footer',
        'sections',
        'hero_slides',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_hero' => 'boolean',
            'show_breadcrumb' => 'boolean',
            'is_active' => 'boolean',
            'sections' => 'array',
            'hero_slides' => 'array',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForPage($query, string $pageKey)
    {
        return $query->where('page_key', $pageKey);
    }
}
