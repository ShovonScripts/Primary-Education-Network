@props([
    'open' => false,
    'id' => 'mobile-menu',
])

<div x-data="{}"
     x-cloak
     id="{{ $id }}"
     role="dialog"
     aria-modal="true"
     aria-label="{{ __('Mobile menu') }}"
     class="fixed inset-0 z-50 lg:hidden"
     x-show="$store.mobile.open"
     x-trap.noscroll="$store.mobile.open"
     @keydown.escape.window="$store.mobile.open = false">

  {{-- Backdrop --}}
  <div class="fixed inset-0 bg-neutral-900/60 backdrop-blur-md"
       x-show="$store.mobile.open"
       x-transition.opacity.duration.300ms
       @click="$store.mobile.open = false"
       aria-hidden="true"></div>

  {{-- Drawer panel --}}
  <div class="fixed inset-y-0 right-0 w-full max-w-sm bg-surface shadow-2xl
              flex flex-col overflow-y-auto"
       x-show="$store.mobile.open"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="translate-x-full">

    {{-- Decorative gradient bar --}}
    <div class="h-1 bg-gradient-to-r from-deep-green-500 via-deep-green-400 to-gold-500 flex-shrink-0"></div>

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 pt-5 pb-3">
      <x-site-logo size="sm" settingKey="logo_path" />
      <button type="button" @click="$store.mobile.open = false"
              class="w-9 h-9 rounded-radius-full flex items-center justify-center
                     text-text-tertiary hover:bg-neutral-100 hover:text-text-primary
                     transition-all duration-150"
              aria-label="{{ __('Close menu') }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>
    </div>

    {{-- Top section (user info, search, etc.) --}}
    @isset($top)
      <div class="px-5 pb-4">
        {{ $top }}
      </div>
    @endisset

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-1 space-y-0.5" aria-label="{{ __('Mobile Navigation') }}">
      {{ $slot }}
    </nav>

    {{-- Footer --}}
    @if(($footer ?? false) && trim((string) $footer))
      <div class="px-5 py-4 border-t border-border space-y-3 bg-neutral-50/50">
        {{ $footer }}
      </div>
    @endif
  </div>
</div>
