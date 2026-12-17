@extends('layouts.public')

@section('title', $event->title . ' | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', strip_tags(Str::limit($event->description, 160)))
@section('og_type', 'article')

@push('head')
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ strip_tags(Str::limit($event->description, 160)) }}">
    <meta property="og:image" content="{{ $event->banner ? asset('storage/' . $event->banner) : asset('images/og-default.png') }}">
    <meta property="article:published_time" content="{{ $event->created_at->toIso8601String() }}">
    @if ($event->start_date)
        <meta property="article:start_time" content="{{ $event->start_date->toIso8601String() }}">
    @endif
    <link rel="canonical" href="{{ route('events.show', $event) }}">
@endpush

@section('content')
    <section class="bg-bg-body min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            @if ($event->banner)
                <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->title }}"
                     class="w-full h-64 md:h-80 object-cover rounded-xl mb-8">
            @endif

            <div class="flex flex-wrap items-center gap-3 mb-6">
                <x-status-badge status="{{ $event->event_type === 'online' ? 'online' : 'offline' }}" size="sm" />
                @if ($event->event_category)
                    <span class="px-3 py-1.5 text-sm rounded-full bg-surface text-text-secondary border border-border">
                        {{ $event->event_category }}
                    </span>
                @endif
                @if ($event->is_featured)
                    <span class="px-3 py-1.5 text-sm font-medium rounded-full bg-accent/10 text-accent">
                        {{ __('Featured') }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-text-primary mb-6">{{ $event->title }}</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8 p-6 rounded-xl bg-surface border border-border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-text-secondary">{{ __('Start Date') }}</p>
                        <p class="font-medium text-text-primary">{{ $event->start_date->format('j F, Y - h:i A') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-text-secondary">{{ __('শেষের তারিখ') }}</p>
                        <p class="font-medium text-text-primary">{{ $event->end_date->format('j F, Y - h:i A') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-text-secondary">{{ __('Location') }}</p>
                        <p class="font-medium text-text-primary">{{ $event->location }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-text-secondary">{{ __('অংশগ্রহণকারী') }}</p>
                        <p class="font-medium text-text-primary">{{ $event->registrations_count }}/{{ $event->capacity ?? __('আনলিমিটেড') }}</p>
                    </div>
                </div>
                @if ($event->registration_deadline)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text--text-secondary">{{ __('Registration End Date') }}</p>
                            <p class="font-medium text--text-primary">{{ $event->registration_deadline->format('j F, Y - h:i A') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="prose prose-lg max-w-none text--text-primary mb-8">
                {!! \App\Services\HtmlSanitizer::clean($event->description) !!}
            </div>

            @if ($event->allow_registration)
                @auth
                @php
                    $registration = $event->registrations()
                        ->where('user_id', auth()->id())
                        ->whereIn('status', [\App\Enums\EventRegistrationStatus::Registered, \App\Enums\EventRegistrationStatus::Attended])
                        ->first();
                @endphp

                <div class="p-6 rounded-xl bg--surface border border--border">
                    @if ($registration)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text--text-primary">
                                    @if ($registration->status === \App\Enums\EventRegistrationStatus::Attended)
                                        {{ __('আপনি এই ইভেন্টে উপস্থিত ছিলেন') }}
                                    @else
                                        {{ __('আপনি এই ইভেন্টে নিবন্ধিত') }}
                                    @endif
                                </p>
                                <p class="text-sm text--text-secondary mt-1">
                                    {{ __('নিবন্ধনের তারিখ: :date', ['date' => $registration->registered_at->format('j F, Y, h:i A')]) }}
                                </p>
                            </div>
                            @if ($registration->status === \App\Enums\EventRegistrationStatus::Registered && $event->start_date->isFuture())
                                <form action="{{ route('member.events.unregister', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 dark:bg-red-900/20 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors"
                                            onclick="return confirm('{{ __('নিবন্ধন বাতিল করবেন?') }}')">
                                        {{ __('নিবন্ধন বাতিল') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @elseif ($event->start_date->isFuture() && $event->status === \App\Enums\EventStatus::Published)
                        @can('register', $event)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text--text-primary">{{ __('এই ইভেন্টে নিবন্ধন করুন') }}</p>
                                    <p class="text-sm text--text-secondary mt-1">{{ __('নিবন্ধন করতে নিচের বাটনে ক্লিক করুন') }}</p>
                                </div>
                                <form action="{{ route('member.events.register', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-6 py-2.5 bg-accent text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                                        {{ __('নিবন্ধন করুন') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <p class="text--text-secondary text-center py-2">
                                @if ($event->registration_deadline && $event->registration_deadline->isPast())
                                    {{ __('নিবন্ধনের সময় শেষ হয়েছে') }}
                                @elseif ($event->capacity && $event->current_participants >= $event->capacity)
                                    {{ __('ইভেন্টে আর জায়গা নেই') }}
                                @endif
                            </p>
                        @endcan
                    @endif
                </div>
            @else
                <div class="p-6 rounded-xl bg--surface border border--border text-center">
                    <p class="text--text-secondary mb-3">{{ __('নিবন্ধনের জন্য লগইন করুন') }}</p>
                    <a href="{{ route('login') }}?redirect={{ urlencode(route('events.show', $event)) }}"
                       class="inline-block px-6 py-2.5 bg-accent text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                        {{ __('লগইন') }}
                    </a>
                </div>
            @endauth
            @endif

            <div class="mt-8 pt-8 border-t border--border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold">
                        {{ strtoupper(mb_substr($event->organizer->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text--text-primary text-sm">{{ __('আয়োজক') }}</p>
                        <p class="text--text-primary">{{ $event->organizer->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
