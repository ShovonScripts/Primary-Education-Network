<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMetadata;
use App\Services\SeoService;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function __construct(
        protected SeoService $seoService,
    ) {}

    public function index(Request $request)
    {
        $query = SeoMetadata::orderBy('page_key');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('page_key', 'like', "%{$s}%")
                    ->orWhere('meta_title', 'like', "%{$s}%")
                    ->orWhere('meta_description', 'like', "%{$s}%")
                    ->orWhere('og_title', 'like', "%{$s}%");
            });
        }

        $entries = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => SeoMetadata::count(),
            'static' => SeoMetadata::whereNotNull('page_key')->count(),
            'model' => SeoMetadata::whereNotNull('seoable_type')->count(),
            'active' => SeoMetadata::where('is_active', true)->count(),
        ];

        return view('admin.seo.index', compact('entries', 'stats'));
    }

    public function create()
    {
        $pageKeys = SeoService::$staticPageKeys;
        $usedKeys = SeoMetadata::whereNotNull('page_key')->pluck('page_key')->toArray();
        $availableKeys = array_diff_key($pageKeys, array_flip($usedKeys));

        return view('admin.seo.create', compact('pageKeys', 'availableKeys'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_key' => ['nullable', 'string', 'max:100', 'unique:seo_metadata,page_key'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots' => ['nullable', 'string', 'max:50'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'url', 'max:500'],
            'og_type' => ['nullable', 'string', 'max:50'],
            'twitter_card' => ['nullable', 'string', 'max:50'],
            'json_ld' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['robots'] ??= 'index,follow';
        $validated['og_type'] ??= 'website';
        $validated['twitter_card'] ??= 'summary_large_image';

        SeoMetadata::create($validated);

        return redirect()->route('admin.seo.index')
            ->with('success', __('SEO metadata created!'));
    }

    public function edit(SeoMetadata $seo)
    {
        $pageKeys = SeoService::$staticPageKeys;
        $usedKeys = SeoMetadata::whereNotNull('page_key')
            ->where('id', '!=', $seo->id)
            ->pluck('page_key')
            ->toArray();
        $availableKeys = array_diff_key($pageKeys, array_flip($usedKeys));

        if ($seo->page_key && isset($pageKeys[$seo->page_key])) {
            $availableKeys[$seo->page_key] = $pageKeys[$seo->page_key];
        }

        return view('admin.seo.edit', compact('seo', 'pageKeys', 'availableKeys'));
    }

    public function update(Request $request, SeoMetadata $seo)
    {
        $validated = $request->validate([
            'page_key' => ['nullable', 'string', 'max:100', 'unique:seo_metadata,page_key,'.$seo->id],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots' => ['nullable', 'string', 'max:50'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'url', 'max:500'],
            'og_type' => ['nullable', 'string', 'max:50'],
            'twitter_card' => ['nullable', 'string', 'max:50'],
            'json_ld' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['robots'] ??= 'index,follow';
        $validated['og_type'] ??= 'website';
        $validated['twitter_card'] ??= 'summary_large_image';

        $seo->update($validated);

        return redirect()->route('admin.seo.index')
            ->with('success', __('SEO metadata updated!'));
    }

    public function destroy(SeoMetadata $seo)
    {
        $seo->delete();

        return redirect()->route('admin.seo.index')
            ->with('success', __('SEO metadata deleted!'));
    }
}
