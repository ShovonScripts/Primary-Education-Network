@extends('layouts.public')

@section('title', __('অনুসন্ধান ফলাফল: :query', ['query' => $query]))
@section('meta_description', __(':query — অনুসন্ধান ফলাফল', ['query' => $query]))

@section('content')
    <section class="bg--bg-body min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text--text-primary mb-2">
                    {{ __('Search Results') }}
                </h1>
                <form action="{{ route('search') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ $query }}"
                           placeholder="{{ __('Search...') }}"
                           class="flex-1 px-4 py-2.5 rounded-lg border border--border bg--surface text--text-primary focus:ring-2 focus:ring--accent focus:border-transparent outline-none">
                    <button type="submit"
                            class="px-6 py-2.5 bg--accent text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                        {{ __('Search') }}
                    </button>
                </form>
            </div>

            <p class="text--text-secondary mb-8">
                {{ __(':query — এর জন্য :count টি ফলাফল পাওয়া গেছে', ['query' => $query, 'count' => count($opinions) + count($authors) + count($categories) + count($events) + count($resources)]) }}
            </p>

            @if ($opinions->isNotEmpty())
                <div class="mb-12">
                    <h2 class="text-xl font-semibold text--text-primary mb-4 border-b border--border pb-2">
                        {{ __('Opinion') }}
                        <span class="text-sm text--text-secondary font-normal">({{ $opinions->count() }})</span>
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($opinions as $opinion)
                            <a href="{{ route('opinions.show', $opinion) }}"
                               class="block p-4 rounded-lg bg--surface border border--border hover:border--accent transition-colors">
                                <h3 class="font-medium text--text-primary line-clamp-2">{{ $opinion->title }}</h3>
                                <div class="flex items-center gap-3 mt-2 text-sm text--text-secondary">
                                    <span>{{ $opinion->author?->name }}</span>
                                    <span>{{ $opinion->category?->name }}</span>
                                    <span>{{ $opinion->published_at?->diffForHumans() }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($authors->isNotEmpty())
                <div class="mb-12">
                    <h2 class="text-xl font-semibold text--text-primary mb-4 border-b border--border pb-2">
                        {{ __('Authors') }}
                        <span class="text-sm text--text-secondary font-normal">({{ $authors->count() }})</span>
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($authors as $author)
                            <a href="{{ route('opinions', ['author_id' => $author->id]) }}"
                               class="flex items-center gap-3 p-4 rounded-lg bg--surface border border--border hover:border--accent transition-colors">
                                <div class="w-10 h-10 rounded-full bg--accent/10 flex items-center justify-center text--accent font-bold shrink-0">
                                    {{ strtoupper(mb_substr($author->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text--text-primary">{{ $author->name }}</p>
                                    <p class="text-sm text--text-secondary">
                                        {{ __(':count টি মতামত', ['count' => $author->opinions_count]) }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($categories->isNotEmpty())
                <div class="mb-12">
                    <h2 class="text-xl font-semibold text--text-primary mb-4 border-b border--border pb-2">
                        {{ __('Category') }}
                        <span class="text-sm text--text-secondary font-normal">({{ $categories->count() }})</span>
                    </h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($categories as $category)
                            <a href="{{ route('opinions', ['category_id' => $category->id]) }}"
                               class="px-4 py-2 rounded-full bg--surface border border--border text--text-primary hover:border--accent transition-colors">
                                {{ $category->name }}
                                <span class="text-sm text--text-secondary">({{ $category->opinions_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($events->isNotEmpty())
                <div class="mb-12">
                    <h2 class="text-xl font-semibold text--text-primary mb-4 border-b border--border pb-2">
                        {{ __('Events') }}
                        <span class="text-sm text--text-secondary font-normal">({{ $events->count() }})</span>
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($events as $event)
                            <a href="{{ route('events.show', $event) }}"
                               class="block p-4 rounded-lg bg--surface border border--border hover:border--accent transition-colors">
                                <h3 class="font-medium text--text-primary line-clamp-2">{{ $event->title }}</h3>
                                <div class="flex items-center gap-3 mt-2 text-sm text--text-secondary">
                                    <span>{{ $event->start_date?->format('d M, Y') }}</span>
                                    <span>{{ $event->location }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($resources->isNotEmpty())
                <div class="mb-12">
                    <h2 class="text-xl font-semibold text--text-primary mb-4 border-b border--border pb-2">
                        {{ __('Resources') }}
                        <span class="text-sm text--text-secondary font-normal">({{ $resources->count() }})</span>
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($resources as $resource)
                            <a href="{{ route('resources.show', $resource) }}"
                               class="block p-4 rounded-lg bg--surface border border--border hover:border--accent transition-colors">
                                <h3 class="font-medium text--text-primary line-clamp-2">{{ $resource->title }}</h3>
                                <div class="flex items-center gap-3 mt-2 text-sm text--text-secondary">
                                    <span>{{ $resource->resource_type?->label() }}</span>
                                    @if ($resource->category)
                                        <span>{{ $resource->category->name }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($opinions->isEmpty() && $authors->isEmpty() && $categories->isEmpty() && $events->isEmpty() && $resources->isEmpty())
                <div class="text-center py-16">
                    <div class="text-6xl mb-4 text--text-secondary">🔍</div>
                    <h2 class="text-xl font-semibold text--text-primary mb-2">
                        {{ __('No results found') }}
                    </h2>
                    <p class="text--text-secondary">
                        {{ __('No results match your search. Please try different keywords.') }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
