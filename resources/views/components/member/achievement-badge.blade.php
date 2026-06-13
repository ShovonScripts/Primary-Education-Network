@props([
    'icon' => '',
    'title' => '',
    'description' => '',
    'earned' => true,
    'date' => null,
    'locked' => false,
])

@php
    $containerClass = $earned && !$locked
        ? 'bg-gold-50 border-gold-200'
        : 'bg-neutral-50 border-neutral-200 opacity-60';
    $iconClass = $earned && !$locked
        ? 'bg-gold-100 text-accent'
        : 'bg-neutral-200 text-text-tertiary';
    $statusIcon = $earned && !$locked
        ? '<svg class="w-3.5 h-3.5 text-success-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>'
        : '<svg class="w-3.5 h-3.5 text-text-tertiary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
@endphp

<div class="rounded-xl border {{ $containerClass }} p-4 transition-all duration-200 hover:scale-[1.02]">
  <div class="flex items-start gap-3.5">
    <div class="w-11 h-11 rounded-full {{ $iconClass }} flex items-center justify-center shrink-0">
      @if($icon)
        <span class="w-5 h-5" aria-hidden="true">{!! $icon !!}</span>
      @else
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
      @endif
    </div>
    <div class="flex-1 min-w-0">
      <div class="flex items-center gap-2">
        <h4 class="text-sm font-semibold text-text-primary">{{ $title }}</h4>
        <span class="shrink-0">{!! $statusIcon !!}</span>
      </div>
      <p class="text-xs text-text-tertiary mt-0.5 leading-relaxed">{{ $description }}</p>
      @if($date)
        <p class="text-micro text-text-tertiary mt-1.5 font-medium">{{ $date }}</p>
      @endif
    </div>
  </div>
</div>
