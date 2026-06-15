@extends('layouts.public')

@section('title', __('অনুসন্ধান ফলাফল: :query', ['query' => $query]))
@section('meta_description', __(':query — অনুসন্ধান ফলাফল', ['query' => $query]))

@section('content')
@php
  $pageSetting = $pageSetting ?? null;
  $sections = $pageSetting?->sections ?? [];
  $secVis = fn($key) => ($sections[$key]['visible'] ?? true);
  $secTitle = fn($key, $default) => $sections[$key]['title'] ?? $default;
@endphp

@if($secVis('hero'))
{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight max-w-4xl">
      {{ $pageSetting?->hero_title ?? __('অনুসন্ধান ফলাফল') }}
    </h1>
    <p class="mt-4 text-lg text-white/60 max-w-2xl">
      {{ $pageSetting?->hero_description ?? __('আপনার কাঙ্ক্ষিত বিষয় খুঁজুন — মতামত, ইভেন্ট, রিসোর্স, শিক্ষক ও আরও অনেক কিছু।') }}
    </p>
    <div class="mt-8 max-w-2xl">
      <form action="{{ route('search') }}" method="GET" role="search">
        <div class="flex gap-2">
          <input type="text" name="q" value="{{ $query }}"
                 placeholder="{{ __('Search...') }}"
                 class="flex-1 px-4 py-3 rounded-radius-xl border-0 bg-white/10 text-white placeholder:text-white/40 focus:ring-2 focus:ring-gold-400 outline-none text-body-lg">
          <button type="submit"
                  class="btn btn-gold btn-lg whitespace-nowrap">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <span>{{ __('Search') }}</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</section>
@endif

<section class="py-16 md:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    @php
      $totalResults = collect([
        'opinions' => $opinions->count(),
        'events' => $events->count(),
        'resources' => $resources->count(),
        'authors' => $authors->count(),
        'categories' => $categories->count(),
        'teachers' => $teachers->count(),
        'partners' => $partners->count(),
      ])->sum();
    @endphp

    <p class="text-body text-text-secondary mb-10">
      {{ __(':query — এর জন্য :count টি ফলাফল পাওয়া গেছে', ['query' => $query, 'count' => $totalResults]) }}
    </p>

    {{-- ============================================================
         OPINIONS
         ============================================================ --}}
    @if($secVis('opinions') && $opinions->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        {{ $secTitle('opinions', __('মতামত')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $opinions->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($opinions as $opinion)
          <a href="{{ route('opinions.show', $opinion) }}"
             class="card card-bordered card-interactive p-5 no-underline hover:no-underline">
            <h3 class="font-semibold text-text-primary line-clamp-2">{{ $opinion->title }}</h3>
            <div class="flex items-center gap-3 mt-3 text-sm text-text-tertiary">
              <span>{{ $opinion->author?->name }}</span>
              @if($opinion->category)<span class="w-1 h-1 rounded-full bg-neutral-300"></span><span>{{ $opinion->category->name }}</span>@endif
              <span class="w-1 h-1 rounded-full bg-neutral-300"></span>
              <span>{{ $opinion->published_at?->diffForHumans() }}</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         EVENTS
         ============================================================ --}}
    @if($secVis('events') && $events->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        {{ $secTitle('events', __('ইভেন্ট')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $events->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($events as $event)
          <a href="{{ route('events.show', $event) }}"
             class="card card-bordered card-interactive p-5 no-underline hover:no-underline">
            <h3 class="font-semibold text-text-primary line-clamp-2">{{ $event->title }}</h3>
            <div class="flex items-center gap-3 mt-3 text-sm text-text-tertiary">
              <span>{{ $event->start_date?->format('d M, Y') }}</span>
              @if($event->location)<span class="w-1 h-1 rounded-full bg-neutral-300"></span><span>{{ $event->location }}</span>@endif
            </div>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         RESOURCES
         ============================================================ --}}
    @if($secVis('resources') && $resources->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        {{ $secTitle('resources', __('রিসোর্স')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $resources->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($resources as $resource)
          <a href="{{ route('resources.show', $resource) }}"
             class="card card-bordered card-interactive p-5 no-underline hover:no-underline">
            <h3 class="font-semibold text-text-primary line-clamp-2">{{ $resource->title }}</h3>
            <div class="flex items-center gap-3 mt-3 text-sm text-text-tertiary">
              @if($resource->resource_type)<span>{{ $resource->resource_type?->label() }}</span>@endif
              @if($resource->category)<span class="w-1 h-1 rounded-full bg-neutral-300"></span><span>{{ $resource->category->name }}</span>@endif
            </div>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         AUTHORS
         ============================================================ --}}
    @if($secVis('authors') && $authors->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        {{ $secTitle('authors', __('লেখক')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $authors->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($authors as $author)
          <a href="{{ route('opinions', ['author_id' => $author->id]) }}"
             class="card card-bordered card-interactive p-4 no-underline hover:no-underline flex items-center gap-4">
            <div class="w-11 h-11 rounded-radius-full bg-deep-green-100 text-deep-green-600 flex items-center justify-center text-sm font-bold shrink-0">
              {{ strtoupper(mb_substr($author->name, 0, 1)) }}
            </div>
            <div>
              <p class="font-medium text-text-primary">{{ $author->name }}</p>
              <p class="text-sm text-text-tertiary">{{ __(':count টি মতামত', ['count' => $author->opinions_count]) }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         CATEGORIES
         ============================================================ --}}
    @if($secVis('categories') && $categories->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        {{ $secTitle('categories', __('বিভাগ')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $categories->count() }})</span>
      </h2>
      <div class="flex flex-wrap gap-3">
        @foreach ($categories as $category)
          <a href="{{ route('opinions', ['category_id' => $category->id]) }}"
             class="px-4 py-2.5 rounded-radius-full bg-surface-secondary border border-border text-text-primary hover:border-deep-green-300 hover:bg-deep-green-50 transition-colors no-underline hover:no-underline text-sm font-medium">
            {{ $category->name }}
            <span class="text-text-tertiary ml-1">({{ $category->opinions_count }})</span>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         TEACHERS / MEMBERS
         ============================================================ --}}
    @if($secVis('teachers') && $teachers->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        {{ $secTitle('teachers', __('শিক্ষক')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $teachers->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($teachers as $teacher)
          <div class="card card-bordered p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-radius-full bg-soft-blue-100 text-soft-blue-600 flex items-center justify-center text-sm font-bold shrink-0">
              {{ strtoupper(mb_substr($teacher->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
              <p class="font-medium text-text-primary truncate">{{ $teacher->name }}</p>
              @if($teacher->school)
              <p class="text-sm text-text-tertiary truncate">{{ $teacher->school }}</p>
              @endif
              @if($teacher->designation)
              <p class="text-xs text-text-tertiary">{{ $teacher->designation }}</p>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         PARTNERS
         ============================================================ --}}
    @if($secVis('partners') && $partners->isNotEmpty())
    <div class="mb-12">
      <h2 class="text-heading-md font-bold text-text-primary mb-6 border-b border-border pb-3 flex items-center gap-3">
        <svg class="w-6 h-6 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        {{ $secTitle('partners', __('অংশীদার')) }}
        <span class="text-sm font-normal text-text-tertiary">({{ $partners->count() }})</span>
      </h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($partners as $partner)
          <a href="{{ $partner->url ?: '#' }}" target="_blank" rel="noopener noreferrer"
             class="card card-bordered card-interactive p-4 no-underline hover:no-underline flex items-center gap-4">
            @if($partner->logo)
              <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="h-10 w-auto object-contain">
            @else
              <div class="w-10 h-10 rounded-radius-lg bg-deep-green-50 text-deep-green-600 flex items-center justify-center text-sm font-bold">
                {{ strtoupper(mb_substr($partner->name, 0, 1)) }}
              </div>
            @endif
            <span class="font-medium text-text-primary">{{ $partner->name }}</span>
          </a>
        @endforeach
      </div>
    </div>
    @endif

    {{-- ============================================================
         NO RESULTS
         ============================================================ --}}
    @if($totalResults === 0)
    <div class="text-center py-16">
      <div class="w-20 h-20 rounded-radius-2xl bg-neutral-100 flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-text-tertiary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </div>
      <h2 class="text-heading-md font-bold text-text-primary mb-2">{{ __('No results found') }}</h2>
      <p class="text-body text-text-secondary max-w-md mx-auto">{{ __('No results match your search. Please try different keywords.') }}</p>
    </div>
    @endif

  </div>
</section>
@endsection
