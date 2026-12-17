<?php

namespace App\Services;

use App\Models\PageSetting;
use Illuminate\Support\Facades\Cache;

class PageSettingService
{
    /** @var array<string, PageSetting|null> */
    private array $memo = [];

    public static array $pageKeys = [
        'home' => 'Home',
        'about' => 'About',
        'contact' => 'Contact',
        'events' => 'Events',
        'resources' => 'Resources',
        'activities' => 'Activities',
        'committee' => 'Committee',
        'gallery' => 'Gallery',
        'login' => 'Login',
        'register' => 'Register',
        'opinions' => 'Opinions',
        'terms' => 'Terms & Conditions',
        'privacy' => 'Privacy Policy',
        'search' => 'Search',
    ];

    public function get(string $pageKey): ?PageSetting
    {
        if (array_key_exists($pageKey, $this->memo)) {
            return $this->memo[$pageKey];
        }

        return $this->memo[$pageKey] = Cache::remember(
            "page_settings:{$pageKey}",
            3600,
            fn () => PageSetting::active()->forPage($pageKey)->first()
        );
    }

    public function clearCache(string $pageKey): void
    {
        unset($this->memo[$pageKey]);
        Cache::forget("page_settings:{$pageKey}");
    }

    public function heroTitle(string $pageKey, ?string $default = null): ?string
    {
        $settings = $this->get($pageKey);

        return $settings?->hero_title ?: $default;
    }

    public function heroSubtitle(string $pageKey, ?string $default = null): ?string
    {
        $settings = $this->get($pageKey);

        return $settings?->hero_subtitle ?: $default;
    }

    public function heroDescription(string $pageKey, ?string $default = null): ?string
    {
        $settings = $this->get($pageKey);

        return $settings?->hero_description ?: $default;
    }

    public function showHero(string $pageKey, bool $default = true): bool
    {
        $settings = $this->get($pageKey);

        return $settings?->show_hero ?? $default;
    }

    public function sections(string $pageKey): array
    {
        $settings = $this->get($pageKey);

        return $settings?->sections ?? [];
    }

    public function customCss(string $pageKey): ?string
    {
        return $this->get($pageKey)?->custom_css;
    }

    public function customJsHead(string $pageKey): ?string
    {
        return $this->get($pageKey)?->custom_js_head;
    }

    public function customJsFooter(string $pageKey): ?string
    {
        return $this->get($pageKey)?->custom_js_footer;
    }
}
