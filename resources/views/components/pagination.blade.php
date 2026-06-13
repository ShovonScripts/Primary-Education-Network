@props([
    'paginator' => null,
    'simple' => false,
])

@if($paginator && $paginator->hasPages())
    <nav class="flex items-center justify-between px-4 py-3" role="navigation" aria-label="{{ __('Page navigation') }}">
        {{-- Mobile: Previous / Next only --}}
        <div class="flex justify-between flex-1 sm:hidden">
            @if($paginator->onFirstPage())
                <span class="opacity-50 cursor-not-allowed inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-[var(--color-text-secondary)]">
                    <x-icon name="chevron-left" size="sm" />
                    {{ __('Previous') }}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-surface-secondary)] rounded-lg transition-colors">
                    <x-icon name="chevron-left" size="sm" />
                    {{ __('Previous') }}
                </a>
            @endif

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-surface-secondary)] rounded-lg transition-colors">
                    {{ __('Next') }}
                    <x-icon name="chevron-right" size="sm" />
                </a>
            @else
                <span class="opacity-50 cursor-not-allowed inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-[var(--color-text-secondary)]">
                    {{ __('Next') }}
                    <x-icon name="chevron-right" size="sm" />
                </span>
            @endif
        </div>

        {{-- Desktop: Full pagination --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-[var(--color-text-secondary)]">
                    @php
                        $from = $paginator->firstItem();
                        $to = $paginator->lastItem();
                        $total = $paginator->total();
                    @endphp
                    @if($from)
                        {{ __('Showing :from to :to of :total results', ['from' => $from, 'to' => $to, 'total' => $total]) }}
                    @else
                        {{ __('মোট :total টি', ['total' => $total]) }}
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-1">
                {{-- Previous --}}
                <div class="mr-2">
                    @if($paginator->onFirstPage())
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg opacity-50 cursor-not-allowed text-[var(--color-text-secondary)]" aria-disabled="true">
                            <x-icon name="chevron-left" size="sm" />
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-[var(--color-text-secondary)] hover:bg-[var(--color-surface-secondary)] hover:text-[var(--color-text-primary)] transition-colors" aria-label="{{ __('Previous page') }}">
                            <x-icon name="chevron-left" size="sm" />
                        </a>
                    @endif
                </div>

                {{-- Page numbers --}}
                @if(!$simple)
                    @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                        @if($page == $paginator->currentPage())
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[var(--color-primary)] text-white text-sm font-medium" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-[var(--color-text-secondary)] hover:bg-[var(--color-surface-secondary)] hover:text-[var(--color-text-primary)] text-sm transition-colors" aria-label="{{ __('পৃষ্ঠা :page', ['page' => $page]) }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif

                {{-- Next --}}
                <div class="ml-2">
                    @if($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-[var(--color-text-secondary)] hover:bg-[var(--color-surface-secondary)] hover:text-[var(--color-text-primary)] transition-colors" aria-label="{{ __('Next page') }}">
                            <x-icon name="chevron-right" size="sm" />
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg opacity-50 cursor-not-allowed text-[var(--color-text-secondary)]" aria-disabled="true">
                            <x-icon name="chevron-right" size="sm" />
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </nav>
@endif