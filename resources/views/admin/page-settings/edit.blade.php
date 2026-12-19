@extends('layouts.admin')

@section('title', __('Edit Page Settings') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Page Settings'), 'url' => route('admin.page-settings.index')],
    ['label' => $pageKeys[$entry->page_key] ?? ucfirst($entry->page_key)],
  ]" />
@endsection

@section('page_header')
  <x-page-header
    title="{{ $pageKeys[$entry->page_key] ?? ucfirst($entry->page_key) }}"
    description="{{ __('Page settings for :page', ['page' => $entry->page_key]) }}"
    size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.page-settings.index') }}" class="btn btn-ghost btn-md">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>{{ __('Back to List') }}</span>
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div class="max-w-5xl">
    <form action="{{ route('admin.page-settings.update', $entry) }}" method="POST"
          enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- ===============================
           HERO SECTION
           =============================== --}}
      <div class="card card-bordered overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
              </span>
              <div>
                <h2 class="text-lg font-bold text-text-primary">{{ __('Hero Section') }}</h2>
                <p class="text-sm text-text-tertiary">{{ __('Control the hero banner, title, subtitle, and background style') }}</p>
              </div>
            </div>
            <span class="badge badge-ghost badge-sm">{{ __('Visibility') }}</span>
          </div>
        </div>

        <div class="px-6 py-5 space-y-6">
          {{-- Title + Subtitle row --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-group">
              <label for="hero_title" class="form-label">{{ __('Hero Title') }}</label>
              <input type="text" name="hero_title" id="hero_title"
                     value="{{ old('hero_title', $entry->hero_title) }}"
                     class="form-input form-input-lg w-full @error('hero_title') border-error-500 @enderror"
                     placeholder="{{ __('Main heading for this page') }}" maxlength="255">
              <p class="form-hint">{{ __('Override the default hero heading') }}</p>
              @error('hero_title') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
              <label for="hero_subtitle" class="form-label">{{ __('Hero Subtitle') }}</label>
              <input type="text" name="hero_subtitle" id="hero_subtitle"
                     value="{{ old('hero_subtitle', $entry->hero_subtitle) }}"
                     class="form-input form-input-lg w-full @error('hero_subtitle') border-error-500 @enderror"
                     placeholder="{{ __('Subheading below the title') }}" maxlength="500">
              @error('hero_subtitle') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>

          {{-- Description --}}
          <div class="form-group">
            <label for="hero_description" class="form-label">{{ __('Hero Description') }}</label>
            <textarea name="hero_description" id="hero_description" rows="3"
                      class="form-input form-textarea-lg w-full @error('hero_description') border-error-500 @enderror"
                      placeholder="{{ __('Short description or tagline') }}"
                      maxlength="1000">{{ old('hero_description', $entry->hero_description) }}</textarea>
            @error('hero_description') <p class="form-error">{{ $message }}</p> @enderror
          </div>


        </div>
      </div>

      @if($entry->page_key === 'home')
      {{-- ===============================
           HERO SLIDES
           =============================== --}}
      <div class="card card-bordered overflow-hidden mb-6" x-data="slidesManager(@js($entry->hero_slides ?? []))">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
              </span>
              <div>
                <h2 class="text-lg font-bold text-text-primary">{{ __('Hero Slides') }}</h2>
                <p class="text-sm text-text-tertiary">{{ __('Sliding images displayed in the hero section (Home page only). Drag to reorder.') }}</p>
              </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-deep-green-100 text-deep-green-700 text-xs font-semibold"
                  x-show="slides.length"
                  x-text="slides.length + ' ' + (slides.length === 1 ? '{{ __('slide') }}' : '{{ __('slides') }}')"></span>
          </div>
        </div>

        <div class="px-6 py-5">
          {{-- Slides list --}}
          <template x-if="slides.length">
            <div class="space-y-3">
              <template x-for="(slide, i) in slides" :key="slide._uid">
                <div class="flex items-center gap-4 p-4 rounded-xl bg-surface-secondary border border-border hover:border-accent/40 hover:shadow-sm transition-all duration-200 cursor-grab active:cursor-grabbing"
                     draggable="true"
                     @dragstart="dragStart(i, $event)"
                     @dragover.prevent="dragOver(i)"
                     @dragend="dragEnd"
                     @dragenter.prevent
                     x-data="{ over: false }"
                     @dragenter="over = true"
                     @dragleave="over = false"
                     :class="{ 'border-accent/60 bg-accent/5': over }">

                  {{-- Drag handle --}}
                  <div class="flex-shrink-0 text-text-tertiary/40 hover:text-text-tertiary cursor-grab active:cursor-grabbing transition-colors"
                       @dragstart.stop>
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/></svg>
                  </div>

                  {{-- Thumbnail --}}
                  <div class="w-28 h-18 rounded-lg overflow-hidden shrink-0 bg-neutral-100 shadow-sm border border-border/50">
                    <img :src="slide.image" class="w-full h-full object-cover" loading="lazy">
                  </div>

                  {{-- Details --}}
                  <div class="flex-1 min-w-0 space-y-1.5">
                    <p class="text-sm font-medium text-text-primary truncate" x-text="slide.link || '—'"></p>
                    <p class="text-xs text-text-tertiary truncate" x-text="slide.alt || '—'"></p>
                    <p class="text-[11px] text-text-quaternary font-mono truncate" x-text="slide.image.split('?')[0].split('/').pop()"></p>
                  </div>

                  {{-- Delete button --}}
                  <button type="button"
                          class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center text-text-tertiary hover:text-error-600 hover:bg-error-50 transition-all duration-150"
                          @click="markDelete(i)">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </div>
              </template>
              {{-- Track deleted slides --}}
              <template x-for="uid in deletedUids" :key="uid">
                <input type="hidden" name="delete_slides[]" :value="uid">
              </template>
            </div>
          </template>

          <template x-if="!slides.length">
            <div class="py-8">
              <x-empty-state icon="image" title="{{ __('No slides yet') }}" description="{{ __('Add slides below to create a hero carousel.') }}" />
            </div>
          </template>

          {{-- Add new slide --}}
          <div class="mt-6 pt-6 border-t border-border">
            <h3 class="text-sm font-bold text-text-primary mb-2 flex items-center gap-2">
              <svg class="w-4 h-4 text-deep-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              {{ __('Add New Slide') }}
            </h3>
            <p class="text-xs text-text-tertiary mb-5">{{ __('Upload an image and optionally provide a link and alt text.') }}</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              {{-- Image upload --}}
              <div>
                <label class="form-label">{{ __('Slide Image') }}</label>
                <div class="relative group">
                  <div class="w-full aspect-video rounded-xl border-2 border-dashed border-border bg-surface-secondary flex flex-col items-center justify-center gap-2 text-text-tertiary overflow-hidden transition-all group-hover:border-accent/50 group-hover:bg-accent/5 cursor-pointer"
                       id="slideUploadPreview"
                       onclick="document.getElementById('slideFileInput').click()">
                    <svg class="w-10 h-10 text-text-quaternary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-sm font-medium">{{ __('Click to upload') }}</span>
                    <span class="text-xs text-text-quaternary">{{ __('JPG, PNG, WEBP &middot; Max 5MB') }}</span>
                  </div>
                  <input type="file" name="new_slide_image[]" id="slideFileInput"
                         accept="image/*" class="sr-only"
                         @change="previewUpload($event, 'slideUploadPreview')">
                </div>
              </div>

              {{-- Link & Alt --}}
              <div class="space-y-4 self-center">
                <div class="form-group">
                  <label class="form-label">{{ __('Link (URL)') }}</label>
                  <input type="text" name="new_slide_link[]" class="form-input w-full"
                         placeholder="{{ __('e.g. /about or https://...') }}">
                </div>
                <div class="form-group">
                  <label class="form-label">{{ __('Alt Text') }}</label>
                  <input type="text" name="new_slide_alt[]" class="form-input w-full"
                         placeholder="{{ __('Image description for accessibility') }}">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif

      {{-- ===============================
           PAGE SECTIONS
           =============================== --}}
      @php
        $sectionDefs = [
          'home' => [
            'stats' => ['label' => __('PEN at a Glance'), 'icon' => 'chart'],
            'vision_mission' => ['label' => __('Vision & Mission'), 'icon' => 'target'],
            'impact' => ['label' => __('Our Impact'), 'icon' => 'activity'],
            'opinions' => ['label' => __('Featured Teacher Opinions'), 'icon' => 'message'],
            'activities' => ['label' => __('Recent Activities'), 'icon' => 'clock'],
            'events' => ['label' => __('Upcoming Events'), 'icon' => 'calendar'],
            'executive_message' => ['label' => __('Executive Message'), 'icon' => 'user'],
            'news' => ['label' => __('PEN News'), 'icon' => 'newspaper'],
            'membership_cta' => ['label' => __('Membership CTA'), 'icon' => 'users'],
            'partners' => ['label' => __('Partners'), 'icon' => 'heart'],
            'final_cta' => ['label' => __('Final CTA'), 'icon' => 'arrow'],
          ],
          'activities' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'featured' => ['label' => __('Featured Activity'), 'icon' => 'star'],
            'categories' => ['label' => __('Activity Categories'), 'icon' => 'grid'],
            'timeline' => ['label' => __('Impact Timeline'), 'icon' => 'clock'],
            'recent' => ['label' => __('Recent Activities'), 'icon' => 'activity'],
            'stories' => ['label' => __('Success Stories'), 'icon' => 'message'],
            'reach' => ['label' => __('National Reach'), 'icon' => 'chart'],
            'gallery' => ['label' => __('Photo Gallery'), 'icon' => 'image'],
            'cta' => ['label' => __('Get Involved'), 'icon' => 'arrow'],
          ],
          'about' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'story' => ['label' => __('Our Story'), 'icon' => 'clock'],
            'vision_mission' => ['label' => 'Vision & Expedition', 'icon' => 'target'],
            'core_values' => ['label' => __('Core Values'), 'icon' => 'heart'],
            'impact' => ['label' => __('Organizational Impact'), 'icon' => 'activity'],
            'why_pen' => ['label' => __('Why PEN Exists'), 'icon' => 'message'],
            'roadmap' => ['label' => __('Future Roadmap'), 'icon' => 'calendar'],
            'final_cta' => ['label' => __('Final CTA'), 'icon' => 'arrow'],
          ],
          'contact' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'info' => ['label' => __('Contact Info Cards'), 'icon' => 'grid'],
            'form' => ['label' => __('Contact Form'), 'icon' => 'message'],
            'district' => ['label' => __('District Coordinators'), 'icon' => 'users'],
            'faq' => ['label' => __('FAQ'), 'icon' => 'message'],
            'social' => ['label' => __('Social Links'), 'icon' => 'heart'],
            'cta' => ['label' => __('Final CTA'), 'icon' => 'arrow'],
          ],
          'committee' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'president' => ['label' => __('President\'s Message'), 'icon' => 'user'],
            'committee' => ['label' => __('Executive Committee'), 'icon' => 'users'],
            'structure' => ['label' => __('Organizational Structure'), 'icon' => 'chart'],
            'advisors' => ['label' => __('Advisory Board'), 'icon' => 'star'],
            'values' => ['label' => __('Leadership Values'), 'icon' => 'target'],
            'governance' => ['label' => __('Governance & Transparency'), 'icon' => 'grid'],
            'cta' => ['label' => __('Final CTA'), 'icon' => 'arrow'],
          ],
          'terms' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'content' => ['label' => __('Terms Content'), 'icon' => 'newspaper'],
            'updates' => ['label' => __('Last Updated'), 'icon' => 'clock'],
          ],
          'privacy' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'content' => ['label' => __('Privacy Content'), 'icon' => 'newspaper'],
            'updates' => ['label' => __('Last Updated'), 'icon' => 'clock'],
          ],
          'search' => [
            'hero' => ['label' => __('Hero'), 'icon' => 'home'],
            'opinions' => ['label' => __('Opinions'), 'icon' => 'message'],
            'events' => ['label' => __('Events'), 'icon' => 'calendar'],
            'resources' => ['label' => __('Resources'), 'icon' => 'clock'],
            'authors' => ['label' => __('Authors'), 'icon' => 'user'],
            'categories' => ['label' => __('Categories'), 'icon' => 'grid'],
            'teachers' => ['label' => __('Teachers'), 'icon' => 'users'],
            'partners' => ['label' => __('Partners'), 'icon' => 'heart'],
          ],
        ];
        $currentSections = $sectionDefs[$entry->page_key] ?? [];
        $storedSections = old('sections', $entry->sections ?? []);
        $sectionIcons = [
          'chart' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
          'target' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
          'activity' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
          'message' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>',
          'clock' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
          'calendar' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
          'user' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
          'newspaper' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
          'users' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
          'heart' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
          'arrow' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
          'home' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
          'star' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
          'grid' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>',
          'image' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
        ];
      @endphp

      @if($currentSections)
      <div class="card card-bordered overflow-hidden mb-6" x-data="{
        visibleCount: {{ collect($currentSections)->filter(fn($def, $key) => ($storedSections[$key]['visible'] ?? true))->count() }},
        totalCount: {{ count($currentSections) }},
        updateCount() {
          this.visibleCount = this.$el.querySelectorAll('.section-toggle:checked').length;
        }
      }">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
              </span>
              <div>
                <h2 class="text-lg font-bold text-text-primary">{{ __('Page Sections') }}</h2>
              </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-deep-green-100 text-deep-green-700 text-xs font-semibold"
                  x-text="visibleCount + '/' + totalCount + ' {{ __('visible') }}'"></span>
          </div>
        </div>

        <div class="divide-y divide-border">
          @foreach($currentSections as $sectionKey => $sectionDef)
            @php
              $stored = $storedSections[$sectionKey] ?? [];
              $isVisible = $stored['visible'] ?? true;
              $iconHtml = $sectionIcons[$sectionDef['icon']] ?? '';
            @endphp
            <div class="px-6 py-4 hover:bg-neutral-50/60 transition-colors duration-150">
              <div class="flex items-start gap-4">
                {{-- Toggle --}}
                <div class="pt-1">
                  <label class="form-toggle !gap-2" @click="$event.stopPropagation()">
                    <input type="hidden" name="sections[{{ $sectionKey }}][visible]" value="0">
                    <input type="checkbox" name="sections[{{ $sectionKey }}][visible]" value="1"
                           class="form-toggle-input section-toggle"
                           {{ $isVisible ? 'checked' : '' }}
                           @change="updateCount()">
                  </label>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-2.5">
                    @if($iconHtml)
                      <span class="w-8 h-8 rounded-lg bg-neutral-100 text-deep-green-600 flex items-center justify-center flex-shrink-0">{!! $iconHtml !!}</span>
                    @endif
                    <div>
                      <label class="text-sm font-semibold text-text-primary cursor-pointer"
                             onclick="this.closest('.flex').querySelector('.section-toggle')?.click()">
                        {{ $sectionDef['label'] }}
                      </label>
                      <p class="text-xs text-text-tertiary">sections.{{ $sectionKey }}</p>
                    </div>
                  </div>
                  @if($sectionKey === 'executive_message')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('President Name') }}</label>
                      <input type="text" name="sections[{{ $sectionKey }}][name]"
                             value="{{ $stored['name'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Prof. Dr. Abdullah Al-Mamun') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Message') }}</label>
                      <textarea name="sections[{{ $sectionKey }}][message]" rows="4"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Message text...') }}">{{ $stored['message'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Date') }}</label>
                      <input type="text" name="sections[{{ $sectionKey }}][date]"
                             value="{{ $stored['date'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. June 2026') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Designation') }}</label>
                      <input type="text" name="sections[{{ $sectionKey }}][designation]"
                             value="{{ $stored['designation'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. President, Primary Education Network') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Photo') }}</label>
                      @if(!empty($stored['image']))
                        <div class="mb-3 flex items-center gap-4">
                          <img src="{{ $stored['image'] }}" class="w-20 h-20 rounded-full object-cover border-2 border-border shadow-sm" alt="">
                          <label class="inline-flex items-center gap-1.5 text-xs text-error-600 cursor-pointer hover:text-error-700 select-none">
                            <input type="checkbox" name="sections[{{ $sectionKey }}][remove_image]" value="1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            {{ __('Remove') }}
                          </label>
                        </div>
                      @endif
                      <input type="file" name="sections[{{ $sectionKey }}][image]" accept="image/*"
                             class="block w-full text-sm text-text-tertiary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-deep-green-50 file:text-deep-green-700 hover:file:bg-deep-green-100">
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'activities')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="activitiesItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Activity Items') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Item') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Item') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Subject') }}</label>
                              <input type="text" :name="'sections[activities][items][' + item._uid + '][subject]'" x-model="item.subject"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Training') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Date') }}</label>
                              <input type="text" :name="'sections[activities][items][' + item._uid + '][date]'" x-model="item.date"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. 15 June, 2026') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Title') }}</label>
                            <input type="text" :name="'sections[activities][items][' + item._uid + '][title]'" x-model="item.title"
                                   class="form-input w-full text-sm" placeholder="{{ __('Activity title...') }}">
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Subtitle') }}</label>
                            <textarea :name="'sections[activities][items][' + item._uid + '][subtitle]'" x-model="item.subtitle" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Activity description...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="clock" title="{{ __('No activities yet') }}" description="{{ __('Add an activity item above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'partners')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="partnersItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Partner Items') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Partner') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Partner') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Name') }}</label>
                              <input type="text" :name="'sections[partners][items][' + item._uid + '][name]'" x-model="item.name"
                                     class="form-input w-full text-sm" placeholder="{{ __('Partner name') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Website URL') }}</label>
                              <input type="text" :name="'sections[partners][items][' + item._uid + '][url]'" x-model="item.url"
                                     class="form-input w-full text-sm" placeholder="{{ __('https://example.com') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Logo') }}</label>
                            <template x-if="item.logo && !item._removingLogo">
                              <div class="mb-2 flex items-center gap-3">
                                <img :src="item.logo" class="h-10 object-contain border border-border rounded-lg p-1 bg-white">
                                <label class="inline-flex items-center gap-1 text-xs text-error-600 cursor-pointer hover:text-error-700 select-none">
                                  <input type="checkbox" :name="'sections[partners][items][' + item._uid + '][remove_logo]'" value="1"
                                         @change="item._removingLogo = true">
                                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                  {{ __('Remove') }}
                                </label>
                              </div>
                            </template>
                            <input type="file" :name="'sections[partners][items][' + item._uid + '][logo]'" accept="image/*"
                                   class="block w-full text-sm text-text-tertiary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-deep-green-50 file:text-deep-green-700 hover:file:bg-deep-green-100">
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="heart" title="{{ __('No partners yet') }}" description="{{ __('Add a partner above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'hero')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('CTA Button Text') }}</label>
                      <input type="text" name="sections[hero][cta]"
                             value="{{ $stored['cta'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Join Us') }}">
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'story')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="milestonesItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Milestones') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Milestone') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Milestone') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Year') }}</label>
                              <input type="text" :name="'sections[story][items][' + item._uid + '][year]'" x-model="item.year"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. 2018') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Title') }}</label>
                              <input type="text" :name="'sections[story][items][' + item._uid + '][title]'" x-model="item.title"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. The Beginning') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Alignment') }}</label>
                              <select :name="'sections[story][items][' + item._uid + '][align]'" x-model="item.align"
                                      class="form-input w-full text-sm">
                                <option value="left">{{ __('Left') }}</option>
                                <option value="right">{{ __('Right') }}</option>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Description') }}</label>
                            <textarea :name="'sections[story][items][' + item._uid + '][description]'" x-model="item.description" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Milestone description...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="clock" title="{{ __('No milestones yet') }}" description="{{ __('Add a milestone above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'roadmap')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="roadmapItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Roadmap Items') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Item') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Item') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Year') }}</label>
                              <input type="text" :name="'sections[roadmap][items][' + item._uid + '][year]'" x-model="item.year"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. 2026') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Title') }}</label>
                              <input type="text" :name="'sections[roadmap][items][' + item._uid + '][title]'" x-model="item.title"
                                     class="form-input w-full text-sm" placeholder="{{ __('Item title...') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Description') }}</label>
                            <textarea :name="'sections[roadmap][items][' + item._uid + '][description]'" x-model="item.description" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Item description...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="calendar" title="{{ __('No roadmap items yet') }}" description="{{ __('Add a roadmap item above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'featured')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Tag (badge label)') }}</label>
                        <input type="text" name="sections[featured][tag]"
                               value="{{ $stored['tag'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. Featured') }}">
                      </div>
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Section Title') }}</label>
                        <input type="text" name="sections[featured][title]"
                               value="{{ $stored['title'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. Annual Teacher Training Program') }}">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Section Description') }}</label>
                      <textarea name="sections[featured][s_desc]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('e.g. Our largest and most impactful program...') }}">{{ $stored['s_desc'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Image') }}</label>
                      @if(!empty($stored['image']))
                        <div class="mb-3 flex items-center gap-4">
                          <img src="{{ $stored['image'] }}" class="h-20 object-contain border border-border rounded-lg p-1 bg-white" alt="">
                          <label class="inline-flex items-center gap-1.5 text-xs text-error-600 cursor-pointer hover:text-error-700 select-none">
                            <input type="checkbox" name="sections[featured][remove_image]" value="1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            {{ __('Remove') }}
                          </label>
                        </div>
                      @endif
                      <input type="file" name="sections[featured][image]" accept="image/*"
                             class="block w-full text-sm text-text-tertiary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-deep-green-50 file:text-deep-green-700 hover:file:bg-deep-green-100">
                      @if(empty($stored['image']))
                      <p class="text-xs text-text-tertiary mt-1">{{ __('Or paste an image URL:') }}</p>
                      <input type="text" name="sections[featured][image_url]"
                             value="{{ $stored['image_url'] ?? '' }}"
                             class="form-input w-full text-sm mt-1"
                             placeholder="{{ __('https://example.com/image.jpg') }}">
                      @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Image Label') }}</label>
                        <input type="text" name="sections[featured][image_label]"
                               value="{{ $stored['image_label'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. Annual Training 2026') }}">
                      </div>
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Image Credit') }}</label>
                        <input type="text" name="sections[featured][image_credit]"
                               value="{{ $stored['image_credit'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. Photo: Dhaka Divisional Session') }}">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[featured][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Teacher Training & Professional Development') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Detail Description') }}</label>
                      <textarea name="sections[featured][detail]" rows="3"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Detailed description of the featured activity...') }}">{{ $stored['detail'] ?? '' }}</textarea>
                    </div>

                    {{-- Badges (comma-separated) --}}
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Badges (comma-separated)') }}</label>
                      <input type="text" name="sections[featured][badges_csv]"
                             value="{{ isset($stored['badges']) && is_array($stored['badges']) ? implode(', ', $stored['badges']) : ($stored['badges_csv'] ?? '') }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Training, Annual, In-person') }}">
                    </div>

                    {{-- Stats --}}
                    <div x-data="featuredStats(@js($stored['stats'] ?? []))">
                      <div class="flex items-center justify-between mb-2">
                        <h4 class="text-xs font-bold text-text-primary">{{ __('Stats') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add') }}</span>
                        </button>
                      </div>
                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mb-2 p-3 rounded-lg bg-surface-secondary border border-border">
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Value') }}</label>
                            <input type="text" :name="'sections[featured][stats][' + item._uid + '][value]'" x-model="item.value"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. 2,500+') }}">
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Label') }}</label>
                            <input type="text" :name="'sections[featured][stats][' + item._uid + '][label]'" x-model="item.label"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Teachers Trained') }}">
                          </div>
                          <div class="sm:col-span-2 flex justify-end">
                            <button type="button" @click="removeItem(i)" class="text-xs text-error-600 hover:text-error-700 hover:underline">{{ __('Remove') }}</button>
                          </div>
                        </div>
                      </template>
                      <template x-if="!items.length">
                        <p class="text-xs text-text-tertiary italic">{{ __('No stats added yet.') }}</p>
                      </template>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Primary Button Text') }}</label>
                        <input type="text" name="sections[featured][button_text]"
                               value="{{ $stored['button_text'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. Full Details') }}">
                      </div>
                      <div class="form-group">
                        <label class="form-label text-xs">{{ __('Primary Button URL') }}</label>
                        <input type="text" name="sections[featured][button_url]"
                               value="{{ $stored['button_url'] ?? '' }}"
                               class="form-input w-full text-sm"
                               placeholder="{{ __('e.g. /activities/1') }}">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Secondary Button Text') }}</label>
                      <input type="text" name="sections[featured][button_secondary]"
                             value="{{ $stored['button_secondary'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Register for Next Session') }}">
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'categories')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="categoryItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Activity Categories') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Category') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Category') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Title') }}</label>
                            <input type="text" :name="'sections[categories][items][' + item._uid + '][title]'" x-model="item.title"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Education & Training') }}">
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Description') }}</label>
                            <textarea :name="'sections[categories][items][' + item._uid + '][description]'" x-model="item.description" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Category description...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="grid" title="{{ __('No categories yet') }}" description="{{ __('Add categories or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'info')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="infoItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Contact Info Cards') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Card') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Card') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Title') }}</label>
                            <input type="text" :name="'sections[info][items][' + item._uid + '][title]'" x-model="item.title"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Address') }}">
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Detail') }}</label>
                              <input type="text" :name="'sections[info][items][' + item._uid + '][detail]'" x-model="item.detail"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. House #123') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Detail 2') }}</label>
                              <input type="text" :name="'sections[info][items][' + item._uid + '][detail2]'" x-model="item.detail2"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Gulshan-2') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Detail 3') }}</label>
                              <input type="text" :name="'sections[info][items][' + item._uid + '][detail3]'" x-model="item.detail3"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Bangladesh') }}">
                            </div>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="grid" title="{{ __('No contact cards yet') }}" description="{{ __('Add contact cards or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'form')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[form][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Send Us a Message') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[form][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Google Maps Link / Embed URL') }}</label>
                      <input type="text" name="sections[form][map_link]"
                             value="{{ $stored['map_link'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. https://www.google.com/maps/embed?pb=... or https://maps.app.goo.gl/...') }}">
                      <p class="text-xs text-text-tertiary mt-1">{{ __('Paste an embed URL (contains "embed") to show the map inline, or a regular link to open in a new tab.') }}</p>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'district')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="districtPeople(@js($stored['people'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('District Coordinator') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Person') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Person') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Name') }}</label>
                            <input type="text" :name="'sections[district][people][' + item._uid + '][name]'" x-model="item.name"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Md. Karim') }}">
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('District') }}</label>
                              <input type="text" :name="'sections[district][people][' + item._uid + '][district]'" x-model="item.district"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Dhaka') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('School Name') }}</label>
                              <input type="text" :name="'sections[district][people][' + item._uid + '][school]'" x-model="item.school"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Dhaka Model School') }}">
                            </div>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Phone') }}</label>
                              <input type="text" :name="'sections[district][people][' + item._uid + '][phone]'" x-model="item.phone"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. +880 1234 567890') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Email') }}</label>
                              <input type="text" :name="'sections[district][people][' + item._uid + '][email]'" x-model="item.email"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. name@example.com') }}">
                            </div>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="users" title="{{ __('No coordinators yet') }}" description="{{ __('Add a district coordinator above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'faq')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="faqItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('FAQ Items') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add FAQ') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('FAQ') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Question') }}</label>
                            <input type="text" :name="'sections[faq][items][' + item._uid + '][q]'" x-model="item.q"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. What is PEN and how does it work?') }}">
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Answer') }}</label>
                            <textarea :name="'sections[faq][items][' + item._uid + '][a]'" x-model="item.a" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Answer...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="message" title="{{ __('No FAQs yet') }}" description="{{ __('Add FAQs or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'timeline')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="timelineItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Timeline Milestones') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Milestone') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Milestone') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Title') }}</label>
                              <input type="text" :name="'sections[timeline][items][' + item._uid + '][title]'" x-model="item.title"
                                     class="form-input w-full text-sm" placeholder="{{ __('Milestone title...') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Date') }}</label>
                              <input type="text" :name="'sections[timeline][items][' + item._uid + '][date]'" x-model="item.date"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. June 2019') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Description') }}</label>
                            <textarea :name="'sections[timeline][items][' + item._uid + '][description]'" x-model="item.description" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Milestone description...') }}"></textarea>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="clock" title="{{ __('No milestones yet') }}" description="{{ __('Add a milestone above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'stories')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="storiesItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Success Stories') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Story') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Story') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Name') }}</label>
                              <input type="text" :name="'sections[stories][items][' + item._uid + '][name]'" x-model="item.name"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Sajeda Begum') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Role') }}</label>
                              <input type="text" :name="'sections[stories][items][' + item._uid + '][role]'" x-model="item.role"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Assistant Teacher, Kurigram') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Quote') }}</label>
                            <textarea :name="'sections[stories][items][' + item._uid + '][quote]'" x-model="item.quote" rows="3"
                                      class="form-input w-full text-sm" placeholder="{{ __('Testimonial quote...') }}"></textarea>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Rating') }}</label>
                            <select :name="'sections[stories][items][' + item._uid + '][rating]'" x-model="item.rating"
                                    class="form-input w-full text-sm">
                              <option value="5">5 ★★★★★</option>
                              <option value="4">4 ★★★★☆</option>
                              <option value="3">3 ★★★☆☆</option>
                              <option value="2">2 ★★☆☆☆</option>
                              <option value="1">1 ★☆☆☆☆</option>
                            </select>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="heart" title="{{ __('No stories yet') }}" description="{{ __('Add a success story above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'gallery')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div x-data="galleryItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Gallery Images') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Image') }}</span>
                        </button>
                      </div>

                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Image') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Image URL') }}</label>
                              <input type="text" :name="'sections[gallery][items][' + item._uid + '][image]'" x-model="item.image"
                                     class="form-input w-full text-sm" placeholder="{{ __('https://example.com/photo.jpg') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Label') }}</label>
                              <input type="text" :name="'sections[gallery][items][' + item._uid + '][label]'" x-model="item.label"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Annual Training 2026') }}">
                            </div>
                          </div>
                        </div>
                      </template>

                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="upload" title="{{ __('No images yet') }}" description="{{ __('Add a gallery image above.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if(in_array($sectionKey, ['president']) && $entry->page_key === 'committee')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Name') }}</label>
                      <input type="text" name="sections[president][name]"
                             value="{{ $stored['name'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Prof. Dr. Abdullah Al-Mamun') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[president][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. President\'s Message') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[president][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Message') }}</label>
                      <textarea name="sections[president][message]" rows="4"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Message text...') }}">{{ $stored['message'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Date') }}</label>
                      <input type="text" name="sections[president][date]"
                             value="{{ $stored['date'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. June 2026') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Designation') }}</label>
                      <input type="text" name="sections[president][designation]"
                             value="{{ $stored['designation'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. President, Primary Education Network') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Photo URL') }}</label>
                      <input type="text" name="sections[president][image]"
                             value="{{ $stored['image'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('https://example.com/photo.jpg') }}">
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'committee' && $entry->page_key === 'committee')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[committee][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Executive Committee 2026-2028') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[committee][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div x-data="committeeItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Committee Members') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Member') }}</span>
                        </button>
                      </div>
                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Member') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Name') }}</label>
                            <input type="text" :name="'sections[committee][items][' + item._uid + '][name]'" x-model="item.name"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Prof. Dr. Abdullah Al-Mamun') }}">
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Role') }}</label>
                              <input type="text" :name="'sections[committee][items][' + item._uid + '][role]'" x-model="item.role"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. President') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Initial') }}</label>
                              <input type="text" :name="'sections[committee][items][' + item._uid + '][initial]'" x-model="item.initial"
                                     class="form-input w-full text-sm" placeholder="{{ __('Auto if empty') }}">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Bio') }}</label>
                            <textarea :name="'sections[committee][items][' + item._uid + '][bio]'" x-model="item.bio" rows="2"
                                      class="form-input w-full text-sm" placeholder="{{ __('Short bio...') }}"></textarea>
                          </div>
                        </div>
                      </template>
                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="users" title="{{ __('No members yet') }}" description="{{ __('Add committee members or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'advisors' && $entry->page_key === 'committee')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[advisors][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Advisory Council') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[advisors][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div x-data="advisorsItems(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Advisors') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Advisor') }}</span>
                        </button>
                      </div>
                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Advisor') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Name') }}</label>
                            <input type="text" :name="'sections[advisors][items][' + item._uid + '][name]'" x-model="item.name"
                                   class="form-input w-full text-sm" placeholder="{{ __('e.g. Prof. Dr. Mohammad Zahir') }}">
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Role') }}</label>
                              <input type="text" :name="'sections[advisors][items][' + item._uid + '][role]'" x-model="item.role"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. Education Researcher') }}">
                            </div>
                            <div class="form-group">
                              <label class="form-label text-xs">{{ __('Experience') }}</label>
                              <input type="text" :name="'sections[advisors][items][' + item._uid + '][exp]'" x-model="item.exp"
                                     class="form-input w-full text-sm" placeholder="{{ __('e.g. 40+ Years') }}">
                            </div>
                          </div>
                        </div>
                      </template>
                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="star" title="{{ __('No advisors yet') }}" description="{{ __('Add advisors or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if($sectionKey === 'governance' && $entry->page_key === 'committee')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[governance][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Governance & Transparency') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[governance][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Pledge Title') }}</label>
                      <input type="text" name="sections[governance][pledge_title]"
                             value="{{ $stored['pledge_title'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. Our Commitment') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Pledge Text') }}</label>
                      <textarea name="sections[governance][pledge_text]" rows="4"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Pledge description...') }}">{{ $stored['pledge_text'] ?? '' }}</textarea>
                    </div>
                  </div>
                  @endif

                  @if(in_array($sectionKey, ['content']) && in_array($entry->page_key, ['terms', 'privacy']))
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Heading') }}</label>
                      <input type="text" name="sections[content][heading]"
                             value="{{ $stored['heading'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('Section heading...') }}">
                    </div>
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Description') }}</label>
                      <textarea name="sections[content][description]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('Section description...') }}">{{ $stored['description'] ?? '' }}</textarea>
                    </div>
                    <div x-data="{{ $entry->page_key === 'terms' ? 'termsItems' : 'privacyItems' }}(@js($stored['items'] ?? []))">
                      <div class="flex items-center justify-between mb-4">
                        <h4 class="text-sm font-bold text-text-primary">{{ __('Content Items') }}</h4>
                        <button type="button" @click="addItem" class="btn btn-primary btn-xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>{{ __('Add Item') }}</span>
                        </button>
                      </div>
                      <template x-for="(item, i) in items" :key="item._uid">
                        <div class="p-4 rounded-xl bg-surface-secondary border border-border space-y-3 mb-3">
                          <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-text-tertiary" x-text="'{{ __('Item') }} ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)" class="inline-flex items-center gap-1 text-xs text-error-600 hover:text-error-700 hover:underline">
                              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                              {{ __('Remove') }}
                            </button>
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Title') }}</label>
                            <input type="text" :name="'sections[content][items][' + item._uid + '][title]'" x-model="item.title"
                                   class="form-input w-full text-sm" placeholder="{{ __('Item title...') }}">
                          </div>
                          <div class="form-group">
                            <label class="form-label text-xs">{{ __('Body') }}</label>
                            <textarea :name="'sections[content][items][' + item._uid + '][body]'" x-model="item.body" rows="4"
                                      class="form-input w-full text-sm" placeholder="{{ __('Item body text...') }}"></textarea>
                          </div>
                        </div>
                      </template>
                      <template x-if="!items.length">
                        <div class="py-6 text-center">
                          <x-empty-state icon="newspaper" title="{{ __('No items yet') }}" description="{{ __('Add items or leave empty to use defaults.') }}" />
                        </div>
                      </template>
                    </div>
                  </div>
                  @endif

                  @if(in_array($sectionKey, ['updates']) && in_array($entry->page_key, ['terms', 'privacy']))
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('Update Text') }}</label>
                      <textarea name="sections[updates][text]" rows="2"
                                class="form-input w-full text-sm"
                                placeholder="{{ __('e.g. Last Updated: June 2026') }}">{{ $stored['text'] ?? '' }}</textarea>
                    </div>
                  </div>
                  @endif
                </div>

                {{-- Status badge --}}
                <div>
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold leading-none whitespace-nowrap"
                        :class="'{{ $isVisible ? 'bg-green-100 text-green-700' : 'bg-neutral-100 text-neutral-500' }}'">
                    {{ $isVisible ? __('Visible') : __('Hidden') }}
                  </span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @endif




      {{-- ===============================
           STATUS
           =============================== --}}
      <div class="card card-bordered overflow-hidden mb-6">
        <div class="px-6 py-5">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-deep-green-100 to-emerald-100 text-deep-green-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </span>
              <div>
                <label for="is_active" class="text-sm font-semibold text-text-primary cursor-pointer">{{ __('Page Status') }}</label>
                <p class="text-xs text-text-tertiary">{{ __('Controls whether these settings are applied to the live page') }}</p>
              </div>
            </div>
            <label class="form-toggle">
              <input type="hidden" name="is_active" value="0">
              <input type="checkbox" name="is_active" value="1"
                     class="form-toggle-input"
                     {{ old('is_active', $entry->is_active) ? 'checked' : '' }}>
              <span class="form-toggle-label text-sm font-medium"
                    x-data="{ checked: {{ old('is_active', $entry->is_active) ? 'true' : 'false' }} }"
                    x-text="checked ? '{{ __('Active') }}' : '{{ __('Inactive') }}'"
                    :class="checked ? 'text-deep-green-600' : 'text-text-tertiary'"></span>
            </label>
          </div>
        </div>
      </div>

      {{-- ===============================
           STICKY ACTION BAR
           =============================== --}}
      <div class="sticky bottom-0 z-20 -mx-4 sm:-mx-6 px-4 sm:px-6 py-4 bg-surface/80 backdrop-blur-xl border-t border-border shadow-lg mt-8"
           x-data="{ dirty: false }"
           x-init="
             document.querySelector('form').addEventListener('change', () => dirty = true);
             document.querySelector('form').addEventListener('input', () => dirty = true);
           ">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
          <div class="flex items-center gap-3">
            <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                  :class="dirty ? 'bg-amber-100 text-amber-700' : 'bg-neutral-100 text-neutral-500'">
              <span class="w-1.5 h-1.5 rounded-full"
                    :class="dirty ? 'bg-amber-500 animate-pulse' : 'bg-neutral-400'"></span>
              <span x-text="dirty ? '{{ __('Unsaved changes') }}' : '{{ __('Saved') }}'"></span>
            </span>
            <a href="{{ route('admin.page-settings.index') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">
              {{ __('Cancel') }}
            </a>
          </div>
          <div class="flex items-center gap-3">
            <a href="{{ route('admin.page-settings.index') }}" class="btn btn-ghost btn-sm sm:hidden">
              {{ __('Cancel') }}
            </a>
            <button type="submit" class="btn btn-primary btn-lg shadow-lg shadow-deep-green-500/20 hover:shadow-deep-green-500/30 transition-shadow">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>{{ __('Update Settings') }}</span>
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
@endsection

