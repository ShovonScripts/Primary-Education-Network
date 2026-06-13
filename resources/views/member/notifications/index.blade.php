@extends('layouts.member')

@section('title', __('Notifications'))
@section('meta_description', __('Notification Center'))

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[var(--color-text-primary)]">{{ __('Notifications') }}</h1>
                <p class="text-sm text-[var(--color-text-secondary)] mt-1">
                    {{ __(':count টি অপঠিত বিজ্ঞপ্তি', ['count' => $unreadCount]) }}
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('member.notifications.preferences') }}"
                   class="px-4 py-2 text-sm rounded-lg border border-[var(--color-border)] text-[var(--color-text-primary)] hover:bg-[var(--color-surface-hover)] transition-colors">
                    {{ __('Preferences') }}
                </a>
                @if ($unreadCount > 0)
                    <form action="{{ route('member.notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 text-sm rounded-lg bg-[var(--color-accent)] text-white hover:opacity-90 transition-opacity">
                            {{ __('Mark All Read') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($notifications->isEmpty())
            <x-empty-state
                icon="bell"
                :title="__('No Notifications')"
                :message="__('You have no notifications. New notifications will appear here.')"
            />
        @else
            <div class="space-y-3">
                @foreach ($notifications as $notification)
                    @php $data = $notification->data; @endphp
                    <div class="p-4 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] {{ $notification->read_at ? '' : 'ring-2 ring-[var(--color-accent)]/20' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-[var(--color-text-primary)]">
                                    {{ $data['title'] ?? __('Notifications') }}
                                </p>
                                <p class="text-sm text-[var(--color-text-secondary)] mt-1">
                                    {{ $data['message'] ?? '' }}
                                </p>
                                <p class="text-xs text-[var(--color-text-tertiary)] mt-2">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if (isset($data['url']))
                                    <a href="{{ $data['url'] }}"
                                       class="px-3 py-1.5 text-xs rounded-lg bg-[var(--color-accent)]/10 text-[var(--color-accent)] hover:bg-[var(--color-accent)]/20 transition-colors">
                                        {{ __('View') }}
                                    </a>
                                @endif
                                @if (!$notification->read_at)
                                    <form action="{{ route('member.notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="p-1.5 text-[var(--color-text-tertiary)] hover:text-[var(--color-text-primary)] transition-colors"
                                                title="{{ __('Read') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $notifications->links('components.pagination') }}
            </div>
        @endif
    </div>
@endsection
