@extends('layouts.app')

@section('dark-mode', $darkMode ?? false)

@push('head')
  <meta name="robots" content="noindex, nofollow">
  @stack('member-head')
@endpush

@section('body')

@php
  $memberDropdownItems = [
    ['label' => __('Dashboard'), 'url' => route('member.dashboard'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>'],
    ['label' => __('My Profile'), 'url' => route('member.profile'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>'],
    ['label' => __('My Opinions'), 'url' => route('member.opinions'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'],
    ['label' => __('My Events'), 'url' => route('member.events'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
    ['label' => __('Resources'), 'url' => route('member.resources'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>'],
    ['label' => __('Settings'), 'url' => route('member.settings'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>'],
  ];
@endphp

  {{-- ===============================
       PUBLIC HEADER (same as frontend)
       =============================== --}}
  <header class="fixed top-0 left-0 right-0 z-40 glass border-b border-border/50"
          x-data="{ searchOpen: false }"
          @keydown.escape.window="$store.mobile.open = false; searchOpen = false"
          role="banner">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 lg:h-20">

        {{-- Logo --}}
        <x-site-logo href="{{ route('home') }}" size="md" />

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-1"
             aria-label="{{ __('Main Navigation') }}">
          <x-nav-link href="{{ route('home') }}"
                      :active="request()->routeIs('home')">
            {{ __('Home') }}
          </x-nav-link>
          <x-nav-link href="{{ route('about') }}"
                      :active="request()->routeIs('about*')">
            {{ __('About Us') }}
          </x-nav-link>
          <x-nav-link href="{{ route('activities') }}"
                      :active="request()->routeIs('activities*')">
            {{ __('Activities') }}
          </x-nav-link>
          <x-nav-link href="{{ route('opinions') }}"
                      :active="request()->routeIs('opinions*')">
            {{ __('Opinion') }}
          </x-nav-link>
          <x-nav-link href="{{ route('events') }}"
                      :active="request()->routeIs('events*')">
            {{ __('Events') }}
          </x-nav-link>
          <x-nav-link href="{{ route('resources') }}"
                      :active="request()->routeIs('resources*')">
            {{ __('Resources') }}
          </x-nav-link>
          <x-nav-link href="{{ route('contact') }}"
                      :active="request()->routeIs('contact*')">
            {{ __('Contact') }}
          </x-nav-link>
        </nav>

        {{-- Right actions --}}
        <div class="flex items-center gap-2">

          {{-- Member quick links (desktop) --}}
          <div class="hidden lg:flex items-center mr-2">
            <a href="{{ route('member.opinions') }}"
               class="text-sm font-medium text-text-secondary hover:text-text-primary px-3 py-1.5 transition-colors no-underline hover:no-underline">
              {{ __('My Opinions') }}
            </a>
            <a href="{{ route('member.events') }}"
               class="text-sm font-medium text-text-secondary hover:text-text-primary px-3 py-1.5 transition-colors no-underline hover:no-underline">
              {{ __('My Events') }}
            </a>
          </div>

          {{-- Search trigger --}}
          <button type="button"
                  @click="searchOpen = true"
                  class="btn btn-ghost btn-sm btn-icon hidden sm:flex"
                  aria-label="{{ __('Search') }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
          </button>

          {{-- User dropdown --}}
          <x-user-dropdown :user="auth()->user()" align="right" :items="$memberDropdownItems" />

          {{-- Mobile hamburger --}}
          <button type="button"
                  @click="$store.mobile.open = !$store.mobile.open"
                  class="btn btn-ghost btn-sm btn-icon lg:!hidden"
                  :aria-label="$store.mobile.open ? '{{ __('Close menu') }}' : '{{ __('Open menu') }}'"
                  :aria-expanded="$store.mobile.open">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 x-show="!$store.mobile.open">
              <line x1="3" y1="6" x2="21" y2="6" />
              <line x1="3" y1="12" x2="21" y2="12" />
              <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 x-show="$store.mobile.open" x-cloak>
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  {{-- Mobile menu --}}
  <x-mobile-menu id="member-mobile-menu">
    <x-slot:top>
      <div class="flex items-center gap-3 px-1">
        <div class="w-11 h-11 rounded-radius-full bg-gradient-to-br from-deep-green-500 to-deep-green-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-sm" style="font-family:var(--font-family-display)">
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="min-w-0 flex-1">
          <p class="text-sm font-semibold text-text-primary truncate">{{ auth()->user()->name }}</p>
          <p class="text-xs text-text-tertiary truncate">{{ auth()->user()->email }}</p>
        </div>
      </div>
    </x-slot:top>
    <div class="px-3 pb-1">
      <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-text-tertiary/50 px-3 pt-2 pb-1 select-none">{{ __('Main') }}</p>
    </div>
    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'/></svg>">
      {{ __('Home') }}
    </x-nav-link>
    <x-nav-link href="{{ route('about') }}" :active="request()->routeIs('about*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10'/><line x1='12' y1='16' x2='12' y2='12'/><line x1='12' y1='8' x2='12.01' y2='8'/></svg>">
      {{ __('About Us') }}
    </x-nav-link>
    <x-nav-link href="{{ route('activities') }}" :active="request()->routeIs('activities*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='22 12 18 12 15 21 9 3 6 12 2 12'/></svg>">
      {{ __('Activities') }}
    </x-nav-link>
    <x-nav-link href="{{ route('opinions') }}" :active="request()->routeIs('opinions*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'/></svg>">
      {{ __('Opinion') }}
    </x-nav-link>
    <x-nav-link href="{{ route('events') }}" :active="request()->routeIs('events*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><rect x='3' y='4' width='18' height='18' rx='2'/><line x1='16' y1='2' x2='16' y2='6'/><line x1='8' y1='2' x2='8' y2='6'/><line x1='3' y1='10' x2='21' y2='10'/></svg>">
      {{ __('Events') }}
    </x-nav-link>
    <x-nav-link href="{{ route('resources') }}" :active="request()->routeIs('resources*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M4 19.5A2.5 2.5 0 016.5 17H20'/><path d='M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z'/></svg>">
      {{ __('Resources') }}
    </x-nav-link>
    <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z'/><polyline points='22,6 12,13 2,6'/></svg>">
      {{ __('Contact') }}
    </x-nav-link>
    <div class="px-3 pt-4 pb-1">
      <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-text-tertiary/50 px-3 pt-2 pb-1 select-none">{{ __('Member') }}</p>
    </div>
    <x-nav-link href="{{ route('member.dashboard') }}" :active="request()->routeIs('member.dashboard*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><rect x='3' y='3' width='7' height='7' rx='1'/><rect x='14' y='3' width='7' height='7' rx='1'/><rect x='14' y='14' width='7' height='7' rx='1'/><rect x='3' y='14' width='7' height='7' rx='1'/></svg>">
      {{ __('Dashboard') }}
    </x-nav-link>
    <x-nav-link href="{{ route('member.profile') }}" :active="request()->routeIs('member.profile*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2'/><circle cx='12' cy='7' r='4'/></svg>">
      {{ __('My Profile') }}
    </x-nav-link>
    <x-nav-link href="{{ route('member.opinions') }}" :active="request()->routeIs('member.opinions*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'/></svg>">
      {{ __('My Opinions') }}
    </x-nav-link>
    <x-nav-link href="{{ route('member.events') }}" :active="request()->routeIs('member.events*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><rect x='3' y='4' width='18' height='18' rx='2'/><line x1='16' y1='2' x2='16' y2='6'/><line x1='8' y1='2' x2='8' y2='6'/><line x1='3' y1='10' x2='21' y2='10'/></svg>">
      {{ __('My Events') }}
    </x-nav-link>
    <x-nav-link href="{{ route('member.resources') }}" :active="request()->routeIs('member.resources*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M4 19.5A2.5 2.5 0 016.5 17H20'/><path d='M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z'/></svg>">
      {{ __('Resources') }}
    </x-nav-link>
    <x-nav-link href="{{ route('member.settings') }}" :active="request()->routeIs('member.settings*')" variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='3'/><path d='M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z'/></svg>">
      {{ __('Settings') }}
    </x-nav-link>
    <x-slot:footer>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost btn-md btn-block text-error-600 hover:bg-error-50 hover:text-error-700">
          <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
            <polyline points="16 17 21 12 16 7" />
            <line x1="21" y1="12" x2="9" y2="12" />
          </svg>
          {{ __('Logout') }}
        </button>
      </form>
    </x-slot:footer>
  </x-mobile-menu>

  {{-- Search overlay --}}
  <div x-show="searchOpen"
       x-cloak
       class="fixed inset-0 z-50 flex items-start justify-center pt-24 px-4"
       x-trap.noscroll="searchOpen"
       role="dialog"
       aria-modal="true"
       aria-label="{{ __('Search') }}">
    <div class="fixed inset-0 bg-neutral-900/60 backdrop-blur-sm"
         @click="searchOpen = false"
         aria-hidden="true"></div>
    <div class="relative w-full max-w-2xl"
         x-show="searchOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0">
      <form action="{{ route('search') }}" method="GET" role="search">
        <div class="form-input-wrapper">
          <svg class="form-icon w-5 h-5 text-text-tertiary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
          <input type="search" name="q"
                 class="form-input form-input-lg !pl-12 !pr-12 !rounded-radius-xl !border-0 !shadow-xl !text-body-lg"
                 placeholder="{{ __('Search...') }}"
                 autofocus
                 aria-label="{{ __('Site Search') }}">
          <button type="button" @click="searchOpen = false"
                  class="absolute right-3 top-1/2 -translate-y-1/2 btn btn-ghost btn-sm btn-icon"
                  aria-label="{{ __('Close') }}">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- ===============================
       MAIN CONTENT
       =============================== --}}
  <main id="main-content" tabindex="-1" class="pt-16 lg:pt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
      {{-- Breadcrumb --}}
      @hasSection('breadcrumb')
        <div class="mb-5">@yield('breadcrumb')</div>
      @endif

      {{-- Page header --}}
      @hasSection('page_header')
        @yield('page_header')
      @endif

      {{-- Flash messages --}}
      @if(session('success'))
        <div class="alert alert-success mb-6" role="alert">
          <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <div class="alert-content"><div class="alert-text">{{ session('success') }}</div></div>
          <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-error mb-6" role="alert">
          <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
          <div class="alert-content"><div class="alert-text">{{ session('error') }}</div></div>
          <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
        </div>
      @endif

      {{-- Main content --}}
      @yield('content')
    </div>
  </main>

  {{-- Footer --}}
  <footer class="bg-deep-green-900 text-white" role="contentinfo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
        <div class="sm:col-span-2 lg:col-span-1">
          <x-site-logo dark size="sm" settingKey="footer_logo_path" />
          <p class="mt-4 text-sm text-deep-green-200 leading-relaxed max-w-sm">
            {{ \App\Models\Setting::getValue('footer_about_text', 'Primary Education Network (PEN) is a digital platform dedicated to improving primary education in Bangladesh.') }}
          </p>
          <div class="flex items-center gap-3 mt-5">
            @php
              $facebookUrl = \App\Models\Setting::getValue('facebook_url', '#');
              $twitterUrl = \App\Models\Setting::getValue('twitter_url', '#');
              $linkedinUrl = \App\Models\Setting::getValue('linkedin_url', '#');
              $youtubeUrl = \App\Models\Setting::getValue('youtube_url', '#');
            @endphp
            <a href="{{ $facebookUrl }}" class="w-9 h-9 rounded-radius-full bg-white flex items-center justify-center hover:shadow-lg transition-all hover:scale-110" aria-label="Facebook">
              <svg class="w-4 h-4 text-[#1877F2]" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="{{ $twitterUrl }}" class="w-9 h-9 rounded-radius-full bg-white flex items-center justify-center hover:shadow-lg transition-all hover:scale-110" aria-label="X (Twitter)">
              <svg class="w-4 h-4 text-black" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="{{ $linkedinUrl }}" class="w-9 h-9 rounded-radius-full bg-white flex items-center justify-center hover:shadow-lg transition-all hover:scale-110" aria-label="LinkedIn">
              <svg class="w-4 h-4 text-[#0A66C2]" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="{{ $youtubeUrl }}" class="w-9 h-9 rounded-radius-full bg-white flex items-center justify-center hover:shadow-lg transition-all hover:scale-110" aria-label="YouTube">
              <svg class="w-4 h-4 text-[#FF0000]" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.94 2C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98" fill="white"/></svg>
            </a>
          </div>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">{{ __('Quick Links') }}</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('about') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('About Us') }}</a></li>
            <li><a href="{{ route('events') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Events') }}</a></li>
            <li><a href="{{ route('resources') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Resources') }}</a></li>
            <li><a href="{{ route('contact') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Contact') }}</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">{{ __('Member') }}</h4>
          <ul class="space-y-3">
            <li><a href="{{ route('member.dashboard') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Dashboard') }}</a></li>
            <li><a href="{{ route('member.profile') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Profile') }}</a></li>
            <li><a href="{{ route('member.opinions') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Opinions') }}</a></li>
            <li><a href="{{ route('member.events') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Events') }}</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">{{ __('Support') }}</h4>
          <ul class="space-y-3 text-sm text-deep-green-100">
            <li class="flex items-start gap-2.5">
              <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              @php $footerEmail = \App\Models\Setting::getValue('footer_email', 'info@pen.edu.bd'); @endphp
              <a href="mailto:{{ $footerEmail }}" class="hover:text-white transition-colors no-underline hover:no-underline">{{ $footerEmail }}</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="border-t border-deep-green-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs text-deep-green-300">&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}</p>
      </div>
    </div>
  </footer>

  {{-- Alpine.js --}}
  @once
    @push('scripts')
      <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js" crossorigin="anonymous"></script>
    @endpush
  @endonce

  @stack('member-scripts')
@endsection
