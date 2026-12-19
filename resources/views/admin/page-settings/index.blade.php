@extends('layouts.admin')

@section('title', __('Page Settings') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Page Settings')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Page Settings') }}" description="{{ __('Manage hero, layout and custom code per page') }}" size="sm" />
@endsection

@section('content')
  <div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4">
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-deep-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-text-primary leading-none">{{ $stats['total'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Total Pages') }}</p>
          </div>
        </div>
      </div>
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-green-600 leading-none">{{ $stats['active'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Active') }}</p>
          </div>
        </div>
      </div>
    </div>

    {{-- Footer Settings --}}
    <div class="card card-bordered overflow-hidden mb-6">
      <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-deep-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M2 20h20M4 20V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12M8 20v-4h8v4M10 4V2h4v2M6 8h.01M10 8h.01M14 8h.01M18 8h.01"/></svg>
          </span>
          <div>
            <h3 class="text-sm font-bold text-text-primary">{{ __('Footer Settings') }}</h3>
            <p class="text-xs text-text-tertiary">{{ __('Manage footer content, links, and contact information') }}</p>
          </div>
        </div>
        <a href="{{ route('admin.settings', ['defaultTab' => 'footer']) }}" class="btn btn-primary btn-sm shrink-0 self-start sm:self-auto">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          <span>{{ __('Edit Footer') }}</span>
        </a>
      </div>
    </div>

    {{-- Table --}}
    <div class="card card-bordered overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Page') }}</th>
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Hero Title') }}</th>
              <th class="text-center px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse ($entries as $entry)
              <tr class="hover:bg-neutral-50/50 transition-colors">
                <td class="px-5 py-3.5">
                  <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 flex items-center justify-center text-xs font-bold shadow-sm">
                      {{ strtoupper(substr($entry->page_key, 0, 2)) }}
                    </span>
                    <div>
                      <span class="text-sm font-medium text-text-primary">
                        {{ $pageKeys[$entry->page_key] ?? ucfirst($entry->page_key) }}
                      </span>
                      <p class="text-xs text-text-tertiary">{{ $entry->page_key }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-5 py-3.5 hidden md:table-cell">
                  <p class="text-sm text-text-secondary line-clamp-1 max-w-xs">
                    {{ $entry->hero_title ?: '—' }}
                  </p>
                </td>
                <td class="px-5 py-3.5 text-center">
                  <x-status-badge :status="$entry->is_active ? 'active' : 'inactive'" size="sm" />
                </td>
                <td class="px-5 py-3.5 text-right">
                  <a href="{{ route('admin.page-settings.edit', $entry) }}"
                     class="action-btn"
                     title="{{ __('Edit') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-12">
                  <x-empty-state icon="settings" title="{{ __('No page settings') }}" description="{{ __('Run the seeder to populate default page settings.') }}" />
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
