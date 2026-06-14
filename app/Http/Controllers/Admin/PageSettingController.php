<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSetting;
use App\Services\PageSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageSettingController extends Controller
{
    public function __construct(
        protected PageSettingService $pageSettingService,
    ) {}

    public function index()
    {
        $entries = PageSetting::orderBy('page_key')->get();

        $stats = [
            'total' => PageSetting::count(),
            'active' => PageSetting::where('is_active', true)->count(),
        ];

        return view('admin.page-settings.index', compact('entries', 'stats'));
    }

    public function edit(PageSetting $pageSetting)
    {
        return view('admin.page-settings.edit', [
            'entry' => $pageSetting,
            'pageKeys' => PageSettingService::$pageKeys,
        ]);
    }

    public function update(Request $request, PageSetting $pageSetting)
    {
        $validated = $request->validate([
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_background' => ['nullable', 'string', 'max:100'],
            'show_hero' => ['nullable', 'boolean'],
            'show_breadcrumb' => ['nullable', 'boolean'],
            'layout' => ['nullable', 'string', 'in:default,full-width,sidebar'],
            'sidebar_position' => ['nullable', 'string', 'in:left,right'],
            'custom_css' => ['nullable', 'string'],
            'custom_js_head' => ['nullable', 'string'],
            'custom_js_footer' => ['nullable', 'string'],
            'sections' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['show_hero'] = $request->boolean('show_hero');
        $validated['show_breadcrumb'] = $request->boolean('show_breadcrumb');
        $validated['is_active'] = $request->boolean('is_active');

        $sections = $pageSetting->sections ?? [];

        if (isset($validated['sections'])) {
            foreach ($validated['sections'] as $key => $section) {
                $sections[$key]['visible'] = filter_var($section['visible'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $sections[$key]['title'] = $section['title'] ?? null;

                if ($key === 'executive_message') {
                    $sections[$key]['name'] = $section['name'] ?? null;
                    $sections[$key]['message'] = $section['message'] ?? null;
                    $sections[$key]['date'] = $section['date'] ?? null;

                    $removeImage = !empty($section['remove_image']);
                    $hasNewImage = $request->hasFile("sections.$key.image");

                    if ($removeImage) {
                        $sections[$key]['image'] = null;
                    }

                    if ($hasNewImage) {
                        $file = $request->file("sections.$key.image");
                        if ($file->isValid()) {
                            $path = $file->store('executive-messages', 'public');
                            $sections[$key]['image'] = Storage::url($path);
                        }
                    }
                }
            }
        }

        $validated['sections'] = $sections;

        $slides = $pageSetting->hero_slides ?? [];

        if ($request->has('delete_slides')) {
            $keep = array_diff(array_keys($slides), $request->input('delete_slides', []));
            $slides = array_values(array_intersect_key($slides, array_flip($keep)));
        }

        if ($request->hasFile('new_slide_image')) {
            foreach ($request->file('new_slide_image') as $i => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('hero-slides', 'public');
                    $slides[] = [
                        'image' => Storage::url($path),
                        'link' => $request->input('new_slide_link.' . $i, ''),
                        'alt' => $request->input('new_slide_alt.' . $i, ''),
                    ];
                }
            }
        }

        $validated['hero_slides'] = $slides;
        $pageSetting->update($validated);

        return redirect()->route('admin.page-settings.index')
            ->with('success', __('Page settings updated!'));
    }
}
