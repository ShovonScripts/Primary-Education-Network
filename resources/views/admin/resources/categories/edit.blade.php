@extends('layouts.admin')

@section('title', __('Edit Category') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => __('Categories'), 'url' => route('admin.resources.categories')],
    ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit Resource Category') }}" description="{{ $resourceCategory->name }}" />
@endsection

@section('content')
  <div class="max-w-2xl mx-auto">
    <form action="{{ route('admin.resources.categories.update', $resourceCategory) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <div class="card card-bordered">
        <div class="px-6 py-5 border-b border-border">
          <h2 class="text-lg font-semibold text-text-primary">{{ __('Category Details') }}</h2>
        </div>
        <div class="px-6 py-5 space-y-5">
          <div class="form-group">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $resourceCategory->name) }}"
                   class="form-input form-input-lg w-full @error('name') border-error-500 @enderror"
                   placeholder="{{ __('e.g. Curriculum, Training') }}">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
          </div>

          <div class="form-group">
            <label for="description" class="form-label">{{ __('Description') }}</label>
            <textarea name="description" id="description" rows="3"
                      class="form-input form-textarea-lg w-full @error('description') border-error-500 @enderror"
                      placeholder="{{ __('Optional description for this category') }}">{{ old('description', $resourceCategory->description) }}</textarea>
            @error('description') <p class="form-error">{{ $message }}</p> @enderror
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="form-group">
              <label for="icon" class="form-label">{{ __('Icon') }}</label>
              <input type="text" name="icon" id="icon" value="{{ old('icon', $resourceCategory->icon) }}"
                     class="form-input form-input-lg w-full @error('icon') border-error-500 @enderror"
                     placeholder="{{ __('e.g. book, folder') }}">
              <p class="form-hint">{{ __('Icon name from the icon library') }}</p>
              @error('icon') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="color" class="form-label">{{ __('Color') }}</label>
              <input type="color" name="color" id="color" value="{{ old('color', $resourceCategory->color ?? '#3B82F6') }}"
                     class="w-full h-11 rounded-lg border border-border cursor-pointer">
              @error('color') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="sort_order" class="form-label">{{ __('Sort Order') }}</label>
              <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $resourceCategory->sort_order) }}"
                     class="form-input form-input-lg w-full @error('sort_order') border-error-500 @enderror"
                     min="0">
              @error('sort_order') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>

          <div class="flex items-center gap-3 pt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1"
                   class="w-4 h-4 rounded border-border text-primary focus:ring-primary"
                   {{ old('is_active', $resourceCategory->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-label !mb-0 cursor-pointer">{{ __('Active') }}</label>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.resources.categories') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
          {{ __('Update Category') }}
        </button>
      </div>
    </form>
  </div>
@endsection
