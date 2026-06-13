@extends('layouts.admin')

@section('title', __('SEO Manager') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('SEO Manager')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('SEO Manager') }}" description="{{ __('Manage search engine optimization for all pages') }}">
    <x-slot:actions>
      <a href="{{ route('admin.seo.create') }}" class="btn btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('New SEO Entry') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-deep-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-text-primary leading-none">{{ $stats['total'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Total Entries') }}</p>
          </div>
        </div>
      </div>
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-blue-600 leading-none">{{ $stats['static'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Static Pages') }}</p>
          </div>
        </div>
      </div>
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-purple-600 leading-none">{{ $stats['model'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Model Entries') }}</p>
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

    {{-- Table --}}
    <div class="card card-bordered overflow-hidden">
      <div class="px-5 py-4 border-b border-border bg-neutral-50/50">
        <form method="GET" class="flex items-center gap-3">
          <div class="flex-1 max-w-sm">
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" name="search" value="{{ request('search') }}"
                     placeholder="{{ __('Search by key, title or description...') }}"
                     class="form-input form-input-lg w-full pl-9">
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">{{ __('Search') }}</button>
          @if (request('search'))
            <a href="{{ route('admin.seo.index') }}" class="btn btn-ghost btn-sm">{{ __('Clear') }}</a>
          @endif
        </form>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Page / Model') }}</th>
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Meta Title') }}</th>
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden lg:table-cell">{{ __('Robots') }}</th>
              <th class="text-center px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse ($entries as $entry)
              <tr class="hover:bg-surface-secondary/40 transition-colors">
                <td class="px-4 py-3.5">
                  <div class="flex items-center gap-3">
                    @if ($entry->page_key)
                      <span class="w-8 h-8 rounded-lg bg-deep-green-100 text-deep-green-600 flex items-center justify-center text-xs font-bold">{{ substr($entry->page_key, 0, 2) }}</span>
                    @else
                      <span class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs font-bold">M</span>
                    @endif
                    <div>
                      <span class="text-sm font-medium text-text-primary">
                        @if ($entry->page_key)
                          {{ ucfirst($entry->page_key) }}
                        @else
                          {{ class_basename($entry->seoable_type) }} #{{ $entry->seoable_id }}
                        @endif
                      </span>
                      <p class="text-xs text-text-tertiary">
                        @if ($entry->page_key)
                          {{ __('Static page') }}
                        @else
                          {{ $entry->seoable_type }}
                        @endif
                      </p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3.5 hidden md:table-cell">
                  <p class="text-sm text-text-secondary line-clamp-1 max-w-xs">
                    {{ $entry->meta_title ?? '—' }}
                  </p>
                </td>
                <td class="px-4 py-3.5 hidden lg:table-cell">
                  <code class="text-xs px-2 py-0.5 rounded bg-surface-secondary text-text-secondary">{{ $entry->robots }}</code>
                </td>
                <td class="px-4 py-3.5 text-center">
                  <x-status-badge :status="$entry->is_active ? 'published' : 'draft'" size="sm" />
                </td>
                <td class="px-4 py-3.5 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <a href="{{ route('admin.seo.edit', $entry) }}"
                       class="btn btn-ghost btn-sm btn-icon"
                       x-tooltip="{{ __('Edit') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form action="{{ route('admin.seo.destroy', $entry) }}" method="POST" class="inline"
                          onsubmit="return confirm('{{ __('Delete this SEO entry?') }}')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-ghost btn-sm btn-icon text-error-500"
                              x-tooltip="{{ __('Delete') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-4 py-12">
                  <x-empty-state icon="search" title="{{ __('No SEO entries') }}" description="{{ __('Create your first SEO entry to optimize your site for search engines.') }}" />
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($entries->hasPages())
        <div class="px-4 py-3 border-t border-border">
          <x-pagination :paginator="$entries" />
        </div>
      @endif
    </div>
  </div>
@endsection
