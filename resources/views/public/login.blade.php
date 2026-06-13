@extends('layouts.public')

@section('title', 'লগইন | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('description', 'প্রাথমিক শিক্ষা নেটওয়ার্কে আপনার অ্যাকাউন্টে লগইন করুন।')

@section('content')
<div class="max-w-lg mx-auto px-4 sm:px-6 py-12 sm:py-16">
  <div class="text-center mb-10">
    <span class="badge badge-primary badge-sm mb-3 inline-block">লগইন</span>
    <h1 class="text-3xl sm:text-4xl font-bold font-display text-text-primary tracking-tight">
      সদস্য লগইন
    </h1>
    <p class="mt-3 text-lg text-text-secondary max-w-md mx-auto leading-relaxed">
      আপনার অ্যাকাউন্টে প্রবেশ করতে ইমেইল ও পাসওয়ার্ড দিন
    </p>
  </div>

  <div class="card card-bordered" x-data="{ showPassword: false }">
    <div class="px-6 sm:px-8 py-6 sm:py-8">
      @if ($errors->any())
        <div class="mb-6 p-4 rounded-radius-lg bg-error-50 border border-error-200" role="alert">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-error-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-error-700">
              @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
              @endforeach
            </div>
          </div>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-5">
          <div>
            <label for="email" class="form-label form-label-required">ইমেইল ঠিকানা</label>
            <input
              type="email" id="email" name="email" value="{{ old('email') }}"
              class="form-input form-input-lg @error('email') error @enderror"
              placeholder="you@example.com"
              required autofocus autocomplete="email"
            >
          </div>

          <div>
            <label for="password" class="form-label form-label-required">পাসওয়ার্ড</label>
            <div class="relative">
              <input
                :type="showPassword ? 'text' : 'password'"
                id="password" name="password"
                class="form-input form-input-lg w-full @error('password') error @enderror"
                placeholder="আপনার পাসওয়ার্ড লিখুন"
                required autocomplete="current-password"
              >
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-text-tertiary hover:text-text-primary transition-colors"
                :aria-label="showPassword ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখুন'"
                tabindex="-1"
              >
                <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between">
            <label class="form-checkbox-group">
              <input type="hidden" name="remember" value="0">
              <input type="checkbox" name="remember" value="1" class="form-checkbox" {{ old('remember') ? 'checked' : '' }}>
              <span class="form-checkbox-label">মনে রাখুন</span>
            </label>
          </div>
        </div>

        <div class="mt-8">
          <button type="submit" class="btn btn-primary btn-lg w-full">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
              <polyline points="10 17 15 12 10 7" />
              <line x1="15" y1="12" x2="3" y2="12" />
            </svg>
            লগইন করুন
          </button>
        </div>
      </form>
    </div>

    <div class="card-footer text-center">
      <p class="text-sm text-text-secondary">
        এখনও সদস্য নন?
        <a href="{{ route('register') }}" class="text-primary font-medium underline hover:text-primary-hover">নিবন্ধন করুন</a>
      </p>
    </div>
  </div>
</div>
@endsection
