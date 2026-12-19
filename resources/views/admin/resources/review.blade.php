@extends('layouts.admin')

@section('title', $resource->title . ' | ' . __('Review') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => __('Review')],
  ]" />
@endsection

@section('page_header')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
      <div class="min-w-0">
        <h1 class="text-2xl font-bold font-display text-text-primary truncate">{{ $resource->title }}</h1>
        <div class="flex flex-wrap items-center gap-2 mt-1">
          <x-status-badge :status="$resource->is_published ? 'published' : 'draft'" size="sm" />
          @if ($resource->is_featured)
            <span class="badge badge-sm badge-gold">{{ __('Featured') }}</span>
          @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
      @if (!$resource->is_published)
        <form action="{{ route('admin.resources.publish', $resource) }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="btn btn-success btn-sm"
                  onclick="return confirm('{{ __('Publish this resource?') }}')">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            {{ __('Publish') }}
          </button>
        </form>
      @else
        <form action="{{ route('admin.resources.unpublish', $resource) }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="btn btn-warning btn-sm"
                  onclick="return confirm('{{ __('Unpublish this resource?') }}')">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 15v4a3 3 0 003 3l4-9V2H5.72a2 2 0 00-2 1.7l-1.38 9a2 2 0 002 2.3H10z"/><line x1="17" y1="16" x2="22" y2="16"/></svg>
            {{ __('Unpublish') }}
          </button>
        </form>
      @endif
      <form action="{{ route('admin.resources.feature', $resource) }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="btn btn-ghost btn-sm">
          <svg class="w-4 h-4" :class="'{{ $resource->is_featured ? 'text-amber-500' : '' }}'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          {{ $resource->is_featured ? __('Unfeature') : __('Feature') }}
        </button>
      </form>
      <a href="{{ route('admin.resources.edit', $resource) }}" class="btn btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        {{ __('Edit') }}
      </a>
      <form action="{{ route('admin.resources.destroy', $resource) }}" method="POST" class="inline"
            onsubmit="return confirm('{{ __('Delete this resource?') }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-error btn-sm">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
          {{ __('Delete') }}
        </button>
      </form>
    </div>
  </div>
@endsection

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Description') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="prose prose-sm max-w-none text-text-primary leading-relaxed">
            {!! $resource->description ? \App\Services\HtmlSanitizer::clean($resource->description) : __('No description') !!}
          </div>
        </div>
      </div>

      @if ($resource->tags)
        <div class="card card-bordered overflow-hidden">
          <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
            <h2 class="text-sm font-bold text-text-primary">{{ __('Tags') }}</h2>
          </div>
          <div class="px-6 py-5">
            <div class="flex flex-wrap gap-2">
              @foreach ((array) $resource->tags as $tag)
                <span class="text-xs px-2 py-1 rounded-full bg-neutral-100 text-text-secondary font-medium">#{{ $tag }}</span>
              @endforeach
            </div>
          </div>
        </div>
      @endif

      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Download History') }} ({{ $downloadStats['total'] }})</h2>
        </div>
        @if ($downloadStats['recent']->isNotEmpty())
          <div class="divide-y divide-border">
            @foreach ($downloadStats['recent'] as $download)
              <div class="px-6 py-3 flex items-center justify-between text-sm hover:bg-neutral-50/50 transition-colors">
                <span class="text-text-primary">{{ $download->user?->name ?? '-' }}</span>
                <span class="text-text-secondary text-xs">{{ $download->created_at->diffForHumans() }}</span>
              </div>
            @endforeach
          </div>
        @else
          <div class="px-6 py-5 text-sm text-text-secondary">{{ __('No Downloads') }}</div>
        @endif
      </div>
    </div>

    <div class="space-y-6">
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Resource Info') }}</h2>
        </div>
        <div class="px-6 py-5">
          <dl class="space-y-3 text-sm">
            <div class="flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Uploader') }}</dt>
              <dd class="text-text-primary font-medium">{{ $resource->uploader?->name }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Type') }}</dt>
              <dd>
                <span class="badge badge-sm @switch($resource->resource_type->value)
                  @case('pdf') badge-error @break
                  @case('docx') badge-info @break
                  @case('pptx') badge-warning @break
                  @case('xlsx') badge-success @break
                  @default badge-neutral
                @endswitch">{{ $resource->resource_type->label() }}</span>
              </dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Category') }}</dt>
              <dd class="text-text-primary">{{ $resource->category?->name ?? '-' }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('File Size') }}</dt>
              <dd class="text-text-primary">{{ $resource->file_size > 0 ? round($resource->file_size / 1024) . ' KB' : '-' }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Downloads') }}</dt>
              <dd class="text-text-primary font-bold">{{ number_format($resource->download_count) }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Author') }}</dt>
              <dd class="text-text-primary">{{ $resource->author ?? '-' }}</dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Status') }}</dt>
              <dd><x-status-badge :status="$resource->is_published ? 'published' : 'draft'" size="sm" /></dd>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
              <dt class="text-text-secondary text-xs font-medium uppercase tracking-wider">{{ __('Created') }}</dt>
              <dd class="text-text-primary">{{ $resource->created_at->format('j F, Y') }}</dd>
            </div>
          </dl>
        </div>
      </div>
    </div>
  </div>
@endsection
