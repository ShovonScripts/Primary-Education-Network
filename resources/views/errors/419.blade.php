<x-error-page code="419" title="{{ __('Session Expired') }}">
    <x-slot name="icon">
        <svg class="w-12 h-12 text-warning-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>
        </svg>
    </x-slot>
    <x-slot name="description">
        {{ __('Please refresh the page and try again.') }}
    </x-slot>
    <x-slot name="actions">
        <a href="{{ url()->current() }}" class="btn btn-primary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
            {{ __('Refresh Page') }}
        </a>
    </x-slot>
</x-error-page>