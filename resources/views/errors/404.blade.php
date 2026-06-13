<x-error-page code="404" title="{{ __('Page not found') }}">
    <x-slot name="icon">
        <svg class="w-12 h-12 text-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
        </svg>
    </x-slot>
    <x-slot name="description">
        {{ __('The page you are looking for does not exist or has been moved.') }}
    </x-slot>
    <x-slot name="actions">
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            {{ __('Back to Home') }}
        </a>
        <a href="{{ route('opinions') }}" class="btn btn-secondary btn-lg">
            {{ __('View Opinions') }}
        </a>
    </x-slot>
</x-error-page>