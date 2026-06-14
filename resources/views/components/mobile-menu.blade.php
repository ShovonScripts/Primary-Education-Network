@props([
    'open' => false,
    'id' => 'mobile-menu',
])

<div x-data="{ open: @json($open) }"
     x-cloak
     id="{{ $id }}"
     role="dialog"
     aria-modal="true"
     aria-label="{{ __('Mobile menu') }}"
     class="fixed inset-0 z-50 lg:hidden"
     x-show="open"
     x-trap.noscroll="open"
     @keydown.escape.window="open = false">

  {{-- Backdrop --}}
  <div class="fixed inset-0 bg-neutral-900/50 backdrop-blur-sm"
       x-show="open"
       x-transition.opacity.duration.200ms
       @click="open = false"
       aria-hidden="true"></div>

  {{-- Drawer panel --}}
  <div class="fixed inset-y-0 left-0 w-full max-w-sm bg-surface shadow-xl
              flex flex-col overflow-y-auto"
       x-show="open"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-border">
      <x-site-logo size="sm" settingKey="logo_path" />
      <button type="button" @click="open = false"
              class="btn btn-ghost btn-sm btn-icon"
              aria-label="{{ __('Close menu') }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-4 space-y-1" aria-label="{{ __('Mobile Navigation') }}">
      {{ $slot }}
    </nav>

    {{-- Footer --}}
    <div class="px-5 py-4 border-t border-border space-y-3">
      {{ $footer ?? '' }}
    </div>
  </div>
</div>
