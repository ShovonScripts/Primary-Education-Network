@extends('layouts.admin')

@section('title', $event->title . ' | ' . __('Review') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Events'), 'url' => route('admin.events')],
    ['label' => $event->title],
  ]" />
@endsection

@section('page_header')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
      <div class="min-w-0">
        <h1 class="text-2xl font-bold font-display text-text-primary truncate">{{ $event->title }}</h1>
        <div class="flex flex-wrap items-center gap-2 mt-1">
          <x-status-badge :status="$event->status->value ?? $event->status" size="sm" />
          @if ($event->is_featured)
            <span class="badge badge-sm badge-gold">{{ __('Featured') }}</span>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        {{ __('Edit') }}
      </a>
      @can('publish', $event)
        <form action="{{ route('admin.events.publish', $event) }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="btn btn-success btn-sm"
                  onclick="return confirm('{{ __('Publish this event?') }}')">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            {{ __('Publish') }}
          </button>
        </form>
      @endcan
      @can('cancel', $event)
        <button type="button" @click="$dispatch('open-modal', { id: 'cancel-modal' })"
                class="btn btn-error btn-sm">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          {{ __('Cancel') }}
        </button>
      @endcan
      @can('toggleFeature', $event)
        <form action="{{ route('admin.events.feature', $event) }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">
            <svg class="w-4 h-4" :class="'{{ $event->is_featured ? 'text-amber-500' : '' }}'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            {{ $event->is_featured ? __('Unfeature') : __('Feature') }}
          </button>
        </form>
      @endcan
    </div>
  </div>
@endsection

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Event Description') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="prose prose-sm max-w-none text-text-primary leading-relaxed">
            {!! \App\Services\HtmlSanitizer::clean($event->description) !!}
          </div>
        </div>
      </div>

      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50 flex items-center justify-between">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Participants') }} ({{ $event->registrations->count() }})</h2>
          <a href="{{ route('admin.events.participants', $event) }}"
             class="text-xs font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:underline">
            {{ __('View All') }}
          </a>
        </div>
        <div class="divide-y divide-border">
          @forelse ($event->registrations->take(5) as $registration)
            <div class="px-6 py-3.5 flex items-center justify-between hover:bg-neutral-50/50 transition-colors">
              <div class="flex items-center gap-3">
                <div class="avatar avatar-sm bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 shadow-sm">{{ strtoupper(substr($registration->user->name, 0, 2)) }}</div>
                <div>
                  <p class="text-sm font-medium text-text-primary">{{ $registration->user->name }}</p>
                  <p class="text-xs text-text-secondary">{{ $registration->user->email }}</p>
                </div>
              </div>
              <x-status-badge :status="$registration->status" size="sm" />
            </div>
          @empty
            <div class="px-6 py-6 text-sm text-text-secondary text-center">{{ __('No participants') }}</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Event Info') }}</h2>
        </div>
        <div class="px-6 py-5">
          <dl class="space-y-3 text-sm">
            <div class="flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Organizer') }}</dt>
              <dd class="text-text-primary font-medium">{{ $event->organizer->name }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Status') }}</dt>
              <dd><x-status-badge :status="$event->status->value ?? $event->status" size="sm" /></dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Type') }}</dt>
              <dd>
                <span class="badge badge-sm {{ $event->event_type === 'online' ? 'badge-info' : 'badge-neutral' }}">{{ $event->event_type === 'online' ? __('Online') : __('Offline') }}</span>
              </dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Registration') }}</dt>
              <dd>
                @if ($event->allow_registration)
                  <span class="badge badge-sm badge-success">{{ __('Participatory') }}</span>
                @else
                  <span class="badge badge-sm badge-neutral">{{ __('Archival') }}</span>
                @endif
              </dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Location') }}</dt>
              <dd class="text-text-primary text-right max-w-[60%]">{{ $event->location }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Start Date') }}</dt>
              <dd class="text-text-primary text-right">{{ $event->start_date->format('j F, Y - h:i A') }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('End Date') }}</dt>
              <dd class="text-text-primary text-right">{{ $event->end_date->format('j F, Y - h:i A') }}</dd>
            </div>
            @if ($event->registration_deadline)
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Registration Closes') }}</dt>
              <dd class="text-text-primary text-right">{{ $event->registration_deadline->format('j F, Y - h:i A') }}</dd>
            </div>
            @endif
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Capacity') }}</dt>
              <dd class="text-text-primary">{{ $event->capacity ?? __('Unlimited') }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Participants') }}</dt>
              <dd class="text-text-primary font-bold">{{ $event->current_participants }} / {{ $event->capacity ?? '∞' }}</dd>
            </div>
            @if ($event->created_at)
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Created') }}</dt>
              <dd class="text-text-primary text-right">{{ $event->created_at->format('j F, Y') }}</dd>
            </div>
            @endif
          </dl>
        </div>
      </div>
    </div>
  </div>

  {{-- Cancel Modal --}}
  <x-modal id="cancel-modal" title="{{ __('Event Cancelled') }}" size="md">
    <form action="{{ route('admin.events.cancel', $event) }}" method="POST">
      @csrf
      <div class="mb-4">
        <label for="reason" class="block text-sm font-medium text-text-primary mb-1">{{ __('Reason') }}</label>
        <textarea name="reason" id="reason" rows="3" required
                  class="form-textarea form-textarea-sm w-full"
                  placeholder="{{ __('Enter reason for cancellation...') }}"></textarea>
      </div>
      <div class="flex items-center gap-3 justify-end">
        <button type="button" @click="$dispatch('close-modal', { id: 'cancel-modal' })"
                class="btn btn-ghost btn-sm">
          {{ __('Back') }}
        </button>
        <button type="submit" class="btn btn-error btn-sm">
          {{ __('Cancel Event') }}
        </button>
      </div>
    </form>
  </x-modal>
@endsection
