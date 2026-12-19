@extends('layouts.app', [
    'darkMode' => $darkMode ?? false,
])

{{--
  PEN Public Website Layout
  -------------------------
  Elegant NGO-style layout with:
  - Sticky glass header with desktop nav
  - Mobile hamburger drawer (Alpine.js)
  - Search trigger modal
  - Language switch (BN/EN)
  - Multi-column footer
  - Full accessibility support
--}}

{{-- ================================================================
     SEO — pull from database if available, fall back to @yield defaults
     ================================================================ --}}
@php
    try {
        $seoService = app(\App\Services\SeoService::class);
        $routeName = request()->route()?->getName();
        $currentTitle = trim(View::yieldContent('title')) ?: '';
        $seo = $routeName ? $seoService->forRoute($routeName, $currentTitle) : [];
    } catch (\Throwable $e) {
        $seo = [];
    }

    $facebookUrl = \App\Models\Setting::getValue('facebook_url', '#');
    $twitterUrl = \App\Models\Setting::getValue('twitter_url', '#');
    $linkedinUrl = \App\Models\Setting::getValue('linkedin_url', '#');
    $youtubeUrl = \App\Models\Setting::getValue('youtube_url', '#');

    $footerAboutText = \App\Models\Setting::getValue('footer_about_text', 'Primary Education Network (PEN) is a digital platform dedicated to improving primary education in Bangladesh.');
    $footerEmail = \App\Models\Setting::getValue('footer_email', 'info@pen.edu.bd');
    $footerPhone = \App\Models\Setting::getValue('footer_phone', '+৮৮০ ১২৩৪ ৫৬৭৮৯০');
    $footerAddress = \App\Models\Setting::getValue('footer_address', 'Dhaka, Bangladesh');
    $footerCopyrightText = \App\Models\Setting::getValue('footer_copyright_text', '');
    $footerPrivacyUrl = \App\Models\Setting::getValue('footer_privacy_url', '#');
    $footerTermsUrl = \App\Models\Setting::getValue('footer_terms_url', '#');
    $footerAccessibilityUrl = \App\Models\Setting::getValue('footer_accessibility_url', '#');
@endphp

@section('meta_description', $seo['meta_description'] ?? '')
@section('meta_keywords', $seo['meta_keywords'] ?? '')
@section('og_title', $seo['og_title'] ?? '')
@section('og_description', $seo['og_description'] ?? '')
@section('og_type', $seo['og_type'] ?? 'website')
@section('og_image', $seo['og_image'] ?? asset('images/og-default.png'))

{{-- ================================================================
     HEAD
     ================================================================ --}}
@push('head')
  @if(!empty($seo))
    {!! $seoService->renderMetaTags($seo) !!}
  @else
    <link rel="canonical" href="{{ url()->current() }}">
  @endif
  @stack('public-head')
@endpush

{{-- ================================================================
     BODY
     ================================================================ --}}
