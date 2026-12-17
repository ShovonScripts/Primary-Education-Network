@extends('layouts.public')

@section('title', 'যোগাযোগ | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — আমাদের সাথে যোগাযোগ করুন। ঠিকানা, ফোন, ইমেইল ও যোগাযোগ ফর্ম।')

@section('content')
@php
  $pageSetting = $pageSetting ?? null;
  $sections = $pageSetting?->sections ?? [];
  $secVis = fn($key) => ($sections[$key]['visible'] ?? true);
  $secTitle = fn($key, $default) => $sections[$key]['title'] ?? $default;
@endphp

@if($secVis('hero'))
{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="bg-gradient-to-br from-black via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight max-w-4xl">
      {{ $pageSetting?->hero_title ?? __('যোগাযোগ করুন') }}
    </h1>
    <p class="mt-4 text-lg text-deep-green-100/85 max-w-2xl">
      {{ $pageSetting?->hero_description ?? __('প্রাথমিক শিক্ষা নেটওয়ার্ক সম্পর্কে জানতে, অংশ নিতে বা সহযোগিতা করতে আজই আমাদের সাথে যোগাযোগ করুন।') }}
    </p>
    <div class="mt-8">
      <a href="#form" class="btn btn-gold btn-lg">
        {{ $sections['hero']['cta'] ?? __('মেসেজ পাঠান') }}
      </a>
    </div>
  </div>
</section>
@endif


@if($secVis('info'))
{{-- ============================================================
     SECTION 2 — CONTACT CARDS
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('যোগাযোগের তথ্য') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $secTitle('info', __('Contact')) }}"
      title="{{ $sections['info']['heading'] ?? __('আমাদের ঠিকানা') }}"
      description="{{ $sections['info']['description'] ?? __('আপনার প্রশ্ন, মতামত ও পরামর্শ আমাদের জানাতে নিচের যেকোনো মাধ্যমে যোগাযোগ করতে পারেন।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $contactCards = $sections['info']['items'] ?? [];
        $contactDefaults = [
          ['icon' => 'map', 'title' => __('ঠিকানা'), 'detail' => __('বাড়ি #১২৩, রোড #৪৫'), 'detail2' => __('গুলশান-২, ঢাকা-১২১২'), 'detail3' => __('বাংলাদেশ'), 'color' => 'bg-deep-green-50 text-deep-green-600'],
          ['icon' => 'phone', 'title' => __('ফোন'), 'detail' => __('+৮৮০ ১২৩৪ ৫৬৭৮৯০'), 'detail2' => __('+৮৮০ ১৯৮৭ ৬৫৪৩২১'), 'detail3' => __('সকাল ৯টা - বিকাল ৫টা'), 'color' => 'bg-soft-blue-50 text-soft-blue-600'],
          ['icon' => 'email', 'title' => __('Email'), 'detail' => __('info@pen.edu.bd'), 'detail2' => __('support@pen.edu.bd'), 'detail3' => __('২৪ ঘণ্টার মধ্যে উত্তর'), 'color' => 'bg-gold-50 text-gold-600'],
          ['icon' => 'clock', 'title' => __('অফিস সময়'), 'detail' => __('রবি - বৃহস্পতি: সকাল ৯টা - বিকাল ৫টা'), 'detail2' => __('শুক্রবার: বন্ধ'), 'detail3' => __('শনিবার: সকাল ১০টা - বিকাল ৩টা'), 'color' => 'bg-success-50 text-success-600'],
        ];
        $cardIcons = [
          'map' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
          'phone' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
          'email' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
          'clock' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        ];
      @endphp

      @foreach($contactDefaults as $i => $default)
        @php $card = $contactCards[$i] ?? []; @endphp
        <div class="card card-bordered p-6 hover:shadow-sm transition-all duration-200">
          <div class="w-12 h-12 rounded-radius-lg {{ $default['color'] }} flex items-center justify-center mb-4">
            {!! $cardIcons[$default['icon']] !!}
          </div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $card['title'] ?? $default['title'] }}</h3>
          <p class="mt-2 text-body text-text-secondary">{{ $card['detail'] ?? $default['detail'] }}</p>
          <p class="text-body text-text-secondary">{{ $card['detail2'] ?? $default['detail2'] }}</p>
          <p class="mt-1 text-caption text-text-tertiary">{{ $card['detail3'] ?? $default['detail3'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif


@if($secVis('form'))
{{-- ============================================================
     SECTION 3 — CONTACT FORM + MAP
     ============================================================ --}}
<section id="form" class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('যোগাযোগ ফর্ম') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-5 gap-10 lg:gap-14">
      {{-- Form --}}
      <div class="lg:col-span-3">
        <x-section-header
          tag="{{ $secTitle('form', __('ফর্ম')) }}"
          title="{{ $sections['form']['heading'] ?? __('আমাদের একটি বার্তা দিন') }}"
          description="{{ $sections['form']['description'] ?? __('নিচের ফর্মটি পূরণ করে আমাদের জানান আপনার প্রয়োজন, প্রশ্ন বা মতামত। আমরা দ্রুত উত্তর দেব।') }}" />

        @if(session('success'))
          <div class="mt-6 rounded-radius-xl bg-success-50 border border-success-200 text-success-800 px-5 py-4 text-body-sm font-medium" role="status">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="mt-8 space-y-5">
          @csrf
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label for="name" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('আপনার নাম') }} <span class="text-error-500">*</span></label>
              <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input @error('name') border-error-500 @enderror" placeholder="{{ __('আপনার পুরো নাম') }}" required>
              @error('name')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="email" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Email Address') }} <span class="text-error-500">*</span></label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input @error('email') border-error-500 @enderror" placeholder="{{ __('you@example.com') }}" required>
              @error('email')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label for="mobile" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Mobile Number') }}</label>
              <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" class="form-input @error('mobile') border-error-500 @enderror" placeholder="{{ __('+৮৮০ ১XXX XXX XXX') }}">
              @error('mobile')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="subject" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('বিষয়') }} <span class="text-error-500">*</span></label>
              <select id="subject" name="subject" class="form-input @error('subject') border-error-500 @enderror" required>
                <option value="">{{ __('বিষয় নির্বাচন করুন') }}</option>
                <option value="membership" @selected(old('subject') === 'membership')>{{ __('সদস্যতা সম্পর্কে') }}</option>
                <option value="training" @selected(old('subject') === 'training')>{{ __('প্রশিক্ষণ সম্পর্কে') }}</option>
                <option value="partnership" @selected(old('subject') === 'partnership')>{{ __('অংশীদারিত্ব') }}</option>
                <option value="volunteer" @selected(old('subject') === 'volunteer')>{{ __('স্বেচ্ছাসেবক') }}</option>
                <option value="feedback" @selected(old('subject') === 'feedback')>{{ __('মতামত ও পরামর্শ') }}</option>
                <option value="other" @selected(old('subject') === 'other')>{{ __('Other') }}</option>
              </select>
              @error('subject')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div>
            <label for="message" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Messages') }} <span class="text-error-500">*</span></label>
            <textarea id="message" name="message" rows="5" class="form-input @error('message') border-error-500 @enderror" placeholder="{{ __('আপনার বার্তা লিখুন...') }}" required>{{ old('message') }}</textarea>
            @error('message')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
          </div>

          <div>
            <div class="flex items-start gap-3">
              <input type="checkbox" id="agree" name="agree" value="1" @checked(old('agree')) class="form-checkbox mt-0.5" required>
              <label for="agree" class="text-body-sm text-text-secondary">
                {{ __('আমি পেনের') }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="text-deep-green-600 hover:underline">{{ __('Privacy Policy') }}</a> {{ __('পড়েছি এবং মেনে নিচ্ছি।') }}
              </label>
            </div>
            @error('agree')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
          </div>

          <button type="submit" class="btn btn-primary btn-lg">
            {{ __('বার্তা পাঠান') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </form>
      </div>

      {{-- Map / Sidebar --}}
      <div class="lg:col-span-2 flex flex-col gap-6 mt-6 lg:mt-0">
        {{-- Map --}}
        @php $mapLink = $sections['form']['map_link'] ?? ''; @endphp
        <div class="rounded-radius-2xl overflow-hidden bg-gradient-to-br from-deep-green-100 to-deep-green-50 border border-border min-h-[16rem] lg:min-h-[20rem] flex items-center justify-center group relative">
          @if(str_contains($mapLink, 'embed'))
            <iframe src="{{ $mapLink }}" class="absolute inset-0 w-full h-full border-0" allowfullscreen loading="lazy"></iframe>
          @else
          <div class="text-center p-8">
            <svg class="w-16 h-16 mx-auto text-deep-green-300/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <p class="mt-3 text-body-sm font-medium text-deep-green-600">{{ __('গুলশান-২, ঢাকা') }}</p>
            <p class="text-caption text-text-tertiary mt-1">{{ __('মানচিত্রে অবস্থান দেখুন') }}</p>
          </div>
          @endif
          <div class="absolute inset-0 bg-deep-green-900/0 group-hover:bg-deep-green-900/10 transition-colors duration-300 flex items-center justify-center">
            <a href="{{ $mapLink ?: 'https://maps.google.com' }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              {{ __('Google Maps-এ খুলুন') }}
            </a>
          </div>
        </div>

        {{-- Quick contact summary --}}
        <div class="rounded-radius-2xl bg-gradient-to-br from-deep-green-700 to-deep-green-900 text-white p-6">
          <h3 class="text-heading-sm text-white font-bold !font-family-display">{{ __('দ্রুত যোগাযোগ') }}</h3>
          <div class="mt-4 space-y-3">
            <a href="tel:+8801234567890" class="flex items-center gap-3 text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">
              <svg class="w-4 h-4 text-gold-300 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <span class="text-body-sm">+৮৮০ ১২৩৪ ৫৬৭৮৯০</span>
            </a>
            <a href="mailto:info@pen.edu.bd" class="flex items-center gap-3 text-deep-green-100 hover:text-white transition-colors no-underline hover:no-underline">
              <svg class="w-4 h-4 text-gold-300 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <span class="text-body-sm">info@pen.edu.bd</span>
            </a>
            <div class="flex items-start gap-3 text-deep-green-100">
              <svg class="w-4 h-4 text-gold-300 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <div>
                <p class="text-body-sm">{{ __('বাড়ি #১২৩, রোড #৪৫') }}</p>
                <p class="text-body-sm">{{ __('গুলশান-২, ঢাকা-১২১২') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif


@if($secVis('district'))
{{-- ============================================================
     SECTION 4 — DISTRICT COORDINATION
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('জেলা সমন্বয়') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $secTitle('district', __('জেলা')) }}"
      title="{{ $sections['district']['heading'] ?? __('জেলা সমন্বয়ক') }}"
      description="{{ $sections['district']['description'] ?? __('পেনের জেলা পর্যায়ের সমন্বয়কদের তালিকা। আপনার জেলার সমন্বয়কের সাথে যোগাযোগ করুন।') }}" />

    @php $people = $sections['district']['people'] ?? []; @endphp
    @if(count($people))
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @foreach($people as $p)
      <div class="card card-elevated p-6">
        <div class="flex items-center gap-4 mb-4">
          <div class="w-12 h-12 rounded-radius-full bg-deep-green-500 flex items-center justify-center text-white font-bold text-lg !font-family-display flex-shrink-0">
            {{ mb_substr($p['name'] ?? '?', 0, 1) }}
          </div>
          <div>
            <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $p['name'] ?? '' }}</h3>
            <p class="text-caption text-text-tertiary">{{ $p['district'] ?? '' }}</p>
          </div>
        </div>
        @if(!empty($p['school']))
        <p class="text-body-sm text-text-secondary mb-3">
          <svg class="w-4 h-4 inline-block mr-1 text-deep-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          {{ $p['school'] }}
        </p>
        @endif
        <div class="space-y-2 text-body-sm text-text-secondary">
          @if(!empty($p['phone']))
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-deep-green-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>{{ $p['phone'] }}</span>
          </div>
          @endif
          @if(!empty($p['email']))
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-deep-green-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>{{ $p['email'] }}</span>
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="mt-10 text-center py-16">
      <x-empty-state icon="users" title="{{ __('কোনো সমন্বয়ক যুক্ত নেই') }}" description="{{ __('শীঘ্রই জেলা সমন্বয়কদের তালিকা যোগ করা হবে।') }}" />
    </div>
    @endif
  </div>
</section>
@endif

@if($secVis('faq'))
{{-- ============================================================
     SECTION 5 — FAQ
     ============================================================ --}}
<section id="faq" class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('সাধারণ জিজ্ঞাসা') }}">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $secTitle('faq', __('FAQ')) }}"
      title="{{ $sections['faq']['heading'] ?? __('সাধারণ জিজ্ঞাসা') }}"
      description="{{ $sections['faq']['description'] ?? __('পেন সম্পর্কে প্রায়শই জিজ্ঞাসিত প্রশ্ন ও উত্তর।') }}"
      align="center" />

    <div class="mt-10 space-y-3"
         x-data="{ active: null }">
      @php
        $faqDefaults = [
          ['q' => __('পেন কী এবং এটি কীভাবে কাজ করে?'), 'a' => __('প্রাথমিক শিক্ষা নেটওয়ার্ক (পেন) একটি অরাজনৈতিক, অলাভজনক শিক্ষক সম্প্রদায়। এটি প্রাথমিক শিক্ষকদের জন্য একটি ডিজিটাল প্ল্যাটফর্ম যেখানে তারা প্রশিক্ষণ, জ্ঞান বিনিময়, মতামত প্রকাশ ও পেশাগত উন্নয়নের সুযোগ পান। নিবন্ধন সম্পূর্ণ বিনামূল্যে।')],
          ['q' => __('কে পেনের সদস্য হতে পারেন?'), 'a' => __('বাংলাদেশের যেকোনো প্রাথমিক শিক্ষক, সহকারী শিক্ষক, প্রধান শিক্ষক, শিক্ষা প্রশাসক ও শিক্ষার্থী — সকলে পেনের সদস্য হতে পারেন। এছাড়াও শিক্ষা গবেষক, নীতি নির্ধারক ও শিক্ষানুরাগীরাও অংশ নিতে পারেন।')],
          ['q' => __('পেনের সদস্য হতে কী খরচ হয়?'), 'a' => __('পেনের সদস্যতা সম্পূর্ণ বিনামূল্যে। নিবন্ধন, প্রশিক্ষণ, রিসোর্স ডাউনলোড — সবকিছুই ফ্রি। পেন একটি অলাভজনক উদ্যোগ এবং এটি চালানোর জন্য কোনো সদস্য ফি নেই।')],
          ['q' => __('আমি কীভাবে পেনের প্রশিক্ষণে অংশ নিতে পারি?'), 'a' => __('প্রশিক্ষণে অংশ নিতে প্রথমে পেনের সদস্য হতে হবে। সদস্য হওয়ার পর ওয়েবসাইটের ইভেন্ট পেজ থেকে আগ্রহী প্রশিক্ষণে নিবন্ধন করতে পারেন। অনলাইন ও শারীরিক উভয় ধরনের প্রশিক্ষণের সুযোগ রয়েছে।')],
          ['q' => __('পেনের আঞ্চলিক কার্যক্রমে কীভাবে যুক্ত হব?'), 'a' => __('আপনার জেলা বা উপজেলায় পেনের কার্যক্রম সম্পর্কে জানতে যোগাযোগ করুন জাতীয় অফিসে। আমরা আপনাকে নিকটস্থ জেলা সমন্বয়কের সাথে সংযুক্ত করব। আঞ্চলিক কার্যক্রমে অংশ নিতে আপনি সরাসরি জেলা সমন্বয়কের সাথেও যোগাযোগ করতে পারেন।')],
          ['q' => __('আমি কীভাবে পেনের সাথে অংশীদার হতে পারি?'), 'a' => __('প্রাতিষ্ঠানিক অংশীদারিত্বের জন্য আমাদের ইমেইলে যোগাযোগ করুন। আমরা শিক্ষা প্রতিষ্ঠান, এনজিও, কর্পোরেট ও সরকারি সংস্থার সাথে সহযোগিতায় আগ্রহী।')],
        ];
        $faqItems = $sections['faq']['items'] ?? [];
      @endphp

      @foreach(($faqItems ?: $faqDefaults) as $index => $faq)
        <div class="card card-bordered overflow-hidden"
             x-data="{ open: false }"
             :class="open ? 'shadow-sm' : ''">
          <button type="button"
                  @click="open = !open; if(open) active = {{ $index }}; else active = null"
                  :aria-expanded="open"
                  class="w-full flex items-center justify-between gap-4 p-5 text-left bg-surface hover:bg-surface-secondary transition-colors no-underline"
                  :class="open ? 'bg-surface-secondary' : ''">
            <span class="text-body font-medium text-text-primary flex-1">{{ $faq['q'] }}</span>
            <svg class="w-5 h-5 flex-shrink-0 text-text-tertiary transition-transform duration-200"
                 :class="open ? 'rotate-180' : ''"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"/>
            </svg>
          </button>
          <div x-show="open"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 -translate-y-2"
               x-transition:enter-end="opacity-100 translate-y-0"
               x-cloak>
            <div class="px-5 pb-5 text-body-sm text-text-secondary leading-relaxed">
              {{ $faq['a'] }}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($secVis('social'))
{{-- ============================================================
     SECTION 6 — SOCIAL LINKS
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('সামাজিক যোগাযোগ') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $secTitle('social', __('সামাজিক')) }}"
      title="{{ $sections['social']['heading'] ?? __('সামাজিক মাধ্যমে আমাদের অনুসরণ করুন') }}"
      description="{{ $sections['social']['description'] ?? __('পেনের সর্বশেষ কার্যক্রম, সংবাদ ও ঘোষণা পেতে আমাদের সোশ্যাল মিডিয়া চ্যানেলগুলো ফলো করুন।') }}"
      align="center" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10 max-w-4xl mx-auto">
      @php
        $socials = [
          [
            'name' => 'Facebook',
            'url' => \App\Models\Setting::getValue('facebook_url', '#'),
            'handle' => '@pen.edu.bd',
            'members' => __('২৫,০০০+ ফলোয়ার'),
            'gradient' => 'from-blue-600 to-blue-700',
            'icon' => '<svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
          ],
          [
            'name' => 'LinkedIn',
            'url' => \App\Models\Setting::getValue('linkedin_url', '#'),
            'handle' => '@pen-network',
            'members' => __('১২,০০০+ সংযোগ'),
            'gradient' => 'from-blue-500 to-blue-600',
            'icon' => '<svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
          ],
          [
            'name' => 'YouTube',
            'url' => \App\Models\Setting::getValue('youtube_url', '#'),
            'handle' => '@PEN-Bangladesh',
            'members' => __('৮,৫০০+ সাবস্ক্রাইবার'),
            'gradient' => 'from-red-500 to-red-600',
            'icon' => '<svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.94 2C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98" fill="white"/></svg>',
          ],
          [
            'name' => 'Twitter / X',
            'url' => \App\Models\Setting::getValue('twitter_url', '#'),
            'handle' => '@pen_edu',
            'members' => __('৬,০০০+ ফলোয়ার'),
            'gradient' => 'from-neutral-900 to-neutral-800',
            'icon' => '<svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
          ],
        ];
      @endphp

      @foreach($socials as $social)
        <a href="{{ $social['url'] }}" @if($social['url'] !== '#') target="_blank" rel="noopener noreferrer" @endif class="card card-bordered p-6 text-center group hover:shadow-md transition-all duration-200 no-underline hover:no-underline">
          <div class="w-16 h-16 mx-auto rounded-radius-2xl bg-gradient-to-br {{ $social['gradient'] }} flex items-center justify-center text-white shadow-md transition-transform duration-200 group-hover:scale-105">
            {!! $social['icon'] !!}
          </div>
          <h3 class="mt-4 text-heading-sm text-text-primary font-bold !font-family-display group-hover:text-deep-green-600 transition-colors">{{ $social['name'] }}</h3>
          <p class="mt-0.5 text-body-sm text-deep-green-600 font-medium">{{ $social['handle'] }}</p>
          <p class="mt-2 text-caption text-text-tertiary">{{ $social['members'] }}</p>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($secVis('cta'))
{{-- ============================================================
     SECTION 7 — FINAL CTA
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28" aria-label="{{ __('Join') }}">
  <div class="absolute inset-0 opacity-[0.06]"
       style="background-image: radial-gradient(circle at 30% 30%, rgba(200,149,46,0.5) 0%, transparent 40%),
                             radial-gradient(circle at 70% 70%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 pointer-events-none"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(255,255,255,0.03) 2rem, rgba(255,255,255,0.03) calc(2rem + 1px));"
       aria-hidden="true"></div>

  <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="badge badge-gold badge-sm mb-5 inline-block">{{ $secTitle('cta', __('Join')) }}</span>

    <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
      {{ $sections['cta']['heading'] ?? __('পেন পরিবারের অংশ হোন') }}
    </h2>

    <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-2xl mx-auto leading-relaxed">
      {{ $sections['cta']['description'] ?? __('প্রাথমিক শিক্ষার মানোন্নয়নে আমাদের সাথে যুক্ত হন। বিনামূল্যে নিবন্ধন করুন এবং ৮,৫০০+ শিক্ষকের নেটওয়ার্কের অংশ হয়ে শিক্ষার ভবিষ্যৎ গড়তে সাহায্য করুন।') }}
    </p>

    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="{{ route('register') }}" class="btn btn-gold btn-xl">
        {{ __('বিনামূল্যে নিবন্ধন করুন') }}
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
      <a href="{{ route('activities') }}" class="btn btn-ghost btn-xl text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
        {{ __('আমাদের কার্যক্রম') }}
      </a>
    </div>

    <div class="mt-10 flex flex-wrap justify-center gap-8 text-caption text-deep-green-200/60">
      <span>{{ __('৮,৫০০+ সদস্য') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('৬৪ জেলা') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('২৮০+ ইভেন্ট') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('১০০% বিনামূল্যে') }}</span>
    </div>
  </div>
</section>
@endif

@endsection
