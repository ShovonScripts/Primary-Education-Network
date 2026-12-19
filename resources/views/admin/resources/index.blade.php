@extends('layouts.admin')

@section('title', __('Resource Management') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Resource Management') }}" description="{{ __('Manage, review and publish platform resources') }}" size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.resources.create') }}" class="btn btn-primary btn-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('New Resource') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div
    x-data="resourceManager()"
    x-init="init()"
    class="space-y-6"
  >
    {{-- Stats Row --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <a href="{{ route('admin.resources') }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-deep-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-text-primary leading-none">{{ $stats['total'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Total Resources') }}</p>
          </div>
        </div>
      </a>
      <a href="{{ route('admin.resources', ['status' => 'published']) }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-green-600 leading-none">{{ $stats['published'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Published') }}</p>
          </div>
        </div>
      </a>
      <a href="{{ route('admin.resources', ['status' => 'draft']) }}" class="stat-card-premium block no-underline hover:no-underline">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-amber-600 leading-none">{{ $stats['draft'] }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Drafts') }}</p>
          </div>
        </div>
      </a>
      <div class="stat-card-premium">
        <div class="flex items-center gap-4">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-blue-600 leading-none">{{ number_format($stats['totalDownloads']) }}</p>
            <p class="text-xs text-text-secondary mt-1">{{ __('Total Downloads') }}</p>
          </div>
        </div>
      </div>
    </div>

    {{-- Filters --}}
    <div class="card card-bordered overflow-hidden">
      <div class="px-5 py-4 border-b border-border bg-neutral-50/50">
        <form method="GET" class="flex flex-wrap items-end gap-3">
          <div class="flex-1 min-w-[200px]">
            <label class="text-xs text-text-tertiary font-medium mb-1 block">{{ __('Search') }}</label>
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" name="search" value="{{ request('search') }}"
                     placeholder="{{ __('Search by title or author...') }}"
                     class="form-input form-input-lg w-full pl-9">
            </div>
          </div>
          <div>
            <label class="text-xs text-text-tertiary font-medium mb-1 block">{{ __('Category') }}</label>
            <select name="category_id" class="form-select form-select-lg">
              <option value="">{{ __('All Categories') }}</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="text-xs text-text-tertiary font-medium mb-1 block">{{ __('Type') }}</label>
            <select name="type" class="form-select form-select-lg">
              <option value="">{{ __('All Types') }}</option>
              @foreach(\App\Enums\ResourceType::cases() as $type)
                <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="text-xs text-text-tertiary font-medium mb-1 block">{{ __('Status') }}</label>
            <select name="status" class="form-select form-select-lg">
              <option value="">{{ __('All Statuses') }}</option>
              <option value="published" @selected(request('status') === 'published')>{{ __('Published') }}</option>
              <option value="draft" @selected(request('status') === 'draft')>{{ __('Drafts') }}</option>
            </select>
          </div>
          <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-md">{{ __('Filter') }}</button>
            @if (request()->anyFilled(['search', 'status', 'category_id', 'type']))
              <a href="{{ route('admin.resources') }}" class="btn btn-ghost btn-md">{{ __('Clear') }}</a>
            @endif
          </div>
        </form>
      </div>

      {{-- Active filters --}}
      @if (request()->anyFilled(['search', 'status', 'category_id', 'type']))
        <div class="px-5 py-2 bg-surface-secondary border-b border-border flex flex-wrap items-center gap-2">
          <span class="text-xs text-text-tertiary">{{ __('Active filters') }}:</span>
          @foreach (['search', 'category_id', 'type', 'status'] as $f)
            @if (request($f))
              <span class="filter-pill active">
                {{ ucfirst(str_replace('_', ' ', $f)) }}: "{{ request($f) }}"
                <a href="{{ route('admin.resources', array_merge(request()->except($f, 'page'))) }}" class="ml-1 text-text-tertiary hover:text-text-primary">&times;</a>
              </span>
            @endif
          @endforeach
        </div>
      @endif

      {{-- Resources Table --}}
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Resource') }}</th>
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Category') }}</th>
              <th class="text-left px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden lg:table-cell">{{ __('Uploader') }}</th>
              <th class="text-center px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Size') }}</th>
              <th class="text-center px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Downloads') }}</th>
              <th class="text-center px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
              <th class="text-right px-5 py-3.5 text-xs font-bold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse ($resources as $resource)
              <tr class="hover:bg-neutral-50/50 transition-colors group">
                <td class="px-5 py-3.5">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 shadow-sm
                      @switch($resource->resource_type->value)
                        @case('pdf') bg-gradient-to-br from-red-50 to-red-100 text-red-600 @break
                        @case('docx') bg-gradient-to-br from-blue-50 to-blue-100 text-blue-600 @break
                        @case('pptx') bg-gradient-to-br from-orange-50 to-orange-100 text-orange-600 @break
                        @case('xlsx') bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-600 @break
                        @case('image') bg-gradient-to-br from-purple-50 to-purple-100 text-purple-600 @break
                        @case('zip') bg-gradient-to-br from-neutral-100 to-neutral-200 text-neutral-600 @break
                        @case('video') bg-gradient-to-br from-cyan-50 to-cyan-100 text-cyan-600 @break
                        @default bg-gradient-to-br from-neutral-100 to-neutral-200 text-neutral-600
                      @endswitch">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        @switch($resource->resource_type->value)
                          @case('pdf') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/> @break
                          @case('docx') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/> @break
                          @case('pptx') <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><rect x="8" y="8" width="8" height="8"/> @break
                          @case('xlsx') <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="3" x2="9" y2="21"/> @break
                          @case('image') <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/> @break
                          @case('zip') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><polyline points="9 13 12 10 15 13"/><line x1="12" y1="10" x2="12" y2="20"/> @break
                          @case('video') <polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/> @break
                        @endswitch
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <a href="{{ route('admin.resources.review', $resource) }}"
                         class="text-sm font-medium text-text-primary hover:text-deep-green-600 transition-colors line-clamp-1 block no-underline">
                        {{ $resource->title }}
                      </a>
                      <p class="text-xs text-text-tertiary mt-0.5">
                        {{ $resource->created_at->format('j M Y') }}
                        @if ($resource->author)
                          &middot; {{ $resource->author }}
                        @endif
                      </p>
                    </div>
                  </div>
                </td>
                <td class="px-5 py-3.5 hidden md:table-cell">
                  <span class="text-sm text-text-secondary">{{ $resource->category?->name ?? '—' }}</span>
                </td>
                <td class="px-5 py-3.5 hidden lg:table-cell">
                  <span class="text-sm text-text-secondary">{{ $resource->uploader?->name ?? '—' }}</span>
                </td>
                <td class="px-5 py-3.5 text-center hidden sm:table-cell">
                  <span class="text-sm text-text-secondary">{{ $resource->file_size > 0 ? round($resource->file_size / 1024) . ' KB' : '—' }}</span>
                </td>
                <td class="px-5 py-3.5 text-center hidden sm:table-cell">
                  <span class="text-sm font-medium text-text-primary">{{ number_format($resource->download_count) }}</span>
                </td>
                <td class="px-5 py-3.5 text-center">
                  <div class="flex flex-wrap items-center justify-center gap-1.5">
                    <x-status-badge :status="$resource->is_published ? 'published' : 'draft'" size="sm" />
                    @if ($resource->is_featured)
                      <span class="badge badge-sm badge-gold">{{ __('Featured') }}</span>
                    @endif
                  </div>
                </td>
                <td class="px-5 py-3.5 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <a href="{{ route('admin.resources.review', $resource) }}"
                       class="action-btn"
                       title="{{ __('Review') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                    <button @click="toggleFeatured({{ $resource->id }})"
                            class="action-btn {{ $resource->is_featured ? 'text-amber-500' : '' }}"
                            title="{{ $resource->is_featured ? __('Unfeature') : __('Feature') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </button>
                    <a href="{{ route('admin.resources.edit', $resource) }}"
                       class="action-btn"
                       title="{{ __('Edit') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-5 py-12">
                  <x-empty-state icon="book-open" title="{{ __('No resources') }}" description="{{ __('Your resources will appear here.') }}" />
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if ($resources->hasPages())
        <div class="px-5 py-3 border-t border-border">
          <x-pagination :paginator="$resources" />
        </div>
      @endif
    </div>
  </div>

  @push('admin-scripts')
    <script>
      function resourceManager() {
        return {
          init() {},

          async toggleFeatured(id) {
            try {
              const res = await fetch('{{ url('admin/resources') }}/' + id + '/feature', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
              });
              const data = await res.json();
              if (data.success) {
                location.reload();
              } else {
                alert('{{ __('Error') }}: ' + (data.message || ''));
              }
            } catch {
              alert('{{ __('Server error') }}');
            }
          },
        };
      }
    </script>
  @endpush
@endsection
