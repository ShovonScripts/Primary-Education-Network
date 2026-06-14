{{--
  PEN — Primary Education Network
  Homepage v1.0
  Extends layouts.public — reuses existing header, footer, all design tokens & components
--}}
@extends('layouts.public')

@section('title', 'হোম | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — বাংলাদেশের প্রাথমিক শিক্ষার মানোন্নয়নে নিবেদিত একটি ডিজিটাল প্ল্যাটফর্ম। শিক্ষক, শিক্ষার্থী ও শিক্ষা মূলকদের জন্য এক ঐক্যবদ্ধ নেটওয়ার্ক।')

@section('content')
@php
  $sections = $pageSetting?->sections ?? [];
  $secVis = fn($key) => $sections[$key]['visible'] ?? true;
  $secTitle = fn($key, $default) => $sections[$key]['title'] ?? $default;
@endphp

{{-- ============================================================
     SECTION 1 — HERO
     ============================================================ --}}
@if ($pageSetting?->show_hero ?? true)
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white"
         aria-label="{{ __('Hero Section') }}">
  {{-- Decorative background patterns --}}
  <div class="absolute inset-0 opacity-[0.07] bg-hero-pattern"
       aria-hidden="true"></div>

  {{-- Decorative grid lines --}}
  <div class="absolute inset-0 opacity-[0.03] bg-grid-pattern"
       aria-hidden="true"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-36">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

      {{-- Text content --}}
      <div class="lg:col-span-7 xl:col-span-6">
        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-radius-full bg-white/10 backdrop-blur-sm border border-white/10 text-gold-300 text-caption font-semibold tracking-wider mb-6">
          <span class="w-1.5 h-1.5 rounded-radius-full bg-gold-400 animate-pulse" aria-hidden="true"></span>
          {{ $pageSetting?->hero_subtitle ?? __('জাতীয় শিক্ষক প্ল্যাটফর্ম') }}
        </div>

        {{-- Headline --}}
        @if ($pageSetting?->hero_title)
          <h1 class="text-display-xl text-white !font-bold !font-family-display leading-[1.08] tracking-tight">
            {{ $pageSetting->hero_title }}
          </h1>
        @else
          <h1 class="text-display-xl text-white !font-bold !font-family-display leading-[1.08] tracking-tight">
            {{ __('প্রাথমিক শিক্ষকদের') }}<br>
            <span class="text-gold-300">{{ __('জাতীয় নেটওয়ার্ক') }}</span>
          </h1>
        @endif

        {{-- Supporting text --}}
        <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-xl leading-relaxed">
          {{ $pageSetting?->hero_description ?? __('শিক্ষক, শিক্ষা ও উন্নয়নের জন্য একটি ঐক্যবদ্ধ ডিজিটাল প্ল্যাটফর্ম। প্রাথমিক শিক্ষার মানোন্নয়নে শিক্ষক, শিক্ষার্থী ও শিক্ষা মূলকরা এক সাথে কাজ করছেন।') }}
        </p>

        {{-- CTAs --}}
        <div class="mt-8 flex flex-wrap gap-4">
          <a href="{{ route('register') }}" class="btn btn-gold btn-lg">
            {{ __('নিবন্ধন করুন') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </a>
          <a href="{{ route('about') }}" class="btn btn-ghost btn-lg text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
            {{ __('আরও জানুন') }}
          </a>
        </div>

        {{-- Stats preview --}}
        <div class="mt-12 pt-8 border-t border-white/10">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
              <p class="text-display font-bold !font-family-display text-white leading-none">৮,৫০০+</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70 tracking-wide">{{ __('নিবন্ধিত শিক্ষক') }}</p>
            </div>
            <div>
              <p class="text-display font-bold !font-family-display text-white leading-none">৬৪</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70 tracking-wide">{{ __('জেলায় কার্যক্রম') }}</p>
            </div>
            <div>
              <p class="text-display font-bold !font-family-display text-white leading-none">১,২০০+</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70 tracking-wide">{{ __('প্রকাশিত মতামত') }}</p>
            </div>
          </div>
        </div>
      </div>

      {{-- Image Slider --}}
      <div class="lg:col-span-5 xl:col-span-6 hidden lg:block">
        <div class="relative"
             x-data="{
               slides: @js($pageSetting?->hero_slides ?: [
                 ['src' => 'https://images.unsplash.com/photo-1577896851231-70c1883b42e3?w=600&h=450&fit=crop', 'link' => route('about'), 'alt' => 'Students in classroom'],
                 ['src' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&h=450&fit=crop', 'link' => route('events'), 'alt' => 'Teacher teaching'],
                 ['src' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&h=450&fit=crop', 'link' => route('resources'), 'alt' => 'Educational resources'],
               ]),
               current: 0,
               autoplay() { setInterval(() => { this.current = (this.current + 1) % this.slides.length }, 4000) }
             }"
             x-init="autoplay()">
          {{-- Slide container --}}
          <div class="relative rounded-radius-2xl overflow-hidden shadow-2xl aspect-[4/3]">
            <template x-for="(slide, i) in slides" :key="i">
              <a :href="slide.link"
                 x-show="current === i"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute inset-0 block no-underline hover:no-underline">
                <img :src="slide.src" :alt="slide.alt"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-deep-green-950/60 via-transparent to-transparent"></div>
              </a>
            </template>

            {{-- Dots --}}
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10">
              <template x-for="(slide, i) in slides" :key="i">
                <button @click="current = i"
                        :class="current === i ? 'bg-gold-500 w-6' : 'bg-white/40 w-2'"
                        class="h-2 rounded-full transition-all duration-300"
                        :aria-label="'{{ __('Slide') }} ' + (i + 1)"></button>
              </template>
            </div>
          </div>

          {{-- Floating badges --}}
          <div class="absolute -top-4 -right-4 w-20 h-20 rounded-radius-2xl bg-gold-500 shadow-lg flex flex-col items-center justify-center text-deep-green-950 z-20">
            <span class="text-heading font-bold leading-none">২০২৬</span>
            <span class="text-micro font-semibold tracking-wider mt-0.5">{{ __('শিক্ষাবর্ষ') }}</span>
          </div>
          <div class="absolute -bottom-4 -left-4 px-4 py-3 rounded-radius-xl bg-white/10 backdrop-blur-md border border-white/10 z-20">
            <p class="text-caption font-semibold text-white/80">{{ __('৫৪,০০০+ শিক্ষার্থী উপকৃত') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('stats'))
{{-- ============================================================
     SECTION 2 — PEN AT A GLANCE
     ============================================================ --}}
<section class="relative z-10 -mt-10 pb-0" aria-label="{{ __('পেন এক নজরে') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
      <div class="stat-card !shadow-lg !border !border-border/40">
        <div class="stat-card-value !text-display !font-bold">৮,৫০০</div>
        <div class="stat-card-label !text-sm !normal-case !text-text-secondary mt-1.5">{{ __('নিবন্ধিত শিক্ষক') }}</div>
        <div class="stat-card-change positive">{{ __('সর্বশেষ মাসে +৩২০') }}</div>
      </div>
      <div class="stat-card !shadow-lg !border !border-border/40">
        <div class="stat-card-value !text-display !font-bold">১,২০০</div>
        <div class="stat-card-label !text-sm !normal-case !text-text-secondary mt-1.5">{{ __('প্রকাশিত মতামত') }}</div>
        <div class="stat-card-change positive">{{ __('গত মাসে +৮৯') }}</div>
      </div>
      <div class="stat-card !shadow-lg !border !border-border/40">
        <div class="stat-card-value !text-display !font-bold">৬৪</div>
        <div class="stat-card-label !text-sm !normal-case !text-text-secondary mt-1.5">{{ __('জেলায় কার্যক্রম') }}</div>
        <div class="stat-card-change positive">{{ __('সারাদেশে বিস্তৃত') }}</div>
      </div>
      <div class="stat-card !shadow-lg !border !border-border/40">
        <div class="stat-card-value !text-display !font-bold">২৮০</div>
        <div class="stat-card-label !text-sm !normal-case !text-text-secondary mt-1.5">{{ __('আয়োজিত ইভেন্ট') }}</div>
        <div class="stat-card-change neutral">{{ __('চলমান ১২টি') }}</div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('vision_mission'))
{{-- ============================================================
     SECTION 3 — VISION & MISSION
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('ভিশন ও মিশন') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
      {{-- Vision --}}
      <div class="card card-elevated relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-48 h-48 bg-deep-green-50 rounded-bl-radius-full -mr-16 -mt-16 transition-transform duration-500 group-hover:scale-110" aria-hidden="true"></div>
        <div class="card-body lg:!p-10 relative">
          <div class="w-14 h-14 rounded-radius-2xl bg-deep-green-500 flex items-center justify-center text-white mb-6">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </div>
          <span class="badge badge-primary badge-sm mb-3">{{ __('আমাদের লক্ষ্য') }}</span>
          <h2 class="text-heading-xl !font-bold !font-family-display text-text-primary mb-4">{{ __('ভিশন') }}</h2>
          <p class="text-body-lg text-text-secondary leading-relaxed">
            {{ __('প্রাথমিক শিক্ষার মানোন্নয়নের মাধ্যমে বাংলাদেশের প্রতিটি শিশুকে বিশ্বমানের শিক্ষা নিশ্চিত করা — যেখানে প্রতিটি শিক্ষকই একজন দক্ষ, উদ্ভাবনী ও অনুপ্রেরণাদায়ী পেশাজীবী।') }}
          </p>
        </div>
      </div>

      {{-- Mission --}}
      <div class="card card-elevated relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-48 h-48 bg-soft-blue-50 rounded-bl-radius-full -mr-16 -mt-16 transition-transform duration-500 group-hover:scale-110" aria-hidden="true"></div>
        <div class="card-body lg:!p-10 relative">
          <div class="w-14 h-14 rounded-radius-2xl bg-soft-blue-500 flex items-center justify-center text-white mb-6">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </div>
          <span class="badge badge-info badge-sm mb-3">{{ __('আমাদের পথ') }}</span>
          <h2 class="text-heading-xl !font-bold !font-family-display text-text-primary mb-4">{{ __('মিশন') }}</h2>
          <p class="text-body-lg text-text-secondary leading-relaxed">
            {{ __('শিক্ষকদের জন্য একটি ডিজিটাল সম্প্রদায় ও জ্ঞান ভাণ্ডার তৈরি করা, যেখানে তারা প্রশিক্ষণ, গবেষণা ও মতামত বিনিময়ের মাধ্যমে নিজেদের দক্ষতা বাড়াতে পারেন এবং শিক্ষার গুণগত মান উন্নত করতে পারেন।') }}
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('impact'))
{{-- ============================================================
     SECTION 4 — OUR IMPACT
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('আমাদের প্রভাব') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('আমাদের কার্যক্রম') }}"
      description="{{ __('শিক্ষার মানোন্নয়নে আমরা বিভিন্ন ক্ষেত্রে কাজ করে যাচ্ছি। নিচে আমাদের প্রধান কার্যক্রমসমূহ তুলে ধরা হলো।') }}"
      tag="{{ __('প্রোগ্রাম') }}"
      align="center" />

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-10">
      {{-- Training Programs --}}
      <div class="card card-interactive card-bordered text-center group">
        <div class="card-body py-8">
          <div class="w-14 h-14 rounded-radius-2xl bg-deep-green-50 flex items-center justify-center mx-auto mb-5 text-deep-green-600 transition-colors duration-200 group-hover:bg-deep-green-500 group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('শিক্ষক প্রশিক্ষণ') }}</h3>
          <p class="card-text text-sm">{{ __('আধুনিক শিক্ষণ পদ্ধতি, কারিকুলাম ও প্রযুক্তি বিষয়ক প্রশিক্ষণ কর্মসূচি।') }}</p>
        </div>
        <div class="card-footer !bg-transparent !border-t-0 pt-0 pb-6">
          <span class="text-caption font-medium text-deep-green-600">{{ __('২৩৪টি কর্মসূচি') }} →</span>
        </div>
      </div>

      {{-- Research Initiatives --}}
      <div class="card card-interactive card-bordered text-center group">
        <div class="card-body py-8">
          <div class="w-14 h-14 rounded-radius-2xl bg-soft-blue-50 flex items-center justify-center mx-auto mb-5 text-soft-blue-600 transition-colors duration-200 group-hover:bg-soft-blue-500 group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('গবেষণা') }}</h3>
          <p class="card-text text-sm">{{ __('প্রাথমিক শিক্ষার বিভিন্ন দিক নিয়ে গবেষণা ও জরিপ কার্যক্রম পরিচালনা।') }}</p>
        </div>
        <div class="card-footer !bg-transparent !border-t-0 pt-0 pb-6">
          <span class="text-caption font-medium text-soft-blue-600">{{ __('৪৫টি গবেষণা') }} →</span>
        </div>
      </div>

      {{-- Advocacy Campaigns --}}
      <div class="card card-interactive card-bordered text-center group">
        <div class="card-body py-8">
          <div class="w-14 h-14 rounded-radius-2xl bg-gold-50 flex items-center justify-center mx-auto mb-5 text-gold-600 transition-colors duration-200 group-hover:bg-gold-500 group-hover:text-deep-green-950">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('অ্যাডভোকেসি') }}</h3>
          <p class="card-text text-sm">{{ __('শিক্ষার গুণগত মান ও শিক্ষকদের অধিকার নিয়ে সচেতনতা ও নীতিগত কাজ।') }}</p>
        </div>
        <div class="card-footer !bg-transparent !border-t-0 pt-0 pb-6">
          <span class="text-caption font-medium text-gold-600">{{ __('২৮টি ক্যাম্পেইন') }} →</span>
        </div>
      </div>

      {{-- Community Activities --}}
      <div class="card card-interactive card-bordered text-center group">
        <div class="card-body py-8">
          <div class="w-14 h-14 rounded-radius-2xl bg-success-50 flex items-center justify-center mx-auto mb-5 text-success-600 transition-colors duration-200 group-hover:bg-success-500 group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('কমিউনিটি কার্যক্রম') }}</h3>
          <p class="card-text text-sm">{{ __('শিক্ষক, শিক্ষার্থী ও অভিভাবকদের নিয়ে কমিউনিটি উদ্যোগ ও মেলবন্ধন।') }}</p>
        </div>
        <div class="card-footer !bg-transparent !border-t-0 pt-0 pb-6">
          <span class="text-caption font-medium text-success-600">{{ __('১৫০+ ইভেন্ট') }} →</span>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('opinions'))
{{-- ============================================================
     SECTION 5 — FEATURED TEACHER OPINIONS
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('শিক্ষকদের মতামত') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('শিক্ষকদের মতামত') }}"
      description="{{ __('বাংলাদেশের প্রাথমিক শিক্ষকরা তাদের অভিজ্ঞতা, চিন্তা ও উদ্ভাবনী ধারণা শেয়ার করছেন।') }}"
      tag="{{ __('Featured') }}"
      align="center">
      <x-slot:action>
        <a href="{{ route('opinions') }}" class="btn btn-ghost btn-md">
          {{ __('সব মতামত দেখুন') }}
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </x-slot:action>
    </x-section-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse($featuredOpinions as $opinion)
        @php
          $initial = preg_match('/^[A-Za-z]/', $opinion->author->name)
            ? strtoupper(substr($opinion->author->name, 0, 1))
            : mb_substr($opinion->author->name, 0, 1);
          $categoryName = $opinion->category?->name_bn ?? $opinion->category?->name ?? __('General');
          $authorLocation = $opinion->author->designation?->label()
            . ($opinion->author->designation && $opinion->author->district ? ', ' : '')
            . ($opinion->author->district?->name ?? '');
          $colors = ['bg-deep-green-100 text-deep-green-600', 'bg-soft-blue-100 text-soft-blue-600', 'bg-gold-100 text-gold-700'];
          $avatarColor = $colors[$loop->index % 3];
          $badgeColors = ['badge-primary', 'badge-gold', 'badge-success'];
          $badgeColor = $badgeColors[$loop->index % 3];
        @endphp
        <article class="card card-bordered card-interactive group {{ $loop->last && $featuredOpinions->count() > 2 ? 'md:col-span-2 lg:col-span-1' : '' }}">
          <div class="card-body">
            <div class="flex items-center gap-2 mb-3">
              @if($opinion->category)
                <span class="badge badge-sm {{ $badgeColor }}">{{ $categoryName }}</span>
              @endif
              @if($opinion->reading_time)
                <span class="text-caption text-text-tertiary">{{ __(':min মিনিট পড়া', ['min' => $opinion->reading_time]) }}</span>
              @endif
            </div>
            <h3 class="card-title !text-heading group-hover:text-deep-green-600 transition-colors duration-150">
              <a href="{{ route('opinions.show', $opinion) }}" class="no-underline hover:no-underline text-inherit">
                {{ $opinion->title }}
              </a>
            </h3>
            <p class="card-text text-sm mt-2 line-clamp-3">
              {{ $opinion->summary ?? Str::limit(strip_tags($opinion->content), 150) }}
            </p>
            <div class="flex items-center gap-3 mt-5 pt-4 border-t border-border">
              <div class="avatar avatar-sm {{ $avatarColor }}">{{ $initial }}</div>
              <div class="flex-1 min-w-0">
                <p class="text-body-sm font-medium text-text-primary truncate">{{ $opinion->author->name }}</p>
                <p class="text-caption text-text-tertiary">{{ $authorLocation ?: $opinion->author->email }}</p>
              </div>
              <time class="text-caption text-text-tertiary whitespace-nowrap">{{ $opinion->published_at?->format('M j, Y') }}</time>
            </div>
          </div>
        </article>
      @empty
        @php
          $emptyOpinions = [
            (object)[
              'categoryName' => __('শিক্ষণ পদ্ধতি'),
              'readingTime' => __('৮ মিনিট পড়া'),
              'title' => __('শ্রেণিকক্ষে প্রযুক্তির ব্যবহার: আমার অভিজ্ঞতা'),
              'summary' => __('প্রযুক্তি কীভাবে শ্রেণিকক্ষের শিক্ষাদানকে আরও কার্যকর ও শিক্ষার্থীদের জন্য আকর্ষণীয় করে তুলতে পারে — তা নিয়ে আমার ব্যক্তিগত অভিজ্ঞতা।'),
              'initial' => 'ফ',
              'authorName' => __('ফাতেমা বেগম'),
              'location' => __('সহকারী শিক্ষক, ঢাকা'),
              'date' => __('June 12, 2026'),
              'badgeColor' => 'badge-primary',
              'avatarColor' => 'bg-deep-green-100 text-deep-green-600',
            ],
            (object)[
              'categoryName' => __('মূল্যায়ন'),
              'readingTime' => __('৬ মিনিট পড়া'),
              'title' => __('শিক্ষার্থীদের মূল্যায়নে নতুন দৃষ্টিভঙ্গি'),
              'summary' => __('শ্রেণিকক্ষের মূল্যায়ন পদ্ধতি কীভাবে আরও ন্যায্য ও কার্যকর করা যায় — ধারাবাহিক মূল্যায়নের গুরুত্ব ও প্রভাব।'),
              'initial' => 'ক',
              'authorName' => __('Karim Mia'),
              'location' => __('প্রধান শিক্ষক, রাজশাহী'),
              'date' => __('June 10, 2026'),
              'badgeColor' => 'badge-gold',
              'avatarColor' => 'bg-soft-blue-100 text-soft-blue-600',
            ],
            (object)[
              'categoryName' => __('কমিউনিটি'),
              'readingTime' => __('১০ মিনিট পড়া'),
              'title' => __('শিক্ষক সম্প্রদায়: একসাথে আমরা শক্তিশালী'),
              'summary' => __('শিক্ষকদের মধ্যে জ্ঞান ও অভিজ্ঞতা বিনিময়ের মাধ্যমে কীভাবে আমরা একে অপরের কাছ থেকে শিখতে পারি এবং আমাদের পেশাগত দক্ষতা বাড়াতে পারি।'),
              'initial' => 'ন',
              'authorName' => __('নাসরিন আক্তার'),
              'location' => __('সিনিয়র শিক্ষক, চট্টগ্রাম'),
              'date' => __('June 8, 2026'),
              'badgeColor' => 'badge-success',
              'avatarColor' => 'bg-gold-100 text-gold-700',
            ],
          ];
        @endphp
        @foreach($emptyOpinions as $i => $opinion)
          <article class="card card-bordered card-interactive group {{ $loop->last ? 'md:col-span-2 lg:col-span-1' : '' }}">
            <div class="card-body">
              <div class="flex items-center gap-2 mb-3">
                <span class="badge badge-sm {{ $opinion->badgeColor }}">{{ $opinion->categoryName }}</span>
                <span class="text-caption text-text-tertiary">{{ $opinion->readingTime }}</span>
              </div>
              <h3 class="card-title !text-heading group-hover:text-deep-green-600 transition-colors duration-150">
                {{ $opinion->title }}
              </h3>
              <p class="card-text text-sm mt-2 line-clamp-3">
                {{ $opinion->summary }}
              </p>
              <div class="flex items-center gap-3 mt-5 pt-4 border-t border-border">
                <div class="avatar avatar-sm {{ $opinion->avatarColor }}">{{ $opinion->initial }}</div>
                <div class="flex-1 min-w-0">
                  <p class="text-body-sm font-medium text-text-primary truncate">{{ $opinion->authorName }}</p>
                  <p class="text-caption text-text-tertiary">{{ $opinion->location }}</p>
                </div>
                <time class="text-caption text-text-tertiary whitespace-nowrap">{{ $opinion->date }}</time>
              </div>
            </div>
          </article>
        @endforeach
      @endforelse
    </div>
  </div>
</section>
@endif

@if($secVis('activities'))
{{-- ============================================================
     SECTION 6 — RECENT ACTIVITIES (Timeline)
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('Recent Activities') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('Recent Activities') }}"
      description="{{ __('পেন-এর সাম্প্রতিক কার্যক্রম ও আয়োজনসমূহের সংক্ষিপ্ত বিবরণ।') }}"
      align="center" />

    <div class="relative mt-12 max-w-4xl mx-auto">
      {{-- Timeline line --}}
      <div class="absolute left-[1.375rem] top-0 bottom-0 w-px bg-border hidden md:block" aria-hidden="true"></div>

      <div class="space-y-8">
        {{-- Activity 1 --}}
        <div class="relative md:pl-14 group">
          <div class="absolute left-0 top-1 hidden md:flex items-center justify-center w-11 h-11 rounded-radius-full bg-deep-green-500 text-white shadow-md z-10 group-hover:scale-110 transition-transform duration-200">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          </div>
          <div class="card card-interactive card-bordered">
            <div class="flex flex-col sm:flex-row">
              <div class="sm:w-48 sm:min-w-[12rem] bg-neutral-100 flex items-center justify-center overflow-hidden">
                <div class="aspect-[16/10] sm:aspect-auto sm:h-full w-full bg-gradient-to-br from-deep-green-100 to-deep-green-50 flex items-center justify-center">
                  <svg class="w-12 h-12 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
              </div>
              <div class="card-body flex-1">
                <div class="flex items-center gap-2 mb-2">
                  <span class="badge badge-sm badge-primary">{{ __('প্রশিক্ষণ') }}</span>
                  <time class="text-caption text-text-tertiary">{{ __('১৫ জুন, ২০২৬') }}</time>
                </div>
                <h3 class="card-title !text-heading mb-2">{{ __('বার্ষিক শিক্ষক প্রশিক্ষণ কর্মশালা') }}</h3>
                <p class="card-text text-sm">{{ __('সারা বাংলাদেশ থেকে ২০০+ শিক্ষকের অংশগ্রহণে তিনদিনব্যাপী বার্ষিক প্রশিক্ষণ কর্মশালা অনুষ্ঠিত হয়েছে। আধুনিক শিক্ষণ পদ্ধতি ও ডিজিটাল টুলস নিয়ে হাতে-কলমে প্রশিক্ষণ দেওয়া হয়।') }}</p>
                <a href="#" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
                  {{ __('Details') }}
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
              </div>
            </div>
          </div>
        </div>

        {{-- Activity 2 --}}
        <div class="relative md:pl-14 group">
          <div class="absolute left-0 top-1 hidden md:flex items-center justify-center w-11 h-11 rounded-radius-full bg-gold-500 text-deep-green-950 shadow-md z-10 group-hover:scale-110 transition-transform duration-200">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <div class="card card-interactive card-bordered">
            <div class="flex flex-col sm:flex-row">
              <div class="sm:w-48 sm:min-w-[12rem] bg-neutral-100 flex items-center justify-center overflow-hidden">
                <div class="aspect-[16/10] sm:aspect-auto sm:h-full w-full bg-gradient-to-br from-gold-100 to-gold-50 flex items-center justify-center">
                  <svg class="w-12 h-12 text-gold-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
              </div>
              <div class="card-body flex-1">
                <div class="flex items-center gap-2 mb-2">
                  <span class="badge badge-sm badge-gold">{{ __('অ্যাডভোকেসি') }}</span>
                  <time class="text-caption text-text-tertiary">{{ __('June 12, 2026') }}</time>
                </div>
                <h3 class="card-title !text-heading mb-2">{{ __('প্রাথমিক শিক্ষা নীতি সংলাপ') }}</h3>
                <p class="card-text text-sm">{{ __('শিক্ষা মূলক, নীতিনির্ধারক ও শিক্ষকদের অংশগ্রহণে প্রাথমিক শিক্ষার ভবিষ্যৎ নিয়ে জাতীয় সংলাপ অনুষ্ঠিত। শিক্ষার গুণগত মান ও শিক্ষকদের প্রয়োজনীয়তা নিয়ে আলোচনা।') }}</p>
                <a href="#" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
                  {{ __('Details') }}
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
              </div>
            </div>
          </div>
        </div>

        {{-- Activity 3 --}}
        <div class="relative md:pl-14 group">
          <div class="absolute left-0 top-1 hidden md:flex items-center justify-center w-11 h-11 rounded-radius-full bg-soft-blue-500 text-white shadow-md z-10 group-hover:scale-110 transition-transform duration-200">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </div>
          <div class="card card-interactive card-bordered">
            <div class="flex flex-col sm:flex-row">
              <div class="sm:w-48 sm:min-w-[12rem] bg-neutral-100 flex items-center justify-center overflow-hidden">
                <div class="aspect-[16/10] sm:aspect-auto sm:h-full w-full bg-gradient-to-br from-soft-blue-100 to-soft-blue-50 flex items-center justify-center">
                  <svg class="w-12 h-12 text-soft-blue-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
              </div>
              <div class="card-body flex-1">
                <div class="flex items-center gap-2 mb-2">
                  <span class="badge badge-sm badge-info">{{ __('গবেষণা') }}</span>
                  <time class="text-caption text-text-tertiary">{{ __('June 8, 2026') }}</time>
                </div>
                <h3 class="card-title !text-heading mb-2">{{ __('প্রাথমিক শিক্ষা জরিপ ২০২৬') }}</h3>
                <p class="card-text text-sm">{{ __('দেশব্যাপী প্রাথমিক শিক্ষার বর্তমান অবস্থা নিয়ে বৃহৎ আকারের জরিপ সম্পন্ন। ৬৪ জেলার ৫০০+ বিদ্যালয়ের তথ্য সংগ্রহ ও বিশ্লেষণ করা হয়েছে।') }}</p>
                <a href="#" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
                  {{ __('Details') }}
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('events'))
{{-- ============================================================
     SECTION 7 — UPCOMING EVENTS
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('Upcoming Events') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('Upcoming Events') }}"
      description="{{ __('আগামী দিনের গুরুত্বপূর্ণ আয়োজনসমূহ। নিবন্ধন করুন এবং অংশ নিন।') }}"
      tag="{{ __('Events') }}"
      align="center">
      <x-slot:action>
        <a href="{{ route('events') }}" class="btn btn-ghost btn-md">
          {{ __('সব ইভেন্ট দেখুন') }}
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </x-slot:action>
    </x-section-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      {{-- Event 1 --}}
      <div class="card card-bordered group">
        <div class="relative">
          <div class="absolute top-4 left-4 z-10 flex flex-col items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-radius-xl bg-white/90 backdrop-blur-sm shadow-md">
            <span class="text-heading font-bold text-deep-green-600 leading-none">২৫</span>
            <span class="text-micro font-semibold text-text-tertiary uppercase tracking-wider">{{ __('June') }}</span>
          </div>
          <div class="h-40 bg-gradient-to-br from-deep-green-100 to-deep-green-50 flex items-center justify-center">
            <svg class="w-16 h-16 text-deep-green-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
        </div>
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <span class="badge badge-sm badge-primary">{{ __('শারীরিক') }}</span>
            <span class="text-caption text-text-tertiary flex items-center gap-1">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              {{ __('ঢাকা') }}
            </span>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('বার্ষিক শিক্ষক সম্মেলন ২০২৬') }}</h3>
          <p class="card-text text-sm">{{ __('সারাদেশের শিক্ষকদের নিয়ে বার্ষিক সম্মেলন। থাকছে কর্মশালা, সেমিনার ও নেটওয়ার্কিং।') }}</p>
          <div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
            <span class="text-caption text-text-tertiary">{{ __('সকাল ৯টা - বিকাল ৫টা') }}</span>
            <a href="#" class="btn btn-primary btn-sm">{{ __('Register') }}</a>
          </div>
        </div>
      </div>

      {{-- Event 2 --}}
      <div class="card card-bordered group">
        <div class="relative">
          <div class="absolute top-4 left-4 z-10 flex flex-col items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-radius-xl bg-white/90 backdrop-blur-sm shadow-md">
            <span class="text-heading font-bold text-deep-green-600 leading-none">৩০</span>
            <span class="text-micro font-semibold text-text-tertiary uppercase tracking-wider">{{ __('June') }}</span>
          </div>
          <div class="h-40 bg-gradient-to-br from-gold-100 to-gold-50 flex items-center justify-center">
            <svg class="w-16 h-16 text-gold-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
        </div>
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <span class="badge badge-sm badge-gold">{{ __('Online') }}</span>
            <span class="text-caption text-text-tertiary flex items-center gap-1">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
              {{ __('জুম') }}
            </span>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('শ্রেণিকক্ষে প্রযুক্তি: ওয়েবিনার') }}</h3>
          <p class="card-text text-sm">{{ __('আধুনিক শিক্ষণ প্রযুক্তি নিয়ে বিশেষজ্ঞদের সাথে অনলাইন ওয়েবিনার। অংশগ্রহণ বিনামূল্যে।') }}</p>
          <div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
            <span class="text-caption text-text-tertiary">{{ __('বিকাল ৩টা - ৫টা') }}</span>
            <a href="#" class="btn btn-primary btn-sm">{{ __('Register') }}</a>
          </div>
        </div>
      </div>

      {{-- Event 3 --}}
      <div class="card card-bordered group">
        <div class="relative">
          <div class="absolute top-4 left-4 z-10 flex flex-col items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-radius-xl bg-white/90 backdrop-blur-sm shadow-md">
            <span class="text-heading font-bold text-deep-green-600 leading-none">৫</span>
            <span class="text-micro font-semibold text-text-tertiary uppercase tracking-wider">{{ __('July') }}</span>
          </div>
          <div class="h-40 bg-gradient-to-br from-success-100 to-success-50 flex items-center justify-center">
            <svg class="w-16 h-16 text-success-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
        </div>
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <span class="badge badge-sm badge-success">{{ __('শারীরিক') }}</span>
            <span class="text-caption text-text-tertiary flex items-center gap-1">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              {{ __('চট্টগ্রাম') }}
            </span>
          </div>
          <h3 class="card-title !text-heading mb-2">{{ __('শিক্ষক-অভিভাবক মতবিনিময় সভা') }}</h3>
          <p class="card-text text-sm">{{ __('শিক্ষক ও অভিভাবকদের মধ্যে সেতুবন্ধন তৈরি এবং শিক্ষার্থীদের অগ্রগতি নিয়ে আলোচনা।') }}</p>
          <div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
            <span class="text-caption text-text-tertiary">{{ __('সকাল ১০টা - দুপুর ১২টা') }}</span>
            <a href="#" class="btn btn-gold btn-sm">{{ __('Register') }}</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('executive_message'))
