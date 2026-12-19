@extends('layouts.admin')

@section('title', __('New Category') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => __('Categories'), 'url' => route('admin.resources.categories')],
    ['label' => __('New')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('New Resource Category') }}" size="sm" />
@endsection

@section('content')
  <div class="max-w-2xl">
    <form action="{{ route('admin.resources.categories.store') }}" method="POST" class="card card-bordered p-6 space-y-6">
      @csrf

      <div>
        <label for="name" class="form-label form-label-required">{{ __('Name') }}</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required
               class="form-input form-input-lg w-full @error('name') error @enderror"
               placeholder="{{ __('e.g. Curriculum, Training') }}">
        @error('name') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="description" class="form-label">{{ __('Description') }}</label>
        <textarea name="description" id="description" rows="3"
                  class="form-textarea form-textarea-lg w-full @error('description') error @enderror"
                  placeholder="{{ __('Optional description for this category') }}">{{ old('description') }}</textarea>
        @error('description') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label for="icon" class="form-label">{{ __('Icon') }}</label>
          <input type="text" name="icon" id="icon" value="{{ old('icon') }}"
                 class="form-input form-input-lg w-full @error('icon') error @enderror"
                 placeholder="{{ __('e.g. book, folder') }}">
          @error('icon') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="color" class="form-label">{{ __('Color') }}</label>
          <input type="color" name="color" id="color" value="{{ old('color', '#3B82F6') }}"
                 class="w-full h-11 rounded-lg border border-border cursor-pointer">
          @error('color') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="sort_order" class="form-label">{{ __('Sort Order') }}</label>
          <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}"
                 class="form-input form-input-lg w-full @error('sort_order') error @enderror"
                 min="0">
          @error('sort_order') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="flex items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1"
               class="w-4 h-4 rounded border-border text-primary focus:ring-primary"
               {{ old('is_active', true) ? 'checked' : '' }}>
        <label for="is_active" class="form-label !mb-0 cursor-pointer">{{ __('Active') }}</label>
      </div>

      <div class="flex items-center gap-3 pt-4">
        <button type="submit" class="btn btn-primary btn-lg">
          {{ __('Create Category') }}
        </button>
        <a href="{{ route('admin.resources.categories') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
      </div>
    </form>
  </div>
@endsection
