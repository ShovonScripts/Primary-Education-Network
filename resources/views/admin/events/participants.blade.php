@extends('layouts.admin')

@section('title', __('Participants') . ' | ' . $event->title . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Events'), 'url' => route('admin.events')],
    ['label' => $event->title, 'url' => route('admin.events.review', $event)],
    ['label' => __('Participants')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Participants') }}" description="{{ $event->title }}" size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.events.participants.export', $event) }}" class="btn btn-primary btn-sm">
        {{ __('Export CSV') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="stat-card-premium">
      <p class="text-2xl font-bold text-text-primary">{{ $stats['total'] }}</p>
      <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider mt-1">{{ __('Total') }}</p>
    </div>
    <div class="stat-card-premium">
      <p class="text-2xl font-bold text-soft-blue-600">{{ $stats['registered'] }}</p>
      <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider mt-1">{{ __('Registered') }}</p>
    </div>
    <div class="stat-card-premium">
      <p class="text-2xl font-bold text-success-600">{{ $stats['attended'] }}</p>
      <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider mt-1">{{ __('Attended') }}</p>
    </div>
  </div>

  <div class="card card-bordered overflow-hidden">
    <div class="divide-y divide-border">
      @forelse ($event->registrations as $registration)
        <div class="px-6 py-4 flex items-center justify-between">
          <div>
            <p class="font-medium text-text-primary">{{ $registration->user?->name ?? __('Unknown') }}</p>
            <div class="flex items-center gap-3 mt-0.5 text-sm text-text-secondary">
              <span>{{ $registration->user->email }}</span>
              @if ($registration->user->mobile)
                <span>{{ $registration->user->mobile }}</span>
              @endif
              @if ($registration->user->designation)
                <span>{{ $registration->user->designation->label() }}</span>
              @endif
            </div>
          </div>
          <div class="flex items-center gap-3">
            <x-status-badge :status="$registration->status->value" size="sm" />
            <span class="text-xs text-text-secondary">
              {{ $registration->registered_at->format('d/m/Y') }}
            </span>
          </div>
        </div>
      @empty
        <x-empty-state icon="calendar" title="{{ __('No participants') }}" description="{{ __('No one has registered for this event.') }}" />
      @endforelse
    </div>
  </div>
@endsection
