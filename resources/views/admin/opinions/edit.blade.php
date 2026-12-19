@extends('layouts.admin')

@section('title', __('Edit Opinion') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Opinions'), 'url' => route('admin.opinions')],
    ['label' => $opinion->title, 'url' => route('admin.opinions.review', $opinion)],
    ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit Opinion') }}" description="{{ $opinion->title }}" size="sm" />
@endsection

@section('content')
  <div class="max-w-4xl">
    <form action="{{ route('admin.opinions.update', $opinion) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Title') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="form-field">
            <label for="title" class="form-label form-label-required">{{ __('Title') }}</label>
            <input type="text" name="title" id="title" value="{{ old('title', $opinion->title) }}"
                   class="form-input form-input-lg @error('title') error @enderror"
                   placeholder="{{ __('Enter opinion title') }}">
            @error('title') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Content') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="form-field">
            <label for="content" class="form-label form-label-required">{{ __('Content') }}</label>
            <x-rich-editor
                name="content"
                :value="old('content', $opinion->content)"
                :height="500"
                placeholder="{{ __('Write opinion content...') }}"
            />
            @error('content') <p class="form-error-text mt-2">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Summary & Category') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="grid grid-cols-1 gap-5">
            <div class="form-field">
              <label for="summary" class="form-label">{{ __('Summary') }}</label>
              <textarea name="summary" id="summary" rows="3"
                        class="form-textarea form-textarea-lg @error('summary') error @enderror"
                        placeholder="{{ __('Brief summary of the opinion (optional)') }}">{{ old('summary', $opinion->summary) }}</textarea>
              @error('summary') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="category_id" class="form-label form-label-required">{{ __('Category') }}</label>
              <select name="category_id" id="category_id" class="form-select form-select-lg @error('category_id') error @enderror">
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" @selected(old('category_id', $opinion->category_id) == $cat->id)>
                    {{ $cat->name_bn ?? $cat->name }}
                  </option>
                @endforeach
              </select>
              @error('category_id') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.opinions.review', $opinion) }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
          {{ __('Update Opinion') }}
        </button>
      </div>
    </form>
  </div>
@endsection
