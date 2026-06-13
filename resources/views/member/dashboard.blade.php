@extends('layouts.member')

@section('title', 'ড্যাশবোর্ড | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('page_title', 'Dashboard')

@section('content')
  {{-- ================================================================
       HERO WELCOME SECTION
       ================================================================ --}}
  <div class="card overflow-hidden mb-8 relative">
    {{-- Gradient accent bar --}}
    <div class="h-1.5 bg-gradient-to-r from-primary via-accent to-primary"></div>
    <div class="card-body sm:px-8 sm:py-8">
      <div class="flex flex-col sm:flex-row items-start gap-6">
        {{-- Avatar + identity --}}
        <div class="flex items-center gap-5 flex-1 min-w-0">
          <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-primary to-deep-green-700 flex items-center justify-center text-white text-2xl sm:text-3xl font-bold font-display shrink-0 shadow-md">
            <span>{{ mb_substr(auth()->user()->name ?? 'শিক্ষক', 0, 1) }}</span>
          </div>
          <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold font-display text-text-primary truncate">
              {{ auth()->user()->name ?? 'শিক্ষক মোহাম্মদ আলী' }}
            </h1>
            <p class="text-text-secondary mt-0.5 text-sm sm:text-base truncate">
              {{ auth()->user()->school ?? 'সরকারি প্রাথমিক বিদ্যালয়' }}
            </p>
            <p class="text-text-tertiary text-xs sm:text-sm mt-0.5">
              {{ auth()->user()->designation ?? 'সহকারী শিক্ষক' }} · {{ auth()->user()->district ?? 'ঢাকা' }}
            </p>
            <div class="flex items-center gap-2 mt-2.5">
              <span class="badge badge-success badge-sm inline-flex items-center gap-1">
                <span class="badge-dot"></span>
                {{ __('Active Member') }}
              </span>
              <span class="badge badge-primary badge-sm">
                {{ __('প্রোফাইল :pct%', ['pct' => $completion]) }}
              </span>
            </div>
          </div>
        </div>

        {{-- Quick actions --}}
        <div class="flex flex-wrap gap-2.5 shrink-0">
          <a href="{{ route('member.opinions') }}" class="btn btn-primary btn-md inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>
            <span class="hidden sm:inline">{{ __('New Opinion') }}</span>
          </a>
          <a href="{{ route('member.events') }}" class="btn btn-secondary btn-md inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span class="hidden sm:inline">{{ __('Events') }}</span>
          </a>
          <a href="{{ route('member.profile') }}" class="btn btn-ghost btn-md inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span class="hidden sm:inline">{{ __('Profile') }}</span>
          </a>
        </div>
      </div>

      {{-- Profile completion bar --}}
      <div class="mt-6 pt-5 border-t border-border">
        <div class="flex items-center justify-between mb-1.5">
          <span class="text-xs font-medium text-text-secondary">{{ __('Profile Completeness') }}</span>
          <span class="text-xs font-semibold text-accent">{{ $completion }}%</span>
        </div>
        <div class="progress">
          <div class="progress-bar gold" style="width: {{ $completion }}%"></div>
        </div>
        <p class="text-micro text-text-tertiary mt-1.5">
          {{ $completionMessage }}
        </p>
      </div>
    </div>
  </div>

  {{-- ================================================================
       STATISTICS SECTION
       ================================================================ --}}
  <section class="mb-8">
    <div class="flex items-center justify-between mb-5">
      <h2 class="text-heading font-bold text-text-primary !font-family-display">{{ __('Statistics') }}</h2>
      <span class="text-micro text-text-tertiary">{{ __('Last 30 Days') }}</span>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
      <x-member.stat-card
        icon='<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>'
        label="{{ __('Total Opinions') }}"
        value="{{ number_format($stats['total']) }}"
        change="{{ $stats['change_total'] }}"
      />
      <x-member.stat-card
        icon='<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'
        label="{{ __('Published') }}"
        value="{{ number_format($stats['published']) }}"
        change="{{ $stats['change_published'] }}"
      />
      <x-member.stat-card
        icon='<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
        label="{{ __('Pending') }}"
        value="{{ number_format($stats['pending']) }}"
        change="{{ $stats['change_pending'] }}"
        change-type="neutral"
      />
      <x-member.stat-card
        icon='<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>'
        label="{{ __('Comments') }}"
        value="{{ number_format($stats['comments']) }}"
        change="{{ $stats['change_comments'] }}"
      />
      <x-member.stat-card
        icon='<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/></svg>'
        label="{{ __('Likes') }}"
        value="{{ number_format($stats['likes']) }}"
        change="{{ $stats['change_likes'] }}"
      />
    </div>
  </section>

  {{-- ================================================================
       MY OPINIONS + UPCOMING EVENTS
       ================================================================ --}}
  <div class="grid lg:grid-cols-2 gap-6 mb-8">

    {{-- MY OPINIONS --}}
    <div class="card card-bordered">
      <div class="card-header flex items-center justify-between">
        <h3 class="text-heading font-bold text-text-primary !font-family-display">{{ __('My Opinions') }}</h3>
        <a href="{{ route('member.opinions') }}" class="text-sm text-primary hover:text-primary-hover font-medium">{{ __('View All') }}</a>
      </div>
      <div class="card-body space-y-6">

        {{-- Draft --}}
        <div>
          <div class="flex items-center gap-2 mb-3">
            <span class="badge badge-neutral badge-sm">{{ __('Drafts') }}</span>
            <span class="text-xs text-text-tertiary">{{ $stats['drafts'] }}টি</span>
          </div>
          <div class="space-y-2.5">
            @forelse($draftOpinions as $opinion)
              <div class="flex items-start justify-between gap-3 py-2.5 px-3.5 rounded-lg bg-surface-secondary hover:bg-neutral-100 transition-colors group">
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-medium text-text-primary truncate">{{ $opinion->title }}</p>
                  <p class="text-micro text-text-tertiary mt-0.5">{{ __('Draft Saved') }} · {{ $opinion->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex gap-1.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                  <a href="{{ route('member.opinions.edit', $opinion->id) }}" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('Edit') }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  </a>
                  <a href="{{ route('member.opinions.edit', $opinion->id) }}" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('Continue') }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                  </a>
                </div>
              </div>
            @empty
              <p class="text-sm text-text-tertiary py-2">{{ __('No draft opinions') }}</p>
            @endforelse
          </div>
        </div>

        {{-- Pending Review --}}
        <div>
          <div class="flex items-center gap-2 mb-3">
            <span class="badge badge-warning badge-sm">{{ __('Pending') }}</span>
            <span class="text-xs text-text-tertiary">{{ $stats['pending'] }}টি</span>
          </div>
          <div class="space-y-2.5">
            @forelse($pendingOpinions as $opinion)
              <div class="flex items-start justify-between gap-3 py-2.5 px-3.5 rounded-lg bg-surface-secondary hover:bg-neutral-100 transition-colors group">
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-medium text-text-primary truncate">{{ $opinion->title }}</p>
                  <p class="text-micro text-text-tertiary mt-0.5">{{ __('Under Review') }} · {{ $opinion->submitted_at?->diffForHumans() ?? $opinion->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex gap-1.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                  <a href="{{ route('member.opinions.preview', $opinion->id) }}" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('View') }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </a>
                </div>
              </div>
            @empty
              <p class="text-sm text-text-tertiary py-2">{{ __('No pending opinions') }}</p>
            @endforelse
          </div>
        </div>

        {{-- Published --}}
        <div>
          <div class="flex items-center gap-2 mb-3">
            <span class="badge badge-success badge-sm">{{ __('Published') }}</span>
            <span class="text-xs text-text-tertiary">{{ $stats['published'] }}টি</span>
          </div>
          <div class="space-y-2.5">
            @forelse($publishedOpinions as $opinion)
              <div class="flex items-start justify-between gap-3 py-2.5 px-3.5 rounded-lg bg-surface-secondary hover:bg-neutral-100 transition-colors group">
                <div class="min-w-0 flex-1">
                  <p class="text-sm font-medium text-text-primary truncate">{{ $opinion->title }}</p>
                  <p class="text-micro text-text-tertiary mt-0.5">{{ __('Published') }} · {{ $opinion->published_at?->format('j F Y') ?? $opinion->created_at->format('j F Y') }}</p>
                </div>
                <div class="flex gap-1.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                  <a href="{{ route('opinions.show', $opinion->id) }}" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('View') }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                  </a>
                </div>
              </div>
            @empty
              <p class="text-sm text-text-tertiary py-2">{{ __('No published opinions') }}</p>
            @endforelse
          </div>
        </div>

        <a href="{{ route('member.opinions') }}" class="btn btn-secondary btn-md btn-block mt-2">{{ __('View All Opinions') }}</a>
      </div>
    </div>

    {{-- MY REGISTRATIONS --}}
    <div class="card card-bordered">
      <div class="card-header flex items-center justify-between">
        <h3 class="text-heading font-bold text-text-primary !font-family-display">{{ __('My Registrations') }}</h3>
        <a href="{{ route('member.events') }}" class="text-sm text-primary hover:text-primary-hover font-medium">{{ __('View All') }}</a>
      </div>
      <div class="card-body">
        @if($myRegistrations->isNotEmpty())
          <div class="space-y-3">
            @foreach($myRegistrations as $registration)
              <div class="flex items-start justify-between gap-3 py-2.5 px-3.5 rounded-lg bg-surface-secondary hover:bg-neutral-100 transition-colors">
                <div class="min-w-0 flex-1">
                  <a href="{{ route('events.show', $registration->event) }}" class="text-sm font-medium text-text-primary hover:text-primary transition-colors truncate block">
                    {{ $registration->event->title }}
                  </a>
                  <p class="text-micro text-text-tertiary mt-0.5">
                    {{ $registration->event->start_date->format('j F, Y') }} · {{ $registration->event->location }}
                  </p>
                </div>
                <span class="badge badge-sm badge-primary shrink-0">{{ __('Registered') }}</span>
              </div>
            @endforeach
          </div>
          <a href="{{ route('member.events') }}" class="btn btn-secondary btn-md btn-block mt-4">
            {{ __('View All Events') }}
          </a>
        @else
          <x-empty-state
            :compact="true"
            title="{{ __('No Registrations') }}"
            description="{{ __('You have not registered for any events yet') }}"
          />
          <div class="mt-5 pt-4 border-t border-border">
            <a href="{{ route('events') }}" class="btn btn-secondary btn-md btn-block inline-flex items-center justify-center gap-2">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
              {{ __('Browse Events') }}
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- ================================================================
       RECENT ACTIVITY + PROFILE/ACHIEVEMENTS
       ================================================================ --}}
  <div class="grid lg:grid-cols-2 gap-6">

    {{-- RECENT ACTIVITY --}}
    <div class="card card-bordered">
      <div class="card-header flex items-center justify-between">
        <h3 class="text-heading font-bold text-text-primary !font-family-display">{{ __('Recent Activities') }}</h3>
        <a href="#" class="text-sm text-primary hover:text-primary-hover font-medium">{{ __('View All') }}</a>
      </div>
      <div class="card-body">
        @if($recentActivities->isNotEmpty())
          <ul class="activity-feed" role="list">
            @foreach($recentActivities as $activity)
              <li class="activity-item">
                <div class="activity-icon {{ $activity['color'] }}">
                  {!! $activity['icon'] !!}
                </div>
                <div class="activity-content">
                  <div class="activity-text">{!! $activity['text'] !!}</div>
                  <div class="activity-time">{{ $activity['time'] }}</div>
                </div>
              </li>
            @endforeach
          </ul>
        @else
          <x-empty-state
            :compact="true"
            title="{{ __('No activities') }}"
            description="{{ __('No activity recorded yet') }}"
          />
        @endif
      </div>
    </div>

    {{-- PROFILE + ACHIEVEMENTS --}}
    <div class="space-y-6">
      {{-- Profile summary card --}}
      <div class="card card-bordered overflow-hidden">
        <div class="h-16 bg-gradient-to-r from-primary to-deep-green-600 relative">
          <div class="absolute -bottom-8 left-6">
            <div class="w-16 h-16 rounded-full border-4 border-white bg-gradient-to-br from-primary to-deep-green-700 flex items-center justify-center text-white text-2xl font-bold font-display shadow-md">
              <span>{{ mb_substr(auth()->user()->name ?? 'শি', 0, 1) }}</span>
            </div>
          </div>
        </div>
        <div class="card-body pt-10">
          <h3 class="text-heading-lg font-bold text-text-primary !font-family-display">
            {{ auth()->user()->name ?? 'শিক্ষক মোহাম্মদ আলী' }}
          </h3>
          <p class="text-sm text-text-secondary mt-0.5">
            {{ auth()->user()->designation ?? 'সহকারী শিক্ষক' }}
            <span class="text-text-tertiary">{{ __('at') }}</span>
            {{ auth()->user()->school ?? 'সরকারি প্রাথমিক বিদ্যালয়' }}
          </p>
          <div class="flex items-center gap-1.5 mt-2 text-xs text-text-tertiary">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>{{ auth()->user()->district ?? 'ঢাকা' }}, {{ auth()->user()->division ?? 'ঢাকা বিভাগ' }}</span>
          </div>
          <div class="flex items-center gap-3 mt-4 pt-4 border-t border-border">
            <div class="flex items-center gap-1.5">
              <span class="text-sm font-bold text-text-primary">{{ number_format($stats['total']) }}</span>
              <span class="text-micro text-text-tertiary">{{ __('Opinion') }}</span>
            </div>
            <span class="w-px h-4 bg-border"></span>
            <div class="flex items-center gap-1.5">
              <span class="text-sm font-bold text-text-primary">{{ number_format($stats['comments']) }}</span>
              <span class="text-micro text-text-tertiary">{{ __('Comments') }}</span>
            </div>
            <span class="w-px h-4 bg-border"></span>
            <div class="flex items-center gap-1.5">
              <span class="text-sm font-bold text-text-primary">{{ number_format($stats['likes']) }}</span>
              <span class="text-micro text-text-tertiary">{{ __('Likes') }}</span>
            </div>
          </div>
          <a href="{{ route('member.profile') }}" class="btn btn-secondary btn-md btn-block mt-4">{{ __('Edit Profile') }}</a>
        </div>
      </div>

      {{-- Achievements --}}
      <div class="card card-bordered">
        <div class="card-header flex items-center justify-between">
          <h3 class="text-heading font-bold text-text-primary !font-family-display">{{ __('Achievements') }}</h3>
          <span class="badge badge-sm badge-gold">{{ collect($achievements)->where('earned', true)->count() }}টি</span>
        </div>
        <div class="card-body space-y-3">
          @forelse($achievements as $badge)
            <x-member.achievement-badge
              icon="{{ $badge['icon'] }}"
              title="{{ $badge['title'] }}"
              description="{{ $badge['description'] }}"
              :earned="$badge['earned']"
              date="{{ $badge['date'] ? __('অর্জিত: :date', ['date' => $badge['date']]) : '' }}"
              :locked="$badge['locked']"
            />
          @empty
            <x-empty-state
              :compact="true"
              title="{{ __('No achievements') }}"
              description="{{ __('Earn achievements by publishing opinions') }}"
            />
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
