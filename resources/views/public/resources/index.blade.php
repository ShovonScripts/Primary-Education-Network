@extends('layouts.public')

@section('title', __('রিসোর্স সেন্টার | প্রাথমিক শিক্ষা নেটওয়ার্ক'))
@section('meta_description', __('প্রাথমিক শিক্ষা নেটওয়ার্কের রিসোর্স সেন্টার। পিডিএফ, ডকুমেন্ট, ভিডিও ও অন্যান্য শিক্ষামূলক রিসোর্স ডাউনলোড করুন।'))
@section('og_type', 'website')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white">
        <div class="absolute inset-0 opacity-[0.07]"
             style="background-image: radial-gradient(circle at 20% 30%, rgba(200,149,46,0.4) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(59,130,246,0.2) 0%, transparent 50%), radial-gradient(circle at 50% 100%, rgba(0,0,0,0.15) 0%, transparent 40%);" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
            <div class="relative">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">{{ __('Resource Center') }}</h1>
                <p class="text-lg text-white/80 max-w-2xl">{{ __('শিক্ষকদের জন্য শিক্ষামূলক রিসোর্স, গাইডলাইন, টেমপ্লেট ও অন্যান্য উপকরণ') }}</p>
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $resource)
                    <a href="{{ route('resources.show', $resource) }}"
                       class="group block p-5 rounded-xl bg-surface border border-border hover:border-accent transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
                        <div class="flex items-center gap-3 mb-3">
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
                            @if ($resource->is_featured)
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-accent/10 text-accent">{{ __('Featured') }}</span>
                            @endif
                        </div>
                        <h3 class="font-semibold text-text-primary group-hover:text-accent transition-colors line-clamp-2 mb-2">{{ $resource->title }}</h3>
                        @if ($resource->description)
                            <p class="text-sm text-text-secondary line-clamp-2 mb-3">{{ strip_tags($resource->description) }}</p>
                        @endif
                        <div class="flex items-center gap-3 text-xs text-text-secondary">
                            <span>{{ $resource->download_count }} {{ __('Download') }}</span>
                            @if ($resource->file_size > 0)
                                <span>{{ round($resource->file_size / 1024) }} KB</span>
                            @endif
                            @if ($resource->category)
                                <span>{{ $resource->category->name }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-wrap items-center gap-4 mb-8">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('resources') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !$categoryId && !$type ? 'bg-accent text-white' : 'bg-surface text-text-secondary hover:text-text-primary border border-border' }}">
                    {{ __('All') }}
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('resources', ['category_id' => $cat->id]) }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $categoryId == $cat->id ? 'bg-accent text-white' : 'bg-surface text-text-secondary hover:text-text-primary border border-border' }}">
                        {{ $cat->name }}
                        <span class="text-xs opacity-70">({{ $cat->resources_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>

        @if ($resources->isEmpty())
            <x-empty-state icon="book-open" title="{{ __('No resources') }}" description="{{ __('এই ক্যাটাগরিতে এখনো কোনো রিসোর্স যুক্ত হয়নি।') }}" />
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($resources as $resource)
                    <a href="{{ route('resources.show', $resource) }}"
                       class="group block p-4 rounded-xl bg-surface border border-border hover:border-accent transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
                        <div class="flex items-center gap-2 mb-2">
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
                        </div>
                        <h3 class="font-medium text-text-primary group-hover:text-accent transition-colors line-clamp-2 text-sm mb-2">{{ $resource->title }}</h3>
                        <div class="flex items-center gap-2 text-xs text-text-secondary">
                            <span>{{ $resource->download_count }} {{ __('Download') }}</span>
                            @if ($resource->file_size > 0)
                                <span>{{ round($resource->file_size / 1024) }} KB</span>
                            @endif
                            @if ($resource->author)
                                <span>{{ $resource->author }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                <x-pagination :paginator="$resources" />
            </div>
        @endif
    </section>

    @if ($popular->isNotEmpty())
        <section class="bg-surface border-t border-border py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl font-bold text-text-primary mb-6">{{ __('সর্বাধিক ডাউনলোড') }}</h2>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($popular as $resource)
                        <a href="{{ route('resources.show', $resource) }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-surface-secondary transition-colors">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm font-bold shrink-0 bg-accent @switch($resource->resource_type->value)
                                @case('pdf') bg-red-500 @break
                                @case('docx') bg-blue-500 @break
                                @case('pptx') bg-orange-500 @break
                                @case('xlsx') bg-green-500 @break
                                @case('image') bg-purple-500 @break
                                @case('zip') bg-gray-500 @break
                                @case('video') bg-indigo-500 @break
                                @default bg-neutral-500
                            @endswitch">
                                {{ strtoupper($resource->resource_type->label()) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-text-primary line-clamp-1">{{ $resource->title }}</p>
                                <p class="text-xs text-text-secondary">{{ $resource->download_count }} {{ __('Download') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
