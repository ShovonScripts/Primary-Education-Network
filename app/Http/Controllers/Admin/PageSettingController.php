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
        $hidden = ['events', 'resources', 'opinions', 'login', 'register', 'gallery'];
        $entries = PageSetting::whereNotIn('page_key', $hidden)->orderBy('page_key')->get();

        $stats = [
            'total' => PageSetting::whereNotIn('page_key', $hidden)->count(),
            'active' => PageSetting::whereNotIn('page_key', $hidden)->where('is_active', true)->count(),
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



            'sections' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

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
                    $sections[$key]['designation'] = $section['designation'] ?? null;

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

                if ($key === 'vision_mission') {
                    $sections[$key]['vision_text'] = $section['vision_text'] ?? null;
                    $sections[$key]['mission_text'] = $section['mission_text'] ?? null;
                }

                if ($key === 'featured') {
                    $sections[$key]['tag'] = $section['tag'] ?? null;
                    $sections[$key]['s_desc'] = $section['s_desc'] ?? null;
                    $sections[$key]['image_label'] = $section['image_label'] ?? null;
                    $sections[$key]['image_credit'] = $section['image_credit'] ?? null;
                    $sections[$key]['image_url'] = $section['image_url'] ?? null;
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['detail'] = $section['detail'] ?? null;
                    $sections[$key]['badges_csv'] = $section['badges_csv'] ?? null;
                    $sections[$key]['stats'] = [];
                    if (isset($section['stats']) && is_array($section['stats'])) {
                        foreach ($section['stats'] as $stat) {
                            $sections[$key]['stats'][] = [
                                'value' => $stat['value'] ?? null,
                                'label' => $stat['label'] ?? null,
                            ];
                        }
                    }
                    $sections[$key]['button_text'] = $section['button_text'] ?? null;
                    $sections[$key]['button_url'] = $section['button_url'] ?? null;
                    $sections[$key]['button_secondary'] = $section['button_secondary'] ?? null;

                    $removeImage = !empty($section['remove_image']);
                    $hasNewImage = $request->hasFile("sections.featured.image");

                    if ($removeImage) {
                        $sections[$key]['image'] = null;
                    }

                    if ($hasNewImage) {
                        $file = $request->file("sections.featured.image");
                        if ($file->isValid()) {
                            $path = $file->store('featured-activities', 'public');
                            $sections[$key]['image'] = Storage::url($path);
                        }
                    }
                }

                if ($key === 'categories') {
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'title' => $item['title'] ?? null,
                                'description' => $item['description'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'info') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'title' => $item['title'] ?? null,
                                'detail' => $item['detail'] ?? null,
                                'detail2' => $item['detail2'] ?? null,
                                'detail3' => $item['detail3'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'form') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['map_link'] = $section['map_link'] ?? null;
                }

                if ($key === 'district') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['people'] = [];
                    if (isset($section['people']) && is_array($section['people'])) {
                        foreach ($section['people'] as $person) {
                            $sections[$key]['people'][] = [
                                'name' => $person['name'] ?? null,
                                'district' => $person['district'] ?? null,
                                'phone' => $person['phone'] ?? null,
                                'email' => $person['email'] ?? null,
                                'school' => $person['school'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'faq') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'q' => $item['q'] ?? null,
                                'a' => $item['a'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'regional') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['national_heading'] = $section['national_heading'] ?? null;
                    $sections[$key]['national_subtitle'] = $section['national_subtitle'] ?? null;
                    $sections[$key]['national_address'] = $section['national_address'] ?? null;
                    $sections[$key]['national_phone'] = $section['national_phone'] ?? null;
                    $sections[$key]['national_email'] = $section['national_email'] ?? null;
                    $sections[$key]['division_heading'] = $section['division_heading'] ?? null;
                    $sections[$key]['division_subtitle'] = $section['division_subtitle'] ?? null;
                    $sections[$key]['division_items'] = [];
                    if (isset($section['division_items']) && is_array($section['division_items'])) {
                        foreach ($section['division_items'] as $item) {
                            $sections[$key]['division_items'][] = [
                                'name' => $item['name'] ?? null,
                                'coordinator' => $item['coordinator'] ?? null,
                            ];
                        }
                    }
                    $sections[$key]['district_heading'] = $section['district_heading'] ?? null;
                    $sections[$key]['district_subtitle'] = $section['district_subtitle'] ?? null;
                    $sections[$key]['district_description'] = $section['district_description'] ?? null;
                    $sections[$key]['district_badges'] = [];
                    if (isset($section['district_badges']) && is_array($section['district_badges'])) {
                        foreach ($section['district_badges'] as $badge) {
                            $sections[$key]['district_badges'][] = is_string($badge) ? $badge : ($badge['value'] ?? null);
                        }
                    }
                }

                if ($key === 'activities') {
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'subject' => $item['subject'] ?? null,
                                'date' => $item['date'] ?? null,
                                'title' => $item['title'] ?? null,
                                'subtitle' => $item['subtitle'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'partners') {
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $uid => $item) {
                            $partnerItem = [
                                'name' => $item['name'] ?? null,
                                'url' => $item['url'] ?? null,
                                'logo' => $item['logo'] ?? null,
                            ];

                            if ($request->hasFile("sections.partners.items.$uid.logo")) {
                                $file = $request->file("sections.partners.items.$uid.logo");
                                if ($file->isValid()) {
                                    $path = $file->store('partner-logos', 'public');
                                    $partnerItem['logo'] = Storage::url($path);
                                }
                            }

                            if (!empty($item['remove_logo'])) {
                                $partnerItem['logo'] = null;
                            }

                            $sections[$key]['items'][] = $partnerItem;
                        }
                    }
                }

                if ($key === 'president') {
                    $sections[$key]['name'] = $section['name'] ?? null;
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['message'] = $section['message'] ?? null;
                    $sections[$key]['date'] = $section['date'] ?? null;
                    $sections[$key]['designation'] = $section['designation'] ?? null;
                    $sections[$key]['image'] = $section['image'] ?? null;
                }

                if ($key === 'committee' && $pageSetting->page_key === 'committee') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'name' => $item['name'] ?? null,
                                'role' => $item['role'] ?? null,
                                'bio' => $item['bio'] ?? null,
                                'initial' => $item['initial'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'advisors' && $pageSetting->page_key === 'committee') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'name' => $item['name'] ?? null,
                                'role' => $item['role'] ?? null,
                                'exp' => $item['exp'] ?? null,
                            ];
                        }
                    }
                }

                if ($key === 'governance') {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['pledge_title'] = $section['pledge_title'] ?? null;
                    $sections[$key]['pledge_text'] = $section['pledge_text'] ?? null;
                }

                if (in_array($key, ['content']) && in_array($pageSetting->page_key, ['terms', 'privacy'])) {
                    $sections[$key]['heading'] = $section['heading'] ?? null;
                    $sections[$key]['description'] = $section['description'] ?? null;
                    $sections[$key]['items'] = [];
                    if (isset($section['items']) && is_array($section['items'])) {
                        foreach ($section['items'] as $item) {
                            $sections[$key]['items'][] = [
                                'title' => $item['title'] ?? null,
                                'body' => $item['body'] ?? null,
                            ];
                        }
                    }
                }

                if (in_array($key, ['updates']) && in_array($pageSetting->page_key, ['terms', 'privacy'])) {
                    $sections[$key]['text'] = $section['text'] ?? null;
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