@php
  $execMsg = $sections['executive_message'] ?? [];
  $presidentName = $execMsg['name'] ?? __('অধ্যাপক ড. আব্দুল্লাহ আল-মামুন');
  $presidentTitle = __('সভাপতি, প্রাথমিক শিক্ষা নেটওয়ার্ক');
  $messageText = $execMsg['message'] ?? __('প্রাথমিক শিক্ষাই একটি জাতির ভিত্তি। প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) সেই ভিত্তিকে শক্তিশালী করতে কাজ করে যাচ্ছে। আমাদের লক্ষ্য হলো প্রতিটি শিক্ষককে প্রয়োজনীয় প্রশিক্ষণ, সম্পদ ও সহায়তা প্রদান করা, যাতে তারা আমাদের শিশুদের বিশ্বমানের শিক্ষা দিতে পারেন। আমি আপনাদের সবাইকে এই যাত্রায় আমাদের সাথে যোগ দেওয়ার আহ্বান জানাচ্ছি।');
  $messageDate = $execMsg['date'] ?? __('জুন ২০২৬');
  $presidentImage = $execMsg['image'] ?? null;
@endphp
{{-- ============================================================
     SECTION 8 — EXECUTIVE MESSAGE
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('Messages') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="card card-elevated overflow-hidden">
      <div class="grid grid-cols-1 lg:grid-cols-5">
        {{-- Photo area --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-deep-green-700 to-deep-green-900 flex items-center justify-center p-8 lg:p-12 min-h-[16rem] lg:min-h-full">
          <div class="text-center">
            <div class="w-28 h-28 lg:w-36 lg:h-36 rounded-radius-full bg-white/10 border-4 border-white/20 mx-auto flex items-center justify-center overflow-hidden shadow-xl">
              @if($presidentImage)
                <img src="{{ $presidentImage }}" alt="{{ $presidentName }}" class="w-full h-full object-cover">
              @else
                <svg class="w-16 h-16 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              @endif
            </div>
            <h3 class="mt-5 text-heading font-bold text-white !font-family-display">{{ $presidentName }}</h3>
            <p class="text-body-sm text-deep-green-200 mt-1">{{ $presidentTitle }}</p>
          </div>
        </div>

        {{-- Message area --}}
        <div class="lg:col-span-3 p-8 lg:p-12 xl:p-16 flex flex-col justify-center">
          <span class="badge badge-primary badge-sm mb-4">{{ $secTitle('executive_message', __('সভাপতির বার্তা')) }}</span>
          <div class="flex gap-3">
            <svg class="w-8 h-8 mt-1 shrink-0 text-deep-green-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/></svg>
            <blockquote>
              <p class="text-body-lg text-text-primary leading-relaxed italic font-medium">
                {{ $messageText }}
              </p>
            </blockquote>
          </div>
          <div class="mt-6 pt-6 border-t border-border flex items-center justify-between">
            <div>
              <p class="text-body-sm font-semibold text-text-primary">{{ $presidentName }}</p>
              <p class="text-caption text-text-tertiary">{{ $presidentTitle }}</p>
            </div>
            <span class="text-caption text-text-tertiary">{{ $messageDate }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('news'))
{{-- ============================================================
     SECTION 9 — PEN NEWS
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('পেন নিউজ') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('পেন নিউজ') }}"
      description="{{ __('প্রাথমিক শিক্ষা নেটওয়ার্কের সর্বশেষ সংবাদ ও ঘোষণা।') }}"
      tag="{{ __('সংবাদ') }}"
      align="center" />

    <div class="mt-10">
      <a href="https://primaryeducationnews.com" target="_blank" rel="noopener noreferrer"
         class="block no-underline hover:no-underline group">
        <div class="card card-bordered card-interactive overflow-hidden text-center">
          <div class="h-44 bg-deep-green-800 flex items-center justify-center overflow-hidden">
            <img src="{{ asset('images/primary-education-news.jpg') }}" alt="প্রাথমিক শিক্ষা নিউজ"
                 class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-300">
          </div>
          <div class="card-body">
            <span class="badge badge-sm badge-primary mb-3">{{ __('নিউজ পোর্টাল') }}</span>
            <h3 class="card-title !text-heading group-hover:text-deep-green-600 transition-colors">{{ __('প্রাথমিক শিক্ষা নিউজ') }}</h3>
            <p class="card-text text-sm mt-2">{{ __('প্রাথমিক শিক্ষার সর্বশেষ সংবাদ, ঘোষণা ও তথ্য জানতে ভিজিট করুন আমাদের নিউজ পোর্টাল।') }}</p>
            <div class="mt-5 pt-4 border-t border-border">
              <span class="inline-flex items-center gap-2 text-sm font-medium text-deep-green-600 group-hover:text-deep-green-700">
                {{ __('ভিজিট করুন') }}
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </span>
            </div>
          </div>
        </div>
      </a>
    </div>
  </div>
</section>
@endif

@if($secVis('membership_cta'))
{{-- ============================================================
     SECTION 10 — MEMBERSHIP CTA
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('সদস্যতা') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
      {{-- Benefits --}}
      <div>
        <span class="badge badge-primary badge-sm mb-4">{{ __('সদস্যতা') }}</span>
        <h2 class="text-display text-text-primary !font-bold !font-family-display leading-tight">
          {{ __('পেন-এ যোগ দিন') }}<br>
          <span class="text-deep-green-500">{{ __('শিক্ষার পরিবর্তনের অংশ হোন') }}</span>
        </h2>
        <p class="mt-4 text-body-lg text-text-secondary leading-relaxed">
          {{ __('প্রাথমিক শিক্ষা নেটওয়ার্কে যোগ দিয়ে আপনি পাচ্ছেন শিক্ষক সম্প্রদায়, জ্ঞান ভাণ্ডার, প্রশিক্ষণ ও ইভেন্ট — সবকিছু এক জায়গায়।') }}
        </p>

        <div class="grid sm:grid-cols-2 gap-4 mt-8">
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-radius-lg bg-deep-green-50 flex items-center justify-center text-deep-green-600 flex-shrink-0 mt-0.5">
              <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-text-primary">{{ __('শিক্ষক সম্প্রদায়') }}</p>
              <p class="text-caption text-text-tertiary mt-0.5">{{ __('৮,৫০০+ শিক্ষকের নেটওয়ার্ক') }}</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-radius-lg bg-soft-blue-50 flex items-center justify-center text-soft-blue-600 flex-shrink-0 mt-0.5">
              <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-text-primary">{{ __('জ্ঞান ভাণ্ডার') }}</p>
              <p class="text-caption text-text-tertiary mt-0.5">{{ __('৫০০+ রিসোর্স ও মডিউল') }}</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-radius-lg bg-gold-50 flex items-center justify-center text-gold-600 flex-shrink-0 mt-0.5">
              <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-text-primary">{{ __('ইভেন্ট ও প্রশিক্ষণ') }}</p>
              <p class="text-caption text-text-tertiary mt-0.5">{{ __('২৮০+ ইভেন্ট ও কর্মশালা') }}</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-radius-lg bg-success-50 flex items-center justify-center text-success-600 flex-shrink-0 mt-0.5">
              <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-text-primary">{{ __('মতামত প্রকাশ') }}</p>
              <p class="text-caption text-text-tertiary mt-0.5">{{ __('আপনার অভিজ্ঞতা শেয়ার করুন') }}</p>
            </div>
          </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-4">
          <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
            {{ __('বিনামূল্যে নিবন্ধন করুন') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
          <a href="{{ route('login') }}" class="btn btn-secondary btn-lg">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            {{ __('ইতিমধ্যে সদস্য? লগইন') }}
          </a>
        </div>
      </div>

      {{-- Visual --}}
      <div class="hidden lg:block" aria-hidden="true">
        <div class="relative">
          <div class="rounded-radius-2xl bg-gradient-to-br from-deep-green-500 to-deep-green-700 p-0.5">
            <div class="rounded-radius-2xl bg-surface overflow-hidden">
              <div class="p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-border">
                  <div class="w-3 h-3 rounded-radius-full bg-error-400"></div>
                  <div class="w-3 h-3 rounded-radius-full bg-gold-400"></div>
                  <div class="w-3 h-3 rounded-radius-full bg-success-400"></div>
                  <span class="text-caption text-text-tertiary ml-2">{{ __('pen.edu.bd/dashboard') }}</span>
                </div>
                <div class="space-y-4">
                  <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-radius-lg bg-deep-green-50 flex items-center justify-center text-deep-green-600 text-xs font-bold">আ</div><div class="flex-1"><div class="h-3 w-48 bg-neutral-200 rounded-radius-sm"></div><div class="h-2 w-32 bg-neutral-100 rounded-radius-sm mt-1.5"></div></div></div>
                  <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-radius-lg bg-soft-blue-50 flex items-center justify-center text-soft-blue-600 text-xs font-bold">ক</div><div class="flex-1"><div class="h-3 w-40 bg-neutral-200 rounded-radius-sm"></div><div class="h-2 w-28 bg-neutral-100 rounded-radius-sm mt-1.5"></div></div></div>
                  <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-radius-lg bg-gold-50 flex items-center justify-center text-gold-600 text-xs font-bold">ন</div><div class="flex-1"><div class="h-3 w-52 bg-neutral-200 rounded-radius-sm"></div><div class="h-2 w-36 bg-neutral-100 rounded-radius-sm mt-1.5"></div></div></div>
                  <div class="flex items-center gap-3"><div class="w-8 h-8 rounded-radius-lg bg-success-50 flex items-center justify-center text-success-600 text-xs font-bold">স</div><div class="flex-1"><div class="h-3 w-36 bg-neutral-200 rounded-radius-sm"></div><div class="h-2 w-24 bg-neutral-100 rounded-radius-sm mt-1.5"></div></div></div>
                </div>
                <div class="mt-6 pt-4 border-t border-border">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-6 h-6 rounded-radius-full bg-deep-green-100 text-deep-green-600 flex items-center justify-center text-micro font-bold">প</div><span class="text-caption text-text-tertiary">{{ __('২৪ জন অনলাইনে') }}</span></div>
                    <span class="text-caption font-medium text-deep-green-600">{{ __('Dashboard') }} →</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- Floating stat --}}
          <div class="absolute -bottom-4 -right-4 px-5 py-3 rounded-radius-xl bg-white shadow-dropdown border border-border">
            <p class="text-sm font-semibold text-text-primary">{{ __('১০০% বিনামূল্যে') }}</p>
            <p class="text-caption text-text-tertiary">{{ __('সকল শিক্ষকের জন্য উন্মুক্ত') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

@if($secVis('partners'))
{{-- ============================================================
     SECTION 11 — PARTNERS
     ============================================================ --}}
<section class="py-16 md:py-20" aria-label="{{ __('অংশীদার') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      title="{{ __('আমাদের অংশীদার') }}"
      description="{{ __('প্রাথমিক শিক্ষা নেটওয়ার্ক গর্বিতভাবে নিম্নলিখিত প্রতিষ্ঠানের সাথে কাজ করছে।') }}"
      align="center" />

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 md:gap-8 mt-10">
      @forelse($partners as $partner)
        <a href="{{ $partner->url ?: '#' }}" target="{{ $partner->url ? '_blank' : '_self' }}"
           rel="{{ $partner->url ? 'noopener noreferrer' : '' }}"
           class="flex items-center justify-center h-20 px-4 rounded-radius-xl bg-surface border border-border hover:shadow-card-hover hover:-translate-y-0.5 transition-all duration-300 no-underline hover:no-underline group">
          @if($partner->logo)
            <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}"
                 class="max-h-10 max-w-full object-contain opacity-60 group-hover:opacity-100 transition-opacity duration-300">
          @else
            <span class="text-sm font-semibold text-text-tertiary group-hover:text-text-primary transition-colors text-center px-2">
              {{ $partner->name }}
            </span>
          @endif
        </a>
      @empty
        @for($i = 1; $i <= 6; $i++)
          <div class="flex items-center justify-center h-20 px-4 rounded-radius-xl bg-surface border border-border">
            <div class="w-full h-10 bg-neutral-100 rounded-radius-md flex items-center justify-center">
              <div class="flex items-center gap-2 opacity-40">
                <div class="w-6 h-6 rounded-radius-sm bg-deep-green-200"></div>
                <span class="text-caption font-semibold text-text-tertiary tracking-wider uppercase">{{ __('অংশীদার :num', ['num' => $i]) }}</span>
              </div>
            </div>
          </div>
        @endfor
      @endforelse
    </div>
  </div>
</section>
@endif

@if($secVis('final_cta'))
{{-- ============================================================
     SECTION 12 — FINAL CTA
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28" aria-label="{{ __('চূড়ান্ত আহ্বান') }}">
  {{-- Decorative elements --}}
  <div class="absolute inset-0 opacity-[0.05]"
       style="background-image: radial-gradient(circle at 30% 40%, rgba(200,149,46,0.5) 0%, transparent 40%), radial-gradient(circle at 70% 60%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 opacity-[0.03]"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.04) 2rem, rgba(0,0,0,0.04) 2.1rem);"
       aria-hidden="true"></div>

  <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="badge badge-gold badge-sm mb-5 inline-block">{{ __('আজই শুরু করুন') }}</span>

    <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
      {{ __('একসাথে গড়ি') }}<br>
      <span class="text-gold-300">{{ __('প্রাথমিক শিক্ষার ভবিষ্যৎ') }}</span>
    </h2>

    <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-xl mx-auto leading-relaxed">
      {{ __('৮,৫০০+ শিক্ষকের সাথে যোগ দিন। আপনার অভিজ্ঞতা শেয়ার করুন, নতুন কিছু শিখুন এবং প্রাথমিক শিক্ষার মানোন্নয়নে অবদান রাখুন।') }}
    </p>

    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="{{ route('register') }}" class="btn btn-gold btn-xl">
        {{ __('বিনামূল্যে নিবন্ধন করুন') }}
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
      <a href="{{ route('about') }}" class="btn btn-ghost btn-xl text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
        {{ __('আমাদের সম্পর্কে জানুন') }}
      </a>
    </div>

    <p class="mt-8 text-caption text-deep-green-200/60">
      {{ __('ইতিমধ্যে ৮,৫০০+ শিক্ষক, ৬৪ জেলা, ২৮০+ ইভেন্ট — আপনার জন্য অপেক্ষা করছে') }}
    </p>
  </div>
</section>
@endif

@endsection
