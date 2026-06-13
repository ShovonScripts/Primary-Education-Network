@extends('layouts.member')

@section('title', 'মতামত প্রিভিউ | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('page_title', 'মতামত প্রিভিউ')

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Dashboard'), 'url' => route('member.dashboard')],
    ['label' => __('My Opinions'), 'url' => route('member.opinions')],
    ['label' => __('Preview')],
  ]" />
@endsection

@section('content')
  <div class="max-w-4xl mx-auto">
    {{-- ================================================================
         ACTION BAR
         ================================================================ --}}
    <div class="flex items-center justify-between mb-8">
      <a href="{{ route('member.opinions') }}" class="btn btn-ghost btn-md inline-flex items-center gap-2">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        <span>{{ __('Back') }}</span>
      </a>
      <div class="flex items-center gap-2">
        <a href="{{ route('member.opinions.edit', $opinion) }}" class="btn btn-secondary btn-md inline-flex items-center gap-2">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          <span>{{ __('Edit') }}</span>
        </a>
        @if($opinion->status->value === 'draft')
          <form action="{{ route('member.opinions.submit', $opinion) }}" method="POST" class="inline">
            @csrf
            <button class="btn btn-primary btn-md inline-flex items-center gap-2">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span>{{ __('Submit for Review') }}</span>
            </button>
          </form>
        @endif
      </div>
    </div>

    {{-- ================================================================
         ARTICLE PREVIEW
         ================================================================ --}}
    <article class="card overflow-hidden">
      {{-- Cover image --}}
      @if($opinion->featured_image)
        <div class="w-full h-56 sm:h-72 lg:h-96 overflow-hidden">
          <img src="{{ Storage::url($opinion->featured_image) }}" alt="{{ $opinion->title }}" class="w-full h-full object-cover">
        </div>
      @else
        <div class="w-full h-56 sm:h-72 lg:h-96 bg-gradient-to-br from-deep-green-100 to-deep-green-50 flex items-center justify-center overflow-hidden">
          <div class="text-center text-deep-green-300">
            <svg class="w-16 h-16 mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <span class="text-sm font-medium">{{ __('Cover Image') }}</span>
          </div>
        </div>
      @endif

      {{-- Article content --}}
      <div class="px-6 sm:px-10 lg:px-16 py-8 sm:py-12">
        {{-- Meta row --}}
        <div class="flex flex-wrap items-center gap-3 text-micro text-text-tertiary mb-5">
          <span class="badge badge-sm badge-primary">{{ $opinion->category?->name_bn ?? $opinion->category?->name ?? __('Category') }}</span>
          <span class="w-px h-3 bg-border"></span>
          <span class="inline-flex items-center gap-1">
            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span>{{ $opinion->reading_time ?? __('5 min') }} {{ __('min read') }}</span>
          </span>
          <span class="w-px h-3 bg-border"></span>
          <span>{{ $opinion->created_at->format('j F Y') }}</span>
        </div>

        {{-- Title --}}
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-display text-text-primary leading-tight tracking-tight">
          {{ $opinion->title }}
        </h1>

        {{-- Author --}}
        <div class="flex items-center gap-3 mt-6 pb-6 border-b border-border">
          <div class="w-11 h-11 rounded-full bg-gradient-to-br from-primary to-deep-green-700 flex items-center justify-center text-white text-sm font-bold font-display">
            <span>{{ mb_substr($opinion->author?->name ?? 'শি', 0, 1) }}</span>
          </div>
          <div>
            <p class="text-sm font-semibold text-text-primary">{{ $opinion->author?->name ?? __('Teacher') }}</p>
            <p class="text-micro text-text-tertiary">{{ $opinion->author?->designation?->label() ?? '' }}{{ $opinion->author?->school ? (' · ' . $opinion->author->school) : '' }}</p>
          </div>
        </div>

        {{-- Content --}}
        <div class="mt-8 text-body-lg text-text-secondary leading-relaxed space-y-5">
          {!! nl2br(e($opinion->content)) !!}
        </div>
      </div>
    </article>

    {{-- ================================================================
         BOTTOM ACTIONS
         ================================================================ --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
      <div class="flex items-center gap-2 text-sm text-text-tertiary">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        <span>{{ __('শেষ সম্পাদনা: :date', ['date' => $opinion->updated_at->format('j F Y g:i A')]) }}</span>
      </div>
      <div class="flex items-center gap-2">
        @if($opinion->status->value === 'draft')
          <a href="{{ route('member.opinions.edit', $opinion) }}" class="btn btn-secondary btn-lg inline-flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4L16.5 3.5z"/></svg>
            <span>{{ __('Continue Editing') }}</span>
          </a>
          <form action="{{ route('member.opinions.submit', $opinion) }}" method="POST" class="inline">
            @csrf
            <button class="btn btn-primary btn-lg inline-flex items-center gap-2">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              <span>{{ __('Submit for Review') }}</span>
            </button>
          </form>
        @endif
      </div>
    </div>
  </div>
@endsection
