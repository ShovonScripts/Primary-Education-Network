@extends('layouts.admin')

@section('title', __('Edit Event') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Events'), 'url' => route('admin.events')],
    ['label' => $event->title, 'url' => route('admin.events.review', $event)],
    ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit Event') }}" description="{{ $event->title }}" />
@endsection

@section('content')
  <div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      {{-- Title --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Event Title') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="form-field">
            <label for="title" class="form-label form-label-required">{{ __('Title') }}</label>
            <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}"
                   class="form-input form-input-lg @error('title') error @enderror"
                   placeholder="{{ __('Enter event title') }}">
            @error('title') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- Description (Rich Editor) --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Description') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="form-field">
            <label for="description" class="form-label form-label-required">{{ __('Description') }}</label>
            <x-rich-editor
                name="description"
                :value="old('description', $event->description)"
                :height="500"
                placeholder="{{ __('Write event description...') }}"
            />
            @error('description') <p class="form-error-text mt-2">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- Banner --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Banner Image') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="form-field">
            @if($event->banner)
              <div class="mb-4">
                <img src="{{ Storage::url($event->banner) }}" alt="{{ $event->title }}" class="max-w-xs max-h-32 rounded-radius-lg border border-border shadow-sm">
                <p class="text-xs text-text-tertiary mt-1.5">{{ __('Current banner') }}</p>
              </div>
            @endif
            <label class="btn btn-secondary btn-sm cursor-pointer">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
              {{ __('Choose Image') }}
              <input type="file" name="banner" id="banner" accept="image/jpeg,image/png,image/gif,image/webp" class="sr-only">
            </label>
            <p class="form-hint mt-1.5">{{ __('Accepted: JPEG, PNG, GIF, WebP. Max 5MB. Leave empty to keep current.') }}</p>
            @error('banner') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- Details --}}
      <div class="card card-bordered overflow-hidden" x-data="{ allowReg: {{ old('allow_registration', $event->allow_registration) ? 'true' : 'false' }} }">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Event Details') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-field">
              <label for="location" class="form-label form-label-required">{{ __('Location') }}</label>
              <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}"
                     class="form-input form-input-lg @error('location') error @enderror"
                     placeholder="{{ __('Venue or online link') }}">
              @error('location') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="event_type" class="form-label form-label-required">{{ __('Event Type') }}</label>
              <select name="event_type" id="event_type" class="form-select form-select-lg @error('event_type') error @enderror">
                <option value="offline" @selected(old('event_type', $event->event_type) === 'offline')>{{ __('Offline') }}</option>
                <option value="online" @selected(old('event_type', $event->event_type) === 'online')>{{ __('Online') }}</option>
              </select>
              @error('event_type') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="event_category" class="form-label">{{ __('Division') }}</label>
              <input type="text" name="event_category" id="event_category"
                     value="{{ old('event_category', $event->event_category) }}"
                     class="form-input form-input-lg"
                     placeholder="{{ __('e.g. Dhaka, Chattogram') }}">
              @error('event_category') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field flex items-end">
              <label class="form-toggle mt-3">
                <input type="hidden" name="allow_registration" value="0">
                <input type="checkbox" name="allow_registration" id="allow_registration" value="1"
                       class="form-toggle-input"
                       {{ old('allow_registration', $event->allow_registration) ? 'checked' : '' }}
                       x-model="allowReg">
                <span class="form-toggle-label">{{ __('Allow Registration') }}</span>
              </label>
            </div>

            <div class="form-field">
              <label for="start_date" class="form-label form-label-required">{{ __('Start Date') }}</label>
              <input type="datetime-local" name="start_date" id="start_date"
                     value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}"
                     class="form-input form-input-lg @error('start_date') error @enderror">
              @error('start_date') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="end_date" class="form-label form-label-required">{{ __('End Date') }}</label>
              <input type="datetime-local" name="end_date" id="end_date"
                     value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}"
                     class="form-input form-input-lg @error('end_date') error @enderror">
              @error('end_date') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field" x-show="allowReg">
              <label for="capacity" class="form-label">{{ __('Maximum Participants') }}</label>
              <input type="number" name="capacity" id="capacity"
                     value="{{ old('capacity', $event->capacity) }}"
                     class="form-input form-input-lg @error('capacity') error @enderror"
                     min="1" placeholder="{{ __('Leave empty for unlimited') }}">
              @error('capacity') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="form-field" x-show="allowReg">
              <label for="registration_deadline" class="form-label">{{ __('Registration Deadline') }}</label>
              <input type="datetime-local" name="registration_deadline" id="registration_deadline"
                     value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\TH:i')) }}"
                     class="form-input form-input-lg @error('registration_deadline') error @enderror">
              <p class="form-hint mt-1">{{ __('Optional. Defaults to start date.') }}</p>
              @error('registration_deadline') <p class="form-error-text mt-1">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.events.review', $event) }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
          {{ __('Update Event') }}
        </button>
      </div>
    </form>
  </div>
@endsection
