@extends('layouts.admin')

@section('title', __('Event Management') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Admin'), 'url' => route('admin.dashboard')], ['label' => __('Events')]]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Event Management') }}" description="{{ __('Manage all platform events') }}" size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-md">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('Create Event') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div x-data="eventManager()" x-init="init()" class="space-y-6">
    {{-- Stats Row --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <a href="{{ route('admin.events') }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-deep-green-50 to-deep-green-100 text-deep-green-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-text-primary">{{ $stats['total'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Total Events') }}</p>
          </div>
        </div>
      </a>
      <a href="{{ route('admin.events', ['status' => 'published']) }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-success-50 to-success-100 text-success-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-success-600">{{ $stats['published'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Published') }}</p>
          </div>
        </div>
      </a>
      <div class="stat-card-premium">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-soft-blue-50 to-soft-blue-100 text-soft-blue-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-soft-blue-600">{{ $stats['upcoming'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Upcoming') }}</p>
          </div>
        </div>
      </div>
      <a href="{{ route('admin.events', ['status' => 'draft']) }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-warning-50 to-warning-100 text-warning-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-warning-600">{{ $stats['draft'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Drafts') }}</p>
          </div>
        </div>
      </a>
    </div>

    {{-- Filters --}}
    <div class="card card-bordered overflow-hidden">
      <div class="p-4 border-b border-border bg-neutral-50/50">
        <form method="GET" class="flex flex-wrap items-end gap-3">
          <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-1.5 block">{{ __('Search') }}</label>
            <div class="form-input-wrapper">
              <svg class="form-icon w-4 h-4 text-text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search by title or location...') }}" class="form-input form-input-lg w-full !pl-9">
            </div>
          </div>
          <div>
            <label class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-1.5 block">{{ __('Status') }}</label>
            <select name="status" class="form-select form-select-lg">
              <option value="">{{ __('All Statuses') }}</option>
              <option value="draft" @selected(request('status') === 'draft')>{{ __('Draft') }}</option>
              <option value="published" @selected(request('status') === 'published')>{{ __('Published') }}</option>
              <option value="ongoing" @selected(request('status') === 'ongoing')>{{ __('Ongoing') }}</option>
              <option value="completed" @selected(request('status') === 'completed')>{{ __('Completed') }}</option>
              <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('Cancelled') }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-1.5 block">{{ __('Sort') }}</label>
            <select name="sort" class="form-select form-select-lg" onchange="this.form.submit()">
              <option value="created_at" @selected(request('sort') === 'created_at')>{{ __('Newest') }}</option>
              <option value="start_date" @selected(request('sort') === 'start_date')>{{ __('Start Date') }}</option>
              <option value="title" @selected(request('sort') === 'title')>{{ __('Title') }}</option>
            </select>
          </div>
          <input type="hidden" name="dir" value="{{ request('dir', 'desc') }}">
          <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-md">{{ __('Filter') }}</button>
            @if (request()->anyFilled(['search', 'status', 'sort']))
              <a href="{{ route('admin.events') }}" class="btn btn-ghost btn-md">{{ __('Clear') }}</a>
            @endif
          </div>
        </form>
      </div>

      {{-- Active filters --}}
      @if (request()->anyFilled(['search', 'status']))
        <div class="px-4 py-2 bg-surface-secondary border-b border-border flex flex-wrap items-center gap-2">
          <span class="text-xs font-medium text-text-tertiary">{{ __('Active filters') }}:</span>
          @if (request('search'))
            <span class="filter-pill active">
              "{{ request('search') }}"
              <a href="{{ route('admin.events', array_merge(request()->except('search', 'page'))) }}" class="text-text-tertiary hover:text-text-primary no-underline">&times;</a>
            </span>
          @endif
          @if (request('status'))
            <span class="filter-pill active">
              {{ ucfirst(request('status')) }}
              <a href="{{ route('admin.events', array_merge(request()->except('status', 'page'))) }}" class="text-text-tertiary hover:text-text-primary no-underline">&times;</a>
            </span>
          @endif
        </div>
      @endif

      {{-- Events Table --}}
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Event') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Organizer') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Date') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden lg:table-cell">{{ __('Registered') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse ($events as $event)
              <tr class="hover:bg-neutral-50/50 transition-colors group">
                <td class="px-4 py-3.5">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-radius-lg flex items-center justify-center shrink-0 shadow-sm
                      @switch($event->event_type)
                        @case('online') bg-cyan-50 text-cyan-600 @break
                        @case('offline') bg-amber-50 text-amber-600 @break
                        @default bg-neutral-100 text-neutral-600
                      @endswitch">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        @if ($event->event_type === 'online')
                          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        @else
                          <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0z"/><path d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        @endif
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <a href="{{ route('admin.events.review', $event) }}"
                         class="text-sm font-medium text-text-primary hover:text-deep-green-600 transition-colors truncate block no-underline">
                        {{ $event->title }}
                      </a>
                      <p class="text-xs text-text-tertiary mt-0.5">
                        {{ $event->location }}
                        @if ($event->event_type === 'online')
                          <span class="inline-flex items-center gap-0.5 ml-1.5 text-cyan-600">&#183; {{ __('Online') }}</span>
                        @endif
                      </p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3.5 hidden md:table-cell">
                  <span class="text-sm text-text-secondary">{{ $event->organizer?->name ?? '—' }}</span>
                </td>
                <td class="px-4 py-3.5 text-center hidden sm:table-cell">
                  <span class="text-sm text-text-secondary whitespace-nowrap">
                    {{ $event->start_date->format('d M Y') }}
                    @if ($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d'))
                      — {{ $event->end_date->format('d M Y') }}
                    @endif
                  </span>
                  <br>
                  @if ($event->start_date->isFuture())
                    <span class="text-xs text-success-600 font-medium">{{ __('Upcoming') }}</span>
                  @elseif ($event->end_date?->isPast())
                    <span class="text-xs text-text-tertiary">{{ __('Past') }}</span>
                  @else
                    <span class="text-xs text-soft-blue-600 font-medium">{{ __('Ongoing') }}</span>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-center hidden lg:table-cell">
                  <span class="text-sm font-medium text-text-primary">{{ $event->registrations_count ?? 0 }}</span>
                  <br>
                  <span class="text-xs text-text-tertiary">{{ $event->capacity ? __(':cap max', ['cap' => $event->capacity]) : __('Unlimited') }}</span>
                </td>
                <td class="px-4 py-3.5 text-center">
                  <div class="flex flex-wrap items-center justify-center gap-1.5">
                    <x-status-badge :status="$event->status->value" size="sm" />
                    @if ($event->is_featured)
                      <span class="badge badge-sm badge-gold">{{ __('Featured') }}</span>
                    @endif
                    @if ($event->allow_registration)
                      <span class="badge badge-sm bg-deep-green-50 text-deep-green-700 border border-deep-green-200">{{ __('Participatory') }}</span>
                    @else
                      <span class="badge badge-sm bg-neutral-100 text-neutral-600 border border-neutral-200">{{ __('Archival') }}</span>
                    @endif
                  </div>
                </td>
                <td class="px-4 py-3.5 text-right">
                  <div class="flex items-center justify-end gap-0.5">
                    <a href="{{ route('admin.events.review', $event) }}" class="action-btn" title="{{ __('Review') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                    <a href="{{ route('admin.events.edit', $event) }}" class="action-btn" title="{{ __('Edit') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    <button @click="toggleFeatured({{ $event->id }})" class="action-btn {{ $event->is_featured ? 'text-amber-500 active' : '' }}" title="{{ $event->is_featured ? __('Unfeature') : __('Feature') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </button>
                    <a href="{{ route('admin.events.participants', $event) }}" class="action-btn" title="{{ __('Participants') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-12 text-center">
                  <x-empty-state icon="calendar" title="{{ __('No Events') }}" description="{{ __('Your events will appear here.') }}" />
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if ($events->hasPages())
        <div class="border-t border-border">
          <x-pagination :paginator="$events" />
        </div>
      @endif
    </div>
  </div>

  @push('admin-scripts')
    <script>
      function eventManager() {
        return {
          init() {},
          async toggleFeatured(id) {
            try {
              const res = await fetch('{{ url('admin/events') }}/' + id + '/feature', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
              });
              const data = await res.json();
              if (data.success) { location.reload(); }
              else { alert('{{ __('Error') }}: ' + (data.message || '')); }
            } catch { alert('{{ __('Server error') }}'); }
          },
        };
      }
    </script>
  @endpush
@endsection
