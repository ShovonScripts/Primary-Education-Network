@extends('layouts.admin')

@section('title', __('User Management') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Admin'), 'url' => route('admin.dashboard')], ['label' => __('Members')]]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('User Management') }}" description="{{ __('View and manage all registered members') }}" size="sm" />
@endsection

@section('content')
<div x-data="{
  selectedUser: null,
  actionType: null,
  rejectReason: '',
  suspendReason: '',
  searchQuery: '{{ request('search') }}',
  statusFilter: '{{ request('status') }}',
}" class="space-y-6">

  {{-- Stats Cards --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.members') }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-deep-green-50 to-deep-green-100 text-deep-green-600 flex items-center justify-center shadow-sm">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
          <p class="text-2xl font-bold text-text-primary">{{ $stats['total'] }}</p>
          <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Total Members') }}</p>
        </div>
      </div>
    </a>
    <a href="{{ route('admin.members', ['status' => 'active']) }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-success-50 to-success-100 text-success-600 flex items-center justify-center shadow-sm">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
          <p class="text-2xl font-bold text-success-600">{{ $stats['active'] }}</p>
          <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Active') }}</p>
        </div>
      </div>
    </a>
    <a href="{{ route('admin.members', ['status' => 'pending']) }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-warning-50 to-warning-100 text-warning-600 flex items-center justify-center shadow-sm">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
          <p class="text-2xl font-bold text-warning-600">{{ $stats['pending'] }}</p>
          <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Pending') }}</p>
        </div>
      </div>
    </a>
    <a href="{{ route('admin.members', ['status' => 'suspended']) }}" class="stat-card-premium block no-underline hover:no-underline">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-error-50 to-error-100 text-error-600 flex items-center justify-center shadow-sm">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
        </div>
        <div>
          <p class="text-2xl font-bold text-error-600">{{ $stats['suspended'] }}</p>
          <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Suspended') }}</p>
        </div>
      </div>
    </a>
  </div>

  {{-- Filters --}}
  <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
    <div class="flex flex-wrap gap-1.5">
      <a href="{{ route('admin.members') }}" class="filter-pill {{ !request('status') ? 'active' : '' }}">{{ __('All') }}</a>
      <a href="{{ route('admin.members', ['status' => 'active']) }}" class="filter-pill {{ request('status') === 'active' ? 'active' : '' }}">{{ __('Active') }}</a>
      <a href="{{ route('admin.members', ['status' => 'pending']) }}" class="filter-pill {{ request('status') === 'pending' ? 'active' : '' }}">{{ __('Pending') }}</a>
      <a href="{{ route('admin.members', ['status' => 'suspended']) }}" class="filter-pill {{ request('status') === 'suspended' ? 'active' : '' }}">{{ __('Suspended') }}</a>
      <a href="{{ route('admin.members', ['status' => 'rejected']) }}" class="filter-pill {{ request('status') === 'rejected' ? 'active' : '' }}">{{ __('Rejected') }}</a>
    </div>
    <div class="sm:ml-auto w-full sm:w-80">
      <form method="GET" action="{{ route('admin.members') }}" class="flex items-center gap-2">
        @if(request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="form-input-wrapper flex-1">
          <svg class="form-icon w-4 h-4 text-text-tertiary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="search" name="search" value="{{ request('search') }}" class="form-input !pl-10" placeholder="{{ __('Search by name, email or mobile...') }}">
        </div>
        @if(request('search'))
          <a href="{{ route('admin.members', request('status') ? ['status' => request('status')] : []) }}" class="btn btn-ghost btn-sm shrink-0">{{ __('Clear') }}</a>
        @endif
      </form>
    </div>
  </div>

  {{-- Users Table --}}
  @if($users->count())
    <div class="card card-bordered overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Member') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Email') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden lg:table-cell">{{ __('Mobile') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden xl:table-cell">{{ __('Designation') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Registered') }}</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @foreach($users as $user)
              <tr class="hover:bg-neutral-50/50 transition-colors group">
                <td class="px-4 py-3.5">
                  <a href="{{ route('admin.members.show', $user) }}" class="flex items-center gap-3 no-underline">
                    <div class="avatar avatar-sm bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 shadow-sm shrink-0">
                      @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}">
                      @else
                        {{ preg_match('/^[A-Za-z]/', $user->name) ? strtoupper(mb_substr($user->name, 0, 2)) : mb_substr($user->name, 0, 1) }}
                      @endif
                    </div>
                    <div>
                      <p class="text-sm font-medium text-text-primary group-hover:text-deep-green-600 transition-colors">{{ $user->name }}</p>
                      @if($user->teacherProfile)
                        <p class="text-[11px] text-text-tertiary">{{ $user->teacherProfile->employee_id }}</p>
                      @endif
                    </div>
                  </a>
                </td>
                <td class="px-4 py-3.5 text-sm text-text-secondary hidden md:table-cell">{{ $user->email }}</td>
                <td class="px-4 py-3.5 text-sm text-text-secondary hidden lg:table-cell">{{ $user->mobile }}</td>
                <td class="px-4 py-3.5 text-sm text-text-secondary hidden xl:table-cell">{{ $user->designation?->label() ?? '—' }}</td>
                <td class="px-4 py-3.5 text-center"><x-status-badge :status="$user->status->value" size="sm" /></td>
                <td class="px-4 py-3.5 text-sm text-text-secondary text-right hidden sm:table-cell">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3.5 text-right">
                  <div class="flex items-center justify-end gap-0.5">
                    <a href="{{ route('admin.members.show', $user) }}" class="action-btn" title="{{ __('View') }}">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
                    <a href="{{ route('admin.members.edit', $user) }}" class="action-btn" title="{{ __('Edit') }}">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>

                    @if($user->status->value === 'pending')
                      <form method="POST" action="{{ route('admin.members.approve', $user) }}" class="inline">
                        @csrf
                        <button type="submit" class="action-btn text-success-600 hover:bg-success-50 hover:text-success-700" title="{{ __('Approve') }}">
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        </button>
                      </form>
                    @endif

                    @if($user->status->value !== 'suspended' && !$user->isAdmin())
                      <button @click="selectedUser={{ $user->id }}; suspendReason=''; actionType='suspend'" class="action-btn text-warning-600 hover:bg-warning-50 hover:text-warning-700" title="{{ __('Suspend') }}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                      </button>
                    @endif

                    @if($user->status->value !== 'rejected' && !$user->isAdmin())
                      <button @click="selectedUser={{ $user->id }}; rejectReason=''; actionType='reject'" class="action-btn text-error-600 hover:bg-error-50 hover:text-error-700" title="{{ __('Reject') }}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                      </button>
                    @endif

                    @if(!$user->isAdmin())
                      <form method="POST" action="{{ route('admin.members.destroy', $user) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete?') }}')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn text-error-600 hover:bg-error-50 hover:text-error-700" title="{{ __('Delete') }}">
                          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="border-t border-border">
        <x-pagination :paginator="$users" />
      </div>
    </div>
  @else
    <x-empty-state
      icon='<svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'
      title="{{ __('No users found') }}"
      description="{{ request('search') ? __('No results match your search.') : __('No members have registered yet.') }}"
    />
  @endif

  {{-- Suspend Modal --}}
  <div x-show="actionType === 'suspend'"
       x-cloak
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
       @click.self="actionType = null"
       @keydown.escape.window="actionType = null"
       role="dialog"
       aria-modal="true"
       aria-labelledby="suspend-title">
    <div x-show="actionType === 'suspend'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         class="bg-surface rounded-radius-2xl shadow-modal max-w-md w-full mx-auto overflow-hidden">
      <div class="flex items-center justify-between px-6 py-4 border-b border-border">
        <h3 id="suspend-title" class="text-lg font-semibold text-text-primary">{{ __('Suspend Member') }}</h3>
        <button @click="actionType = null" class="p-1.5 rounded-radius-lg text-text-tertiary hover:bg-neutral-100 hover:text-text-primary transition-colors">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <form method="POST" :action="selectedUser ? `/admin/members/${selectedUser}/suspend` : '#'" class="p-6">
        @csrf
        <div class="space-y-4">
          <p class="text-sm text-text-secondary">{{ __('Enter reason for suspension (optional).') }}</p>
          <textarea x-model="suspendReason" name="reason" rows="3" class="form-textarea form-textarea-lg w-full" placeholder="{{ __('Reason...') }}"></textarea>
        </div>
        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-border">
          <button type="button" @click="actionType = null" class="btn btn-ghost btn-md">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-warning btn-md">{{ __('Suspend') }}</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Reject Modal --}}
  <div x-show="actionType === 'reject'"
       x-cloak
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
       @click.self="actionType = null"
       @keydown.escape.window="actionType = null"
       role="dialog"
       aria-modal="true"
       aria-labelledby="reject-title">
    <div x-show="actionType === 'reject'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         class="bg-surface rounded-radius-2xl shadow-modal max-w-md w-full mx-auto overflow-hidden">
      <div class="flex items-center justify-between px-6 py-4 border-b border-border">
        <h3 id="reject-title" class="text-lg font-semibold text-text-primary">{{ __('Reject Member') }}</h3>
        <button @click="actionType = null" class="p-1.5 rounded-radius-lg text-text-tertiary hover:bg-neutral-100 hover:text-text-primary transition-colors">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <form method="POST" :action="selectedUser ? `/admin/members/${selectedUser}/reject` : '#'" class="p-6">
        @csrf
        <div class="space-y-4">
          <p class="text-sm text-text-secondary">{{ __('Enter reason for rejection (optional).') }}</p>
          <textarea x-model="rejectReason" name="reason" rows="3" class="form-textarea form-textarea-lg w-full" placeholder="{{ __('Reason...') }}"></textarea>
        </div>
        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-border">
          <button type="button" @click="actionType = null" class="btn btn-ghost btn-md">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-error btn-md">{{ __('Reject') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
