@extends('layouts.public')

@section('title', __('শর্তাবলী | প্রাথমিক শিক্ষা নেটওয়ার্ক'))
@section('meta_description', __('প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — ব্যবহারের শর্তাবলী, নিয়ম ও নীতিমালা।'))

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
      {{ $pageSetting?->hero_title ?? __('শর্তাবলী') }}
    </h1>
    <p class="mt-4 text-lg text-white/60 max-w-2xl">
      {{ $pageSetting?->hero_description ?? __('প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) ব্যবহারের শর্তাবলী, নিয়ম ও নীতিমালা।') }}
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
      tag="{{ $secTitle('content', __('শর্তাবলী')) }}"
      title="{{ $sections['content']['heading'] ?? __('ব্যবহারের শর্তাবলী') }}"
      description="{{ $sections['content']['description'] ?? __('নিচের শর্তাবলী PEN প্ল্যাটফর্ম ব্যবহারের ক্ষেত্রে প্রযোজ্য।') }}" />

    <div class="mt-10 space-y-8">
      @php
        $termsItems = $sections['content']['items'] ?? [];
        $termsDefaults = [
          ['title' => __('সদস্যপদ ও নিবন্ধন'), 'body' => __('PEN প্ল্যাটফর্মে নিবন্ধন করতে হলে আপনাকে সঠিক ও বর্তমান তথ্য প্রদান করতে হবে। আপনি আপনার অ্যাকাউন্টের তথ্যের গোপনীয়তা বজায় রাখার জন্য দায়বদ্ধ।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>'],
          ['title' => __('সেবার শর্ত'), 'body' => __('PEN তার সেবা পরিবর্তন, স্থগিত বা বন্ধ করার অধিকার সংরক্ষণ করে। আমরা যথাসম্ভব সেবা চালু রাখার চেষ্টা করি, তবে কোনো নির্দিষ্ট সময়সীমার নিশ্চয়তা দিই না।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'],
          ['title' => __('বুদ্ধিবৃত্তিক সম্পত্তি'), 'body' => __('PEN প্ল্যাটফর্মের সব কন্টেন্ট, লোগো, ট্রেডমার্ক এবং উপকরণ PEN-এর বুদ্ধিবৃত্তিক সম্পত্তি। পূর্বানুমতি ছাড়া এগুলো ব্যবহার করা নিষিদ্ধ।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'],
          ['title' => __('ব্যবহারকারীর আচরণ'), 'body' => __('ব্যবহারকারীরা PEN প্ল্যাটফর্মে আইনসম্মত ও সম্মানজনক আচরণ করবেন। কোনো প্রকার হয়রানি, বিভ্রান্তিকর তথ্য বা ক্ষতিকর কার্যকলাপ নিষিদ্ধ।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>'],
          ['title' => __('তৃতীয় পক্ষের লিংক'), 'body' => __('PEN প্ল্যাটফর্মে তৃতীয় পক্ষের ওয়েবসাইটের লিংক থাকতে পারে। এসব সাইটের কন্টেন্ট বা নীতির জন্য PEN দায়ী নয়।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>'],
          ['title' => __('শর্তাবলীর পরিবর্তন'), 'body' => __('PEN যেকোনো সময় এই শর্তাবলী পরিবর্তন করার অধিকার রাখে। পরিবর্তনগুলি প্ল্যাটফর্মে প্রকাশের সাথে সাথেই কার্যকর হবে।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'],
        ];
        $displayTerms = count($termsItems) ? $termsItems : $termsDefaults;
      @endphp

      @foreach($displayTerms as $i => $term)
      <div class="card card-bordered p-6 lg:p-8">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-radius-xl bg-deep-green-50 text-deep-green-600 flex items-center justify-center flex-shrink-0">
            {!! $term['icon'] ?? '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>' !!}
          </div>
          <div>
            <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $term['title'] }}</h3>
            <p class="mt-2 text-body text-text-secondary leading-relaxed">{{ $term['body'] }}</p>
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
      {{ $sections['updates']['text'] ?? __('সর্বশেষ আপডেট: জুন ২০২৬। এই শর্তাবলী যেকোনো সময় পরিবর্তন সাপেক্ষে।') }}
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
