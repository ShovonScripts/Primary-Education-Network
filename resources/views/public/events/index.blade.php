@extends('layouts.public')

@section('title', __('ইভেন্ট | প্রাথমিক শিক্ষা নেটওয়ার্ক'))
@section('meta_description', __('প্রাথমিক শিক্ষা নেটওয়ার্কের ইভেন্ট সমূহ। ওয়ার্কশপ, সেমিনার, মিটিং ও অন্যান্য ইভেন্টে অংশগ্রহণ করুন।'))
@section('og_type', 'website')

@section('content')
  {{-- ============================================================
       HERO
       ============================================================ --}}
  <section class="bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight max-w-4xl">
        {{ __('ইভেন্ট সমূহ') }}
      </h1>
      <p class="mt-4 text-lg text-white/60 max-w-2xl">
        {{ __('প্রাথমিক শিক্ষা নেটওয়ার্কের সকল ইভেন্ট, ওয়ার্কশপ ও সেমিনার — জ্ঞান বিনিময়, পেশাগত উন্নয়ন ও কমিউনিটি মেলবন্ধনের জন্য।') }}
      </p>
      <div class="mt-8">
        <a href="#events" class="btn btn-gold btn-lg">
          {{ __('আগামী ইভেন্ট দেখুন') }}
        </a>
      </div>
    </div>
  </section>

  {{-- ============================================================
       FEATURED EVENTS
       ============================================================ --}}
  @if ($featured->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
      <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($featured as $event)
          <a href="{{ route('events.show', $event) }}"
             class="group block p-5 rounded-radius-xl bg-surface border border-border hover:border-deep-green-300 transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5 no-underline hover:no-underline">
            <div class="flex items-center gap-2 mb-3">
              <span class="badge badge-sm {{ $event->event_type === 'online' ? 'badge-info' : 'badge-success' }}">
                {{ $event->event_type === 'online' ? __('অনলাইন') : __('শারীরিক') }}
              </span>
              <span class="text-caption text-text-tertiary">{{ $event->start_date->format('j F, Y') }}</span>
            </div>
            <h3 class="text-heading-sm font-bold !font-family-display text-text-primary group-hover:text-deep-green-600 transition-colors line-clamp-2 mb-2">{{ $event->title }}</h3>
            <p class="text-body-sm text-text-secondary line-clamp-2 mb-3">{{ strip_tags(Str::limit($event->description, 100)) }}</p>
            <div class="flex items-center gap-3 text-caption text-text-tertiary">
              <span class="inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $event->location }}
              </span>
              <span class="inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $event->registrations_count }}/{{ $event->capacity ?? __('আনলিমিটেড') }}
              </span>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============================================================
       EVENTS GRID
       ============================================================ --}}
  <section id="events" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    {{-- Filter tabs --}}
    <div class="flex flex-wrap items-center gap-3 mb-8 pb-4 border-b border-border">
      <a href="{{ route('events', ['tab' => 'upcoming']) }}"
         class="px-4 py-2 rounded-radius-lg text-sm font-medium transition-all duration-200 no-underline hover:no-underline
                {{ $tab === 'upcoming' ? 'bg-deep-green-600 text-white shadow-sm' : 'bg-surface border border-border text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
        {{ __('আগামী ইভেন্ট') }}
      </a>
      <a href="{{ route('events', ['tab' => 'past']) }}"
         class="px-4 py-2 rounded-radius-lg text-sm font-medium transition-all duration-200 no-underline hover:no-underline
                {{ $tab === 'past' ? 'bg-deep-green-600 text-white shadow-sm' : 'bg-surface border border-border text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
        {{ __('পুরোনো ইভেন্ট') }}
      </a>
    </div>

    @if ($events->isEmpty())
      <div class="text-center py-16">
        <div class="w-16 h-16 mx-auto rounded-radius-2xl bg-surface-secondary flex items-center justify-center text-text-tertiary mb-4">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <p class="text-body text-text-tertiary">{{ $tab === 'past' ? __('কোনো পুরোনো ইভেন্ট নেই') : __('কোনো আগামী ইভেন্ট নেই') }}</p>
        <p class="text-caption text-text-secondary mt-1">{{ __('শীঘ্রই নতুন ইভেন্ট যুক্ত হবে।') }}</p>
      </div>
    @else
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($events as $event)
          <a href="{{ route('events.show', $event) }}"
             class="group block bg-surface rounded-radius-2xl border border-border hover:border-deep-green-300 transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5 overflow-hidden no-underline hover:no-underline">
            @if ($event->banner)
              <div class="aspect-[16/9] overflow-hidden">
                <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->title }}"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
              </div>
            @else
              <div class="aspect-[16/9] bg-gradient-to-br from-deep-green-50 to-deep-green-100 flex items-center justify-center">
                <svg class="w-12 h-12 text-deep-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              </div>
            @endif
            <div class="p-5">
              <div class="flex items-center gap-2 mb-3">
                <span class="badge badge-sm {{ $event->event_type === 'online' ? 'badge-info' : 'badge-success' }}">
                  {{ $event->event_type === 'online' ? __('অনলাইন') : __('শারীরিক') }}
                </span>
                <span class="text-caption text-text-tertiary flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  {{ $event->start_date->format('j F, Y') }}
                </span>
              </div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary group-hover:text-deep-green-600 transition-colors line-clamp-2 mb-2">{{ $event->title }}</h3>
              <p class="text-body-sm text-text-secondary line-clamp-2 mb-4">{{ strip_tags(Str::limit($event->description, 120)) }}</p>
              <div class="flex items-center gap-4 text-caption text-text-tertiary">
                <span class="inline-flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  {{ $event->location }}
                </span>
                <span class="inline-flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  {{ $event->registrations_count }}/{{ $event->capacity ?? __('আনলিমিটেড') }}
                </span>
              </div>
            </div>
          </a>
        @endforeach
      </div>

      <div class="mt-10">
        {{ $events->onEachSide(1)->links() }}
      </div>
    @endif
  </section>
@endsection
