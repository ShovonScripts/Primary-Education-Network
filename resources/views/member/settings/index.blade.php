@extends('layouts.member')

@section('page_title', __('Settings'))

@section('content')
  <div class="space-y-8">
    {{-- Profile Section --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('Profile Settings') }}</h2>
        <p class="text-sm text-text-secondary mt-0.5">{{ __('Update your personal information') }}</p>
      </div>
      <div class="px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="avatar avatar-md bg-deep-green-100 text-deep-green-600">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
          </div>
          <div>
            <p class="font-medium text-text-primary">{{ auth()->user()->name }}</p>
            <p class="text-sm text-text-secondary">{{ auth()->user()->email }}</p>
          </div>
        </div>
        <a href="{{ route('member.profile') }}" class="btn btn-secondary btn-sm">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          {{ __('Edit') }}
        </a>
      </div>
    </div>

    {{-- Notification Preferences --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('Notifications') }}</h2>
        <p class="text-sm text-text-secondary mt-0.5">{{ __('Your notification preferences') }}</p>
      </div>
      <div class="px-6 py-5 flex items-center justify-between">
        <div>
          <p class="font-medium text-text-primary">{{ __('Notification Preferences') }}</p>
          <p class="text-sm text-text-secondary">{{ __('Choose what notifications you receive') }}</p>
        </div>
        <a href="{{ route('member.notifications.preferences') }}" class="btn btn-secondary btn-sm">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          {{ __('Manage') }}
        </a>
      </div>
    </div>

    {{-- Password Change --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('Change Password') }}</h2>
        <p class="text-sm text-text-secondary mt-0.5">{{ __('Change your password regularly for security') }}</p>
      </div>
      <div class="px-6 py-5">
        <form method="POST" action="{{ route('member.settings.password') }}" class="max-w-md space-y-4">
          @csrf
          @method('PUT')

          <div>
            <label for="current_password" class="form-label">{{ __('Current Password') }}</label>
            <input type="password" id="current_password" name="current_password" class="form-input form-input-lg w-full @error('current_password') error @enderror" required>
            @error('current_password')
              <p class="form-error-text mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password" class="form-label">{{ __('New Password') }}</label>
            <input type="password" id="password" name="password" class="form-input form-input-lg w-full @error('password') error @enderror" required>
            @error('password')
              <p class="form-error-text mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password_confirmation" class="form-label">{{ __('Confirm New Password') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input form-input-lg w-full" required>
          </div>

          <button type="submit" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            {{ __('Change Password') }}
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
