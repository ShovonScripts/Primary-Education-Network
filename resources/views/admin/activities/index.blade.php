@extends('layouts.admin')

@section('title', __('Activities') . ' | ' . config('app.name'))

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => __('Admin'), 'url' => route('admin.dashboard')],
        ['label' => __('Activities')],
    ]" />
@endsection

@section('page_header')
    <x-page-header title="{{ __('Activities') }}" description="{{ __('Platform activity log') }}" size="sm" />
@endsection

@section('content')
    {{-- Stats cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
        <div class="stat-card-premium">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-text-primary leading-none">{{ number_format($stats['total']) }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Total Activities') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card-premium">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-green-600 leading-none">{{ number_format($stats['today']) }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ __('Today') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card-premium">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-amber-600 leading-none">{{ number_format($stats['this_week']) }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ __('This Week') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card-premium">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-blue-600 leading-none">{{ number_format($stats['this_month']) }}</p>
                    <p class="text-xs text-text-secondary mt-1">{{ __('This Month') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card card-bordered overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-border bg-neutral-50/50">
            <form method="GET" action="{{ route('admin.activities') }}" class="flex flex-wrap items-end gap-4">
                <div class="form-field min-w-[200px]">
                    <label for="type" class="form-label">{{ __('Type') }}</label>
                    <select name="type" id="type" class="form-select form-select-lg" onchange="this.form.submit()">
                        <option value="">{{ __('All Types') }}</option>
                        @foreach($types as $type)
                            <option value="{{ $type->value }}" {{ request('type') === $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field min-w-[200px] flex-1">
                    <label for="search" class="form-label">{{ __('Search') }}</label>
                    <input type="search" name="search" id="search" class="form-input form-input-lg" value="{{ request('search') }}" placeholder="{{ __('Search description...') }}">
                </div>
                <div class="form-field flex flex-row items-end gap-2">
                    <button type="submit" class="btn btn-primary btn-md">{{ __('Filter') }}</button>
                    @if(request()->anyFilled(['type', 'search']))
                        <a href="{{ route('admin.activities') }}" class="btn btn-ghost btn-md">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Activities feed --}}
    <div class="card card-bordered overflow-hidden">
        @if($activities->count() > 0)
            <div class="divide-y divide-border">
                @foreach($activities as $activity)
                    <div class="flex items-start gap-4 px-5 py-4 hover:bg-neutral-50/50 transition-colors">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 flex items-center justify-center text-xs font-bold shrink-0 overflow-hidden shadow-sm">
                            @if($activity->user && $activity->user->photo)
                                <img src="{{ Storage::url($activity->user->photo) }}" alt="" class="w-full h-full object-cover">
                            @else
                                {{ $activity->user ? mb_substr($activity->user->name, 0, 1) : '?' }}
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-medium text-text-primary">{{ $activity->user?->name ?? __('System') }}</span>
                                <span class="text-xs text-text-tertiary">·</span>
                                <span class="text-xs text-text-tertiary">{{ $activity->created_at->diffForHumans() }}</span>
                                <span class="text-xs px-1.5 py-0.5 rounded-full bg-neutral-100 text-text-secondary font-medium">{{ $activity->type->label() }}</span>
                            </div>
                            <p class="text-sm text-text-secondary mt-0.5">{{ $activity->description }}</p>
                            @if($activity->properties)
                                <pre class="text-xs text-text-tertiary mt-1.5 bg-neutral-50 rounded p-2.5 overflow-x-auto max-h-20 border border-border">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-3 border-t border-border">
                {{ $activities->links() }}
            </div>
        @else
            <div class="py-12">
                <x-empty-state icon="clock" title="{{ __('No activities') }}" description="{{ __('No activity logs found matching your criteria.') }}" />
            </div>
        @endif
    </div>
@endsection
