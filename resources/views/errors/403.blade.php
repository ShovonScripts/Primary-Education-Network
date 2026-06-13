<x-error-page code="403" title="{{ __('Unauthorized Access') }}">
    <x-slot name="icon">
        <svg class="w-12 h-12 text-error-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
    </x-slot>
    <x-slot name="description">
        {{ __('You do not have permission to view this page.') }}
    </x-slot>
    <x-slot name="actions">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            {{ __('Back to Home') }}
        </a>
    </x-slot>
</x-error-page>