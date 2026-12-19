@extends('layouts.admin')

@section('title', __('Reports') . ' | ' . config('app.name'))

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => __('Admin'), 'url' => route('admin.dashboard')],
        ['label' => __('Reports')],
    ]" />
@endsection

@section('page_header')
    <x-page-header title="{{ __('Reports') }}" description="{{ __('Platform summary report') }}" size="sm">
        <x-slot:actions>
            <button onclick="window.print()" class="btn btn-primary btn-md">{{ __('Print Report') }}</button>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    {{-- Members section --}}
    <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
            <h3 class="text-sm font-bold text-text-primary">{{ __('Members') }}</h3>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-primary">{{ number_format($stats['total_members']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Total') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-green-600">{{ number_format($stats['active_members']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Active') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-amber-600">{{ number_format($stats['pending_members']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Pending') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-red-600">{{ number_format($stats['suspended_members']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Suspended') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="h-6"></div>

    {{-- Opinions section --}}
    <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
            <h3 class="text-sm font-bold text-text-primary">{{ __('Opinions') }}</h3>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-primary">{{ number_format($stats['opinions_total']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Total') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-green-600">{{ number_format($stats['opinions_published']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Published') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-amber-600">{{ number_format($stats['opinions_pending']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Pending') }}</p>
                </div>
                <div class="stat-card-premium text-center">
                    <span class="text-2xl font-bold text-red-600">{{ number_format($stats['opinions_rejected']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Rejected') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="h-6"></div>

    {{-- Events & Resources section --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card card-bordered overflow-hidden">
            <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
                <h3 class="text-sm font-bold text-text-primary">{{ __('Events') }}</h3>
            </div>
            <div class="px-6 py-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="stat-card-premium text-center">
                        <span class="text-2xl font-bold text-primary">{{ number_format($stats['events_total']) }}</span>
                        <p class="text-xs text-text-secondary mt-1">{{ __('Total') }}</p>
                    </div>
                    <div class="stat-card-premium text-center">
                        <span class="text-2xl font-bold text-green-600">{{ number_format($stats['events_published']) }}</span>
                        <p class="text-xs text-text-secondary mt-1">{{ __('Published') }}</p>
                    </div>
                    <div class="stat-card-premium text-center">
                        <span class="text-2xl font-bold text-blue-600">{{ number_format($stats['events_upcoming']) }}</span>
                        <p class="text-xs text-text-secondary mt-1">{{ __('Upcoming') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-bordered overflow-hidden">
            <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
                <h3 class="text-sm font-bold text-text-primary">{{ __('Resources') }}</h3>
            </div>
            <div class="px-6 py-5">
                <div class="grid grid-cols-2 gap-4">
                    <div class="stat-card-premium text-center">
                        <span class="text-2xl font-bold text-primary">{{ number_format($stats['resources_total']) }}</span>
                        <p class="text-xs text-text-secondary mt-1">{{ __('Total') }}</p>
                    </div>
                    <div class="stat-card-premium text-center">
                        <span class="text-2xl font-bold text-green-600">{{ number_format($stats['resources_published']) }}</span>
                        <p class="text-xs text-text-secondary mt-1">{{ __('Published') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="h-6"></div>

    {{-- Contact Messages --}}
    <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
            <h3 class="text-sm font-bold text-text-primary">{{ __('Contact Messages') }}</h3>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="stat-card-premium text-center max-w-xs">
                    <span class="text-2xl font-bold text-amber-600">{{ number_format($stats['contact_messages_unread']) }}</span>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Unread') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