@section('body')

  {{-- Mobile menu --}}
  <x-mobile-menu id="public-mobile-menu">
    <x-slot:top>
      <form action="{{ route('search') }}" method="GET" role="search" class="relative">
        <div class="relative">
          <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-text-tertiary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
          <input type="search" name="q"
                 class="w-full h-10 pl-10 pr-4 text-sm bg-neutral-100 border-0 rounded-radius-xl
                        placeholder:text-text-tertiary focus:outline-none focus:ring-2 focus:ring-deep-green-500/30 focus:bg-white
                        transition-all duration-150"
                 placeholder="{{ __('Search...') }}"
                 aria-label="{{ __('Search') }}">
        </div>
      </form>
    </x-slot:top>
    <x-nav-link href="{{ route('home') }}"
                :active="request()->routeIs('home')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'/></svg>">
      {{ __('Home') }}
    </x-nav-link>
    <x-nav-link href="{{ route('about') }}"
                :active="request()->routeIs('about*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10'/><line x1='12' y1='16' x2='12' y2='12'/><line x1='12' y1='8' x2='12.01' y2='8'/></svg>">
      {{ __('About Us') }}
    </x-nav-link>
    <x-nav-link href="{{ route('activities') }}"
                :active="request()->routeIs('activities*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='22 12 18 12 15 21 9 3 6 12 2 12'/></svg>">
      {{ __('Activities') }}
    </x-nav-link>
    <x-nav-link href="{{ route('opinions') }}"
                :active="request()->routeIs('opinions*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'/></svg>">
      {{ __('Opinion') }}
    </x-nav-link>
    <x-nav-link href="{{ route('events') }}"
                :active="request()->routeIs('events*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><rect x='3' y='4' width='18' height='18' rx='2'/><line x1='16' y1='2' x2='16' y2='6'/><line x1='8' y1='2' x2='8' y2='6'/><line x1='3' y1='10' x2='21' y2='10'/></svg>">
      {{ __('Events') }}
    </x-nav-link>
    <x-nav-link href="{{ route('resources') }}"
                :active="request()->routeIs('resources*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M4 19.5A2.5 2.5 0 016.5 17H20'/><path d='M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z'/></svg>">
      {{ __('Resources') }}
    </x-nav-link>
    <x-nav-link href="{{ route('contact') }}"
                :active="request()->routeIs('contact*')"
                variant="sidebar"
                icon="<svg class='w-5 h-5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'><path d='M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z'/><polyline points='22,6 12,13 2,6'/></svg>">
      {{ __('Contact') }}
    </x-nav-link>
    <x-slot:footer>
      @guest
        <div class="space-y-2.5">
          <a href="{{ route('login') }}"
             class="btn btn-primary btn-md btn-block">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
              <polyline points="10 17 15 12 10 7" />
              <line x1="15" y1="12" x2="3" y2="12" />
            </svg>
            {{ __('Member Login') }}
          </a>
          <p class="text-xs text-text-tertiary text-center">
            {{ __("Don't have an account?") }}
            <a href="{{ route('login') }}" class="text-deep-green-600 font-medium hover:text-deep-green-700 no-underline hover:no-underline">
              {{ __('Join') }}
            </a>
          </p>
        </div>
      @else
        <div class="space-y-2.5">
          <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
             class="btn btn-primary btn-md btn-block">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
            </svg>
            {{ __('Dashboard') }}
          </a>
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
        </div>
      @endguest
    </x-slot:footer>
  </x-mobile-menu>

  {{-- ===============================
       HEADER
       =============================== --}}
  <header class="fixed top-0 left-0 right-0 z-40 glass border-b border-border/50"
          x-data="{
            searchOpen: false,
            searchQuery: '',
            searchResults: [],
            searchLoading: false,
            searchTimer: null,
            openSearch() {
              this.searchOpen = true;
              this.$nextTick(() => this.$refs.searchModalInput?.focus());
            },
            fetchSuggestions() {
              clearTimeout(this.searchTimer);
              const q = this.searchQuery.trim();
              if (q.length < 2) {
                this.searchResults = [];
                this.searchLoading = false;
                return;
              }
              this.searchLoading = true;
              this.searchTimer = setTimeout(async () => {
                try {
                  const res = await fetch('{{ route('search.suggest') }}?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json' }
                  });
                  if (res.ok) {
                    const data = await res.json();
                    this.searchResults = data.results || [];
                  }
                } catch (e) {
                  this.searchResults = [];
                } finally {
                  this.searchLoading = false;
                }
              }, 220);
            }
          }"
          @keydown.escape.window="$store.mobile.open = false; searchOpen = false"
          @keydown.window.ctrl.k.prevent="openSearch()"
          @keydown.window.meta.k.prevent="openSearch()"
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

          {{-- Search trigger --}}
            <button type="button"
                    @click="openSearch()"
                    class="btn btn-ghost btn-sm inline-flex items-center gap-2"
                    aria-label="{{ __('Search') }}">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <kbd class="hidden xl:inline-flex items-center px-1.5 py-0.5 text-[11px] font-medium text-text-tertiary bg-neutral-100 border border-border rounded">Ctrl K</kbd>
          </button>

          {{-- Desktop auth buttons --}}
          @guest
            <a href="{{ route('login') }}"
               class="hidden lg:inline-flex btn btn-primary btn-sm">
              {{ __('Join') }}
            </a>
            <a href="{{ route('login') }}"
               class="hidden lg:inline-flex btn btn-ghost btn-sm"
               aria-label="{{ __('Member Login') }}">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <polyline points="10 17 15 12 10 7" />
                <line x1="15" y1="12" x2="3" y2="12" />
              </svg>
            </a>
          @else
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
               class="hidden lg:inline-flex btn btn-primary btn-sm">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
              </svg>
              {{ __('Dashboard') }}
            </a>
            <form method="POST" action="{{ route('logout') }}" class="hidden lg:inline-block">
              @csrf
              <button type="submit" class="btn btn-ghost btn-sm" aria-label="{{ __('Logout') }}">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                  <polyline points="16 17 21 12 16 7" />
                  <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
              </button>
            </form>
          @endguest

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

  {{-- ===============================
       SEARCH OVERLAY
       =============================== --}}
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
          <input type="search"
                 name="q"
                 x-ref="searchModalInput"
                 x-model="searchQuery"
                 @input="fetchSuggestions()"
                 class="form-input form-input-lg !pl-12 !pr-12 !rounded-radius-xl !border-0 !shadow-xl !text-body-lg"
                 placeholder="{{ __('Search...') }}"
                 autocomplete="off"
                 aria-label="{{ __('Site Search') }}">
          <button type="button"
                  @click="searchOpen = false"
                  class="absolute right-3 top-1/2 -translate-y-1/2 btn btn-ghost btn-sm btn-icon"
                  aria-label="{{ __('Close') }}">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>
      </form>

      {{-- Live Suggestions --}}
      <div x-show="searchQuery.trim().length >= 2"
           x-cloak
           class="mt-2 bg-surface rounded-radius-xl shadow-xl border border-border overflow-hidden">
        <template x-if="searchLoading">
          <div class="px-4 py-3 text-body-sm text-text-tertiary">{{ __('খোঁজা হচ্ছে...') }}</div>
        </template>
        <template x-if="!searchLoading && searchResults.length === 0">
          <div class="px-4 py-3 text-body-sm text-text-tertiary">{{ __('কোনো ফলাফল পাওয়া যায়নি') }}</div>
        </template>
        <template x-if="!searchLoading && searchResults.length > 0">
          <div class="divide-y divide-border">
            <template x-for="(item, idx) in searchResults" :key="idx">
              <a :href="item.url"
                 class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-surface-secondary transition-colors no-underline hover:no-underline">
                <span class="text-body-sm font-medium text-text-primary truncate" x-text="item.title"></span>
                <span class="badge badge-sm badge-neutral shrink-0" x-text="item.type"></span>
              </a>
            </template>
            <a :href="'{{ route('search') }}?q=' + encodeURIComponent(searchQuery.trim())"
               class="block px-4 py-2.5 text-center text-caption font-semibold text-deep-green-600 bg-surface-secondary hover:bg-neutral-100 no-underline hover:no-underline">
              {{ __('সব ফলাফল দেখুন') }} →
            </a>
          </div>
        </template>
      </div>
    </div>
  </div>

  {{-- ===============================
       MAIN CONTENT
       =============================== --}}
  <main id="main-content" tabindex="-1" class="pt-16 lg:pt-20">
    @yield('content')
  </main>

  {{-- ===============================
       FOOTER
       =============================== --}}
  <footer class="bg-deep-green-900 text-white" role="contentinfo">
    {{-- Main footer columns --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

        {{-- Column 1: About --}}
        <div class="sm:col-span-2 lg:col-span-1">
          <x-site-logo dark size="sm" settingKey="footer_logo_path" />
          <p class="mt-4 text-sm text-deep-green-200 leading-relaxed max-w-sm">
            {{ $footerAboutText }}
          </p>
          <div class="flex items-center gap-3 mt-5">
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

        {{-- Column 2: Quick Links --}}
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">
            {{ __('Quick Links') }}
          </h4>
          <ul class="space-y-3">
            <li><a href="{{ route('about') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('About Us') }}</a></li>
            <li><a href="{{ route('activities') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Activities') }}</a></li>
            <li><a href="{{ route('events') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Events') }}</a></li>
            <li><a href="{{ route('committee') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Committee') }}</a></li>
            <li><a href="{{ route('contact') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Contact') }}</a></li>
          </ul>
        </div>

        {{-- Column 3: About PEN --}}
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">
            {{ __('About PEN') }}
          </h4>
          <ul class="space-y-3">
            <li><a href="{{ route('committee') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Executive Committee') }}</a></li>
            <li><a href="{{ route('terms') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Terms & Conditions') }}</a></li>
            <li><a href="{{ route('privacy') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Privacy Policy') }}</a></li>
            <li><a href="{{ route('opinions') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Teacher Opinions') }}</a></li>
            <li><a href="{{ route('search') }}" class="text-sm text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">{{ __('Search') }}</a></li>
          </ul>
        </div>

        {{-- Column 4: Contact --}}
        <div>
          <h4 class="text-sm font-semibold text-deep-green-200 uppercase tracking-wider mb-4">
            {{ __('Contact') }}
          </h4>
          <ul class="space-y-3 text-sm text-deep-green-100">
            <li class="flex items-start gap-2.5">
              <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span>{{ $footerAddress }}</span>
            </li>
            <li class="flex items-start gap-2.5">
              <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <a href="mailto:{{ $footerEmail }}" class="hover:text-white transition-colors no-underline hover:no-underline">{{ $footerEmail }}</a>
            </li>
            <li class="flex items-start gap-2.5">
              <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span>{{ $footerPhone }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-deep-green-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-xs text-deep-green-300 text-center sm:text-left">
          <p>
            &copy; {{ date('Y') }} {{ $footerCopyrightText ?: config('app.name', 'Primary Education Network (PEN)') }}.
            {{ __('All rights reserved.') }}
          </p>
          <span class="hidden sm:inline text-deep-green-600" aria-hidden="true">&bull;</span>
          <p>
            Crafted by
            <a href="https://prodo.top/" target="_blank" rel="noopener noreferrer" class="text-deep-green-100 hover:text-white font-medium transition-colors no-underline hover:underline">Prodo</a>
            with
            <a href="https://www.facebook.com/shovon.5271" target="_blank" rel="noopener noreferrer" class="text-deep-green-100 hover:text-white font-medium transition-colors no-underline hover:underline">Shovon</a>
          </p>
        </div>
        <nav aria-label="{{ __('Footer legal navigation') }}" class="flex items-center justify-center gap-2 flex-wrap">
          @php
            $footerLegalLinks = [
                ['route' => 'privacy', 'label' => __('Privacy Policy')],
                ['route' => 'terms', 'label' => __('Terms of Service')],
                ['route' => 'committee', 'label' => __('Committee')],
            ];
          @endphp
          @foreach ($footerLegalLinks as $link)
            @php $isActive = request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}"
               @if ($isActive) aria-current="page" @endif
               class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium border transition-all duration-150 no-underline hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60 {{ $isActive ? 'bg-deep-green-700/80 text-white border-deep-green-500/60 shadow-sm' : 'bg-deep-green-800/60 text-deep-green-200 border-deep-green-700/70 hover:bg-deep-green-700 hover:text-white hover:border-deep-green-500' }}">
              {{ $link['label'] }}
            </a>
          @endforeach
        </nav>
      </div>
    </div>
  </footer>

  {{-- Public page scripts --}}
  @stack('public-scripts')
@endsection
