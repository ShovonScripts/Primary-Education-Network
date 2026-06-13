@props([
    'items' => [],
    'home' => null,
    'dir' => 'ltr',
])

@php
    // Determine home URL
    $homeUrl = $home ?? url('/');
    $homeLabel = __('Home');
@endphp

<nav aria-label="{{ __('Breadcrumb Navigation') }}" class="breadcrumb-wrapper">
  <ol class="flex flex-wrap items-center gap-1.5 text-sm text-text-tertiary">
    {{-- Home --}}
    <li class="flex items-center gap-1.5">
      <a href="{{ $homeUrl }}"
         class="inline-flex items-center gap-1 text-text-tertiary hover:text-deep-green-600 transition-colors no-underline hover:no-underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
          <polyline points="9 22 9 12 15 12 15 22" />
        </svg>
        <span class="sr-only">{{ $homeLabel }}</span>
      </a>
    </li>

    {{-- Items --}}
    @foreach($items as $index => $item)
      @php
        $isLast = $loop->last;
        $label = $item['label'] ?? $item;
        $url = $item['url'] ?? null;
      @endphp

      <li class="flex items-center gap-1.5">
        {{-- Chevron --}}
        <svg class="w-3.5 h-3.5 text-text-tertiary/50 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          @if($dir === 'rtl')
            <polyline points="15 18 9 12 15 6" />
          @else
            <polyline points="9 18 15 12 9 6" />
          @endif
        </svg>

        @if($isLast || !$url)
          <span class="font-medium text-text-primary"
                {{ $isLast ? 'aria-current="page"' : '' }}>
            {{ $label }}
          </span>
        @else
          <a href="{{ $url }}"
             class="text-text-tertiary hover:text-deep-green-600 transition-colors no-underline hover:no-underline">
            {{ $label }}
          </a>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
