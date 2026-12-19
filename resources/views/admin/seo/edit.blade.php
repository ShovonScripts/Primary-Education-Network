@extends('layouts.admin')

@section('title', __('Edit SEO') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('SEO Manager'), 'url' => route('admin.seo.index')],
    ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit SEO Entry') }}" description="{{ $seo->page_key ? ucfirst($seo->page_key) : class_basename($seo->seoable_type) . ' #' . $seo->seoable_id }}" size="sm" />
@endsection

@section('content')
  <div class="max-w-4xl">
    <form action="{{ route('admin.seo.update', $seo) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- Basic SEO --}}
      <div class="card card-bordered">
        <div class="card-body">
          <h2 class="text-lg font-semibold text-text-primary mb-4">{{ __('Basic SEO') }}</h2>
          <div class="space-y-4">
            <div class="form-group">
              <label for="page_key" class="form-label">{{ __('Static Page') }}</label>
              <select name="page_key" id="page_key" class="form-select @error('page_key') border-error-500 @enderror">
                <option value="">{{ __('Select a page (or leave empty for model-specific)') }}</option>
                @foreach ($availableKeys as $key => $info)
                  <option value="{{ $key }}" @selected(old('page_key', $seo->page_key) == $key)>{{ $info['label'] }} ({{ $key }})</option>
                @endforeach
              </select>
              <p class="form-hint">{{ __('Choose a static page, or leave blank if this SEO is for a specific model') }}</p>
              @error('page_key') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="meta_title" class="form-label">{{ __('Meta Title') }}</label>
              <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $seo->meta_title) }}"
                     class="form-input @error('meta_title') border-error-500 @enderror"
                     placeholder="{{ __('Page title shown in search results') }}" maxlength="255">
              <p class="form-hint">{{ __('Recommended: 50-60 characters') }}</p>
              @error('meta_title') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="meta_description" class="form-label">{{ __('Meta Description') }}</label>
              <textarea name="meta_description" id="meta_description" rows="3"
                        class="form-input @error('meta_description') border-error-500 @enderror"
                        placeholder="{{ __('Brief description for search results') }}"
                        maxlength="500">{{ old('meta_description', $seo->meta_description) }}</textarea>
              <p class="form-hint">{{ __('Recommended: 150-160 characters') }}</p>
              @error('meta_description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="meta_keywords" class="form-label">{{ __('Meta Keywords') }}</label>
              <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $seo->meta_keywords) }}"
                     class="form-input @error('meta_keywords') border-error-500 @enderror"
                     placeholder="{{ __('comma separated, e.g. education, school, bangladesh') }}">
              @error('meta_keywords') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="form-group">
                <label for="canonical_url" class="form-label">{{ __('Canonical URL') }}</label>
                <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $seo->canonical_url) }}"
                       class="form-input @error('canonical_url') border-error-500 @enderror"
                       placeholder="{{ __('https://example.com/page') }}">
                @error('canonical_url') <p class="form-error">{{ $message }}</p> @enderror
              </div>

              <div class="form-group">
                <label for="robots" class="form-label">{{ __('Robots Directive') }}</label>
                <select name="robots" id="robots" class="form-select @error('robots') border-error-500 @enderror">
                  <option value="index,follow" @selected(old('robots', $seo->robots) == 'index,follow')>index, follow</option>
                  <option value="noindex,follow" @selected(old('robots') == 'noindex,follow')>noindex, follow</option>
                  <option value="index,nofollow" @selected(old('robots') == 'index,nofollow')>index, nofollow</option>
                  <option value="noindex,nofollow" @selected(old('robots') == 'noindex,nofollow')>noindex, nofollow</option>
                </select>
                @error('robots') <p class="form-error">{{ $message }}</p> @enderror
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Open Graph --}}
      <div class="card card-bordered">
        <div class="card-body">
          <h2 class="text-lg font-semibold text-text-primary mb-4">{{ __('Open Graph (Facebook, LinkedIn)') }}</h2>
          <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="form-group">
                <label for="og_title" class="form-label">{{ __('OG Title') }}</label>
                <input type="text" name="og_title" id="og_title" value="{{ old('og_title', $seo->og_title) }}"
                       class="form-input @error('og_title') border-error-500 @enderror"
                       placeholder="{{ __('Leave empty to use Meta Title') }}">
                @error('og_title') <p class="form-error">{{ $message }}</p> @enderror
              </div>

              <div class="form-group">
                <label for="og_type" class="form-label">{{ __('OG Type') }}</label>
                <select name="og_type" id="og_type" class="form-select @error('og_type') border-error-500 @enderror">
                  <option value="website" @selected(old('og_type', $seo->og_type) == 'website')>website</option>
                  <option value="article" @selected(old('og_type') == 'article')>article</option>
                  <option value="profile" @selected(old('og_type') == 'profile')>profile</option>
                  <option value="video" @selected(old('og_type') == 'video')>video</option>
                </select>
                @error('og_type') <p class="form-error">{{ $message }}</p> @enderror
              </div>
            </div>

            <div class="form-group">
              <label for="og_description" class="form-label">{{ __('OG Description') }}</label>
              <textarea name="og_description" id="og_description" rows="2"
                        class="form-input @error('og_description') border-error-500 @enderror"
                        placeholder="{{ __('Leave empty to use Meta Description') }}">{{ old('og_description', $seo->og_description) }}</textarea>
              @error('og_description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="og_image" class="form-label">{{ __('OG Image URL') }}</label>
              <input type="url" name="og_image" id="og_image" value="{{ old('og_image', $seo->og_image) }}"
                     class="form-input @error('og_image') border-error-500 @enderror"
                     placeholder="{{ __('https://example.com/images/og-image.jpg') }}">
              <p class="form-hint">{{ __('Recommended: 1200x630 pixels. Will be used when shared on social media.') }}</p>
              @error('og_image') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="twitter_card" class="form-label">{{ __('Twitter Card Type') }}</label>
              <select name="twitter_card" id="twitter_card" class="form-select @error('twitter_card') border-error-500 @enderror">
                <option value="summary" @selected(old('twitter_card', $seo->twitter_card) == 'summary')>Summary</option>
                <option value="summary_large_image" @selected(old('twitter_card', $seo->twitter_card) == 'summary_large_image')>Summary with Large Image</option>
                <option value="app" @selected(old('twitter_card') == 'app')>App</option>
                <option value="player" @selected(old('twitter_card') == 'player')>Player</option>
              </select>
              @error('twitter_card') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Structured Data --}}
      <div class="card card-bordered">
        <div class="card-body">
          <h2 class="text-lg font-semibold text-text-primary mb-4">{{ __('Structured Data (JSON-LD)') }}</h2>
          <div class="form-group">
            <label for="json_ld" class="form-label">{{ __('JSON-LD Script') }}</label>
            <textarea name="json_ld" id="json_ld" rows="8"
                      class="form-input font-mono text-sm @error('json_ld') border-error-500 @enderror"
                      placeholder="{{ __('{ \n  "@context": "https://schema.org",\n  "@type": "WebPage",\n  ...\n}') }}">{{ old('json_ld', $seo->json_ld) }}</textarea>
            <p class="form-hint">{{ __('Custom structured data in JSON-LD format. Will be wrapped in <script type="application/ld+json"> automatically.') }}</p>
            @error('json_ld') <p class="form-error">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- Status --}}
      <div class="card card-bordered">
        <div class="card-body">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1"
                   class="w-4 h-4 rounded border-border text-primary focus:ring-primary"
                   {{ old('is_active', $seo->is_active) ? 'checked' : '' }}>
            <div>
              <span class="font-medium text-text-primary">{{ __('Active') }}</span>
              <p class="text-xs text-text-tertiary">{{ __('Apply this SEO metadata to the page') }}</p>
            </div>
          </label>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex items-center gap-3">
        <button type="submit" class="btn btn-primary btn-lg">{{ __('Update SEO Entry') }}</button>
        <a href="{{ route('admin.seo.index') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
      </div>
    </form>
  </div>
@endsection
