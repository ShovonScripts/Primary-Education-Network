@extends('layouts.app')

@section('dark-mode', $darkMode ?? false)

@push('head')
  <meta name="robots" content="noindex, nofollow">
  @stack('member-head')
@endpush

@section('body')

@php
    $memberMenu = [
        [
            'label' => __('Dashboard'),
            'route' => 'member.dashboard',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
        ],
        [
            'label' => __('My Profile'),
            'route' => 'member.profile',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        ],
        [
            'label' => __('My Opinions'),
            'route' => 'member.opinions',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
        ],
        [
            'label' => __('My Events'),
            'route' => 'member.events',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        ],
        [
            'label' => __('Resources'),
            'route' => 'member.resources',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            'badge' => '3',
        ],
        [
            'label' => __('Settings'),
            'route' => 'member.settings',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        ],
    ];

    $activeRoute = request()->routeIs('member.*') ? request()->route()->getName() : 'member.dashboard';
@endphp
  <div x-data="{
    sidebarOpen: false,
    mobileMenuOpen: false,
    notificationsOpen: false,
  }" class="min-h-screen bg-bg-body"
       @keydown.escape.window="sidebarOpen = false; mobileMenuOpen = false; notificationsOpen = false">

    {{-- ===============================
         MOBILE SIDEBAR OVERLAY
         =============================== --}}
    <div x-show="mobileMenuOpen"
         x-cloak
         class="fixed inset-0 z-40 bg-neutral-900/50 backdrop-blur-sm lg:hidden"
         @click="mobileMenuOpen = false"
         aria-hidden="true"></div>

    {{-- ===============================
         SIDEBAR
         =============================== --}}
    <aside class="fixed top-0 left-0 z-50 h-full w-64 bg-surface border-r border-border
                  flex flex-col transition-transform duration-200 ease-out
                  lg:translate-x-0
                  {{-- mobile: slide from left --}}"
           x-show="mobileMenuOpen"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           x-cloak
           :class="{ 'translate-x-0': mobileMenuOpen, '-translate-x-full': !mobileMenuOpen }"
           class="lg:translate-x-0 lg:!block"
           role="navigation"
           aria-label="{{ __('Sidebar Navigation') }}">

      {{-- Logo area --}}
      <div class="flex items-center justify-between px-5 h-16 border-b border-border flex-shrink-0">
        <x-site-logo size="sm" />
        <button type="button"
                @click="mobileMenuOpen = false"
                class="btn btn-ghost btn-sm btn-icon lg:hidden"
                aria-label="{{ __('Close sidebar') }}">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18" />
            <line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      </div>

      {{-- Navigation --}}
      <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">
        @foreach($memberMenu as $item)
          <x-nav-link
            href="{{ route($item['route']) }}"
            :active="request()->routeIs($item['route'])"
            :icon="$item['icon'] ?? null"
            :badge="$item['badge'] ?? null"
            variant="sidebar">
            {{ $item['label'] }}
          </x-nav-link>
        @endforeach
      </nav>

      {{-- Sidebar footer --}}
      <div class="flex-shrink-0 p-4 border-t border-border">
        <div class="flex items-center gap-3 px-3 py-2">
          <div class="avatar avatar-sm bg-deep-green-100 text-deep-green-600">
            {{ auth()->user() ? strtoupper(substr(auth()->user()->name, 0, 2)) : '??' }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-text-primary truncate">
              {{ auth()->user()->name ?? __('User') }}
            </p>
            <p class="text-caption text-text-tertiary truncate">
              {{ auth()->user()->email ?? '' }}
            </p>
          </div>
        </div>
      </div>
    </aside>

    {{-- ===============================
         MAIN WRAPPER
         =============================== --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">

      {{-- ===============================
           DASHBOARD HEADER
           =============================== --}}
      <header class="sticky top-0 z-30 bg-surface/80 backdrop-blur-md border-b border-border"
              role="banner">
        <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">

          {{-- Left: mobile hamburger + page title --}}
          <div class="flex items-center gap-3">
            <button type="button"
                    @click="mobileMenuOpen = true"
                    class="btn btn-ghost btn-sm btn-icon lg:!hidden"
                    aria-label="{{ __('Open menu') }}"
                    aria-expanded="false">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
              </svg>
            </button>
            <h1 class="text-heading font-semibold text-text-primary hidden sm:block">
              @yield('page_title', __('Dashboard'))
            </h1>
          </div>

          {{-- Right: actions --}}
          <div class="flex items-center gap-2">

            {{-- Search (desktop) --}}
            <button type="button"
                    class="btn btn-ghost btn-sm btn-icon hidden md:flex"
                    aria-label="{{ __('Search') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
              </svg>
            </button>

            {{-- Notifications --}}
            <div class="relative">
              <button type="button"
                      @click="notificationsOpen = !notificationsOpen"
                      @click.away="notificationsOpen = false"
                      class="btn btn-ghost btn-sm btn-icon relative"
                      aria-label="{{ __('Notifications') }}"
                      aria-haspopup="true"
                      :aria-expanded="notificationsOpen">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                  <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                <span class="absolute -top-0.5 -right-0.5 w-4.5 h-4.5 bg-error-500 text-white
                             text-micro font-bold rounded-radius-full flex items-center justify-center"
                      aria-label="{{ __('3 new notifications') }}">
                  3
                </span>
              </button>

              {{-- Notifications dropdown --}}
              <div x-show="notificationsOpen"
                   x-cloak
                   x-transition:enter="transition ease-out duration-150"
                   x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                   x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                   class="absolute right-0 mt-2 w-80 bg-surface rounded-radius-xl shadow-dropdown
                          border border-border py-2"
                   role="menu">
                <div class="px-4 py-2 border-b border-border">
                  <p class="text-sm font-semibold text-text-primary">{{ __('Notifications') }}</p>
                </div>
                <div class="max-h-64 overflow-y-auto">
                  <a href="#" class="block px-4 py-3 hover:bg-neutral-50 transition-colors" role="menuitem">
                    <p class="text-sm text-text-primary"><strong>{{ __('New Event') }}</strong> — বার্ষিক ক্রীড়া প্রতিযোগিতা</p>
                    <p class="text-caption text-text-tertiary mt-0.5">{{ __('10 minutes ago') }}</p>
                  </a>
                  <a href="#" class="block px-4 py-3 hover:bg-neutral-50 transition-colors" role="menuitem">
                    <p class="text-sm text-text-primary">{{ __('Your opinion has been published') }}</p>
                    <p class="text-caption text-text-tertiary mt-0.5">{{ __('2 hours ago') }}</p>
                  </a>
                  <a href="#" class="block px-4 py-3 hover:bg-neutral-50 transition-colors" role="menuitem">
                    <p class="text-sm text-text-primary"><strong>{{ __('Reminder') }}</strong> — পাঠ পরিকল্পনা জমা দিন</p>
                    <p class="text-caption text-text-tertiary mt-0.5">{{ __('1 day ago') }}</p>
                  </a>
                </div>
                <div class="border-t border-border pt-2 px-4">
                  <a href="#" class="text-sm text-deep-green-600 hover:text-deep-green-700 font-medium">
                    {{ __('View All') }} →
                  </a>
                </div>
              </div>
            </div>

            {{-- User dropdown --}}
            <x-user-dropdown :user="auth()->user()" align="right">
              <x-slot name="items">
                <x-slot:items>
                  @php
                    $menuItems = [
                      ['label' => __('Profile'), 'url' => route('member.profile'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>'],
                      ['label' => __('Settings'), 'url' => route('member.settings'), 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>'],
                      ['divider' => true],
                      ['label' => __('Help'), 'url' => '#', 'icon' => '<svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'],
                    ];
                  @endphp
                  @foreach($menuItems as $menuItem)
                    @if(isset($menuItem['divider']))
                      <hr class="my-1 mx-2 border-border">
                    @else
                      <a href="{{ $menuItem['url'] }}" role="menuitem"
                         class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary hover:bg-neutral-50 hover:text-text-primary transition-colors duration-100">
                        <span class="flex-shrink-0 w-4.5 h-4.5" aria-hidden="true">{!! $menuItem['icon'] !!}</span>
                        <span>{{ $menuItem['label'] }}</span>
                      </a>
                    @endif
                  @endforeach
                </x-slot:items>
              </x-slot>
            </x-user-dropdown>
          </div>
        </div>
      </header>

      {{-- ===============================
           PAGE CONTENT
           =============================== --}}
      <main id="main-content" tabindex="-1" class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
          {{-- Breadcrumb (if provided) --}}
          @hasSection('breadcrumb')
            <div class="mb-5">
              @yield('breadcrumb')
            </div>
          @endif

          {{-- Page header --}}
          @hasSection('page_header')
            @yield('page_header')
          @endif

          {{-- Alerts / flash messages --}}
          @if(session('success'))
            <div class="alert alert-success mb-6" role="alert">
              <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <div class="alert-content">
                <div class="alert-text">{{ session('success') }}</div>
              </div>
              <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
            </div>
          @endif
          @if(session('error'))
            <div class="alert alert-error mb-6" role="alert">
              <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
              <div class="alert-content">
                <div class="alert-text">{{ session('error') }}</div>
              </div>
              <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
            </div>
          @endif

          {{-- Main content --}}
          @yield('content')
        </div>
      </main>

      {{-- ===============================
           DASHBOARD FOOTER
           =============================== --}}
      <footer class="border-t border-border bg-surface-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
          <p class="text-xs text-text-tertiary">
            &copy; {{ date('Y') }} {{ config('app.name') }}
          </p>
          <p class="text-xs text-text-tertiary">
            v{{ config('app.version', '1.0.0') }}
          </p>
        </div>
      </footer>
    </div>
  </div>

  {{-- Alpine.js --}}
  @once
    @push('scripts')
      <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"
              crossorigin="anonymous"></script>
    @endpush
  @endonce

  @stack('member-scripts')
@endsection
