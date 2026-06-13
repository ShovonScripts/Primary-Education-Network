@props([
    'icon' => null,
    'title' => '',
    'description' => '',
    'action' => null,
    'compact' => false,
])

<div class="flex flex-col items-center justify-center text-center {{ $compact ? 'p-6' : 'py-12 px-6' }}">
    {{-- Icon --}}
    <div class="{{ $compact ? 'w-12 h-12' : 'w-16 h-16' }} rounded-full bg-surface-secondary flex items-center justify-center text-text-tertiary mb-4">
        @if(isset($icon))
            <x-icon :name="$icon" :size="$compact ? 'md' : 'xl'" />
        @else
            <svg class="{{ $compact ? 'w-6 h-6' : 'w-8 h-8' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4m0 4h.01"/>
            </svg>
        @endif
    </div>

    {{-- Title --}}
    <h3 class="text-heading font-semibold text-text-primary">{{ $title ?: __('No information available') }}</h3>

    {{-- Description --}}
    @if($description)
        <p class="text-body text-text-secondary mt-2 max-w-sm">{{ $description }}</p>
    @endif

    {{-- Action --}}
    @if(isset($action))
        <div class="mt-6">{{ $action }}</div>
    @endif

    {{-- Slot --}}
    {{ $slot ?? '' }}
</div>