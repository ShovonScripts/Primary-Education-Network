@props([
    'href' => '#',
    'active' => false,
    'label' => '',
])

@php
$classes = $active
    ? 'bg-[var(--color-accent)] text-white font-medium px-4 py-2 rounded-lg text-sm transition-colors inline-flex items-center'
    : 'bg-[var(--color-surface)] text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-surface-secondary)] px-4 py-2 rounded-lg text-sm transition-colors inline-flex items-center border border-[var(--color-border)]';
@endphp

<a href="{{ $href }}" class="{{ $classes }}" @if($active) aria-current="page" @endif>
    {{ $label }}
</a>