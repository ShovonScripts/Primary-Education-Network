<x-error-page code="429" title="{{ __('Too Many Requests') }}">
    <x-slot name="icon">
        <svg class="w-12 h-12 text-warning-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
    </x-slot>
    <x-slot name="description">
        {{ __('You have sent too many requests. Please try again later.') }}
    </x-slot>
    <x-slot name="actions">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            {{ __('Back to Home') }}
        </a>
    </x-slot>
</x-error-page>