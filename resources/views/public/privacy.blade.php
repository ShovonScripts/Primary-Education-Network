@extends('layouts.public')

@section('title', __('গোপনীয়তা নীতি | প্রাথমিক শিক্ষা নেটওয়ার্ক'))
@section('meta_description', __('প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — গোপনীয়তা নীতি, ডেটা সংগ্রহ ও ব্যবহার সংক্রান্ত তথ্য।'))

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
<section class="bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight max-w-4xl">
      {{ $pageSetting?->hero_title ?? __('গোপনীয়তা নীতি') }}
    </h1>
    <p class="mt-4 text-lg text-white/60 max-w-2xl">
      {{ $pageSetting?->hero_description ?? __('প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — আপনার ব্যক্তিগত তথ্যের সুরক্ষা ও গোপনীয়তা আমাদের অগ্রাধিকার।') }}
    </p>
  </div>
</section>
@endif

@if($secVis('content'))
{{-- ============================================================
     CONTENT
     ============================================================ --}}
<section class="py-16 md:py-24">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ $secTitle('content', __('গোপনীয়তা')) }}"
      title="{{ $sections['content']['heading'] ?? __('গোপনীয়তা নীতি') }}"
      description="{{ $sections['content']['description'] ?? __('আমরা কীভাবে আপনার তথ্য সংগ্রহ, ব্যবহার ও সুরক্ষিত রাখি তা নিচে বর্ণিত হয়েছে।') }}" />

    <div class="mt-10 space-y-8">
      @php
        $privacyItems = $sections['content']['items'] ?? [];
        $privacyDefaults = [
          ['title' => __('তথ্য সংগ্রহ'), 'body' => __('আপনি যখন আমাদের প্ল্যাটফর্ম ব্যবহার করেন, আমরা আপনার প্রদত্ত তথ্য যেমন নাম, ইমেইল ঠিকানা, ফোন নম্বর এবং শিক্ষাগত পটভূমি সংগ্রহ করি। এছাড়াও আপনার ব্যবহারের প্যাটার্ন ও পছন্দ সংক্রান্ত তথ্য স্বয়ংক্রিয়ভাবে সংগ্রহ করা হয়।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>'],
          ['title' => __('তথ্যের ব্যবহার'), 'body' => __('আমরা আপনার তথ্য ব্যবহার করি প্ল্যাটফর্মের সেবা প্রদান, ব্যবহারকারী অভিজ্ঞতা উন্নতকরণ, যোগাযোগ ও নোটিফিকেশন পাঠানো, এবং আইনগত বাধ্যবাধকতা পালনের জন্য।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'],
          ['title' => __('তথ্যের সুরক্ষা'), 'body' => __('আপনার ব্যক্তিগত তথ্যের সুরক্ষার জন্য আমরা জোরালো নিরাপত্তা ব্যবস্থা গ্রহণ করি, যার মধ্যে রয়েছে এনক্রিপশন, ফায়ারওয়াল এবং নিয়মিত নিরাপত্তা নিরীক্ষণ।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>'],
          ['title' => __('কুকিজ'), 'body' => __('আমরা আপনার ব্যবহারকারী অভিজ্ঞতা উন্নত করতে কুকি ব্যবহার করি। আপনি আপনার ব্রাউজার সেটিংস থেকে কুকি নিয়ন্ত্রণ করতে পারেন।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>'],
          ['title' => __('তৃতীয় পক্ষের সাথে শেয়ারিং'), 'body' => __('আমরা আপনার ব্যক্তিগত তথ্য তৃতীয় পক্ষের সাথে আপনার সম্মতি ছাড়া শেয়ার করি না, আইনগত বাধ্যবাধকতা বা আমাদের সেবা প্রদানের প্রয়োজনীয়তা ছাড়া।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>'],
          ['title' => __('আপনার অধিকার'), 'body' => __('আপনার তথ্য অ্যাক্সেস, সংশোধন, মুছে ফেলা এবং প্রক্রিয়াকরণ সীমিত করার অধিকার আপনার রয়েছে। যেকোনো সময় আমাদের সাথে যোগাযোগ করে এই অধিকার প্রয়োগ করতে পারেন।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>'],
        ];
        $displayPrivacy = count($privacyItems) ? $privacyItems : $privacyDefaults;
      @endphp

      @foreach($displayPrivacy as $i => $item)
      <div class="card card-bordered p-6 lg:p-8">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-radius-xl bg-deep-green-50 text-deep-green-600 flex items-center justify-center flex-shrink-0">
            {!! $item['icon'] ?? '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>' !!}
          </div>
          <div>
            <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $item['title'] }}</h3>
            <p class="mt-2 text-body text-text-secondary leading-relaxed">{{ $item['body'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($secVis('updates'))
{{-- ============================================================
     LAST UPDATED
     ============================================================ --}}
<section class="py-12 bg-surface-secondary border-t border-border">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <p class="text-body-sm text-text-tertiary">
      {{ $sections['updates']['text'] ?? __('সর্বশেষ আপডেট: জুন ২০২৬। এই গোপনীয়তা নীতি যেকোনো সময় পরিবর্তন সাপেক্ষে।') }}
    </p>
    <div class="mt-4">
      <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
        {{ __('প্রশ্ন থাকলে যোগাযোগ করুন') }}
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    </div>
  </div>
</section>
@endif

@endsection
