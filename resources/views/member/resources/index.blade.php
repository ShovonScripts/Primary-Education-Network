@extends('layouts.member')

@section('title', __('Resource Center'))

@section('content')
    <div class="space-y-8">
        <h1 class="text-2xl font-bold text-[var(--color-text-primary)]">{{ __('Resource Center') }}</h1>

        <div class="rounded-xl bg-[var(--color-surface)] border border-[var(--color-border)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[var(--color-border)]">
                <h2 class="font-semibold text-[var(--color-text-primary)]">{{ __('Recent Resources') }}</h2>
            </div>
            <div class="divide-y divide-[var(--color-border)]">
                @forelse ($recentResources as $resource)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-[var(--color-surface-secondary)]/50 transition-colors">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <span class="badge badge-sm shrink-0 @switch($resource->resource_type->value)
                                @case('pdf') badge-error @break
                                @case('docx') badge-info @break
                                @case('pptx') badge-warning @break
                                @case('xlsx') badge-success @break
                                @case('image') badge-primary @break
                                @case('zip') badge-neutral @break
                                @case('video') badge-secondary @break
                                @default badge-neutral
                            @endswitch">
                                {{ $resource->resource_type->label() }}
                            </span>
                            <div class="min-w-0">
                                <a href="{{ route('resources.show', $resource) }}"
                                   class="text-sm font-medium text-[var(--color-text-primary)] hover:text-[var(--color-accent)] transition-colors line-clamp-1">
                                    {{ $resource->title }}
                                </a>
                                <div class="flex items-center gap-2 mt-0.5 text-xs text-[var(--color-text-secondary)]">
                                    <span>{{ $resource->download_count }} {{ __('Download') }}</span>
                                    @if ($resource->category)
                                        <span>{{ $resource->category->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <a href="{{ route('member.resources.download', $resource) }}"
                               class="px-3 py-1.5 text-sm bg-[var(--color-accent)]/10 text-[var(--color-accent)] rounded-lg hover:bg-[var(--color-accent)]/20 transition-colors">
                                {{ __('Download') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-[var(--color-text-secondary)]">
                        {{ __('No resources') }}
                    </div>
                @endforelse
            </div>
            <div class="px-6 py-3 border-t border-[var(--color-border)]">
                <a href="{{ route('resources') }}" class="text-sm text-[var(--color-accent)] hover:underline">
                    {{ __('View All Resources') }} →
                </a>
            </div>
        </div>

        <div class="rounded-xl bg-[var(--color-surface)] border border-[var(--color-border)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[var(--color-border)]">
                <h2 class="font-semibold text-[var(--color-text-primary)]">{{ __('My Downloads') }}</h2>
            </div>
            @if ($downloads->isEmpty())
                <div class="p-6 text-center text-[var(--color-text-secondary)]">
                    <p>{{ __('You have not downloaded any resources yet.') }}</p>
                </div>
            @else
                <div class="divide-y divide-[var(--color-border)]">
                    @foreach ($downloads as $download)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('resources.show', $download->resource) }}"
                                   class="text-sm font-medium text-[var(--color-text-primary)] hover:text-[var(--color-accent)] transition-colors line-clamp-1">
                                    {{ $download->resource->title }}
                                </a>
                                <p class="text-xs text-[var(--color-text-secondary)] mt-0.5">
                                    {{ __('ডাউনলোড: :date', ['date' => $download->created_at->format('j F, Y, h:i A')]) }}
                                </p>
                            </div>
                            <span class="text-xs text-[var(--color-text-secondary)] ml-4">{{ $download->resource->resource_type->label() }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-3 border-t border-[var(--color-border)]">
                    {{ $downloads->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