@push('admin-scripts')
<script>
  function slidesManager(initial) {
    return {
      slides: initial.map((s, i) => ({ ...s, _uid: i })),
      deletedUids: [],
      dragIndex: null,

      markDelete(i) {
        this.deletedUids.push(this.slides[i]._uid);
        this.slides.splice(i, 1);
      },

      dragStart(i, event) {
        this.dragIndex = i;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', i);
      },

      dragOver(i) {
        if (this.dragIndex === null || this.dragIndex === i) return;
        const [moved] = this.slides.splice(this.dragIndex, 1);
        this.slides.splice(i, 0, moved);
        this.dragIndex = i;
      },

      dragEnd() {
        this.dragIndex = null;
      },

      previewUpload(event, previewId) {
        const file = event.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
          const el = document.getElementById(previewId);
          if (el) {
            el.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            el.classList.remove('border-dashed', 'border-border', 'bg-surface-secondary');
          }
        };
        reader.readAsDataURL(file);
      },
    };
  }

  function activitiesItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, subject: '', date: '', title: '', subtitle: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function partnersItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, name: '', url: '', logo: null, _removingLogo: false });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function milestonesItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, year: '', title: '', description: '', align: 'left' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function roadmapItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, year: '', title: '', description: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function storiesItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, name: '', role: '', quote: '', rating: 5 });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function galleryItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, image: '', label: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function timelineItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, title: '', description: '', date: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function featuredStats(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, value: '', label: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function categoryItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, title: '', description: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function infoItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, title: '', detail: '', detail2: '', detail3: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function districtPeople(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, name: '', district: '', phone: '', email: '', school: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function faqItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, q: '', a: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function committeeItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, name: '', role: '', bio: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function advisorsItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, name: '', role: '', exp: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function termsItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, title: '', body: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }

  function privacyItems(initial) {
    let uidCounter = initial.length;
    return {
      items: initial.map((s, i) => ({ ...s, _uid: i })),
      addItem() {
        this.items.push({ _uid: ++uidCounter, title: '', body: '' });
      },
      removeItem(i) {
        this.items.splice(i, 1);
      },
    };
  }
</script>
@endpush
