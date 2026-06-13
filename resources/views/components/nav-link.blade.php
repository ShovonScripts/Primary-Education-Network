@props([
    'href' => '#',
    'active' => false,
    'icon' => null,
    'badge' => null,
    'external' => false,
    'variant' => 'public', // public | sidebar
    'children' => null,
])

@php
    $isActive = $active;
    $baseClasses = 'inline-flex items-center gap-2 font-medium transition-all duration-150 no-underline hover:no-underline';

    $publicClasses = $isActive
        ? 'text-deep-green-600 border-b-2 border-deep-green-500'
        : 'text-text-secondary border-b-2 border-transparent hover:text-deep-green-600 hover:border-deep-green-200';

    $sidebarClasses = $isActive
        ? 'bg-deep-green-50 text-deep-green-700 font-semibold border-l-2 border-deep-green-500'
        : 'text-text-secondary hover:bg-neutral-100 hover:text-text-primary border-l-2 border-transparent';

    $classes = $variant === 'sidebar'
        ? "$baseClasses $sidebarClasses px-4 py-2.5 rounded-r-radius-lg w-full text-sm"
        : "$baseClasses $publicClasses px-1 py-4 text-sm";
@endphp

@if($children)
  <div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" class="relative">
    <button type="button"
            @click.prevent="open = !open"
            aria-expanded="false"
            :aria-expanded="open.toString()"
            class="{{ $classes }} w-full text-left cursor-pointer">
      @if($icon)<span class="flex-shrink-0 w-5 h-5" aria-hidden="true">{!! $icon !!}</span>@endif
      <span class="flex-1">{{ $slot }}</span>
      <svg class="w-4 h-4 transition-transform duration-200"
           :class="{ 'rotate-180': open }"
           viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="6 9 12 15 18 9" />
      </svg>
    </button>
    <div x-show="open"
         x-collapse.duration.200ms
         class="overflow-hidden">
      <div class="py-1 {{ $variant === 'sidebar' ? 'pl-10' : '' }}">
        {{ $children }}
      </div>
    </div>
  </div>
@else
  <a href="{{ $href }}"
     {{ $external ? 'target="_blank" rel="noopener noreferrer"' : '' }}
     aria-current="{{ $isActive ? 'page' : 'false' }}"
     class="{{ $classes }} {{ $variant === 'public' ? 'py-4' : '' }}">
    @if($icon)<span class="flex-shrink-0 w-5 h-5" aria-hidden="true">{!! $icon !!}</span>@endif
    <span class="flex-1">{{ $slot }}</span>
    @if($badge)
      <span class="badge badge-sm {{ $isActive ? 'badge-primary' : 'badge-neutral' }}">{{ $badge }}</span>
    @endif
    @if($external)
      <svg class="w-3.5 h-3.5 flex-shrink-0 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
        <polyline points="15 3 21 3 21 9" />
        <line x1="10" y1="14" x2="21" y2="3" />
      </svg>
    @endif
  </a>
@endif
