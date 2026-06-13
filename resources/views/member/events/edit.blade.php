@extends('layouts.member')

@section('title', __('Edit Event'))

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-[var(--color-text-primary)] mb-6">{{ __('Edit Event') }}: {{ $event->title }}</h1>

        <form action="{{ route('member.events.update', $event) }}" method="POST" enctype="multipart/form-data"
              class="space-y-6 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Title') }}</label>
                <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}"
                       class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('title') border-red-500 @enderror">
                @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Description') }}</label>
                <textarea name="description" id="description" rows="8"
                          class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('description') border-red-500 @enderror">{{ old('description', $event->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            @if ($event->banner)
                <div class="mb-4">
                    <p class="text-sm font-medium text-[var(--color-text-primary)] mb-2">{{ __('Current Banner') }}</p>
                    <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->title }}" class="h-32 rounded-lg object-cover">
                </div>
            @endif

            <div>
                <label for="banner" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('New Banner (Optional)') }}</label>
                <input type="file" name="banner" id="banner"
                       class="w-full text-sm text-[var(--color-text-secondary)] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[var(--color-accent)]/10 file:text-[var(--color-accent)] hover:file:bg-[var(--color-accent)]/20">
                @error('banner') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="location" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Location') }}</label>
                    <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('location') border-red-500 @enderror">
                    @error('location') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="event_type" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Event Type') }}</label>
                    <select name="event_type" id="event_type"
                            class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none">
                        <option value="offline" @selected(old('event_type', $event->event_type) === 'offline')>{{ __('Offline') }}</option>
                        <option value="online" @selected(old('event_type', $event->event_type) === 'online')>{{ __('Online') }}</option>
                    </select>
                    @error('event_type') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="start_date" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Start Date') }}</label>
                    <input type="datetime-local" name="start_date" id="start_date"
                           value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('start_date') border-red-500 @enderror">
                    @error('start_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('End Date') }}</label>
                    <input type="datetime-local" name="end_date" id="end_date"
                           value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('end_date') border-red-500 @enderror">
                    @error('end_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="registration_deadline" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Registration Deadline (Optional)') }}</label>
                    <input type="datetime-local" name="registration_deadline" id="registration_deadline"
                           value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none">
                    @error('registration_deadline') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="capacity" class="block text-sm font-medium text-[var(--color-text-primary)] mb-1">{{ __('Maximum Participants (Optional)') }}</label>
                    <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $event->capacity) }}" min="1"
                           class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)] text-[var(--color-text-primary)] focus:ring-2 focus:ring-[var(--color-accent)] focus:border-transparent outline-none @error('capacity') border-red-500 @enderror">
                    @error('capacity') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="px-6 py-2.5 bg-[var(--color-accent)] text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                    {{ __('Update') }}
                </button>
                <a href="{{ route('member.events') }}" class="px-6 py-2.5 text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] transition-colors">
                    {{ __('Cancel') }}
                </a>
            </div>
        </form>
    </div>
@endsection
