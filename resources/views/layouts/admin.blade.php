@extends('layouts.app')

@section('body')
  <div x-data="{
    sidebarCollapsed: localStorage.getItem('adminSidebar') === 'true',
    sidebarMobileOpen: false,
    userMenuOpen: false,
    searchOpen: false,
    init() {
      this.$watch('sidebarCollapsed', val => localStorage.setItem('adminSidebar', val));
    }
  }" class="min-h-screen bg-bg-body"
       @keydown.escape.window="sidebarMobileOpen = false; userMenuOpen = false; searchOpen = false">

    {{-- Mobile overlay --}}
    <div x-show="sidebarMobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-neutral-900/60 backdrop-blur-sm lg:hidden"
         @click="sidebarMobileOpen = false; $refs.sidebarToggle.focus()"
         aria-hidden="true"></div>

    {{-- ===============================
         SIDEBAR
         =============================== --}}
    <aside x-ref="sidebar"
           class="fixed top-0 left-0 z-50 h-full bg-surface border-r border-border
                  flex flex-col transition-all duration-300 ease-out
                  shadow-xl lg:shadow-none lg:translate-x-0"
           :class="{
             'w-64': !sidebarCollapsed,
             'w-[68px]': sidebarCollapsed,
             'translate-x-0': sidebarMobileOpen,
             '-translate-x-full': !sidebarMobileOpen,
           }"
           role="navigation"
           aria-label="{{ __('Admin Navigation') }}">

      {{-- Logo area --}}
      <div class="flex items-center h-16 border-b border-border flex-shrink-0 px-3"
           :class="sidebarCollapsed ? 'justify-center' : 'justify-start px-4'">
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="no-underline hover:no-underline min-w-0">
          <div x-show="!sidebarCollapsed" x-cloak class="flex items-center gap-2.5 min-w-0">
            <div class="flex items-center justify-center w-9 h-9 rounded-radius-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white font-bold text-sm shadow-sm shrink-0" style="font-family:var(--font-family-display)">P</div>
            <div class="flex flex-col leading-tight min-w-0">
              <span class="text-sm font-bold text-text-primary tracking-tight truncate">{{ config('app.name') }}</span>
              <span class="text-[10px] text-text-tertiary font-medium uppercase tracking-widest">{{ __('Admin Panel') }}</span>
            </div>
          </div>
          <div x-show="sidebarCollapsed" x-cloak class="flex items-center justify-center w-10 h-10 rounded-radius-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white font-bold text-sm shadow-sm" style="font-family:var(--font-family-display)">P</div>
        </a>
      </div>

      {{-- Navigation --}}
      <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-0.5 scrollbar-thin">
        @php
          $adminMenu = [
            'dashboard' => [
              'label' => __('Dashboard'),
              'route' => 'admin.dashboard',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>',
            ],
            '_mgmt' => ['type' => 'group', 'label' => __('Management')],
            'members' => [
              'label' => __('Members'),
              'route' => 'admin.members',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
              'badge' => App\Models\User::where('status', \App\Enums\UserStatus::Pending)->count(),
            ],
            'opinions' => [
              'label' => __('Opinions'),
              'route' => 'admin.opinions',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
            ],
            '_content' => ['type' => 'group', 'label' => __('Content')],
            'events' => [
              'label' => __('Events'),
              'route' => 'admin.events',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            ],
            'resources' => [
              'label' => __('Resources'),
              'route' => 'admin.resources',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            ],
            'categories' => [
              'label' => __('Categories'),
              'route' => 'admin.resources.categories',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>',
              'indent' => true,
            ],
            'page-settings' => [
              'label' => __('Page Settings'),
              'route' => 'admin.page-settings.index',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
            ],
            'partners' => [
              'label' => __('Partners'),
              'route' => 'admin.partners',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>',
            ],
            '_monitor' => ['type' => 'group', 'label' => __('Monitoring')],
            'activities' => [
              'label' => __('Activities'),
              'route' => 'admin.activities',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
            ],
            'reports' => [
              'label' => __('Reports'),
              'route' => 'admin.reports',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
            ],
            '_system' => ['type' => 'group', 'label' => __('System')],
            'seo' => [
              'label' => __('SEO'),
              'route' => 'admin.seo.index',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
            ],
            'system' => [
              'label' => __('System'),
              'route' => 'admin.system.status',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>',
            ],
            'settings' => [
              'label' => __('Settings'),
              'route' => 'admin.settings',
              'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
            ],
          ];
          $activeRoute = request()->routeIs('admin.*') ? request()->route()->getName() : 'admin.dashboard';
        @endphp

        @foreach($adminMenu as $key => $item)
          @php $isGroup = ($item['type'] ?? 'link') === 'group'; @endphp

          @if($isGroup)
            <div x-show="!sidebarCollapsed" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 class="px-3 pt-5 pb-1 text-[11px] font-semibold uppercase tracking-[0.08em] text-text-tertiary/50 select-none">
              {{ $item['label'] }}
            </div>
          @else
            @php
              $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
              if ($key === 'resources' && request()->routeIs('admin.resources.categories*')) {
                  $isActive = false;
              }
              if ($key === 'system' && request()->routeIs('admin.system.*')) {
                  $isActive = true;
              }
              $isIndent = $item['indent'] ?? false;
            @endphp
            <a href="{{ route($item['route']) }}"
               wire:navigate
               aria-current="{{ $isActive ? 'page' : 'false' }}"
               @click="sidebarMobileOpen = false"
               class="relative flex items-center gap-3 px-3 py-2.5 rounded-radius-lg text-sm font-medium
                      transition-all duration-150 no-underline hover:no-underline group"
               :class="{
                 'bg-deep-green-50 text-deep-green-700 font-semibold': {{ $isActive ? 'true' : 'false' }},
                 'text-text-secondary hover:bg-neutral-100 hover:text-text-primary': {{ !$isActive ? 'true' : 'false' }},
                 '!pl-9': {{ $isIndent ? 'true' : 'false' }} && !sidebarCollapsed,
                 'justify-center px-0': sidebarCollapsed
               }"
               :title="sidebarCollapsed ? '{{ $item['label'] }}' : ''">
              {{-- Active indicator bar --}}
              @if($isActive)
              <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 rounded-full bg-deep-green-500"></span>
              @endif

              {{-- Icon --}}
              <span class="relative flex-shrink-0 w-5 h-5" aria-hidden="true">
                {!! $item['icon'] !!}
                @if(isset($item['badge']) && $item['badge'] > 0)
                  <span x-show="sidebarCollapsed" x-cloak
                        class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-error-500 ring-2 ring-surface">
                  </span>
                @endif
              </span>

              {{-- Label --}}
              <span x-show="!sidebarCollapsed" x-cloak class="flex-1 truncate">
                {{ $item['label'] }}
              </span>

              {{-- Badge --}}
              @if(isset($item['badge']) && $item['badge'] > 0)
                <span x-show="!sidebarCollapsed" x-cloak
                      class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-semibold leading-none
                             {{ $isActive ? 'bg-deep-green-200 text-deep-green-800' : 'bg-neutral-200 text-neutral-700' }}">
                  {{ $item['badge'] }}
                </span>
              @endif
            </a>
          @endif
        @endforeach
      </nav>

      {{-- Sidebar collapse toggle (desktop) --}}
      <div class="flex-shrink-0 border-t border-border p-2 hidden lg:block">
        <button type="button"
                @click="sidebarCollapsed = !sidebarCollapsed"
                class="flex items-center justify-center w-full py-2.5 px-2 rounded-radius-lg
                       text-text-tertiary hover:bg-neutral-100 hover:text-text-primary
                       transition-all duration-150 text-xs font-medium gap-2 group"
                :aria-label="sidebarCollapsed ? '{{ __('Expand sidebar') }}' : '{{ __('Collapse sidebar') }}'">
          <svg class="w-4 h-4 transition-transform duration-300 ease-out"
               :class="{ 'rotate-180': sidebarCollapsed }"
               viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="15 18 9 12 15 6" />
          </svg>
          <span x-show="!sidebarCollapsed" x-cloak class="group-hover:opacity-100 transition-opacity">{{ __('Collapse') }}</span>
        </button>
      </div>
    </aside>

    {{-- ===============================
         MAIN CONTENT
         =============================== --}}
    <div :class="{ 'lg:pl-64': !sidebarCollapsed, 'lg:pl-[68px]': sidebarCollapsed }"
         class="flex flex-col min-h-screen transition-all duration-300 ease-out">

      {{-- TOP NAVIGATION BAR --}}
      <header class="sticky top-0 z-30 bg-surface/80 backdrop-blur-xl border-b border-border shadow-sm"
              role="banner">
        <div class="flex items-center justify-between h-16 px-4 sm:px-6">

          {{-- Left: hamburger + breadcrumb --}}
          <div class="flex items-center gap-3 min-w-0">
            <button type="button"
                    x-ref="sidebarToggle"
                    @click="sidebarMobileOpen = true"
                    class="btn btn-ghost btn-sm btn-icon lg:!hidden"
                    aria-label="{{ __('Open sidebar') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
              </svg>
            </button>

            <div class="hidden sm:block min-w-0">
              @hasSection('breadcrumb')
                @yield('breadcrumb')
              @else
                <x-breadcrumb :items="[['label' => __('Admin')]]" />
              @endif
            </div>
          </div>

          {{-- Right: controls --}}
          <div class="flex items-center gap-2">
            {{-- Quick action button --}}
            <a href="{{ route('home') }}" target="_blank"
               class="btn btn-ghost btn-sm btn-icon hidden md:flex"
               aria-label="{{ __('View Site') }}"
               title="{{ __('View Site') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
              </svg>
            </a>

            {{-- Global search --}}
            <button type="button"
                    @click="searchOpen = true"
                    class="btn btn-ghost btn-sm btn-icon hidden md:flex"
                    aria-label="{{ __('Search') }}"
                    title="{{ __('Search (Ctrl+K)') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
              </svg>
            </button>

            {{-- Live Notifications --}}
            <livewire:notification-bell index-route="admin.notifications" />

            {{-- User menu --}}
            <div class="relative" x-data="{ open: false }">
              <button type="button"
                      @click="open = !open"
                      @click.away="open = false"
                      class="flex items-center gap-2.5 p-1.5 rounded-radius-lg
                             hover:bg-neutral-100 transition-all duration-150
                             focus:outline-none focus:ring-2 focus:ring-soft-blue-500"
                      aria-haspopup="true"
                      :aria-expanded="open">

                @php
                  $adminName = auth()->user()?->name ?? '';
                  $adminInitials = $adminName !== ''
                    ? (preg_match('/^[A-Za-z]/', $adminName) ? strtoupper(mb_substr($adminName, 0, 2)) : mb_substr($adminName, 0, 1))
                    : 'AD';
                @endphp
                <div class="avatar avatar-sm bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white shadow-sm" aria-hidden="true">
                  {{ $adminInitials }}
                </div>

                <div class="hidden lg:block text-left min-w-0 max-w-[140px]">
                  <p class="text-sm font-medium text-text-primary leading-tight truncate">
                    {{ auth()->user()->name ?? __('Admin') }}
                  </p>
                  <div class="flex items-center gap-1.5">
                    <span class="badge badge-sm badge-primary">{{ __('Admin') }}</span>
                  </div>
                </div>

                <svg class="hidden lg:block w-4 h-4 text-text-tertiary transition-transform duration-150"
                     :class="{ 'rotate-180': open }"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </button>

              {{-- User dropdown --}}
              <div x-show="open"
                   x-cloak
                   x-transition:enter="transition ease-out duration-150"
                   x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                   x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                   x-transition:leave="transition ease-in duration-100"
                   x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                   x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                   class="absolute right-0 mt-2 w-64 bg-surface rounded-radius-xl shadow-dropdown
                          border border-border py-1.5 z-50"
                   role="menu"
                   @click="open = false">

                <div class="px-4 py-3 border-b border-border">
                  <p class="text-sm font-medium text-text-primary">{{ auth()->user()->name ?? __('Admin') }}</p>
                  <p class="text-caption text-text-tertiary mt-0.5">{{ auth()->user()->email ?? '' }}</p>
                  <span class="badge badge-primary badge-sm mt-1.5">{{ __('Administrator') }}</span>
                </div>

                <div class="py-1">
                  <a href="{{ route('admin.settings') }}" wire:navigate role="menuitem"
                     class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary
                            hover:bg-neutral-50 hover:text-text-primary transition-colors duration-100">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>{{ __('Settings') }}</span>
                  </a>
                  <a href="{{ route('admin.reports') }}" wire:navigate role="menuitem"
                     class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary
                            hover:bg-neutral-50 hover:text-text-primary transition-colors duration-100">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>{{ __('Audit Log') }}</span>
                  </a>
                </div>

                <div class="border-t border-border pt-1 mt-1">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" role="menuitem"
                            class="flex items-center gap-3 w-full px-4 py-2.5 text-sm
                                   text-error-600 hover:bg-error-50 hover:text-error-700
                                   transition-colors duration-100 text-left">
                      <svg class="flex-shrink-0 w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                      </svg>
                      <span>{{ __('Logout') }}</span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </header>

      {{-- SEARCH OVERLAY --}}
      <div x-show="searchOpen"
           x-cloak
           class="fixed inset-0 z-50 flex items-start justify-center pt-24 px-4"
           x-trap.noscroll="searchOpen"
           role="dialog"
           aria-modal="true"
           aria-label="{{ __('Global Search') }}">
        <div class="fixed inset-0 bg-neutral-900/60 backdrop-blur-sm"
             @click="searchOpen = false"
             aria-hidden="true"></div>
        <div class="relative w-full max-w-xl"
             x-show="searchOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
          <form action="{{ route('admin.search') }}" method="GET" role="search">
            <div class="form-input-wrapper">
              <svg class="form-icon w-5 h-5 text-text-tertiary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
              </svg>
              <input type="search" name="q"
                     class="form-input form-input-lg !pl-12 !pr-16 !rounded-radius-xl !border-0 !shadow-xl !text-body-lg"
                     placeholder="{{ __('Search members, opinions, events...') }}"
                     autofocus
                     aria-label="{{ __('Global Search') }}">
              <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                <kbd class="kbd hidden sm:inline-flex" aria-hidden="true">ESC</kbd>
                <button type="button" @click="searchOpen = false" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('Close') }}">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                  </svg>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      {{-- PAGE CONTENT --}}
      <main id="main-content" tabindex="-1" class="flex-1">

        {{-- Mobile breadcrumb --}}
        <div class="sm:hidden px-4 pt-4 pb-0">
          @hasSection('breadcrumb')
            @yield('breadcrumb')
          @else
            <x-breadcrumb :items="[['label' => __('Admin')]]" />
          @endif
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
          <div class="px-4 sm:px-6 pt-4">
            <div class="alert alert-success animate-slide-up" role="alert">
              <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              <div class="alert-content"><div class="alert-text">{{ session('success') }}</div></div>
              <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
            </div>
          </div>
        @endif
        @if(session('error'))
          <div class="px-4 sm:px-6 pt-4">
            <div class="alert alert-error animate-slide-up" role="alert">
              <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
              <div class="alert-content"><div class="alert-text">{{ session('error') }}</div></div>
              <button class="alert-dismiss" onclick="this.closest('.alert').remove()" aria-label="{{ __('Close') }}">&times;</button>
            </div>
          </div>
        @endif

        {{-- Page header --}}
        @hasSection('page_header')
          <div class="px-4 sm:px-6 pt-5 pb-1 animate-fade-in">
            @yield('page_header')
          </div>
        @endif

        {{-- Main content --}}
        <div class="px-4 sm:px-6 pt-3 pb-8 animate-fade-in">
          @yield('content')
        </div>
      </main>

      {{-- Footer --}}
      <footer class="border-t border-border bg-white">
        <div class="px-4 sm:px-6 py-4 flex items-center justify-between">
          <p class="text-xs text-text-tertiary">
            &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
          </p>
          <div class="flex items-center gap-4 text-xs text-text-tertiary">
            <span>v{{ config('app.version', '1.0.0') }}</span>
            <span class="hidden sm:inline">{{ __('Last updated') }}: {{ now()->format('d M Y') }}</span>
          </div>
        </div>
      </footer>
    </div>
  </div>

  @stack('admin-scripts')
@endsection
