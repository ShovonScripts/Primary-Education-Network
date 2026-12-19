@extends('layouts.admin')

@section('title', $user->name . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
      ['label' => __('Admin'), 'url' => route('admin.dashboard')],
      ['label' => __('Members'), 'url' => route('admin.members')],
      ['label' => $user->name],
  ]" />
@endsection

@section('page_header')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
      <div class="avatar avatar-lg bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 text-xl shadow-sm shrink-0">
        @if($user->photo)
          <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}">
        @else
          {{ preg_match('/^[A-Za-z]/', $user->name) ? strtoupper(mb_substr($user->name, 0, 2)) : mb_substr($user->name, 0, 1) }}
        @endif
      </div>
      <div class="min-w-0">
        <h1 class="text-2xl font-bold font-display text-text-primary truncate">{{ $user->name }}</h1>
        <div class="flex flex-wrap items-center gap-2 mt-1">
          <x-status-badge :status="$user->status->value" size="sm" />
          <span class="text-sm text-text-tertiary truncate">{{ $user->email }}</span>
        </div>
      </div>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <a href="{{ route('admin.members.edit', $user) }}" class="btn btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        {{ __('Edit') }}
      </a>
      <a href="{{ route('admin.members') }}" class="btn btn-ghost btn-sm">{{ __('Go Back') }}</a>
    </div>
  </div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 space-y-6">
    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('Personal Information') }}</h2>
      </div>
      <div class="px-6 py-5">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Full Name') }}</dt>
            <dd class="mt-1 text-sm font-medium text-text-primary">{{ $user->name }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Email') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->email }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Mobile') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->mobile }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Date of Birth') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->dob?->format('d M Y') ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Gender') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->gender?->label() ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</dt>
            <dd class="mt-1"><x-status-badge :status="$user->status->value" /></dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Member Since') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->created_at->format('d M Y, h:i A') }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Last Login') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->last_login_at?->format('d M Y, h:i A') ?? '—' }}</dd>
          </div>
        </dl>
      </div>
    </div>

    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('School Information') }}</h2>
      </div>
      <div class="px-6 py-5">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Institution') }}</dt>
            <dd class="mt-1 text-sm font-medium text-text-primary">{{ $user->school ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Designation') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->designation?->label() ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Division') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->division?->name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('District') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->district?->name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Upazila') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->upazila?->name ?? '—' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Specialization') }}</dt>
            <dd class="mt-1 text-sm text-text-primary">{{ $user->specialization?->label() ?? '—' }}</dd>
          </div>
        </dl>
      </div>
    </div>

    @if($user->bio)
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Biography') }}</h2>
        </div>
        <div class="px-6 py-5">
          <p class="text-sm text-text-secondary leading-relaxed">{{ $user->bio }}</p>
        </div>
      </div>
    @endif
  </div>

  <div class="space-y-6">
    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('Teacher Profile') }}</h2>
      </div>
      <div class="px-6 py-5">
        @if($user->teacherProfile)
          <dl class="space-y-3">
            <div class="flex justify-between items-center">
              <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Employee ID') }}</dt>
              <dd class="text-sm font-medium text-text-primary">{{ $user->teacherProfile->employee_id }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Experience') }}</dt>
              <dd class="text-sm text-text-primary">{{ $user->teacherProfile->experience_years ?? 0 }} {{ __('years') }}</dd>
            </div>
            @if($user->teacherProfile->qualifications)
              <div class="border-t border-border pt-3">
                <dt class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-1">{{ __('Qualifications') }}</dt>
                <dd class="text-sm text-text-primary">{{ $user->teacherProfile->qualifications }}</dd>
              </div>
            @endif
          </dl>
        @else
          <p class="text-sm text-text-tertiary text-center py-4">{{ __('No teacher profile.') }}</p>
        @endif
      </div>
    </div>

    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('Roles & Permissions') }}</h2>
      </div>
      <div class="px-6 py-5">
        @if($user->roles->count())
          <div class="flex flex-wrap gap-2">
            @foreach($user->roles as $role)
              <span class="badge badge-primary">{{ $role->name }}</span>
            @endforeach
          </div>
        @else
          <p class="text-sm text-text-tertiary text-center py-4">{{ __('No roles assigned.') }}</p>
        @endif
      </div>
    </div>

    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('Statistics') }}</h2>
      </div>
      <div class="px-6 py-5">
        <div class="grid grid-cols-2 gap-3">
          <div class="text-center p-3 rounded-radius-lg bg-deep-green-50 border border-deep-green-200">
            <p class="text-xl font-bold text-deep-green-600">{{ $user->opinions()->count() }}</p>
            <p class="text-xs font-medium text-deep-green-700 uppercase tracking-wider">{{ __('Opinions') }}</p>
          </div>
          <div class="text-center p-3 rounded-radius-lg bg-soft-blue-50 border border-soft-blue-200">
            <p class="text-xl font-bold text-soft-blue-600">{{ $user->events()->count() }}</p>
            <p class="text-xs font-medium text-soft-blue-700 uppercase tracking-wider">{{ __('Events') }}</p>
          </div>
          <div class="text-center p-3 rounded-radius-lg bg-gold-50 border border-gold-200">
            <p class="text-xl font-bold text-gold-600">{{ $user->resources()->count() }}</p>
            <p class="text-xs font-medium text-gold-700 uppercase tracking-wider">{{ __('Resources') }}</p>
          </div>
          <div class="text-center p-3 rounded-radius-lg bg-neutral-100 border border-neutral-200">
            <p class="text-xl font-bold text-neutral-700">{{ $user->activities()->count() }}</p>
            <p class="text-xs font-medium text-neutral-600 uppercase tracking-wider">{{ __('Activities') }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="card card-bordered overflow-hidden">
      <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
        <h2 class="text-sm font-bold text-text-primary">{{ __('Quick Actions') }}</h2>
      </div>
      <div class="px-6 py-5 space-y-2">
        @if($user->status->value === 'pending')
          <form method="POST" action="{{ route('admin.members.approve', $user) }}">
            @csrf
            <button type="submit" class="btn btn-success btn-sm w-full justify-center">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              {{ __('Approve Membership') }}
            </button>
          </form>
        @endif
        @if(!$user->isAdmin())
          <form method="POST" action="{{ route('admin.members.destroy', $user) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete?') }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-error btn-sm w-full justify-center">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
              {{ __('Delete Account') }}
            </button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
