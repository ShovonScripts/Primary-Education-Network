@extends('layouts.member')

@section('title', __('My Events'))
@section('member-head')
    <meta name="noindex" content="true">
@endsection

@section('content')
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-[var(--color-text-primary)]">{{ __('My Events') }}</h1>
            <a href="{{ route('member.events.create') }}"
               class="px-4 py-2 bg-[var(--color-accent)] text-white rounded-lg font-medium hover:opacity-90 transition-opacity text-sm">
                {{ __('New Event') }}
            </a>
        </div>

        {{-- My Registrations --}}
        <div class="rounded-xl bg-[var(--color-surface)] border border-[var(--color-border)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[var(--color-border)]">
                <h2 class="font-semibold text-[var(--color-text-primary)]">{{ __('My Registrations') }}</h2>
            </div>

            @if ($registrations->isEmpty())
                <div class="p-6 text-center text-[var(--color-text-secondary)]">
                    <p>{{ __('You are not registered for any events.') }}</p>
                </div>
            @else
                <div class="divide-y divide-[var(--color-border)]">
                    @foreach ($registrations as $registration)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('events.show', $registration->event) }}"
                                   class="font-medium text-[var(--color-text-primary)] hover:text-[var(--color-accent)] transition-colors line-clamp-1">
                                    {{ $registration->event->title }}
                                </a>
                                <div class="flex items-center gap-3 mt-1 text-sm text-[var(--color-text-secondary)]">
                                    <span>{{ $registration->event->start_date->format('j F, Y') }}</span>
                                    <span>{{ $registration->event->location }}</span>
                                    <x-status-badge :status="$registration->status" size="sm" />
                                </div>
                            </div>
                            @if ($registration->event->start_date->isFuture())
                                <form action="{{ route('member.events.unregister', $registration->event) }}" method="POST" class="ml-4">
                                    @csrf
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-700"
                                            onclick="return confirm('{{ __('Cancel registration?') }}')">
                                        {{ __('Cancel') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-3 border-t border-[var(--color-border)]">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>

        {{-- My Created Events --}}
        <div class="rounded-xl bg-[var(--color-surface)] border border-[var(--color-border)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[var(--color-border)]">
                <h2 class="font-semibold text-[var(--color-text-primary)]">{{ __('My Events') }}</h2>
            </div>

            @if ($events->isEmpty())
                <div class="p-6 text-center text-[var(--color-text-secondary)]">
                    <p>{{ __('You have not created any events yet.') }}</p>
                    <a href="{{ route('member.events.create') }}" class="text-[var(--color-accent)] hover:underline mt-1 inline-block">
                        {{ __('Create Your First Event') }}
                    </a>
                </div>
            @else
                <div class="divide-y divide-[var(--color-border)]">
                    @foreach ($events as $event)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-[var(--color-text-primary)] line-clamp-1">{{ $event->title }}</span>
                                    <x-status-badge :status="$event->status->value ?? $event->status" size="sm" />
                                </div>
                                <div class="flex items-center gap-3 mt-1 text-sm text-[var(--color-text-secondary)]">
                                    <span>{{ $event->start_date->format('j F, Y') }}</span>
                                    <span>{{ $event->location }}</span>
                                    <span>{{ $event->registrations_count }} {{ __('Participants') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 ml-4">
                                @if ($event->status === \App\Enums\EventStatus::Draft)
                                    <a href="{{ route('member.events.edit', $event) }}"
                                       class="px-3 py-1.5 text-sm bg-[var(--color-surface-secondary)] text-[var(--color-text-primary)] rounded-lg hover:bg-[var(--color-border)] transition-colors">
                                        {{ __('Edit') }}
                                    </a>
                                @endif
                                <a href="{{ route('events.show', $event) }}"
                                   class="px-3 py-1.5 text-sm bg-[var(--color-accent)]/10 text-[var(--color-accent)] rounded-lg hover:bg-[var(--color-accent)]/20 transition-colors">
                                    {{ __('View') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-3 border-t border-[var(--color-border)]">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
