@extends('layouts.public')

@section('title', $resource->title . ' | রিসোর্স সেন্টার')
@section('meta_description', strip_tags(Str::limit($resource->description ?? $resource->title, 160)))
@section('og_type', 'article')

@push('head')
    <meta property="og:title" content="{{ $resource->title }}">
    <meta property="og:description" content="{{ strip_tags(Str::limit($resource->description ?? $resource->title, 160)) }}">
    <meta property="og:image" content="{{ $resource->thumbnail ? asset('storage/' . $resource->thumbnail) : asset('images/og-default.png') }}">
    <link rel="canonical" href="{{ route('resources.show', $resource) }}">
@endpush

@section('content')
    <section class="bg--bg-body min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 mb-6">
                <span class="badge badge-sm @switch($resource->resource_type->value)
                    @case('pdf') badge-error @break
                    @case('docx') badge-info @break
                    @case('pptx') badge-warning @break
                    @case('xlsx') badge-success @break
                    @case('image') badge-primary @break
                    @case('zip') badge-neutral @break
                    @case('video') badge-secondary @break
                    @default badge-neutral
                @endswitch">
                    {{ $resource->resource_type->label() }}
                </span>
                @if ($resource->category)
                    <a href="{{ route('resources', ['category_id' => $resource->category_id]) }}"
                       class="px-3 py-1.5 text-sm rounded-full bg-surface text--text-secondary border border-border hover:border-accent transition-colors">
                        {{ $resource->category->name }}
                    </a>
                @endif
                @if ($resource->is_featured)
                    <span class="px-3 py-1.5 text-sm font-medium rounded-full bg-accent/10 text-accent">
                        {{ __('Featured') }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text--text-primary mb-6">{{ $resource->title }}</h1>

            @if ($resource->thumbnail)
                <img src="{{ asset('storage/' . $resource->thumbnail) }}" alt="{{ $resource->title }}"
                     class="w-full h-48 md:h-64 object-cover rounded-xl mb-8">
            @endif

            @if ($resource->description)
                <div class="prose prose-lg max-w-none text--text-primary mb-8">
                    {!! \App\Services\HtmlSanitizer::clean($resource->description) !!}
                </div>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 p-6 rounded-xl bg-surface border border-border">
                <div class="text-center">
                    <p class="text-2xl font-bold text--text-primary">{{ number_format($resource->download_count) }}</p>
                    <p class="text-xs text--text-secondary">{{ __('Download') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text--text-primary">{{ $resource->resource_type->label() }}</p>
                    <p class="text-xs text--text-secondary">{{ __('Type') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text--text-primary">{{ $resource->file_size > 0 ? round($resource->file_size / 1024) . ' KB' : '-' }}</p>
                    <p class="text-xs text--text-secondary">{{ __('Size') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text--text-primary">{{ $resource->author ?? '-' }}</p>
                    <p class="text-xs text--text-secondary">{{ __('Authors') }}</p>
                </div>
            </div>

            @if ($resource->tags)
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ((array) $resource->tags as $tag)
                        <a href="{{ route('resources', ['search' => $tag]) }}"
                           class="px-3 py-1 text-xs rounded-full bg-surface border border-border text--text-secondary hover:border-accent transition-colors">
                            #{{ $tag }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="p-6 rounded-xl bg-surface border border-border">
                <form action="{{ route('resources.download', $resource) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 bg-accent text-white rounded-lg font-medium hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        {{ $resource->resource_type === \App\Enums\ResourceType::Video ? __('ভিডিও দেখুন') : __('Download') }}
                    </button>
                </form>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-12 pt-8 border-t border-border">
                    <h2 class="text-xl font-bold text--text-primary mb-6">{{ __('সম্পর্কিত রিসোর্স') }}</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $item)
                            <a href="{{ route('resources.show', $item) }}"
                               class="block p-4 rounded-xl bg-surface border border-border hover:border-accent transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
                                <span class="badge badge-sm @switch($item->resource_type->value)
                                    @case('pdf') badge-error @break
                                    @case('docx') badge-info @break
                                    @case('pptx') badge-warning @break
                                    @case('xlsx') badge-success @break
                                    @default badge-neutral
                                @endswitch">
                                    {{ $item->resource_type->label() }}
                                </span>
                                <h3 class="font-medium text--text-primary line-clamp-2 text-sm mt-2">{{ $item->title }}</h3>
                                <p class="text-xs text--text-secondary mt-1">{{ $item->download_count }} {{ __('Download') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($resource->uploader)
                <div class="mt-8 pt-8 border-t border-border">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-accent/10 flex items-center justify-center text--accent font-bold">
                            {{ strtoupper(mb_substr($resource->uploader->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text--text-primary text-sm">{{ __('আপলোডার') }}</p>
                            <p class="text--text-primary">{{ $resource->uploader->name }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
