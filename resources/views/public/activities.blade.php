@extends('layouts.public')

@section('title', 'কার্যক্রম | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — আমাদের কার্যক্রম, প্রশিক্ষণ, গবেষণা, অ্যাডভোকেসি ও কমিউনিটি উদ্যোগসমূহ।')

@section('content')
@php
  $sections = $pageSetting?->sections ?? [];
  $secVis = fn($key) => $sections[$key]['visible'] ?? true;
  $secTitle = fn($key, $default) => $sections[$key]['title'] ?? $default;
  $bn = fn($n) => str_replace(range(0,9), ['০','১','২','৩','৪','৫','৬','৭','৮','৯'], (string)$n);
@endphp

@if($secVis('hero'))
{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="bg-gradient-to-br from-black via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight max-w-4xl">
      {{ $pageSetting?->hero_title ?? __('আমাদের কার্যক্রম') }}
    </h1>
    @if($pageSetting?->hero_subtitle)
    <p class="mt-3 text-xl md:text-2xl text-gold-300 font-semibold max-w-3xl">
      {{ $pageSetting->hero_subtitle }}
    </p>
    @endif
    <p class="mt-4 text-lg text-white/60 max-w-2xl">
      {{ $pageSetting?->hero_description ?? __('প্রাথমিক শিক্ষা নেটওয়ার্ক সারা বাংলাদেশে শিক্ষক প্রশিক্ষণ, গবেষণা, অ্যাডভোকেসি ও কমিউনিটি কার্যক্রম পরিচালনা করে যাচ্ছে।') }}
    </p>
    <div class="mt-8">
      <a href="#featured" class="btn btn-gold btn-lg">
        {{ $sections['hero']['cta'] ?? __('বৈশিষ্ট্যযুক্ত কার্যক্রম') }}
      </a>
    </div>
  </div>
</section>
@endif


@if($secVis('featured'))
{{-- ============================================================
     SECTION 2 — FEATURED ACTIVITY
     ============================================================ --}}
<section id="featured" class="py-16 md:py-24" aria-label="{{ __('বৈশিষ্ট্যযুক্ত কার্যক্রম') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $sections['featured']['tag'] ?? __('Featured') }}"
      title="{{ $sections['featured']['title'] ?? __('বার্ষিক শিক্ষক প্রশিক্ষণ কর্মসূচি') }}"
      description="{{ $sections['featured']['s_desc'] ?? __('পেনের সবচেয়ে বড় ও প্রভাবশালী কর্মসূচি — সারা বাংলাদেশ থেকে হাজার হাজার শিক্ষকের অংশগ্রহণে তিনদিনব্যাপী নিবিড় প্রশিক্ষণ শিবির।') }}" />

    <div class="card card-elevated overflow-hidden mt-10">
      <div class="grid lg:grid-cols-5">
        {{-- Image --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-deep-green-600 to-deep-green-800 min-h-[16rem] lg:min-h-full flex items-center justify-center p-8 @if(!empty($sections['featured']['image']) || !empty($sections['featured']['image_url'])) overflow-hidden relative @endif">
          @php $featuredImg = $sections['featured']['image'] ?? $sections['featured']['image_url'] ?? null; @endphp
          @if(!empty($featuredImg))
            <img src="{{ $featuredImg }}" alt="{{ $sections['featured']['image_label'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover">
          @else
          <div class="text-center">
            <div class="w-24 h-24 mx-auto rounded-radius-2xl bg-white/10 border border-white/20 flex items-center justify-center">
              <svg class="w-12 h-12 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
              </svg>
            </div>
            <p class="mt-4 text-body-sm text-deep-green-200 font-medium">{{ $sections['featured']['image_label'] ?? __('বার্ষিক প্রশিক্ষণ ২০২৬') }}</p>
            <p class="text-caption text-deep-green-300/70">{{ $sections['featured']['image_credit'] ?? __('ছবি: ঢাকা বিভাগীয় সেশন') }}</p>
          </div>
          @endif
        </div>

        {{-- Content --}}
        <div class="lg:col-span-3 p-8 lg:p-12 xl:p-14 flex flex-col justify-center">
          <div class="flex flex-wrap gap-2 mb-4">
            @php
              $badgesFrom = $sections['featured']['badges'] ?? [];
              if (empty($badgesFrom) && !empty($sections['featured']['badges_csv'])) {
                $badgesFrom = array_map('trim', explode(',', $sections['featured']['badges_csv']));
              }
              $badges = $badgesFrom ?: ['প্রশিক্ষণ', 'বার্ষিক', 'শারীরিক'];
              $badgeClasses = ['badge-primary', 'badge-gold', 'badge-success'];
            @endphp
            @foreach($badges as $bi => $badge)
            <span class="badge badge-sm {{ $badgeClasses[$bi % count($badgeClasses)] }}">{{ $badge }}</span>
            @endforeach
          </div>

          <h3 class="text-heading-xl text-text-primary font-bold !font-family-display">
            {{ $sections['featured']['heading'] ?? __('শিক্ষক প্রশিক্ষণ ও পেশাগত উন্নয়ন') }}
          </h3>
          <p class="mt-4 text-body-lg text-text-secondary leading-relaxed">
            {{ $sections['featured']['detail'] ?? __('বার্ষিক শিক্ষক প্রশিক্ষণ কর্মসূচি পেনের ফ্ল্যাগশিপ প্রোগ্রাম। প্রতিবছর জুন-জুলাই মাসে ৬৪ জেলা থেকে ৫০০+ শিক্ষক সরাসরি অংশগ্রহণ করেন এবং আরও ২,০০০+ শিক্ষক অনলাইনে যুক্ত হন। প্রশিক্ষণে আধুনিক শিক্ষণ পদ্ধতি, ডিজিটাল টুলস, শ্রেণিকক্ষ ব্যবস্থাপনা ও শিক্ষার্থী মূল্যায়ন — এই চারটি মডিউল কভার করা হয়।') }}
          </p>

          {{-- Impact stats --}}
          @php $stats = $sections['featured']['stats'] ?? [['value' => '২,৫০০+', 'label' => __('শিক্ষক প্রশিক্ষিত')], ['value' => '৬৪', 'label' => __('জেলা থেকে')], ['value' => '৯২%', 'label' => __('সন্তুষ্টির হার')]]; @endphp
          @if(count($stats))
          <div class="grid grid-cols-{{ min(count($stats), 4) }} gap-6 mt-8 p-5 rounded-radius-xl bg-surface-secondary">
            @foreach($stats as $stat)
            <div class="text-center">
              <p class="text-display-sm text-deep-green-600 !font-bold !font-family-display">{{ $stat['value'] }}</p>
              <p class="text-caption text-text-tertiary mt-1">{{ $stat['label'] }}</p>
            </div>
            @endforeach
          </div>
          @endif

          <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ $sections['featured']['button_url'] ?? '#' }}" class="btn btn-primary btn-lg">
              {{ $sections['featured']['button_text'] ?? __('সম্পূর্ণ বিবরণ') }}
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
            <a href="{{ route('register') }}" class="btn btn-ghost btn-lg">
              {{ $sections['featured']['button_secondary'] ?? __('পরবর্তী সেশনে নিবন্ধন') }}
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


@endif

@if($secVis('categories'))
{{-- ============================================================
     SECTION 3 — ACTIVITY CATEGORIES
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('কার্যক্রমের শ্রেণী') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('শ্রেণী') }}"
      title="{{ __('আমাদের কার্যক্রমের ক্ষেত্র') }}"
      description="{{ __('পেন ছয়টি মূল ক্ষেত্রে কাজ করে — প্রতিটি ক্ষেত্রেই রয়েছে নির্দিষ্ট লক্ষ্য, কার্যক্রম ও প্রভাব।') }}"
      align="center" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-10">
      @php
        $catItems = $sections['categories']['items'] ?? [];
        $catDefaults = [
          ['icon' => 'training', 'title' => __('শিক্ষা ও প্রশিক্ষণ'), 'description' => __('শিক্ষকদের পেশাগত দক্ষতা বৃদ্ধিতে আধুনিক শিক্ষণ পদ্ধতি, কারিকুলাম বাস্তবায়ন ও প্রযুক্তি ব্যবহার বিষয়ক প্রশিক্ষণ।'), 'color' => 'bg-deep-green-50 text-deep-green-600', 'hover' => 'group-hover:bg-deep-green-500 group-hover:text-white'],
          ['icon' => 'research', 'title' => __('গবেষণা ও উদ্ভাবন'), 'description' => __('প্রাথমিক শিক্ষার বিভিন্ন দিক নিয়ে গবেষণা, জরিপ ও তথ্য বিশ্লেষণ — প্রমাণ-ভিত্তিক নীতি সুপারিশ ও উদ্ভাবনী প্রোগ্রাম।'), 'color' => 'bg-soft-blue-50 text-soft-blue-600', 'hover' => 'group-hover:bg-soft-blue-500 group-hover:text-white'],
          ['icon' => 'community', 'title' => __('শিক্ষক কমিউনিটি'), 'description' => __('শিক্ষক, শিক্ষার্থী ও অভিভাবকদের নিয়ে কমিউনিটি উদ্যোগ, সামাজিক কার্যক্রম ও পেশাগত মেলবন্ধন সৃষ্টি।'), 'color' => 'bg-success-50 text-success-600', 'hover' => 'group-hover:bg-success-500 group-hover:text-white'],
          ['icon' => 'knowledge', 'title' => __('জ্ঞান বিনিময়'), 'description' => __('শিক্ষকদের মধ্যে অভিজ্ঞতা, রিসোর্স ও জ্ঞান শেয়ারিং — সেমিনার, কর্মশালা ও অনলাইন প্ল্যাটফর্মের মাধ্যমে।'), 'color' => 'bg-gold-50 text-gold-600', 'hover' => 'group-hover:bg-gold-500 group-hover:text-deep-green-950'],
        ];
        $catIcons = [
          'training' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
          'research' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
          'community' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
          'knowledge' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        ];
      @endphp

      @foreach($catDefaults as $i => $default)
        @php $item = $catItems[$i] ?? []; @endphp
        <div class="card card-interactive card-bordered text-center group">
          <div class="card-body py-8">
            <div class="w-14 h-14 rounded-radius-2xl {{ $default['color'] }} flex items-center justify-center mx-auto mb-5 transition-colors duration-200 {{ $default['hover'] }}">
              {!! $catIcons[$default['icon']] !!}
            </div>
            <h3 class="card-title !text-heading mb-2">{{ $item['title'] ?? $default['title'] }}</h3>
            <p class="card-text text-sm">{{ $item['description'] ?? $default['description'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


@endif

@if($secVis('timeline'))
{{-- ============================================================
     SECTION 4 — IMPACT TIMELINE
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('প্রভাব সময়রেখা') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('সময়রেখা') }}"
      title="{{ __('পেনের কার্যক্রমের মাইলফলক') }}"
      description="{{ __('প্রতিষ্ঠালগ্ন থেকে আজ অবধি পেনের গুরুত্বপূর্ণ কার্যক্রম, অর্জন ও মাইলফলক।') }}" />

    <div class="relative mt-12 max-w-4xl mx-auto">
      <div class="absolute left-[1.375rem] top-0 bottom-0 w-px bg-border hidden md:block" aria-hidden="true"></div>

      @php
        $milestoneStyles = [
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>', 'color' => 'bg-deep-green-500 text-white', 'badge' => __('প্রশিক্ষণ'), 'badge_color' => 'badge-primary'],
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>', 'color' => 'bg-gold-500 text-deep-green-950', 'badge' => __('ক্যাম্পেইন'), 'badge_color' => 'badge-gold'],
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>', 'color' => 'bg-soft-blue-500 text-white', 'badge' => __('গবেষণা'), 'badge_color' => 'badge-info'],
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>', 'color' => 'bg-success-500 text-white', 'badge' => __('কমিউনিটি'), 'badge_color' => 'badge-success'],
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>', 'color' => 'bg-info-500 text-white', 'badge' => __('উদ্ভাবন'), 'badge_color' => 'badge-primary'],
          ['icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>', 'color' => 'bg-deep-green-500 text-white', 'badge' => __('অর্জন'), 'badge_color' => 'badge-gold'],
        ];
        $milestones = $sections['timeline']['items'] ?? [
          ['title' => __('প্রথম বার্ষিক শিক্ষক প্রশিক্ষণ'), 'description' => __('২০০ শিক্ষকের অংশগ্রহণে পেনের প্রথম বার্ষিক প্রশিক্ষণ কর্মসূচি অনুষ্ঠিত। ৪টি মডিউলে হাতে-কলমে প্রশিক্ষণ।'), 'date' => __('জুন ২০১৯')],
          ['title' => __('জাতীয় শিক্ষক কণ্ঠস্বর ক্যাম্পেইন'), 'description' => __('প্রাথমিক শিক্ষা নীতিমালায় শিক্ষকদের মতামত অন্তর্ভুক্তির লক্ষ্যে জাতীয় অ্যাডভোকেসি ক্যাম্পেইন শুরু। ১৫,০০০+ শিক্ষক অংশ নেন।'), 'date' => __('মার্চ ২০২০')],
          ['title' => __('প্রাথমিক শিক্ষা জরিপ ২০২২'), 'description' => __('৬৪ জেলার ৫০০+ বিদ্যালয়ের তথ্য নিয়ে দেশের সবচেয়ে বড় প্রাথমিক শিক্ষা জরিপ সম্পন্ন। ফলাফল নীতিনির্ধারকদের কাছে উপস্থাপন।'), 'date' => __('আগস্ট ২০২২')],
          ['title' => __('শিক্ষক সম্প্রদায় মেলবন্ধন'), 'description' => __('সারাদেশের শিক্ষকদের নিয়ে কমিউনিটি মেলবন্ধন কর্মসূচি। জেলা পর্যায়ে নিয়মিত সভা, মতবিনিময় ও সামাজিক কার্যক্রম শুরু।'), 'date' => __('জানুয়ারি ২০২৩')],
          ['title' => __('ডিজিটাল লার্নিং প্ল্যাটফর্ম উদ্বোধন'), 'description' => __('পেনের নিজস্ব ডিজিটাল লার্নিং প্ল্যাটফর্ম চালু। শিক্ষকরা অনলাইনে প্রশিক্ষণ, রিসোর্স ও সার্টিফিকেশন সুবিধা পাচ্ছেন।'), 'date' => __('সেপ্টেম্বর ২০২৪')],
          ['title' => __('আন্তর্জাতিক শিক্ষা পুরস্কার অর্জন'), 'description' => __('প্রাথমিক শিক্ষায় উদ্ভাবনী অবদানের জন্য পেন আন্তর্জাতিক শিক্ষা পুরস্কার লাভ করে। গ্লোবাল এডুকেশন ফোরামে স্বীকৃতি।'), 'date' => __('মার্চ ২০২৬')],
        ];
        foreach ($milestones as $i => &$item) {
          $style = $milestoneStyles[$i % count($milestoneStyles)];
          $item['icon'] ??= $style['icon'];
          $item['color'] ??= $style['color'];
          $item['badge'] ??= $style['badge'];
          $item['badge_color'] ??= $style['badge_color'];
        }
        unset($item);
      @endphp

      @foreach($milestones as $item)
        <div class="relative md:pl-14 group mb-8 last:mb-0">
          <div class="absolute left-0 top-1 hidden md:flex items-center justify-center w-11 h-11 rounded-radius-full {{ $item['color'] }} shadow-md z-10 group-hover:scale-110 transition-transform duration-200">
            {!! $item['icon'] !!}
          </div>
          <div class="card card-interactive card-bordered">
            <div class="card-body">
              <div class="flex items-center gap-2 mb-2">
                <span class="badge badge-sm {{ $item['badge_color'] }}">{{ $item['badge'] }}</span>
                <time class="text-caption text-text-tertiary flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  {{ $item['date'] }}
                </time>
              </div>
              <h3 class="card-title !text-heading mb-2">{{ $item['title'] }}</h3>
              <p class="card-text text-sm">{{ $item['description'] }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


@endif

@if($secVis('recent'))
{{-- ============================================================
     SECTION 5 — RECENT ACTIVITIES
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('Recent Activities') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('সাম্প্রতিক') }}"
      title="{{ __('Recent Activities') }}"
      description="{{ __('পেনের সর্বশেষ আয়োজন ও উদ্যোগ — সময়মতো জানুন এবং অংশ নিন।') }}"
      align="center">
      <x-slot:action>
        <a href="{{ route('events') }}" class="btn btn-ghost btn-md">
          {{ __('সব কার্যক্রম দেখুন') }}
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </x-slot:action>
    </x-section-header>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @php
        $styleSets = [
          ['gradient' => 'from-deep-green-100 to-deep-green-50', 'icon_color' => 'text-deep-green-200', 'badge_class' => 'badge-primary',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>'],
          ['gradient' => 'from-gold-100 to-gold-50', 'icon_color' => 'text-gold-200', 'badge_class' => 'badge-gold',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'],
          ['gradient' => 'from-soft-blue-100 to-soft-blue-50', 'icon_color' => 'text-soft-blue-200', 'badge_class' => 'badge-info',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>'],
          ['gradient' => 'from-success-100 to-success-50', 'icon_color' => 'text-success-200', 'badge_class' => 'badge-success',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'],
          ['gradient' => 'from-warning-100 to-warning-50', 'icon_color' => 'text-warning-200', 'badge_class' => 'badge-gold',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
          ['gradient' => 'from-info-100 to-info-50', 'icon_color' => 'text-info-200', 'badge_class' => 'badge-primary',
            'icon' => '<svg class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'],
        ];
        $recentActivities = [];
        foreach ($recentEvents as $i => $event) {
          $style = $styleSets[$i % count($styleSets)];
          $recentActivities[] = [
            'gradient' => $style['gradient'],
            'icon_color' => $style['icon_color'],
            'badge' => $event->event_type ?? $event->event_category ?? __('ইভেন্ট'),
            'badge_class' => $style['badge_class'],
            'date' => $event->start_date?->format('j F, Y') ?? '',
            'location' => $event->location ?? '',
            'title' => $event->title,
            'summary' => Str::limit($event->description, 150),
            'icon' => $style['icon'],
          ];
        }
      @endphp

      @foreach($recentActivities as $activity)
        <article class="card card-bordered card-interactive group">
          <div class="h-40 bg-gradient-to-br {{ $activity['gradient'] }} overflow-hidden flex items-center justify-center">
            <div class="{{ $activity['icon_color'] }}">
              {!! $activity['icon'] !!}
            </div>
          </div>
          <div class="card-body">
            <div class="flex items-center gap-2 mb-2">
              <span class="badge badge-sm {{ $activity['badge_class'] }}">{{ $activity['badge'] }}</span>
              <span class="text-caption text-text-tertiary flex items-center gap-1">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ $activity['location'] }}
              </span>
              <time class="text-caption text-text-tertiary ml-auto">{{ $activity['date'] }}</time>
            </div>
            <h3 class="card-title !text-heading group-hover:text-deep-green-600 transition-colors duration-150">{{ $activity['title'] }}</h3>
            <p class="card-text text-sm mt-1 line-clamp-2">{{ $activity['summary'] }}</p>
            <a href="#" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
              {{ __('Details') }}
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>


@endif

@if($secVis('stories'))
{{-- ============================================================
     SECTION 6 — SUCCESS STORIES
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('সাফল্যের গল্প') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('সাফল্যের গল্প') }}"
      title="{{ __('শিক্ষকদের কণ্ঠে পেনের প্রভাব') }}"
      description="{{ __('পেনের কার্যক্রমে অংশ নিয়ে শিক্ষকরা তাদের পেশাগত জীবন ও শ্রেণিকক্ষে কী পরিবর্তন এনেছেন — তা নিয়ে তাদের নিজের ভাষায়।') }}"
      align="center" />

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @php
        $avatarColorCycle = [
          'bg-deep-green-100 text-deep-green-600',
          'bg-soft-blue-100 text-soft-blue-600',
          'bg-gold-100 text-gold-700',
          'bg-success-100 text-success-600',
          'bg-warning-100 text-warning-600',
          'bg-info-100 text-info-600',
        ];
        $stories = $sections['stories']['items'] ?? [
          [
            'name' => __('সাজেদা বেগম'),
            'role' => __('সহকারী শিক্ষক, কুড়িগ্রাম'),
            'quote' => __('পেনের প্রশিক্ষণে অংশ নেওয়ার পর আমার শ্রেণিকক্ষের পরিবেশ সম্পূর্ণ বদলে গেছে। শিক্ষার্থীরা এখন অনেক বেশি আগ্রহী ও সক্রিয়। ডিজিটাল টুলস ব্যবহার করে পড়ানো এখন অনেক সহজ।'),
            'rating' => 5,
          ],
          [
            'name' => __('হারুন অর রশিদ'),
            'role' => __('প্রধান শিক্ষক, নেত্রকোনা'),
            'quote' => __('পেনের নেটওয়ার্ক আমার চোখ খুলে দিয়েছে। সারা দেশের শিক্ষকদের সাথে মতামত বিনিময় করে আমি নতুন নতুন পদ্ধতি শিখেছি। আমাদের বিদ্যালয়ে এখন একটি প্রকৃত শিক্ষার পরিবেশ তৈরি হয়েছে।'),
            'rating' => 5,
          ],
          [
            'name' => __('নাসরিন সুলতানা'),
            'role' => __('সিনিয়র শিক্ষক, বরিশাল'),
            'quote' => __('গবেষণা ও জরিপ কাজে অংশ নিয়ে আমি উপলব্ধি করেছি, শিক্ষকরা শুধু পাঠদানকারী নন — তারা পরিবর্তনের এজেন্ট। পেন আমাদের সেই শক্তি দিয়েছে।'),
            'rating' => 5,
          ],
          [
            'name' => __('মো. আব্দুল্লাহ আল-মামুন'),
            'role' => __('সহকারী শিক্ষক, যশোর'),
            'quote' => __('পেনের কর্মশালায় অংশ নিয়ে আমি শিখেছি কীভাবে সীমিত সম্পদ দিয়ে সর্বোচ্চ ফলাফল আনা যায়। আমাদের বিদ্যালয়ে এখন পড়ার হার ২০% বেড়েছে।'),
            'rating' => 4,
          ],
          [
            'name' => __('ফাতেমা আক্তার'),
            'role' => __('শিক্ষক, সুনামগঞ্জ'),
            'quote' => __('পেনের কমিউনিটি আমাকে একা হতে দেয়নি। সহকর্মীদের সাথে নিয়মিত যোগাযোগ, জ্ঞান বিনিময় — এটাই আমার পেশাগত জীবনের সবচেয়ে বড় প্রাপ্তি।'),
            'rating' => 5,
          ],
          [
            'name' => __('শাহিনুর বেগম'),
            'role' => __('প্রাথমিক শিক্ষক, পটুয়াখালী'),
            'quote' => __('পেনের অ্যাডভোকেসি ক্যাম্পেইনের অংশ হয়ে আমি শিক্ষকদের অধিকার নিয়ে কাজ করার সুযোগ পেয়েছি। এখন আমি শুধু একজন শিক্ষক নই — একজন সক্রিয় নাগরিক।'),
            'rating' => 5,
          ],
        ];
        foreach ($stories as $i => &$story) {
          $story['initial'] ??= mb_substr($story['name'], 0, 1);
          $story['avatar_color'] ??= $avatarColorCycle[$i % count($avatarColorCycle)];
        }
        unset($story);
      @endphp

      @foreach($stories as $story)
        <figure class="card card-bordered p-6 relative">
          {{-- Quote mark --}}
          <svg class="absolute top-4 right-4 w-8 h-8 text-deep-green-50" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/>
          </svg>

          <blockquote class="mt-2">
            <p class="text-body text-text-secondary leading-relaxed italic">
              {{ $story['quote'] }}
            </p>

            {{-- Star rating --}}
            <div class="flex items-center gap-0.5 mt-4" aria-label="{{ $story['rating'] }} {{ __('এর মধ্যে ৫') }}" role="img">
              @for($i = 1; $i <= 5; $i++)
                <svg class="w-4 h-4 {{ $i <= $story['rating'] ? 'text-gold-400' : 'text-neutral-200' }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
              @endfor
            </div>
          </blockquote>

          <figcaption class="flex items-center gap-3 mt-5 pt-4 border-t border-border">
            <div class="avatar avatar-sm {{ $story['avatar_color'] }}">{{ $story['initial'] }}</div>
            <div>
              <p class="text-body-sm font-medium text-text-primary">{{ $story['name'] }}</p>
              <p class="text-caption text-text-tertiary">{{ $story['role'] }}</p>
            </div>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>


@endif

@if($secVis('reach'))
{{-- ============================================================
     SECTION 7 — NATIONAL REACH
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('জাতীয় পরিধি') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('পরিধি') }}"
      title="{{ __('জাতীয় পর্যায়ে আমাদের প্রভাব') }}"
      description="{{ __('বাংলাদেশের প্রাথমিক শিক্ষা খাতে পেনের ক্রমবর্ধমান পরিধি ও প্রভাব — সংখ্যায় যা বলার।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $reachStats = [
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>',
            'value' => $bn($totalTeachers) . '+',
            'label' => __('শিক্ষক পৌঁছানো'),
            'color' => 'text-deep-green-600',
            'bg' => 'bg-deep-green-50',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
            'value' => $bn($totalDistricts),
            'label' => __('জেলা কভারেজ'),
            'color' => 'text-gold-600',
            'bg' => 'bg-gold-50',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            'value' => $bn($totalEvents) . '+',
            'label' => __('কর্মসূচি পরিচালিত'),
            'color' => 'text-soft-blue-600',
            'bg' => 'bg-soft-blue-50',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            'value' => $bn($totalResources) . '+',
            'label' => __('রিসোর্স বিতরণ'),
            'color' => 'text-success-600',
            'bg' => 'bg-success-50',
          ],
        ];
      @endphp

      @foreach($reachStats as $stat)
        <div class="stat-card text-center">
          <div class="w-14 h-14 rounded-radius-xl {{ $stat['bg'] }} flex items-center justify-center mx-auto {{ $stat['color'] }}">
            {!! $stat['icon'] !!}
          </div>
          <p class="mt-4 text-display-sm text-text-primary !font-bold !font-family-display">{{ $stat['value'] }}</p>
          <p class="mt-1 text-body text-text-secondary">{{ $stat['label'] }}</p>
        </div>
      @endforeach
    </div>

    {{-- Reach highlight --}}
    <div class="mt-12 p-8 rounded-radius-2xl bg-gradient-to-br from-deep-green-50 to-soft-blue-50 border border-deep-green-100">
      <div class="flex flex-col md:flex-row items-start gap-6">
        <div class="w-16 h-16 rounded-radius-full bg-deep-green-100 flex items-center justify-center flex-shrink-0">
          <svg class="w-8 h-8 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        </div>
        <div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ __('সর্ববৃহৎ প্রাথমিক শিক্ষক নেটওয়ার্ক') }}</h3>
          <p class="mt-2 text-body-lg text-text-secondary leading-relaxed">
            {{ __('পেন বাংলাদেশের সবচেয়ে বড় প্রাথমিক শিক্ষক নেটওয়ার্ক — ৬৪ জেলায় আমাদের সদস্য রয়েছেন। আমাদের লক্ষ্য হলো ২০৩০ সালের মধ্যে ৫০,০০০ শিক্ষককে এই নেটওয়ার্কের আওতায় আনা এবং প্রাথমিক শিক্ষার মানোন্নয়নে টেকসই প্রভাব তৈরি করা। প্রতিটি জেলা থেকে আমরা সমন্বয়ক নিয়োগের মাধ্যমে স্থানীয় পর্যায়ে কার্যক্রম সম্প্রসারণের পরিকল্পনা করছি।') }}
          </p>
          <div class="flex flex-wrap gap-6 mt-5">
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-radius-full bg-deep-green-500"></span>
              <span class="text-caption text-text-secondary">{{ $bn($totalDistricts) . __(' জেলায় কার্যক্রম') }}</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-radius-full bg-gold-500"></span>
              <span class="text-caption text-text-secondary">{{ $bn($totalTeachers) . __('+ নিবন্ধিত সদস্য') }}</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-radius-full bg-soft-blue-500"></span>
              <span class="text-caption text-text-secondary">{{ $bn($totalEvents) . __('টি কর্মসূচি সম্পন্ন') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


@endif

@if($secVis('gallery'))
{{-- ============================================================
     SECTION 8 — PHOTO HIGHLIGHTS (Gallery)
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('ফটো গ্যালারি') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('গ্যালারি') }}"
      title="{{ __('কার্যক্রমের মুহূর্ত') }}"
      description="{{ __('পেনের বিভিন্ন কার্যক্রমের কিছু স্থিরচিত্র — প্রশিক্ষণ, কর্মশালা, সেমিনার ও কমিউনিটি মেলবন্ধনের ছবি।') }}" />

    <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
      @php
        $galleryGradients = [
          ['bg' => 'from-deep-green-200 to-deep-green-100', 'icon' => 'text-deep-green-300/60'],
          ['bg' => 'from-gold-200 to-gold-100', 'icon' => 'text-gold-300/60'],
          ['bg' => 'from-soft-blue-200 to-soft-blue-100', 'icon' => 'text-soft-blue-300/60'],
          ['bg' => 'from-success-200 to-success-100', 'icon' => 'text-success-300/60'],
          ['bg' => 'from-warning-200 to-warning-100', 'icon' => 'text-warning-300/60'],
          ['bg' => 'from-info-200 to-info-100', 'icon' => 'text-info-300/60'],
        ];
        $galleryItems = $sections['gallery']['items'] ?? [
          ['image' => '', 'label' => __('বার্ষিক প্রশিক্ষণ ২০২৬')],
          ['image' => '', 'label' => __('নীতি সংলাপ')],
          ['image' => '', 'label' => __('গবেষণা জরিপ')],
          ['image' => '', 'label' => __('কমিউনিটি মিট')],
          ['image' => '', 'label' => __('কর্মশালা')],
          ['image' => '', 'label' => __('উদ্ভাবন মেলা')],
        ];
        $svgPlaceholder = '<svg class="w-10 h-10 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>';
      @endphp

      @foreach($galleryItems as $i => $item)
        @php
          $isFirst = $i === 0;
          $grad = $galleryGradients[$i % count($galleryGradients)];
        @endphp
        <div class="{{ $isFirst ? 'md:col-span-2 md:row-span-2 rounded-radius-2xl min-h-[12rem] md:min-h-[20rem]' : 'rounded-radius-xl min-h-[8rem] md:min-h-[9.5rem]' }} overflow-hidden bg-gradient-to-br {{ $grad['bg'] }} flex items-center justify-center group relative cursor-pointer">
          @if(!empty($item['image']))
            <img src="{{ $item['image'] }}" alt="{{ $item['label'] }}" class="w-full h-full object-cover absolute inset-0">
            <div class="absolute inset-0 bg-deep-green-900/0 group-hover:bg-deep-green-900/40 transition-colors duration-300"></div>
          @else
            <div class="{{ $isFirst ? 'w-20 h-20' : 'w-10 h-10' }} {{ $grad['icon'] }} transition-transform duration-300 group-hover:scale-110">
              {!! $isFirst ? str_replace('w-10 h-10', 'w-20 h-20', $svgPlaceholder) : $svgPlaceholder !!}
            </div>
          @endif
          <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-white/0 group-hover:text-white/90 {{ $isFirst ? 'text-body-sm' : 'text-caption' }} font-medium transition-all duration-300">{{ $item['label'] }}</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($secVis('cta'))
{{-- ============================================================
     SECTION 9 — GET INVOLVED CTA
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28" aria-label="{{ __('অংশ নিন') }}">
  <div class="absolute inset-0 opacity-[0.06]"
       style="background-image: radial-gradient(circle at 30% 30%, rgba(200,149,46,0.5) 0%, transparent 40%),
                             radial-gradient(circle at 70% 70%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 pointer-events-none"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(255,255,255,0.03) 2rem, rgba(255,255,255,0.03) calc(2rem + 1px));"
       aria-hidden="true"></div>

  <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="badge badge-gold badge-sm mb-5 inline-block">{{ __('অংশ নিন') }}</span>

    <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
      {{ __('আমাদের কার্যক্রমে অংশ নিন') }}
    </h2>

    <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-2xl mx-auto leading-relaxed">
      {{ __('পেনের কার্যক্রম উন্মুক্ত — যে কোনো প্রাথমিক শিক্ষক বিনামূল্যে অংশ নিতে পারেন। প্রশিক্ষণ, কর্মশালা, গবেষণা বা কমিউনিটি উদ্যোগ — আপনার আগ্রহের বিষয়েই রয়েছে সুযোগ।') }}
    </p>

    <div class="grid sm:grid-cols-3 gap-6 mt-12 max-w-3xl mx-auto">
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-gold-500/20 flex items-center justify-center mx-auto text-gold-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('সদস্য হোন') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('বিনামূল্যে নিবন্ধন করুন এবং সব সুবিধা পান') }}</p>
      </div>
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-soft-blue-500/20 flex items-center justify-center mx-auto text-soft-blue-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('স্বেচ্ছাসেবক') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('আপনার সময় ও দক্ষতা দিয়ে শিক্ষাক্ষেত্রে অবদান রাখুন') }}</p>
      </div>
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-success-500/20 flex items-center justify-center mx-auto text-success-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('অংশগ্রহণ') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('ইভেন্ট, কর্মশালা ও প্রশিক্ষণে নিয়মিত অংশ নিন') }}</p>
      </div>
    </div>

    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="{{ route('register') }}" class="btn btn-gold btn-xl">
        {{ __('বিনামূল্যে নিবন্ধন করুন') }}
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
      <a href="{{ route('contact') }}" class="btn btn-ghost btn-xl text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
        {{ __('আরও জানুন') }}
      </a>
    </div>

  </div>
</section>
@endif

@endsection
