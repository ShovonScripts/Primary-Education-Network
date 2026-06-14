@extends('layouts.admin')

@section('title', __('Edit Partner') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Partners'), 'url' => route('admin.partners')],
    ['label' => __('Edit Partner')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit Partner') }}" description="{{ $partner->name }}" size="sm" />
@endsection

@section('content')
  <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
    @csrf
    @method('PUT')

    <div class="space-y-6">
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Partner Information') }}</h2>
        </div>
        <div class="px-6 py-5 space-y-5">
          <div class="form-field">
            <label for="name" class="form-label form-label-required">{{ __('Name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $partner->name) }}"
                   class="form-input form-input-lg @error('name') error @enderror"
                   placeholder="{{ __('Enter partner name') }}">
            @error('name') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="form-field">
            <label for="url" class="form-label">{{ __('Website URL') }}</label>
            <input type="url" name="url" id="url" value="{{ old('url', $partner->url) }}"
                   class="form-input form-input-lg @error('url') error @enderror"
                   placeholder="{{ __('https://example.com') }}">
            @error('url') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="form-field">
            <label for="sort_order" class="form-label">{{ __('Sort Order') }}</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $partner->sort_order) }}"
                   class="form-input form-input-lg @error('sort_order') error @enderror"
                   min="0" style="max-width: 120px">
            @error('sort_order') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="form-field">
            <label for="logo" class="form-label">{{ __('Logo') }}</label>
            @if ($partner->logo)
              <div class="mb-3 flex items-center gap-3">
                <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
                     class="w-16 h-16 rounded-radius-lg object-contain bg-white border border-border">
                <span class="text-xs text-text-tertiary">{{ __('Current logo') }}</span>
              </div>
            @endif
            <input type="file" name="logo" id="logo"
                   class="form-input form-input-lg @error('logo') error @enderror"
                   accept="image/jpeg,image/png,image/gif,image/svg+xml,image/webp">
            <p class="form-hint mt-1">{{ __('Leave empty to keep current logo. Accepted: JPEG, PNG, GIF, SVG, WebP. Max 2MB.') }}</p>
            @error('logo') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="form-field flex items-center gap-3">
            <input type="checkbox" name="is_active" id="is_active" value="1"
                   class="form-checkbox @error('is_active') error @enderror"
                   {{ old('is_active', $partner->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-label !mb-0 cursor-pointer">{{ __('Active') }}</label>
            @error('is_active') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="btn btn-primary btn-lg">{{ __('Update Partner') }}</button>
        <a href="{{ route('admin.partners') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
      </div>
    </div>
  </form>
@endsection
