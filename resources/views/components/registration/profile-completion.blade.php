@props([
    'percentage' => 0,
    'title' => 'প্রোফাইল সম্পূর্ণতা',
    'size' => 'md', // sm | md | lg
])

@php
    $radius = match($size) {
        'sm' => 32,
        'lg' => 60,
        default => 46,
    };
    $strokeWidth = match($size) {
        'sm' => 4,
        'lg' => 8,
        default => 6,
    };
    $circumference = 2 * pi() * $radius;
    $offset = $circumference * (1 - min($percentage, 100) / 100);
    $dimension = ($radius + $strokeWidth) * 2;
    $center = $radius + $strokeWidth;
    $ringColor = $percentage >= 60 ? 'stroke-success-500' : 'stroke-accent';
    $textColor = $percentage >= 100 ? 'text-success-600' : ($percentage >= 60 ? 'text-primary' : 'text-accent');
    $containerClass = match($size) {
        'sm' => 'w-40',
        'lg' => 'w-64',
        default => 'w-48',
    };
@endphp

<div class="{{ $containerClass }}" role="progressbar" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
  <div class="text-center">
    {{-- Circular ring --}}
    <div class="relative inline-flex items-center justify-center">
      <svg width="{{ $dimension }}" height="{{ $dimension }}" class="-rotate-90">
        {{-- Background ring --}}
        <circle
          cx="{{ $center }}" cy="{{ $center }}" r="{{ $radius }}"
          fill="none"
          stroke="currentColor"
          stroke-width="{{ $strokeWidth }}"
          class="text-neutral-200"
        />
        {{-- Progress ring --}}
        <circle
          cx="{{ $center }}" cy="{{ $center }}" r="{{ $radius }}"
          fill="none"
          stroke-linecap="round"
          stroke-width="{{ $strokeWidth }}"
          stroke-dasharray="{{ $circumference }}"
          stroke-dashoffset="{{ $offset }}"
          class="{{ $ringColor }} transition-all duration-700 ease-out"
        />
      </svg>
      {{-- Center text --}}
      <span class="absolute inset-0 flex items-center justify-center">
        <span class="font-bold font-display {{ $textColor }} {{ $size === 'sm' ? 'text-lg' : ($size === 'lg' ? 'text-3xl' : 'text-2xl') }}">
          {{ min($percentage, 100) }}%
        </span>
      </span>
    </div>

    {{-- Label --}}
    <p class="font-semibold text-text-primary mt-3 {{ $size === 'sm' ? 'text-sm' : 'text-base' }}">{{ $title }}</p>

    {{-- Breakdown --}}
    @if(isset($breakdown))
      <ul class="mt-3 space-y-1.5 text-left">
        {{ $breakdown }}
      </ul>
    @endif
  </div>
</div>
