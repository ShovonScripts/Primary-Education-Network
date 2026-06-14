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
    size="lg">
    <x-slot:actions>
      <a href="{{ route('admin.page-settings.index') }}" class="btn btn-ghost btn-md">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>{{ __('Back to List') }}</span>
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div class="max-w-5xl mx-auto">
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

          {{-- Background color swatches --}}
          <div class="form-group">
            <label class="form-label">{{ __('Hero Background') }}</label>
            <div class="flex flex-wrap gap-3">
              @php $bgValue = old('hero_background', $entry->hero_background); @endphp
              <label class="relative cursor-pointer group">
                <input type="radio" name="hero_background" value=""
                       class="sr-only peer" {{ $bgValue === '' ? 'checked' : '' }}>
                <div class="w-12 h-12 rounded-xl border-2 border-border bg-gradient-to-br from-deep-green-400 to-deep-green-600 peer-checked:ring-2 peer-checked:ring-deep-green-500 peer-checked:ring-offset-2 transition-all group-hover:scale-110 group-hover:shadow-md"></div>
                <span class="block text-[10px] text-text-tertiary text-center mt-1 font-medium peer-checked:text-deep-green-600">{{ __('Default') }}</span>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="hero_background" value="green-dark"
                       class="sr-only peer" {{ $bgValue === 'green-dark' ? 'checked' : '' }}>
                <div class="w-12 h-12 rounded-xl border-2 border-border bg-gradient-to-br from-emerald-800 to-green-900 peer-checked:ring-2 peer-checked:ring-emerald-600 peer-checked:ring-offset-2 transition-all group-hover:scale-110 group-hover:shadow-md"></div>
                <span class="block text-[10px] text-text-tertiary text-center mt-1 font-medium peer-checked:text-emerald-600">{{ __('Dark Green') }}</span>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="hero_background" value="green-light"
                       class="sr-only peer" {{ $bgValue === 'green-light' ? 'checked' : '' }}>
                <div class="w-12 h-12 rounded-xl border-2 border-border bg-gradient-to-br from-emerald-300 to-green-400 peer-checked:ring-2 peer-checked:ring-emerald-500 peer-checked:ring-offset-2 transition-all group-hover:scale-110 group-hover:shadow-md"></div>
                <span class="block text-[10px] text-text-tertiary text-center mt-1 font-medium peer-checked:text-emerald-600">{{ __('Light Green') }}</span>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="hero_background" value="dark"
                       class="sr-only peer" {{ $bgValue === 'dark' ? 'checked' : '' }}>
                <div class="w-12 h-12 rounded-xl border-2 border-border bg-gradient-to-br from-neutral-800 to-neutral-900 peer-checked:ring-2 peer-checked:ring-neutral-600 peer-checked:ring-offset-2 transition-all group-hover:scale-110 group-hover:shadow-md"></div>
                <span class="block text-[10px] text-text-tertiary text-center mt-1 font-medium peer-checked:text-neutral-700">{{ __('Solid Dark') }}</span>
              </label>
            </div>
          </div>

          {{-- Toggles --}}
          <div class="flex items-center gap-8 pt-2 border-t border-border">
            <label class="form-toggle">
              <input type="hidden" name="show_hero" value="0">
              <input type="checkbox" name="show_hero" value="1"
                     class="form-toggle-input"
                     {{ old('show_hero', $entry->show_hero) ? 'checked' : '' }}>
              <span class="form-toggle-label text-sm">{{ __('Show Hero Section') }}</span>
            </label>
            <label class="form-toggle">
              <input type="hidden" name="show_breadcrumb" value="0">
              <input type="checkbox" name="show_breadcrumb" value="1"
                     class="form-toggle-input"
                     {{ old('show_breadcrumb', $entry->show_breadcrumb) ? 'checked' : '' }}>
              <span class="form-toggle-label text-sm">{{ __('Show Breadcrumb') }}</span>
            </label>
          </div>
        </div>
      </div>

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
              <template x-for="(slide, i) in slides" :key="i">
                <div class="flex items-center gap-4 p-4 rounded-xl bg-surface-secondary border border-border hover:border-accent/40 hover:shadow-sm transition-all duration-200"
                     :class="{ 'opacity-40 pointer-events-none': isDeleting(i), 'cursor-grab': !isDeleting(i) }"
                     draggable="true"
                     @dragstart="dragStart(i, $event)"
                     @dragover.prevent="dragOver(i)"
                     @dragend="dragEnd"
                     @dragenter.prevent
                     x-data="{ over: false }"
                     @dragenter="over = true"
                     @dragleave="over = false"
                     :class="{ 'border-accent/60 bg-accent/5': over && !isDeleting(i) }">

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

                  {{-- Actions --}}
                  <template x-if="!isDeleting(i)">
                    <button type="button"
                            class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center text-text-tertiary hover:text-error-600 hover:bg-error-50 transition-all duration-150"
                            @click="markDelete(i)">
                      <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                  </template>

                  <template x-if="isDeleting(i)">
                    <div class="flex items-center gap-2 shrink-0">
                      <span class="text-xs font-semibold text-error-500 bg-error-50 px-2 py-0.5 rounded-full">{{ __('Pending Delete') }}</span>
                      <input type="hidden" name="delete_slides[]" :value="i">
                    </div>
                  </template>
                </div>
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
                <p class="text-sm text-text-tertiary">{{ __('Show/hide sections and override section titles') }}</p>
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
                  <div class="mt-3 pl-[42px]">
                    <input type="text" name="sections[{{ $sectionKey }}][title]"
                           value="{{ $stored['title'] ?? '' }}"
                           class="form-input w-full text-sm"
                           placeholder="{{ __('Override section title (optional)') }}">
                  </div>

                  @if($sectionKey === 'executive_message')
                  <div class="mt-4 pl-[42px] space-y-4 border-t border-border pt-4">
                    <div class="form-group">
                      <label class="form-label text-xs">{{ __('President Name') }}</label>
                      <input type="text" name="sections[{{ $sectionKey }}][name]"
                             value="{{ $stored['name'] ?? '' }}"
                             class="form-input w-full text-sm"
                             placeholder="{{ __('e.g. অধ্যাপক ড. আব্দুল্লাহ আল-মামুন') }}">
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
                             placeholder="{{ __('e.g. জুন ২০২৬') }}">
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
           LAYOUT
           =============================== --}}
      <div class="card card-bordered overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
            </span>
            <div>
              <h2 class="text-lg font-bold text-text-primary">{{ __('Layout') }}</h2>
              <p class="text-sm text-text-tertiary">{{ __('Choose how the page content area is arranged') }}</p>
            </div>
          </div>
        </div>

        <div class="px-6 py-5 space-y-6">
          {{-- Layout radio cards --}}
          <div class="form-group">
            <label class="form-label">{{ __('Page Layout') }}</label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              @php $layoutValue = old('layout', $entry->layout); @endphp
              <label class="relative cursor-pointer group">
                <input type="radio" name="layout" value="default"
                       class="sr-only peer" {{ $layoutValue === 'default' ? 'checked' : '' }}>
                <div class="p-5 rounded-xl border-2 border-border bg-surface peer-checked:border-deep-green-500 peer-checked:bg-deep-green-50/50 peer-checked:shadow-sm transition-all group-hover:border-accent/40">
                  <div class="flex items-center justify-center mb-3">
                    <svg class="w-10 h-10 text-text-tertiary peer-checked:text-deep-green-600" viewBox="0 0 40 30" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="36" height="26" rx="2"/><line x1="2" y1="8" x2="38" y2="8"/></svg>
                  </div>
                  <p class="text-sm font-semibold text-text-primary text-center">{{ __('Default') }}</p>
                  <p class="text-xs text-text-tertiary text-center mt-1">{{ __('Standard layout') }}</p>
                </div>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="layout" value="full-width"
                       class="sr-only peer" {{ $layoutValue === 'full-width' ? 'checked' : '' }}>
                <div class="p-5 rounded-xl border-2 border-border bg-surface peer-checked:border-deep-green-500 peer-checked:bg-deep-green-50/50 peer-checked:shadow-sm transition-all group-hover:border-accent/40">
                  <div class="flex items-center justify-center mb-3">
                    <svg class="w-10 h-10 text-text-tertiary peer-checked:text-deep-green-600" viewBox="0 0 40 30" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="36" height="26" rx="2"/></svg>
                  </div>
                  <p class="text-sm font-semibold text-text-primary text-center">{{ __('Full Width') }}</p>
                  <p class="text-xs text-text-tertiary text-center mt-1">{{ __('Spans entire width') }}</p>
                </div>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="layout" value="sidebar"
                       class="sr-only peer" {{ $layoutValue === 'sidebar' ? 'checked' : '' }}>
                <div class="p-5 rounded-xl border-2 border-border bg-surface peer-checked:border-deep-green-500 peer-checked:bg-deep-green-50/50 peer-checked:shadow-sm transition-all group-hover:border-accent/40">
                  <div class="flex items-center justify-center mb-3">
                    <svg class="w-10 h-10 text-text-tertiary peer-checked:text-deep-green-600" viewBox="0 0 40 30" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="36" height="26" rx="2"/><line x1="26" y1="2" x2="26" y2="28"/></svg>
                  </div>
                  <p class="text-sm font-semibold text-text-primary text-center">{{ __('With Sidebar') }}</p>
                  <p class="text-xs text-text-tertiary text-center mt-1">{{ __('Has side panel') }}</p>
                </div>
              </label>
            </div>
            @error('layout') <p class="form-error mt-2">{{ $message }}</p> @enderror
          </div>

          {{-- Sidebar position --}}
          <div class="form-group" x-data="{ layout: '{{ $layoutValue }}' }" @change="if($event.target.name === 'layout') layout = $event.target.value">
            <label for="sidebar_position" class="form-label">{{ __('Sidebar Position') }}</label>
            <div class="flex gap-3" x-show="layout === 'sidebar'" x-cloak>
              @php $sideValue = old('sidebar_position', $entry->sidebar_position); @endphp
              <label class="relative cursor-pointer group">
                <input type="radio" name="sidebar_position" value="right"
                       class="sr-only peer" {{ $sideValue === 'right' ? 'checked' : '' }}>
                <div class="p-4 rounded-xl border-2 border-border peer-checked:border-deep-green-500 peer-checked:bg-deep-green-50/50 transition-all group-hover:border-accent/40 flex items-center gap-3">
                  <svg class="w-8 h-8 text-text-tertiary peer-checked:text-deep-green-600" viewBox="0 0 32 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="2"/><rect x="22" y="2" width="8" height="20" rx="2"/></svg>
                  <span class="text-sm font-medium text-text-primary">{{ __('Right') }}</span>
                </div>
              </label>
              <label class="relative cursor-pointer group">
                <input type="radio" name="sidebar_position" value="left"
                       class="sr-only peer" {{ $sideValue === 'left' ? 'checked' : '' }}>
                <div class="p-4 rounded-xl border-2 border-border peer-checked:border-deep-green-500 peer-checked:bg-deep-green-50/50 transition-all group-hover:border-accent/40 flex items-center gap-3">
                  <svg class="w-8 h-8 text-text-tertiary peer-checked:text-deep-green-600" viewBox="0 0 32 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="8" height="20" rx="2"/><rect x="10" y="2" width="20" height="20" rx="2"/></svg>
                  <span class="text-sm font-medium text-text-primary">{{ __('Left') }}</span>
                </div>
              </label>
            </div>
            <p class="form-hint" x-show="layout === 'sidebar'" x-cloak>{{ __('Only applies when layout is set to "With Sidebar".') }}</p>
            <p class="form-hint" x-show="layout !== 'sidebar'">{{ __('Select "With Sidebar" above to choose the sidebar position.') }}</p>
            @error('sidebar_position') <p class="form-error">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- ===============================
           CUSTOM CODE
           =============================== --}}
      <div class="card card-bordered overflow-hidden mb-6" x-data="{ activeTab: 'css' }">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </span>
            <div>
              <h2 class="text-lg font-bold text-text-primary">{{ __('Custom Code') }}</h2>
              <p class="text-sm text-text-tertiary">{{ __('Add page-specific CSS, head scripts, and footer scripts') }}</p>
            </div>
          </div>
        </div>

        {{-- Tabs --}}
        <div class="border-b border-border bg-neutral-50/50">
          <div class="flex px-2">
            <button type="button" @click="activeTab = 'css'"
                    class="px-5 py-3 text-sm font-medium border-b-2 transition-all duration-150"
                    :class="activeTab === 'css' ? 'border-deep-green-500 text-deep-green-700' : 'border-transparent text-text-tertiary hover:text-text-primary'">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4z"/><path d="M17 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4z"/></svg>
                {{ __('CSS') }}
              </span>
            </button>
            <button type="button" @click="activeTab = 'js_head'"
                    class="px-5 py-3 text-sm font-medium border-b-2 transition-all duration-150"
                    :class="activeTab === 'js_head' ? 'border-deep-green-500 text-deep-green-700' : 'border-transparent text-text-tertiary hover:text-text-primary'">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                {{ __('JavaScript (Head)') }}
              </span>
            </button>
            <button type="button" @click="activeTab = 'js_footer'"
                    class="px-5 py-3 text-sm font-medium border-b-2 transition-all duration-150"
                    :class="activeTab === 'js_footer' ? 'border-deep-green-500 text-deep-green-700' : 'border-transparent text-text-tertiary hover:text-text-primary'">
              <span class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                {{ __('JavaScript (Footer)') }}
              </span>
            </button>
          </div>
        </div>

        <div class="px-6 py-5">
          {{-- CSS tab --}}
          <div x-show="activeTab === 'css'" x-cloak>
            <div class="flex items-center justify-between mb-2">
              <label for="custom_css" class="form-label !mb-0">{{ __('Custom CSS') }}</label>
              <span class="text-[11px] text-text-quaternary font-mono bg-neutral-100 px-2 py-0.5 rounded">&lt;style&gt;</span>
            </div>
            <textarea name="custom_css" id="custom_css" rows="6"
                      class="form-input font-mono text-sm w-full bg-neutral-900 text-green-400 placeholder-green-700 rounded-xl border-neutral-700 focus:border-deep-green-500 @error('custom_css') border-error-500 @enderror"
                      placeholder="{{ __('/* page-specific CSS rules */') }}">{{ old('custom_css', $entry->custom_css) }}</textarea>
            <p class="form-hint mt-1.5">{{ __('CSS added to this page only. No &lt;style&gt; tag needed.') }}</p>
            @error('custom_css') <p class="form-error">{{ $message }}</p> @enderror
          </div>

          {{-- JS Head tab --}}
          <div x-show="activeTab === 'js_head'" x-cloak>
            <div class="flex items-center justify-between mb-2">
              <label for="custom_js_head" class="form-label !mb-0">{{ __('Custom JS (Head)') }}</label>
              <span class="text-[11px] text-text-quaternary font-mono bg-neutral-100 px-2 py-0.5 rounded">&lt;head&gt;</span>
            </div>
            <textarea name="custom_js_head" id="custom_js_head" rows="6"
                      class="form-input font-mono text-sm w-full bg-neutral-900 text-green-400 placeholder-green-700 rounded-xl border-neutral-700 focus:border-deep-green-500 @error('custom_js_head') border-error-500 @enderror"
                      placeholder="{{ __('// scripts that must run early') }}">{{ old('custom_js_head', $entry->custom_js_head) }}</textarea>
            <p class="form-hint mt-1.5">{{ __('Inserted before the closing &lt;/head&gt; tag.') }}</p>
            @error('custom_js_head') <p class="form-error">{{ $message }}</p> @enderror
          </div>

          {{-- JS Footer tab --}}
          <div x-show="activeTab === 'js_footer'" x-cloak>
            <div class="flex items-center justify-between mb-2">
              <label for="custom_js_footer" class="form-label !mb-0">{{ __('Custom JS (Footer)') }}</label>
              <span class="text-[11px] text-text-quaternary font-mono bg-neutral-100 px-2 py-0.5 rounded">&lt;/body&gt;</span>
            </div>
            <textarea name="custom_js_footer" id="custom_js_footer" rows="6"
                      class="form-input font-mono text-sm w-full bg-neutral-900 text-green-400 placeholder-green-700 rounded-xl border-neutral-700 focus:border-deep-green-500 @error('custom_js_footer') border-error-500 @enderror"
                      placeholder="{{ __('// scripts at end of body') }}">{{ old('custom_js_footer', $entry->custom_js_footer) }}</textarea>
            <p class="form-hint mt-1.5">{{ __('Inserted before the closing &lt;/body&gt; tag.') }}</p>
            @error('custom_js_footer') <p class="form-error">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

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
      slides: initial,
      pendingDelete: [],
      dragIndex: null,

      isDeleting(i) {
        return this.pendingDelete.includes(i);
      },

      markDelete(i) {
        this.pendingDelete.push(i);
      },

      dragStart(i, event) {
        this.dragIndex = i;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', i);
      },

      dragOver(i) {
        if (this.dragIndex === null || this.dragIndex === i || this.isDeleting(i) || this.isDeleting(this.dragIndex)) return;
        const item = this.slots?.slides ?? this.slides;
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
</script>
@endpush
