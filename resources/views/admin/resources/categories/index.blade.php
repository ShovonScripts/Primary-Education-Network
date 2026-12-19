@extends('layouts.admin')

@section('title', __('Resource Categories') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => __('Categories')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Resource Categories') }}" description="{{ __('Manage resource categories') }}" size="sm">
    <x-slot:actions>
      <a href="{{ route('admin.resources.categories.create') }}" class="btn btn-primary btn-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('New Category') }}
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div class="card card-bordered overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-border bg-surface-secondary/50">
            <th class="text-left px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider">{{ __('Name') }}</th>
            <th class="text-left px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Description') }}</th>
            <th class="text-center px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider">{{ __('Resources') }}</th>
            <th class="text-center px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider">{{ __('Order') }}</th>
            <th class="text-center px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
            <th class="text-right px-4 py-3 text-xs font-medium text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border">
          @forelse ($categories as $category)
            <tr class="hover:bg-surface-secondary/40 transition-colors">
              <td class="px-4 py-3.5">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-sm font-bold shrink-0" style="background-color: {{ $category->color ?? '#6B7280' }}">
                    {{ strtoupper(mb_substr($category->name, 0, 1)) }}
                  </span>
                  <div>
                    <span class="text-sm font-medium text-text-primary">{{ $category->name }}</span>
                    <p class="text-xs text-text-tertiary">{{ $category->slug }}</p>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3.5 hidden md:table-cell">
                <span class="text-sm text-text-secondary line-clamp-1">{{ $category->description ?? '—' }}</span>
              </td>
              <td class="px-4 py-3.5 text-center">
                <span class="text-sm font-medium text-text-primary">{{ number_format($category->resources_count) }}</span>
              </td>
              <td class="px-4 py-3.5 text-center">
                <span class="text-sm text-text-secondary">{{ $category->sort_order }}</span>
              </td>
              <td class="px-4 py-3.5 text-center">
                <x-status-badge :status="$category->is_active ? 'active' : 'inactive'" size="sm" />
              </td>
              <td class="px-4 py-3.5 text-right">
                <div class="flex items-center justify-end gap-0.5">
                  <a href="{{ route('admin.resources.categories.edit', $category) }}"
                     class="action-btn"
                     title="{{ __('Edit') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </a>
                  <form action="{{ route('admin.resources.categories.destroy', $category) }}" method="POST" class="inline"
                        onsubmit="return confirm('{{ __('Delete this category? Resources in this category will be uncategorized.') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="action-btn text-error-500 hover:bg-error-50"
                            title="{{ __('Delete') }}">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-12">
                <x-empty-state icon="folder" title="{{ __('No categories') }}" description="{{ __('Create your first resource category.') }}" />
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
