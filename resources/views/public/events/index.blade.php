@extends('layouts.public')

@section('title', __('ইভেন্ট | প্রাথমিক শিক্ষা নেটওয়ার্ক'))
@section('meta_description', __('প্রাথমিক শিক্ষা নেটওয়ার্কের ইভেন্ট সমূহ। ওয়ার্কশপ, সেমিনার, মিটিং ও অন্যান্য ইভেন্টে অংশগ্রহণ করুন।'))
@section('og_type', 'website')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white">
        <div class="absolute inset-0 opacity-[0.07] bg-hero-pattern"
             aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
            <div class="relative">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">{{ __('ইভেন্ট সমূহ') }}</h1>
                <p class="text-lg text-white/80 max-w-2xl">{{ __('প্রাথমিক শিক্ষা নেটওয়ার্কের সকল ইভেন্ট, ওয়ার্কশপ ও সেমিনার') }}</p>
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($featured as $event)
                    <a href="{{ route('events.show', $event) }}"
                       class="block p-5 rounded-xl bg-surface border border-border hover:border-accent transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
                        <div class="flex items-center gap-2 mb-3">
                            <x-status-badge :status="$event->event_type === 'online' ? 'online' : 'offline'" size="sm" />
                            @if ($event->is_featured)
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-accent/10 text-accent">
                                    {{ __('Featured') }}
                                </span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-text-primary line-clamp-2 mb-2">{{ $event->title }}</h3>
                        <div class="space-y-1.5 text-sm text-text-secondary">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $event->start_date->format('j F, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $event->location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $event->registrations_count }}/{{ $event->capacity ?? __('আনলিমিটেড') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-wrap items-center gap-4 mb-8 border-b border-border pb-4">
            <x-filter-pill href="{{ route('events', ['tab' => 'upcoming']) }}" :active="$tab === 'upcoming'" label="{{ __('আগামী ইভেন্ট') }}" />
            <x-filter-pill href="{{ route('events', ['tab' => 'past']) }}" :active="$tab === 'past'" label="{{ __('পুরোনো ইভেন্ট') }}" />
        </div>

        @if ($events->isEmpty())
            <x-empty-state icon="calendar" title="{{ $tab === 'past' ? __('No Past Events') : __('No Upcoming Events') }}" description="{{ $tab === 'past' ? __('শীঘ্রই পুরোনো ইভেন্ট যুক্ত হবে।') : __('শীঘ্রই নতুন ইভেন্ট যুক্ত হবে।') }}" />
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    <a href="{{ route('events.show', $event) }}"
                                               class="block p-6 rounded-xl bg-surface border border-border hover:border-accent transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
                        @if ($event->banner)
                            <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->title }}"
                                 class="w-full h-40 object-cover rounded-lg mb-4">
                        @endif
                        <div class="flex items-center gap-2 mb-3">
                            <x-status-badge :status="$event->event_type === 'online' ? 'online' : 'offline'" size="sm" />
                            <span class="text-xs text-text-secondary">
                                {{ $event->start_date->format('j F, Y') }}
                            </span>
                        </div>
                        <h3 class="font-semibold text-text-primary line-clamp-2 mb-2">{{ $event->title }}</h3>
                        <p class="text-sm text-text-secondary line-clamp-2 mb-3">{{ strip_tags(Str::limit($event->description, 120)) }}</p>
                        <div class="flex items-center gap-4 text-xs text-text-secondary">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $event->location }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $event->registrations_count }}/{{ $event->capacity ?? __('∞') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                <x-pagination :paginator="$events" />
            </div>
        @endif
    </section>
@endsection
