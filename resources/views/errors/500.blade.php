<x-error-page code="500" title="{{ __('Internal Server Error') }}">
    <x-slot name="icon">
        <svg class="w-12 h-12 text-error-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/>
        </svg>
    </x-slot>
    <x-slot name="description">
        {{ __('There is a server issue. We are working to resolve it quickly.') }} {{ __('Please try again later.') }}
    </x-slot>
    <x-slot name="actions">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            {{ __('Back to Home') }}
        </a>
        <a href="mailto:info@pen.gov.bd" class="btn btn-secondary btn-lg">
            {{ __('Report') }}
        </a>
    </x-slot>
</x-error-page>