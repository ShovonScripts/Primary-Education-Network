@extends('layouts.admin')

@section('title', __('Admin Dashboard') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Admin'), 'url' => route('admin.dashboard')], ['label' => __('Dashboard')]]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Dashboard') }}" description="{{ __('Complete platform summary at a glance') }}" size="sm">
    <x-slot:actions>
      <button onclick="window.location.reload()" class="btn btn-secondary btn-md">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
        <span>{{ __('Refresh') }}</span>
      </button>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  {{-- Key metrics --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
    <a href="{{ route('admin.members') }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-text-tertiary">{{ __('Total Members') }}</span>
        <div class="w-10 h-10 rounded-radius-lg bg-gradient-to-br from-deep-green-50 to-deep-green-100 text-deep-green-600 flex items-center justify-center">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
      </div>
      <div class="metric-value text-text-primary">{{ number_format($totalMembers) }}</div>
      <div class="flex items-center gap-1.5 mt-1.5 text-xs text-success-600 font-medium">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
        <span>{{ __('Active') }}</span>
      </div>
    </a>
    <a href="{{ route('admin.members', ['status' => 'active']) }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-text-tertiary">{{ __('Active Users') }}</span>
        <div class="w-10 h-10 rounded-radius-lg bg-gradient-to-br from-success-50 to-success-100 text-success-600 flex items-center justify-center">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
      </div>
      <div class="metric-value text-text-primary">{{ number_format($activeUsers) }}</div>
      <div class="flex items-center gap-1.5 mt-1.5 text-xs text-text-tertiary">
        <span>{{ __('Approved accounts') }}</span>
      </div>
    </a>
    <a href="{{ route('admin.opinions') }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-text-tertiary">{{ __('Opinions') }}</span>
        <div class="w-10 h-10 rounded-radius-lg bg-gradient-to-br from-gold-50 to-gold-100 text-gold-600 flex items-center justify-center">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
      </div>
      <div class="metric-value text-text-primary">{{ number_format($opinions) }}</div>
      <div class="flex items-center gap-1.5 mt-1.5 text-xs text-warning-600 font-medium">
        <span>{{ $pendingOpinions }} {{ __('pending review') }}</span>
      </div>
    </a>
    <a href="{{ route('admin.events') }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-text-tertiary">{{ __('Events') }}</span>
        <div class="w-10 h-10 rounded-radius-lg bg-gradient-to-br from-soft-blue-50 to-soft-blue-100 text-soft-blue-600 flex items-center justify-center">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
      </div>
      <div class="metric-value text-text-primary">{{ number_format($events) }}</div>
      <div class="flex items-center gap-1.5 mt-1.5 text-xs text-soft-blue-600 font-medium">
        <span>{{ $upcomingEvents }} {{ __('upcoming') }}</span>
      </div>
    </a>
  </div>

  {{-- Opinion workflow + recent submissions --}}
  <div class="grid lg:grid-cols-2 gap-6 mb-6 items-start">
    <div class="card card-bordered">
      <div class="card-header flex items-center justify-between">
        <h3 class="text-sm font-bold text-text-primary">{{ __('Opinion Workflow') }}</h3>
        <a href="{{ route('admin.opinions') }}" class="text-xs text-deep-green-600 hover:text-deep-green-700 font-medium no-underline hover:underline">{{ __('View All') }}</a>
      </div>
      <div class="card-body">
        <div class="grid grid-cols-2 gap-3 mb-4">
          <div class="rounded-radius-lg bg-warning-50 p-4 text-center border border-warning-200">
            <span class="metric-value text-warning-600">{{ $pendingOpinions }}</span>
            <p class="text-micro text-warning-700 font-medium mt-0.5 uppercase tracking-wider">{{ __('Pending') }}</p>
          </div>
          <div class="rounded-radius-lg bg-success-50 p-4 text-center border border-success-200">
            <span class="metric-value text-success-600">{{ $publishedToday }}</span>
            <p class="text-micro text-success-700 font-medium mt-0.5 uppercase tracking-wider">{{ __('Published Today') }}</p>
          </div>
          <div class="rounded-radius-lg bg-deep-green-50 p-4 text-center border border-deep-green-200">
            <span class="metric-value text-deep-green-600">{{ $totalOpinions }}</span>
            <p class="text-micro text-deep-green-700 font-medium mt-0.5 uppercase tracking-wider">{{ __('Total Opinions') }}</p>
          </div>
          <div class="rounded-radius-lg bg-gold-50 p-4 text-center border border-gold-200">
            <span class="metric-value text-gold-600">{{ $totalAuthors }}</span>
            <p class="text-micro text-gold-700 font-medium mt-0.5 uppercase tracking-wider">{{ __('Total Authors') }}</p>
          </div>
        </div>
        <div class="space-y-1">
          <a href="{{ route('admin.opinions', ['status' => 'pending']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-radius-lg hover:bg-neutral-50 transition-colors no-underline group">
            <span class="text-sm text-text-primary group-hover:text-deep-green-600">{{ __('Awaiting Review') }}</span>
            <span class="badge badge-sm badge-warning">{{ $pendingOpinions }}</span>
          </a>
          <a href="{{ route('admin.opinions', ['status' => 'draft']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-radius-lg hover:bg-neutral-50 transition-colors no-underline group">
            <span class="text-sm text-text-primary group-hover:text-deep-green-600">{{ __('Drafts') }}</span>
            <span class="badge badge-sm badge-neutral">{{ $pendingDraftCount }}</span>
          </a>
          <a href="{{ route('admin.opinions', ['status' => 'published']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-radius-lg hover:bg-neutral-50 transition-colors no-underline group">
            <span class="text-sm text-text-primary group-hover:text-deep-green-600">{{ __('Published This Month') }}</span>
            <span class="badge badge-sm badge-success">{{ $publishedThisMonth }}</span>
          </a>
          <a href="{{ route('admin.opinions', ['status' => 'rejected']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-radius-lg hover:bg-neutral-50 transition-colors no-underline group">
            <span class="text-sm text-text-primary group-hover:text-deep-green-600">{{ __('Rejected') }}</span>
            <span class="badge badge-sm badge-error">{{ $rejectedCount }}</span>
          </a>
        </div>
      </div>
    </div>
    <div class="card card-bordered">
      <div class="card-header flex items-center justify-between">
        <h3 class="text-sm font-bold text-text-primary">{{ __('Recent Submissions') }}</h3>
        <a href="{{ route('admin.opinions', ['status' => 'pending']) }}" class="text-xs text-deep-green-600 hover:text-deep-green-700 font-medium no-underline hover:underline">{{ __('View All') }}</a>
      </div>
      <div class="card-body !p-0">
        <div class="divide-y divide-border">
          @forelse($recentOpinions as $opinion)
            <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-neutral-50 transition-colors group">
              <div class="w-9 h-9 rounded-full bg-gradient-to-br from-warning-100 to-warning-200 text-warning-600 flex items-center justify-center text-xs font-bold shrink-0 shadow-sm">{{ mb_substr($opinion->author?->name ?? '?', 0, 1) }}</div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-text-primary truncate group-hover:text-deep-green-600 transition-colors">{{ $opinion->title }}</p>
                <p class="text-micro text-text-tertiary">{{ ($opinion->author?->name ?? __('Unknown')) . ' · ' . $opinion->created_at->diffForHumans() }}</p>
              </div>
              <a href="{{ route('admin.opinions.review', $opinion) }}" class="btn btn-primary btn-sm shrink-0">{{ __('Review') }}</a>
            </div>
          @empty
            <div class="px-5 py-8 text-center text-text-tertiary text-sm">{{ __('No pending submissions') }}</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- Recent members table --}}
  <div class="card card-bordered">
    <div class="card-header flex items-center justify-between">
      <h3 class="text-sm font-bold text-text-primary">{{ __('New Members') }}</h3>
      <a href="{{ route('admin.members') }}" class="text-xs text-deep-green-600 hover:text-deep-green-700 font-medium no-underline hover:underline">{{ __('View All') }}</a>
    </div>
    <div class="card-body !p-0">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Name') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Email') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Type') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Join Date') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse($recentMembers as $member)
              <tr class="hover:bg-neutral-50/50 transition-colors group">
                <td class="px-4 py-3.5">
                  @php
                    $memberInitials = preg_match('/^[A-Za-z]/', $member->name)
                      ? strtoupper(mb_substr($member->name, 0, 2))
                      : mb_substr($member->name, 0, 1);
                  @endphp
                  <a href="{{ route('admin.members.show', $member) }}" class="flex items-center gap-3 no-underline">
                    <div class="avatar avatar-sm bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 shadow-sm">{{ $memberInitials }}</div>
                    <span class="text-sm font-medium text-text-primary group-hover:text-deep-green-600 transition-colors">{{ $member->name }}</span>
                  </a>
                </td>
                <td class="px-4 py-3.5 text-sm text-text-secondary hidden sm:table-cell">{{ $member->email }}</td>
                <td class="px-4 py-3.5 text-sm text-text-secondary hidden md:table-cell">{{ $member->designation?->label() ?? $member->user_type ?? __('Member') }}</td>
                <td class="px-4 py-3.5 text-center"><x-status-badge :status="$member->status->value" size="sm" /></td>
                <td class="px-4 py-3.5 text-sm text-text-secondary text-right hidden sm:table-cell">{{ $member->created_at->format('M d, Y') }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="px-4 py-8 text-center text-text-tertiary text-sm">{{ __('No members yet') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
