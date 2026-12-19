@extends('layouts.admin')

@section('title', __('Partner Management') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Admin'), 'url' => route('admin.dashboard')], ['label' => __('Partners')]]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Partner Management') }}" description="{{ __('Manage partner organizations') }}" size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.partners.create') }}" class="btn btn-primary btn-md">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('Add Partner') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div x-data="partnerManager()" class="space-y-6">
    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="stat-card-premium">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-deep-green-50 to-deep-green-100 text-deep-green-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-text-primary">{{ $stats['total'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Total Partners') }}</p>
          </div>
        </div>
      </div>
      <div class="stat-card-premium">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-success-50 to-success-100 text-success-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-success-600">{{ $stats['active'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Active') }}</p>
          </div>
        </div>
      </div>
      <div class="stat-card-premium">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-radius-lg bg-gradient-to-br from-warning-50 to-warning-100 text-warning-600 flex items-center justify-center shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </div>
          <div>
            <p class="text-2xl font-bold text-warning-600">{{ $stats['inactive'] }}</p>
            <p class="text-xs text-text-tertiary font-medium uppercase tracking-wider">{{ __('Inactive') }}</p>
          </div>
        </div>
      </div>
    </div>

    {{-- Filters --}}
    <div class="card card-bordered overflow-hidden">
      <div class="p-4 border-b border-border bg-neutral-50/50">
        <form method="GET" class="flex flex-wrap items-end gap-3">
          <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-text-tertiary uppercase tracking-wider mb-1.5 block">{{ __('Search') }}</label>
            <div class="form-input-wrapper">
              <svg class="form-icon w-4 h-4 text-text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search by name or URL...') }}" class="form-input form-input-lg w-full !pl-9">
            </div>
          </div>
          <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-md">{{ __('Filter') }}</button>
            @if (request()->anyFilled(['search']))
              <a href="{{ route('admin.partners') }}" class="btn btn-ghost btn-md">{{ __('Clear') }}</a>
            @endif
          </div>
        </form>
      </div>

      {{-- Partners Table --}}
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-border bg-neutral-50/50">
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Logo') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Name') }}</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Website') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Active') }}</th>
              <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Order') }}</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            @forelse ($partners as $partner)
              <tr class="hover:bg-neutral-50/50 transition-colors group">
                <td class="px-4 py-3">
                  @if ($partner->logo)
                    <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
                         class="w-10 h-10 rounded-radius-lg object-contain bg-white border border-border">
                  @else
                    <div class="w-10 h-10 rounded-radius-lg bg-neutral-100 border border-border flex items-center justify-center">
                      <svg class="w-5 h-5 text-text-tertiary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/></svg>
                    </div>
                  @endif
                </td>
                <td class="px-4 py-3">
                  <span class="text-sm font-medium text-text-primary">{{ $partner->name }}</span>
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                  @if ($partner->url)
                    <a href="{{ $partner->url }}" target="_blank" rel="noopener noreferrer"
                       class="text-sm text-soft-blue-600 hover:text-soft-blue-700 no-underline">
                      {{ $partner->url }}
                      <svg class="w-3 h-3 inline ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                  @else
                    <span class="text-sm text-text-tertiary">—</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-center">
                  <button @click="toggleActive({{ $partner->id }})"
                          class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-radius-lg text-xs font-medium border border-border transition-colors cursor-pointer
                            {{ $partner->is_active
                              ? 'bg-success-50 text-success-700 border-success-200 hover:bg-success-100'
                              : 'bg-neutral-100 text-text-tertiary border-neutral-200 hover:bg-neutral-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $partner->is_active ? 'bg-success-500' : 'bg-neutral-400' }}"></span>
                    {{ $partner->is_active ? __('Active') : __('Inactive') }}
                  </button>
                </td>
                <td class="px-4 py-3 text-center">
                  <span class="text-sm text-text-secondary">{{ $partner->sort_order }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="flex items-center justify-end gap-0.5">
                    <a href="{{ route('admin.partners.edit', $partner) }}" class="action-btn" title="{{ __('Edit') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    <button @click="confirmDelete({{ $partner->id }}, '{{ addslashes($partner->name) }}')" class="action-btn text-error-500 hover:bg-error-50" title="{{ __('Delete') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-12 text-center">
                  <x-empty-state icon="users" title="{{ __('No Partners') }}" description="{{ __('Add your first partner organization.') }}" />
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if ($partners->hasPages())
        <div class="border-t border-border">
          <x-pagination :paginator="$partners" />
        </div>
      @endif
    </div>

    {{-- Delete Form --}}
    <form id="delete-form" method="POST" class="hidden">
      @csrf
      @method('DELETE')
    </form>
  </div>

  @push('admin-scripts')
    <script>
      function partnerManager() {
        return {
          async toggleActive(id) {
            try {
              const res = await fetch('{{ url('admin/partners') }}/' + id + '/toggle-active', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
              });
              const data = await res.json();
              if (data.success) { location.reload(); }
              else { alert('{{ __('Error') }}: ' + (data.message || '')); }
            } catch { alert('{{ __('Server error') }}'); }
          },
          confirmDelete(id, name) {
            if (confirm(`{{ __('Delete') }} "${name}"? {{ __('This action cannot be undone.') }}`)) {
              const form = document.getElementById('delete-form');
              form.action = '{{ url('admin/partners') }}/' + id;
              form.submit();
            }
          },
        };
      }
    </script>
  @endpush
@endsection
