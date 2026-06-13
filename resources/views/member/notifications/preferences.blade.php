@extends('layouts.member')

@section('title', __('Notification Preferences'))
@section('meta_description', __('Notification Preferences'))

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-[var(--color-text-primary)]">{{ __('Notification Preferences') }}</h1>
            <p class="text-sm text-[var(--color-text-secondary)] mt-1">
                {{ __('Choose what notifications you want to receive') }}
            </p>
        </div>

        <form action="{{ route('member.notifications.preferences.update') }}" method="POST"
              class="space-y-4">
            @csrf

            @php
                $fields = [
                    'opinion_approved' => ['label' => __('Opinion Approved'), 'desc' => __('Notification sent when your opinion is approved')],
                    'opinion_rejected' => ['label' => __('Opinion Rejected'), 'desc' => __('Notification sent when your opinion is rejected')],
                    'opinion_published' => ['label' => __('Opinion Published'), 'desc' => __('Notification sent when your opinion is published')],
                    'event_registration' => ['label' => __('Event Registration'), 'desc' => __('Notification sent when event registration is confirmed')],
                    'event_reminder' => ['label' => __('Event Reminder'), 'desc' => __('Notification sent before event starts')],
                    'resource_published' => ['label' => __('Resource Published'), 'desc' => __('Notification sent when new resource is published')],
                ];
            @endphp

            @foreach ($fields as $key => $field)
                <div class="flex items-center justify-between p-4 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)]">
                    <div>
                        <p class="font-medium text-[var(--color-text-primary)]">{{ $field['label'] }}</p>
                        <p class="text-sm text-[var(--color-text-secondary)]">{{ $field['desc'] }}</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="{{ $key }}" value="1"
                               class="sr-only peer"
                               {{ $preferences->$key ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[var(--color-accent)]"></div>
                    </label>
                </div>
            @endforeach

            <div class="flex justify-end pt-4">
                <button type="submit"
                        class="px-6 py-2.5 bg-[var(--color-accent)] text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                    {{ __('Save') }}
                </button>
            </div>
        </form>
    </div>
@endsection
