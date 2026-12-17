<?php

namespace App\Services;

use App\Models\SeoMetadata;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SeoService
{
    public static array $staticPageKeys = [
        'home' => ['label' => 'Home', 'route' => 'home'],
        'about' => ['label' => 'About', 'route' => 'about'],
        'contact' => ['label' => 'Contact', 'route' => 'contact'],
        'events' => ['label' => 'Events', 'route' => 'events'],
        'resources' => ['label' => 'Resources', 'route' => 'resources'],
        'activities' => ['label' => 'Activities', 'route' => 'activities'],
        'committee' => ['label' => 'Committee', 'route' => 'committee'],
        'gallery' => ['label' => 'Gallery', 'route' => 'gallery'],
        'login' => ['label' => 'Login', 'route' => 'login'],
        'register' => ['label' => 'Register', 'route' => 'register'],
        'opinions' => ['label' => 'Opinions', 'route' => 'opinions'],
    ];

    public function getRoutePageKey(string $routeName): ?string
    {
        foreach (self::$staticPageKeys as $key => $info) {
            if ($routeName === $info['route']) {
                return $key;
            }
        }
        return null;
    }

    public function forPage(string $pageKey): ?SeoMetadata
    {
        return Cache::remember(
            "seo:page:{$pageKey}",
            3600,
            fn () => SeoMetadata::active()->forPage($pageKey)->first()
        );
    }

    public function forRoute(string $routeName, ?string $title = null, ?string $description = null, ?string $image = null): array
    {
        $pageKey = $this->getRoutePageKey($routeName);
        $seo = $pageKey ? $this->forPage($pageKey) : null;

        $siteName = config('app.name');

        return [
            'meta_title' => $seo?->meta_title ?: ($title ?: $siteName),
            'meta_description' => $seo?->meta_description ?: ($description ?: ''),
            'meta_keywords' => $seo?->meta_keywords,
            'canonical_url' => $seo?->canonical_url ?: url()->current(),
            'robots' => $seo?->robots ?? 'index,follow',
            'og_title' => $seo?->og_title ?: ($title ?: $siteName),
            'og_description' => $seo?->og_description ?: ($description ?: ''),
            'og_image' => $seo?->og_image ?: ($image ?: asset('images/og-default.png')),
            'og_type' => $seo?->og_type ?? 'website',
            'twitter_card' => $seo?->twitter_card ?? 'summary_large_image',
            'json_ld' => $seo?->json_ld,
        ];
    }

    public function renderMetaTags(array $seo): string
    {
        $tags = '';

        $tags .= '<title>' . e($seo['meta_title']) . '</title>' . "\n";

        if ($seo['meta_description']) {
            $tags .= '<meta name="description" content="' . e($seo['meta_description']) . '">' . "\n";
        }
        if ($seo['meta_keywords']) {
            $tags .= '<meta name="keywords" content="' . e($seo['meta_keywords']) . '">' . "\n";
        }
        if ($seo['robots']) {
            $tags .= '<meta name="robots" content="' . e($seo['robots']) . '">' . "\n";
        }
        if ($seo['canonical_url']) {
            $tags .= '<link rel="canonical" href="' . e($seo['canonical_url']) . '">' . "\n";
        }

        $tags .= '<meta property="og:site_name" content="' . e(config('app.name')) . '">' . "\n";
        $tags .= '<meta property="og:title" content="' . e($seo['og_title']) . '">' . "\n";
        $tags .= '<meta property="og:type" content="' . e($seo['og_type']) . '">' . "\n";
        $tags .= '<meta property="og:url" content="' . e(url()->current()) . '">' . "\n";
        if ($seo['og_description']) {
            $tags .= '<meta property="og:description" content="' . e($seo['og_description']) . '">' . "\n";
        }
        if ($seo['og_image']) {
            $tags .= '<meta property="og:image" content="' . e($seo['og_image']) . '">' . "\n";
            $tags .= '<meta property="og:image:width" content="1200">' . "\n";
            $tags .= '<meta property="og:image:height" content="630">' . "\n";
        }

        $tags .= '<meta name="twitter:card" content="' . e($seo['twitter_card']) . '">' . "\n";
        $tags .= '<meta name="twitter:title" content="' . e($seo['og_title']) . '">' . "\n";
        if ($seo['og_description']) {
            $tags .= '<meta name="twitter:description" content="' . e($seo['og_description']) . '">' . "\n";
        }
        if ($seo['og_image']) {
            $tags .= '<meta name="twitter:image" content="' . e($seo['og_image']) . '">' . "\n";
        }

        if ($seo['json_ld']) {
            $decoded = json_decode($seo['json_ld'], true);
            if (is_array($decoded)) {
                $tags .= '<script type="application/ld+json">' . json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
            }
        }

        return $tags;
    }
}
