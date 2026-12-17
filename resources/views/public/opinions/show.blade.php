@extends('layouts.public')

@section('title', ($opinion->title ?? 'মতামত') . ' | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', $opinion->summary ?: Str::limit(strip_tags($opinion->content ?? ''), 160))
@section('og_type', 'article')
@php
  $ogImage = $opinion->featured_image ? asset('storage/'.$opinion->featured_image) : asset('images/og-default.jpg');
@endphp
@push('head')
  <meta property="og:url" content="{{ request()->url() }}">
  <meta property="og:title" content="{{ $opinion->title }}">
  <meta property="og:description" content="{{ $opinion->summary ?: Str::limit(strip_tags($opinion->content), 160) }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="article:published_time" content="{{ $opinion->published_at?->toIso8601String() }}">
  <meta property="article:author" content="{{ $opinion->author?->name ?? '' }}">
  @if($opinion->category)
  <meta property="article:section" content="{{ $opinion->category->name_bn ?? $opinion->category->name }}">
  @endif
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $opinion->title }}">
  <meta name="twitter:description" content="{{ $opinion->summary ?: Str::limit(strip_tags($opinion->content), 160) }}">
  <meta name="twitter:image" content="{{ $ogImage }}">
  <script type="application/ld+json">
    {!! json_encode(array_filter([
      '@context' => 'https://schema.org',
      '@type' => 'Article',
      'headline' => $opinion->title,
      'description' => $opinion->summary ?: Str::limit(strip_tags($opinion->content ?? ''), 160),
      'image' => $ogImage,
      'datePublished' => $opinion->published_at?->toIso8601String(),
      'dateModified' => $opinion->updated_at?->toIso8601String(),
      'author' => $opinion->author ? ['@type' => 'Person', 'name' => $opinion->author->name] : null,
      'publisher' => ['@type' => 'Organization', 'name' => config('app.name')],
      'mainEntityOfPage' => request()->url(),
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
  </script>
@endpush

@push('styles')
<style>
  .article-body h2 { margin-top: 2.5rem; margin-bottom: 0.75rem; }
  .article-body h3 { margin-top: 2rem; margin-bottom: 0.5rem; }
  .article-body p { margin-bottom: 1.25rem; }
  .article-body p.lead { font-size: 1.25rem; line-height: 1.7; }
  .article-body blockquote {
    position: relative;
    margin: 2rem 0;
    padding: 1.5rem 2rem;
    border-left: 4px solid #C8952E;
    background: #FDF8ED;
    border-radius: 0.75rem;
  }
  .article-body blockquote::before {
    content: '"';
    position: absolute;
    top: -0.5rem;
    left: 0.75rem;
    font-size: 4rem;
    line-height: 1;
    color: #C8952E;
    opacity: 0.3;
    font-family: "Playfair Display", Georgia, serif;
  }
  .article-body blockquote p { margin-bottom: 0; font-style: italic; }
  .article-body blockquote footer { margin-top: 0.75rem; font-size: 0.875rem; color: #64748B; }
  .article-body figure { margin: 2rem 0; }
  .article-body figure figcaption { margin-top: 0.5rem; font-size: 0.875rem; color: #94A3B8; text-align: center; }
  .article-body ul, .article-body ol { margin-bottom: 1.25rem; padding-right: 1.5rem; }
  .article-body li { margin-bottom: 0.5rem; }
  .reading-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; background: transparent; z-index: 100; }
  .reading-progress-bar { height: 100%; background: linear-gradient(90deg, #0B6B4B, #C8952E); width: 0%; transition: width 0.1s linear; }
  .engagement-btn { width: 2.75rem; height: 2.75rem; border-radius: 9999px; background: white; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; color: #64748B; transition: all 0.2s; cursor: pointer; }
  .engagement-btn:hover { transform: scale(1.1); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
  .engagement-btn.liked { color: #EF4444; border-color: #FECACA; background: #FEF2F2; }
  .engagement-rail .count { text-align: center; font-size: 0.75rem; color: #94A3B8; margin-top: 0.125rem; }
</style>
@endpush

@section('content')
  {{-- Reading Progress Bar --}}
  <div class="reading-progress" aria-hidden="true">
    <div class="reading-progress-bar" id="readingProgressBar"></div>
  </div>

  {{-- ================================================================
       ARTICLE + SIDEBAR
       ================================================================ --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
    <div class="grid lg:grid-cols-12 gap-8">
      {{-- LEFT — Article --}}
      <div class="lg:col-span-8">
        <article>
          {{-- Article header --}}
          <header>
            <div class="flex flex-wrap items-center gap-3 text-caption text-text-tertiary mb-4">
              @if($opinion->category)
              <a href="{{ route('opinions', ['category_id' => $opinion->category_id]) }}" class="badge badge-sm badge-primary hover:bg-deep-green-200 transition-colors">{{ $opinion->category->name_bn ?? $opinion->category->name }}</a>
              <span class="w-px h-3 bg-border"></span>
              @endif
              <span class="inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ $opinion->reading_time ?? ceil(mb_strlen(strip_tags($opinion->content)) / 600) }} {{ __('মিনিট পড়া') }}</span>
              </span>
              <span class="w-px h-3 bg-border"></span>
              <time datetime="{{ $opinion->published_at?->format('Y-m-d') }}">{{ $opinion->published_at?->format('j F, Y') }}</time>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold !font-family-display text-text-primary leading-[1.08] tracking-tight">
              {{ $opinion->title }}
            </h1>

            {{-- Author card --}}
            @php
              $authorInitials = preg_match('/^[A-Za-z]/', $opinion->author->name) ? strtoupper(substr($opinion->author->name, 0, 1)) : mb_substr($opinion->author->name, 0, 1);
            @endphp
            <div class="flex items-center gap-4 mt-6 sm:mt-8 pb-6 sm:pb-8 border-b border-border">
              <div class="w-14 h-14 rounded-full bg-gradient-to-br from-deep-green-400 to-deep-green-600 text-white flex items-center justify-center text-xl font-bold font-display shrink-0 shadow-sm">
                {{ $authorInitials }}
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-body font-semibold text-text-primary">{{ $opinion->author->name }}</p>
                <p class="text-body-sm text-text-secondary">{{ $opinion->author->designation?->label() }}{{ $opinion->author->school ? ' · '.$opinion->author->school : '' }}</p>
                @if($opinion->author->district || $opinion->author->division)
                <p class="text-caption text-text-tertiary mt-0.5 flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  {{ $opinion->author->district?->name ?? '' }}{{ $opinion->author->district && $opinion->author->division ? ', ' : '' }}{{ $opinion->author->division?->name ?? '' }}
                </p>
                @endif
              </div>
              <div class="text-center shrink-0 hidden sm:block">
                <p class="text-heading font-bold !font-family-display bg-gradient-to-br from-deep-green-500 to-deep-green-600 bg-clip-text text-transparent">{{ $authorOpinionCount }}</p>
                <p class="text-caption text-text-tertiary">{{ __('Opinion') }}</p>
              </div>
            </div>
          </header>

          {{-- Engagement --}}
          <div class="flex items-center gap-6 mt-6 mb-8 py-3 px-4 bg-surface-secondary rounded-radius-xl" role="toolbar" aria-label="{{ __('নিয়োজিত হোন') }}">
            <button class="engagement-btn" aria-label="{{ __('পছন্দ') }}" aria-pressed="false" onclick="this.classList.toggle('liked'); event.stopPropagation();">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/></svg>
            </button>
            <span class="text-caption text-text-tertiary font-medium tabular-nums">১৫৬</span>
            <span class="w-px h-5 bg-border" aria-hidden="true"></span>
            <button class="engagement-btn" aria-label="{{ __('মন্তব্য') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
            </button>
            <span class="text-caption text-text-tertiary font-medium tabular-nums">২৪</span>
            <span class="w-px h-5 bg-border" aria-hidden="true"></span>
            <button class="engagement-btn" aria-label="{{ __('শেয়ার') }}">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
            </button>
            <span class="text-caption text-text-tertiary">{{ __('শেয়ার') }}</span>
          </div>

          {{-- Reading progress bar --}}
          <div id="reading-progress"
               class="fixed top-0 left-0 right-0 h-1 bg-gradient-to-r from-deep-green-600 via-gold-400 to-deep-green-500 z-50 origin-left scale-x-0 pointer-events-none"
               aria-hidden="true"></div>

          {{-- Article body --}}
          <div class="article-body text-body-lg text-text-secondary leading-[1.8]" style="font-size: 1.125rem; line-height: 1.85;">
            {!! \App\Services\HtmlSanitizer::clean($opinion->content) !!}
          </div>

          {{-- Tags --}}
          @if($opinion->tags ?? false)
          <div class="mt-10 pt-6 border-t border-border">
            <div class="flex flex-wrap gap-2">
              @foreach($opinion->tags as $tag)
              <a href="{{ route('search', ['q' => $tag]) }}" class="badge badge-neutral hover:bg-neutral-200 transition-colors">{{ $tag }}</a>
              @endforeach
            </div>
          </div>
          @endif
        </article>
      </div>

      {{-- RIGHT — Sidebar --}}
      <aside class="lg:col-span-4 space-y-8">
        @if($popularOpinions->isNotEmpty())
          <div class="lg:sticky lg:top-24 space-y-8">
            <div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary mb-4">{{ __('সেরা মতামত') }}</h3>
              <div class="space-y-1">
                @foreach($popularOpinions as $i => $popOpinion)
                  <a href="{{ route('opinions.show', $popOpinion) }}"
                     class="flex items-start gap-3 px-3 py-2.5 rounded-xl transition-colors duration-150 no-underline hover:no-underline hover:bg-surface-secondary group">
                    <span class="text-sm font-bold text-deep-green-600 w-6 shrink-0 pt-0.5 tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="text-sm text-text-secondary group-hover:text-text-primary transition-colors leading-snug line-clamp-2">{{ $popOpinion->title }}</span>
                  </a>
                @endforeach
              </div>
            </div>

            <div class="pt-6 border-t border-border">
              <a href="{{ route('opinions') }}" class="btn btn-primary btn-sm w-full justify-center">
                {{ __('সব মতামত দেখুন') }}
              </a>
            </div>
          </div>
        @endif
      </aside>
    </div>
  </div>

  {{-- ================================================================
       AUTHOR BIO (full width)
       ================================================================ --}}
  @php $authorInitials = preg_match('/^[A-Za-z]/', $opinion->author->name) ? strtoupper(substr($opinion->author->name, 0, 1)) : mb_substr($opinion->author->name, 0, 1); @endphp
  <section class="bg-surface-secondary border-t border-border" aria-label="{{ __('লেখকের তথ্য') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
      <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-deep-green-400 to-deep-green-600 text-white flex items-center justify-center text-2xl font-bold font-display shrink-0 shadow-md">
          {{ $authorInitials }}
        </div>
        <div class="flex-1 min-w-0">
          <h2 class="text-heading-lg font-bold text-text-primary !font-family-display">{{ $opinion->author->name }}</h2>
          <p class="text-body text-text-secondary mt-1">{{ $opinion->author->designation?->label() }}{{ $opinion->author->school ? ' · '.$opinion->author->school : '' }}{{ $opinion->author->district ? ', '.$opinion->author->district->name : '' }}</p>
          <p class="text-body-sm text-text-tertiary mt-2 leading-relaxed max-w-lg mx-auto sm:mx-0">
            {{ $opinion->author->bio ?? '' }}
          </p>
          <div class="flex flex-wrap justify-center sm:justify-start gap-6 mt-4">
            <div class="text-center sm:text-left">
              <span class="text-heading font-bold !font-family-display bg-gradient-to-br from-deep-green-500 to-deep-green-600 bg-clip-text text-transparent">{{ $authorOpinionCount }}</span>
              <p class="text-caption text-text-tertiary">{{ __('Opinion') }}</p>
            </div>
          </div>
          <div class="mt-4 flex flex-wrap justify-center sm:justify-start gap-3">
            <a href="{{ route('opinions', ['author_id' => $opinion->author->id]) }}" class="btn btn-primary btn-sm">{{ __('লেখকের সব মতামত') }}</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================================================================
       RELATED ARTICLES
       ================================================================ --}}
  <section class="py-16 md:py-24" aria-label="{{ __('সম্পর্কিত মতামত') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <x-section-header
        title="{{ __('সম্পর্কিত মতামত') }}"
        description="{{ __('একই বিষয়ে অন্যান্য শিক্ষকদের মতামত') }}"
      />

      @if($related->isNotEmpty())
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
          @foreach($related as $relatedOpinion)
            @php
              $relInitials = preg_match('/^[A-Za-z]/', $relatedOpinion->author->name) ? strtoupper(substr($relatedOpinion->author->name, 0, 1)) : mb_substr($relatedOpinion->author->name, 0, 1);
            @endphp
            <a href="{{ route('opinions.show', $relatedOpinion) }}"
               class="group block p-5 rounded-radius-xl bg-white border border-border hover:border-deep-green-300 transition-all duration-200 no-underline hover:no-underline hover:shadow-sm">
              <div class="flex items-center gap-2 mb-3">
                <span class="badge badge-sm badge-primary">{{ $relatedOpinion->category?->name_bn ?? $relatedOpinion->category?->name ?? __('Other') }}</span>
                <span class="text-caption text-text-tertiary ml-auto">{{ $relatedOpinion->published_at->format('j F') }}</span>
              </div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary leading-snug group-hover:text-deep-green-600 transition-colors line-clamp-3">
                {{ $relatedOpinion->title }}
              </h3>
              <div class="flex items-center gap-2 mt-4 pt-3 border-t border-border text-caption text-text-tertiary">
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-700 flex items-center justify-center text-xs font-bold font-display shrink-0">
                  {{ $relInitials }}
                </div>
                <span class="truncate">{{ $relatedOpinion->author->name }}</span>
              </div>
            </a>
          @endforeach
        </div>
      @else
        <div class="text-center py-8 text-text-tertiary mt-8">
          {{ __('কোনো সম্পর্কিত মতামত পাওয়া যায়নি') }}
        </div>
      @endif
    </div>
  </section>

  {{-- ================================================================
       NEWSLETTER CTA
       ================================================================ --}}
  <section class="bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28"
           aria-label="{{ __('নিউজলেটার') }}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl md:text-4xl lg:text-5xl text-white font-bold leading-tight">
        {{ __('নতুন মতামত') }}<br>
        {{ __('সরাসরি আপনার ইনবক্সে') }}
      </h2>
      <p class="mt-4 text-lg text-white/60 max-w-xl mx-auto">
        {{ __('সপ্তাহে একবার শিক্ষার গুরুত্বপূর্ণ আপডেট, নতুন মতামত ও ইভেন্টের তথ্য পেতে সাবস্ক্রাইব করুন।') }}
      </p>
      <form class="mt-8 max-w-md mx-auto flex gap-3" @submit.prevent="">
        <input type="email" placeholder="{{ __('আপনার ইমেইল') }}" class="form-input form-input-lg flex-1 min-w-0" required>
        <button type="submit" class="btn btn-gold btn-lg shrink-0">{{ __('সাবস্ক্রাইব') }}</button>
      </form>
      <p class="mt-4 text-caption text-white/50">{{ __('স্প্যাম নয়, যেকোনো সময় আনসাবস্ক্রাইব করতে পারবেন') }}</p>
    </div>
  </section>
@endsection

@push('public-scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const bar = document.getElementById('reading-progress');
    const article = document.querySelector('.article-body');
    if (!bar || !article) return;

    const updateProgress = () => {
      const rect = article.getBoundingClientRect();
      const total = article.offsetHeight - window.innerHeight * 0.5;
      const scrolled = Math.max(0, -rect.top + window.innerHeight * 0.2);
      const progress = total > 0 ? Math.min(1, scrolled / total) : 0;
      bar.style.transform = `scaleX(${progress})`;
    };

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  });
</script>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var progressBar = document.getElementById('readingProgressBar');
    if (!progressBar) return;
    var article = document.querySelector('article');
    if (!article) return;
    var updateProgress = function () {
      var rect = article.getBoundingClientRect();
      var total = rect.height - window.innerHeight;
      var scrolled = -rect.top;
      var progress = Math.min(Math.max(scrolled / total, 0), 1) * 100;
      progressBar.style.width = progress + '%';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  });
</script>
@endpush
