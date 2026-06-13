@extends('layouts.public')

@section('title', 'শিক্ষক মতামত | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নিয়ে শিক্ষকদের মতামত, অভিজ্ঞতা ও পরামর্শ। পড়ুন এবং নিজের মতামত শেয়ার করুন।')
@section('og_type', 'website')

@section('content')
  {{-- ================================================================
       HERO — Featured Opinion
       ================================================================ --}}
  <section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white"
           aria-label="{{ __('মতামত হিরো') }}">
    <div class="absolute inset-0 opacity-[0.07] bg-hero-pattern"
         aria-hidden="true"></div>
    <div class="absolute inset-0 opacity-[0.03] bg-grid-pattern"
         aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 lg:py-24">
      {{-- Header --}}
      <div class="text-center mb-12">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-radius-full bg-white/10 backdrop-blur-sm border border-white/10 text-gold-300 text-caption font-semibold tracking-wider mb-5">
          <span class="w-1.5 h-1.5 rounded-radius-full bg-gold-400 animate-pulse" aria-hidden="true"></span>
          {{ __('শিক্ষক মতামত') }}
        </div>
        <h1 class="text-display-lg lg:text-display-xl text-white !font-bold !font-family-display leading-[1.08] tracking-tight">
          {{ __('শিক্ষকদের কণ্ঠস্বর') }}<br>
          <span class="text-gold-300">{{ __('শিক্ষার মানোন্নয়নে') }}</span>
        </h1>
        <p class="mt-4 text-body-lg text-deep-green-100/80 max-w-2xl mx-auto leading-relaxed">
          {{ __('প্রাথমিক শিক্ষার গুণগত মান উন্নয়নে দেশের বিভিন্ন প্রান্তের শিক্ষকদের মতামত, অভিজ্ঞতা ও পরামর্শ নিয়ে আমাদের মতামত প্ল্যাটফর্ম। পড়ুন, শেয়ার করুন এবং নিজের মতামত জানান।') }}
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-4">
          <a href="{{ route('register') }}" class="btn btn-gold btn-lg">
            {{ __('মতামত লিখুন') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
          <a href="#latest" class="btn btn-ghost btn-lg text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
            {{ __('সব মতামত') }}
          </a>
        </div>
        <div class="mt-8 flex items-center justify-center gap-8 md:gap-12 text-center">
          <div>
            <p class="text-display-sm font-bold !font-family-display text-gold-300 leading-none">{{ number_format($stats['totalOpinions']) }}</p>
            <p class="mt-1 text-caption text-deep-green-200/70">{{ __('প্রকাশিত মতামত') }}</p>
          </div>
          <div class="w-px h-8 bg-white/10"></div>
          <div>
            <p class="text-display-sm font-bold !font-family-display text-gold-300 leading-none">{{ number_format($stats['activeAuthors']) }}</p>
            <p class="mt-1 text-caption text-deep-green-200/70">{{ __('সক্রিয় লেখক') }}</p>
          </div>
        </div>
      </div>

      {{-- Featured Opinion Card --}}
      @if($featured)
      <div class="max-w-4xl mx-auto">
        <article class="group cursor-pointer">
          <a href="{{ route('opinions.show', $featured) }}" class="block relative overflow-hidden rounded-radius-2xl bg-gradient-to-br from-deep-green-700/60 via-deep-green-600/40 to-deep-green-800/60 backdrop-blur-sm border border-white/10 shadow-2xl transition-shadow duration-300 hover:shadow-2xl hover:border-white/20">
            <div class="absolute inset-0 opacity-[0.04]"
                 style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.12) 2rem, rgba(0,0,0,0.12) 2.1rem);"
                 aria-hidden="true"></div>
            <div class="relative p-6 sm:p-8 lg:p-10">
              <div class="flex items-center gap-2 mb-4">
                <span class="badge badge-sm badge-gold">{{ __('Featured') }}</span>
                <span class="badge badge-sm bg-white/10 text-white/80 border border-white/10">{{ $featured->reading_time ?? ceil(mb_strlen(strip_tags($featured->content)) / 600) }} {{ __('মিনিট পড়া') }}</span>
              </div>
              <h2 class="text-heading-xl lg:text-display-sm font-bold !font-family-display text-white leading-tight group-hover:text-gold-200 transition-colors duration-200">
                {{ $featured->title }}
              </h2>
              <p class="mt-3 text-body text-deep-green-100/80 leading-relaxed max-w-2xl">
                {{ $featured->summary ?: Str::limit(strip_tags($featured->content), 200) }}
              </p>
              <div class="flex flex-wrap items-center gap-4 mt-6 pt-5 border-t border-white/10">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-300 to-gold-500 text-deep-green-900 flex items-center justify-center text-sm font-bold font-display shrink-0">
                    {{ preg_match('/^[A-Za-z]/', $featured->author->name) ? strtoupper(substr($featured->author->name, 0, 1)) : mb_substr($featured->author->name, 0, 1) }}
                  </div>
                  <div>
                    <p class="text-body-sm font-semibold text-white">{{ $featured->author->name }}</p>
                    <p class="text-caption text-deep-green-200/70">{{ $featured->author->designation?->label() }}{{ $featured->author->school ? ' · '.$featured->author->school : '' }}{{ $featured->author->district ? ' · '.$featured->author->district->name : '' }}</p>
                  </div>
                </div>
                <time class="text-caption text-deep-green-200/70 ml-auto" datetime="{{ $featured->published_at->format('Y-m-d') }}">{{ $featured->published_at->format('j F Y') }}</time>
              </div>
            </div>
          </a>
        </article>
      </div>
      @endif
    </div>
  </section>

  {{-- ================================================================
       LATEST OPINIONS
       ================================================================ --}}
  <section id="latest" class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('সর্বশেষ মতামত') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
        <x-section-header
          title="{{ __('সর্বশেষ মতামত') }}"
          description="{{ __('সাম্প্রতিক সময়ে প্রকাশিত শিক্ষকদের মতামত') }}"
        />
        <div class="flex flex-wrap gap-2 shrink-0">
          <button class="btn btn-secondary btn-sm">{{ __('সবগুলো') }}</button>
          <button class="btn btn-ghost btn-sm">{{ __('Education Quality') }}</button>
          <button class="btn btn-ghost btn-sm">{{ __('Lesson Planning') }}</button>
          <button class="btn btn-ghost btn-sm">{{ __('Technology') }}</button>
          <button class="btn btn-ghost btn-sm">{{ __('Teacher Training') }}</button>
        </div>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($latest as $opinion)
          @php $initials = preg_match('/^[A-Za-z]/', $opinion->author->name) ? strtoupper(substr($opinion->author->name, 0, 1)) : mb_substr($opinion->author->name, 0, 1); @endphp
          <article class="group bg-white rounded-radius-2xl border border-border overflow-hidden transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
            <div class="h-40 sm:h-44 bg-gradient-to-br from-deep-green-100 via-deep-green-50 to-deep-green-200/50 flex items-center justify-center relative overflow-hidden">
              @if($opinion->featured_image)
              <img src="{{ asset('storage/'.$opinion->featured_image) }}" alt="{{ $opinion->title }}" class="w-full h-full object-cover">
              @else
              <div class="w-16 h-16 rounded-radius-2xl bg-white/60 backdrop-blur-sm flex items-center justify-center shadow-sm">
                <svg class="w-8 h-8 text-deep-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
              </div>
              @endif
            </div>
            <div class="p-5 sm:p-6">
              <div class="flex items-center gap-2 mb-2">
                <span class="badge badge-sm badge-primary">{{ $opinion->category?->name_bn ?? $opinion->category?->name ?? __('Other') }}</span>
                <span class="text-caption text-text-tertiary">{{ $opinion->reading_time ?? ceil(mb_strlen(strip_tags($opinion->content)) / 600) }} {{ __('মিনিট পড়া') }}</span>
              </div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary leading-snug group-hover:text-deep-green-600 transition-colors duration-150">
                <a href="{{ route('opinions.show', $opinion) }}">
                  {{ $opinion->title }}
                </a>
              </h3>
              <p class="mt-2 text-body-sm text-text-secondary leading-relaxed line-clamp-2">
                {{ $opinion->summary ?: Str::limit(strip_tags($opinion->content), 150) }}
              </p>
              <div class="flex items-center gap-3 mt-4 pt-4 border-t border-border">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-700 flex items-center justify-center text-xs font-bold font-display shrink-0">
                  {{ $initials }}
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-body-sm font-medium text-text-primary truncate">
                    {{ $opinion->author->name }}
                  </p>
                </div>
                <time class="text-caption text-text-tertiary shrink-0">{{ $opinion->published_at->format('j F, Y') }}</time>
              </div>
            </div>
          </article>
        @empty
          <div class="col-span-full text-center py-12 text-text-tertiary">
            {{ __('No opinions found') }}
          </div>
        @endforelse
      </div>

      <div class="text-center mt-10">
        <a href="{{ $latest->hasMorePages() ? $latest->nextPageUrl() : '#' }}" class="btn btn-secondary btn-lg">{{ __('আরও মতামত দেখুন') }}</a>
      </div>
    </div>
  </section>

  {{-- ================================================================
       POPULAR OPINIONS
       ================================================================ --}}
  <section class="py-16 md:py-24" aria-label="{{ __('Popular Opinions') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <x-section-header
        title="{{ __('Popular Opinions') }}"
        description="{{ __('সবচেয়ে বেশি পঠিত ও আলোচিত মতামত') }}"
        align="center"
      />

      <div class="grid lg:grid-cols-2 gap-5 mt-8">
        @forelse($popular as $i => $opinion)
          @php $index = $loop->index; @endphp
          <div class="group flex gap-5 items-start p-5 rounded-radius-2xl bg-white border border-border hover:shadow-card-hover hover:border-deep-green-200 transition-all duration-200">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br {{ [0 => 'from-deep-green-500 to-deep-green-600', 1 => 'from-gold-500 to-gold-600', 2 => 'from-soft-blue-500 to-soft-blue-600', 3 => 'from-success-500 to-success-600'][$index % 4] }} flex items-center justify-center text-white font-bold text-sm shrink-0 shadow-md">
              {{ $index + 1 }}
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-1.5">
                <span class="badge badge-sm {{ ['badge-primary', 'badge-gold', 'badge-info', 'badge-success'][$index % 4] }}">
                  {{ $opinion->category?->name_bn ?? $opinion->category?->name ?? __('Other') }}
                </span>
              </div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary leading-snug">
                <a href="{{ route('opinions.show', $opinion) }}" class="hover:text-deep-green-600 transition-colors">
                  {{ $opinion->title }}
                </a>
              </h3>
              <div class="flex items-center gap-4 mt-2 text-caption text-text-tertiary">
                <span class="inline-flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  {{ number_format($opinion->view_count) }}
                </span>
                <span class="inline-flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/></svg>
                  {{ $opinion->author->publishedOpinions()->count() }}
                </span>
              </div>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-8 text-text-tertiary">
            {{ __('কোনো জনপ্রিয় মতামত পাওয়া যায়নি') }}
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ================================================================
       CATEGORIES
       ================================================================ --}}
  <section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('Category') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <x-section-header
        title="{{ __('বিভাগ অনুযায়ী মতামত') }}"
        description="{{ __('আপনার আগ্রহের বিষয় নির্বাচন করুন এবং সংশ্লিষ্ট মতামত পড়ুন') }}"
        align="center"
      />

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        @php
          $catColors = [
            'bg-deep-green-50 text-deep-green-600', 'bg-soft-blue-50 text-soft-blue-600',
            'bg-gold-50 text-accent', 'bg-success-50 text-success-600',
          ];
          $catGradients = [
            'from-deep-green-500 to-deep-green-600', 'from-soft-blue-500 to-soft-blue-600',
            'from-gold-500 to-gold-600', 'from-success-500 to-success-600',
          ];
          $catIcons = [
            '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
            '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
            '<rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>',
            '<path d="M12 6V2M8 18l4 4 4-4M8 6l-4 4 4 4"/><circle cx="12" cy="12" r="10"/>',
          ];
        @endphp
        @forelse($categories as $cat)
          @php $idx = $loop->index % 4; @endphp
          <a href="{{ route('opinions', ['category_id' => $cat->id]) }}" class="group relative overflow-hidden rounded-radius-2xl bg-white border border-border hover:border-deep-green-200 transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                 style="background: linear-gradient(135deg, rgba(11,107,75,0.03) 0%, transparent 50%);"
                 aria-hidden="true"></div>
            <div class="relative p-6 text-center">
              <div class="w-14 h-14 rounded-radius-2xl {{ $catColors[$idx] }} bg-gradient-to-br {{ $catGradients[$idx] }} text-white flex items-center justify-center mx-auto mb-5 shadow-md group-hover:scale-110 group-hover:shadow-lg transition-all duration-300">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  {!! $catIcons[$idx] !!}
                </svg>
              </div>
              <h3 class="text-heading font-bold !font-family-display text-text-primary mb-1">{{ $cat->name_bn ?? $cat->name }}</h3>
              <p class="text-caption text-text-tertiary">{{ number_format($cat->opinions_count) }} টি মতামত</p>
            </div>
          </a>
        @empty
          <div class="col-span-full text-center py-8 text-text-tertiary">
            {{ __('কোনো বিভাগ পাওয়া যায়নি') }}
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ================================================================
       FEATURED AUTHORS
       ================================================================ --}}
  <section class="py-16 md:py-24" aria-label="{{ __('বৈশিষ্ট্যযুক্ত লেখক') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <x-section-header
        tag="{{ __('Authors') }}"
        title="{{ __('সক্রিয় লেখক') }}"
        description="{{ __('যারা নিয়মিত শিক্ষার নানা বিষয়ে মতামত শেয়ার করছেন') }}"
        align="center"
      />

      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        @php
          $authorColors = [
            'from-deep-green-400 to-deep-green-600', 'from-gold-400 to-gold-600',
            'from-soft-blue-400 to-soft-blue-600', 'from-success-400 to-success-600',
          ];
        @endphp
        @forelse($authors as $author)
          @php
            $idx = $loop->index % 4;
            $initials = preg_match('/^[A-Za-z]/', $author->name) ? strtoupper(substr($author->name, 0, 1)) : mb_substr($author->name, 0, 1);
          @endphp
          <div class="group relative overflow-hidden rounded-radius-2xl bg-white border border-border hover:border-deep-green-200 transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r {{ $authorColors[$idx] }} opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="p-6 text-center">
              <div class="w-20 h-20 rounded-full bg-gradient-to-br {{ $authorColors[$idx] }} text-white flex items-center justify-center text-2xl font-bold font-display mx-auto mb-4 shadow-md group-hover:scale-110 group-hover:shadow-lg transition-all duration-300">
                {{ $initials }}
              </div>
              <h3 class="text-heading font-bold !font-family-display text-text-primary">{{ $author->name }}</h3>
              <p class="text-body-sm text-text-secondary mt-1">{{ $author->designation?->label() }}</p>
              <p class="text-caption text-text-tertiary mt-0.5">{{ $author->school ?? '' }}{{ $author->school && $author->district ? ', ' : '' }}{{ $author->district?->name ?? '' }}</p>
              <div class="mt-4 pt-4 border-t border-border">
                <span class="text-display-sm font-bold !font-family-display bg-gradient-to-r {{ $authorColors[$idx] }} bg-clip-text text-transparent">{{ $author->opinions_count }}</span>
                <p class="text-caption text-text-tertiary">{{ __('টি মতামত') }}</p>
              </div>
              <a href="#" class="mt-4 inline-flex items-center gap-1.5 text-body-sm font-medium text-deep-green-600 hover:text-deep-green-700 transition-colors">
                {{ __('প্রোফাইল দেখুন') }}
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </a>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center py-8 text-text-tertiary">
            {{ __('কোনো লেখক পাওয়া যায়নি') }}
          </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ================================================================
       NEWSLETTER CTA
       ================================================================ --}}
  <section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28"
           aria-label="{{ __('নিউজলেটার') }}">
    <div class="absolute inset-0 opacity-[0.05]"
         style="background-image: radial-gradient(circle at 30% 40%, rgba(200,149,46,0.5) 0%, transparent 40%), radial-gradient(circle at 70% 60%, rgba(59,130,246,0.3) 0%, transparent 40%);"
         aria-hidden="true"></div>
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.04) 2rem, rgba(0,0,0,0.04) 2.1rem);"
         aria-hidden="true"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <span class="badge badge-gold badge-sm mb-5 inline-block">{{ __('Update') }}</span>
      <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
        {{ __('New Opinion') }}<br>
        <span class="text-gold-300">{{ __('সরাসরি আপনার ইনবক্সে') }}</span>
      </h2>
      <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-xl mx-auto leading-relaxed">
        {{ __('সপ্তাহে একবার শিক্ষার গুরুত্বপূর্ণ আপডেট, নতুন মতামত ও ইভেন্টের তথ্য পেতে সাবস্ক্রাইব করুন।') }}
      </p>
      <form class="mt-10 max-w-md mx-auto flex gap-3" @submit.prevent="">
        <input type="email" placeholder="{{ __('আপনার ইমেইল') }}" class="form-input form-input-lg flex-1 min-w-0" required>
        <button type="submit" class="btn btn-gold btn-lg shrink-0">{{ __('সাবস্ক্রাইব') }}</button>
      </form>
      <p class="mt-4 text-caption text-deep-green-200/60">{{ __('স্প্যাম নয়, যেকোনো সময় আনসাবস্ক্রাইব করতে পারবেন') }}</p>
    </div>
  </section>
@endsection
