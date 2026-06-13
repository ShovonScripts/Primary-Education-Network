@extends('layouts.public')

@section('title', 'নির্বাহী কমিটি | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) — নির্বাহী কমিটি, নেতৃত্ব ও শাসন কাঠামো।')

@section('content')

{{-- ============================================================
     SECTION 1 — HERO
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white"
         aria-label="{{ __('নির্বাহী কমিটি হিরো') }}">
  <div class="absolute inset-0 opacity-[0.07]"
       style="background-image:
         radial-gradient(circle at 20% 30%, rgba(200,149,46,0.4) 0%, transparent 50%),
         radial-gradient(circle at 80% 70%, rgba(59,130,246,0.2) 0%, transparent 50%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 opacity-[0.03]"
       style="background-image: linear-gradient(rgba(0,0,0,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(0,0,0,0.08) 1px, transparent 1px); background-size: 4rem 4rem;"
       aria-hidden="true"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-32">
    <div class="grid lg:grid-cols-12 gap-12 items-center">
      <div class="lg:col-span-7 xl:col-span-6">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-radius-full bg-white/10 backdrop-blur-sm border border-white/10 text-gold-300 text-caption font-semibold tracking-wider mb-6">
          <span class="w-1.5 h-1.5 rounded-radius-full bg-gold-400 animate-pulse" aria-hidden="true"></span>
          {{ __('নেতৃত্ব ও শাসন') }}
        </div>

        <h1 class="text-display-xl text-white !font-bold !font-family-display leading-[1.08] tracking-tight">
          {{ __('নির্বাহী কমিটি') }}
        </h1>

        <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-xl leading-relaxed">
          {{ __('প্রাথমিক শিক্ষা নেটওয়ার্কের নির্বাহী কমিটি দেশের প্রাথমিক শিক্ষার মানোন্নয়নে নিবেদিত অভিজ্ঞ শিক্ষাবিদ, গবেষক ও পেশাজীবীদের সমন্বয়ে গঠিত। আমাদের নেতৃত্ব দৃষ্টিভঙ্গি, সততা ও জবাবদিহিতার ভিত্তিতে পেনের কার্যক্রম পরিচালনা করে।') }}
        </p>

        <div class="mt-8 flex flex-wrap gap-4">
          <a href="#committee" class="btn btn-gold btn-lg">
            {{ __('কমিটি দেখুন') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </a>
          <a href="{{ route('about') }}" class="btn btn-ghost btn-lg text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
            {{ __('পেন সম্পর্কে') }}
          </a>
        </div>

        {{-- Leadership stats --}}
        <div class="mt-12 pt-8 border-t border-white/10">
          <div class="grid grid-cols-4 gap-4 sm:gap-6">
            <div>
              <p class="text-display-sm text-gold-300 !font-bold !font-family-display leading-none">১১</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70">{{ __('কমিটি সদস্য') }}</p>
            </div>
            <div>
              <p class="text-display-sm text-gold-300 !font-bold !font-family-display leading-none">৬৪</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70">{{ __('জেলা প্রতিনিধি') }}</p>
            </div>
            <div>
              <p class="text-display-sm text-gold-300 !font-bold !font-family-display leading-none">৮</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70">{{ __('উপদেষ্টা') }}</p>
            </div>
            <div>
              <p class="text-display-sm text-gold-300 !font-bold !font-family-display leading-none">৫</p>
              <p class="mt-1.5 text-caption text-deep-green-200/70">{{ __('বছরের অভিজ্ঞতা') }}</p>
            </div>
          </div>
        </div>
      </div>

      {{-- Visual --}}
      <div class="lg:col-span-5 xl:col-span-6 hidden lg:block" aria-hidden="true">
        <div class="relative">
          <div class="relative rounded-radius-2xl overflow-hidden shadow-2xl">
            <div class="aspect-[4/3] bg-gradient-to-br from-deep-green-600/40 via-deep-green-500/20 to-deep-green-800/40 backdrop-blur-sm border border-white/10">
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="relative w-full h-full flex items-center justify-center">
                  <svg class="w-24 h-24 text-white/15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                  </svg>
                  <svg class="w-20 h-20 text-white/10 ml-8 mt-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                  </svg>
                  <svg class="absolute w-full h-full text-white/5" viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="0.5">
                    <circle cx="200" cy="150" r="4" fill="currentColor"/>
                    <circle cx="100" cy="80" r="3" fill="currentColor"/>
                    <circle cx="300" cy="80" r="3" fill="currentColor"/>
                    <circle cx="100" cy="220" r="3" fill="currentColor"/>
                    <circle cx="300" cy="220" r="3" fill="currentColor"/>
                    <line x1="200" y1="150" x2="100" y2="80" stroke-dasharray="4 4"/>
                    <line x1="200" y1="150" x2="300" y2="80" stroke-dasharray="4 4"/>
                    <line x1="200" y1="150" x2="100" y2="220" stroke-dasharray="4 4"/>
                    <line x1="200" y1="150" x2="300" y2="220" stroke-dasharray="4 4"/>
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div class="absolute -top-4 -right-4 w-20 h-20 rounded-radius-2xl bg-gold-500 shadow-lg flex flex-col items-center justify-center text-deep-green-950">
            <span class="text-heading font-bold leading-none">২০২৬</span>
            <span class="text-micro font-semibold tracking-wider mt-0.5">{{ __('মেয়াদ') }}</span>
          </div>
          <div class="absolute -bottom-4 -left-4 px-4 py-3 rounded-radius-xl bg-white/10 backdrop-blur-md border border-white/10">
            <p class="text-caption font-semibold text-white/80">{{ __('দক্ষ ও দায়িত্বশীল নেতৃত্ব') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 2 — PRESIDENT'S MESSAGE
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('সভাপতির বার্তা') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="card card-elevated overflow-hidden">
      <div class="grid lg:grid-cols-5">
        {{-- Photo area --}}
        <div class="lg:col-span-2 bg-gradient-to-br from-deep-green-700 to-deep-green-900 flex items-center justify-center p-8 lg:p-12 min-h-[16rem] lg:min-h-full">
          <div class="text-center">
            <div class="w-28 h-28 lg:w-36 lg:h-36 rounded-radius-full bg-white/10 border-4 border-white/20 mx-auto flex items-center justify-center overflow-hidden shadow-xl">
              <svg class="w-16 h-16 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
            <h3 class="mt-5 text-heading font-bold text-white !font-family-display">{{ __('অধ্যাপক ড. আব্দুল্লাহ আল-মামুন') }}</h3>
            <p class="text-body-sm text-deep-green-200 mt-1">{{ __('সভাপতি, প্রাথমিক শিক্ষা নেটওয়ার্ক') }}</p>
            <div class="flex items-center justify-center gap-3 mt-4">
              <a href="#" class="w-8 h-8 rounded-radius-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors" aria-label="LinkedIn">
                <svg class="w-3.5 h-3.5 text-white/70" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
              </a>
              <a href="#" class="w-8 h-8 rounded-radius-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors" aria-label="ইমেইল">
                <svg class="w-3.5 h-3.5 text-white/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </a>
            </div>
          </div>
        </div>

        {{-- Message area --}}
        <div class="lg:col-span-3 p-8 lg:p-12 xl:p-16 flex flex-col justify-center">
          <span class="badge badge-gold badge-sm mb-4">{{ __('সভাপতির বার্তা') }}</span>
          <div class="relative">
            <svg class="absolute -top-4 -left-2 w-10 h-10 text-deep-green-100" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/>
            </svg>
            <blockquote>
              <p class="text-body-lg text-text-primary leading-relaxed italic font-medium">
                {{ __('প্রাথমিক শিক্ষাই একটি জাতির ভিত্তি। প্রাথমিক শিক্ষা নেটওয়ার্ক (PEN) সেই ভিত্তিকে শক্তিশালী করতে নিরলসভাবে কাজ করে যাচ্ছে। আমাদের নির্বাহী কমিটি দেশের প্রাথমিক শিক্ষার চ্যালেঞ্জ মোকাবিলায় অভিজ্ঞ ও নিবেদিত নেতৃত্বের সমন্বয়। আমরা বিশ্বাস করি, প্রতিটি শিক্ষকের কণ্ঠস্বর শোনার যোগ্য এবং প্রতিটি শিশুর মানসম্মত শিক্ষার অধিকার রয়েছে। পেনের যাত্রায় আপনাদের অংশগ্রহণ ও সমর্থন আমাদের শক্তি।') }}
              </p>
            </blockquote>
          </div>
          <div class="mt-6 pt-6 border-t border-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <p class="text-body-sm font-semibold text-text-primary">{{ __('অধ্যাপক ড. আব্দুল্লাহ আল-মামুন') }}</p>
              <p class="text-caption text-text-tertiary">{{ __('সভাপতি, প্রাথমিক শিক্ষা নেটওয়ার্ক') }}</p>
            </div>
            <div class="flex items-center gap-2">
              <svg class="w-4 h-4 text-deep-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
              <span class="text-caption text-text-tertiary">{{ __('জুন ২০২৬') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 3 — EXECUTIVE COMMITTEE
     ============================================================ --}}
<section id="committee" class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('নির্বাহী কমিটি') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('কমিটি') }}"
      title="{{ __('নির্বাহী কমিটি ২০২৬-২০২৮') }}"
      description="{{ __('পেনের নির্বাহী কমিটি দেশের প্রাথমিক শিক্ষার উন্নয়নে নিবেদিত অভিজ্ঞ শিক্ষাবিদ, গবেষক ও পেশাজীবীদের সমন্বয়ে গঠিত।') }}"
      align="center" />

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @php
        $members = [
          [
            'initial' => 'আ',
            'avatar_color' => 'bg-deep-green-100 text-deep-green-600',
            'name' => __('অধ্যাপক ড. আব্দুল্লাহ আল-মামুন'),
            'role' => __('সভাপতি'),
            'bio' => __('প্রাথমিক শিক্ষা ও শিক্ষক প্রশিক্ষণ বিষয়ে ২৫+ বছরের অভিজ্ঞতা। জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ডের প্রাক্তন সদস্য।'),
            'type' => 'primary',
          ],
          [
            'initial' => 'ন',
            'avatar_color' => 'bg-soft-blue-100 text-soft-blue-600',
            'name' => __('নাসরিন সুলতানা'),
            'role' => __('সহ-সভাপতি'),
            'bio' => __('প্রাথমিক শিক্ষা গবেষক ও উন্নয়ন কর্মী। শিক্ষার গুণগত মান নিয়ে জাতীয় ও আন্তর্জাতিক পর্যায়ে কাজ করেছেন।'),
            'type' => 'primary',
          ],
          [
            'initial' => 'ক',
            'avatar_color' => 'bg-gold-100 text-gold-700',
            'name' => __('Karim Mia'),
            'role' => __('সাধারণ সম্পাদক'),
            'bio' => __('পেনের প্রতিষ্ঠাতা সদস্য। প্রাথমিক শিক্ষার ডিজিটালাইজেশন ও শিক্ষক প্রশিক্ষণে বিশেষ দক্ষতা।'),
            'type' => 'primary',
          ],
          [
            'initial' => 'ফা',
            'avatar_color' => 'bg-success-100 text-success-600',
            'name' => __('ফাতেমা বেগম'),
            'role' => __('যুগ্ম-সম্পাদক'),
            'bio' => __('প্রাথমিক বিদ্যালয়ের প্রধান শিক্ষক। শিক্ষার্থী মূল্যায়ন ও শিক্ষক-অভিভাবক সম্পর্ক উন্নয়নে কাজ করছেন।'),
            'type' => 'primary',
          ],
          [
            'initial' => 'মো',
            'avatar_color' => 'bg-warning-100 text-warning-600',
            'name' => __('মো. হারুন অর রশিদ'),
            'role' => __('কোষাধ্যক্ষ'),
            'bio' => __('অর্থনীতি ও শিক্ষা ব্যবস্থাপনায় স্নাতকোত্তর। অলাভজনক প্রতিষ্ঠানের অর্থায়ন ও হিসাব ব্যবস্থাপনায় ১০+ বছরের অভিজ্ঞতা।'),
            'type' => 'primary',
          ],
          [
            'initial' => 'সা',
            'avatar_color' => 'bg-info-100 text-info-600',
            'name' => __('সাজেদা বেগম'),
            'role' => __('কার্যনির্বাহী সদস্য'),
            'bio' => __('শিক্ষক প্রশিক্ষক ও পাঠ্যসূচি উন্নয়ন বিশেষজ্ঞ। ১৫টি জেলায় শিক্ষক প্রশিক্ষণ কর্মসূচি পরিচালনা করেছেন।'),
            'type' => 'primary',
          ],
        ];
      @endphp

      @foreach($members as $member)
        <div class="card card-bordered card-interactive group text-center">
          <div class="card-body pt-8 pb-6">
            <div class="w-24 h-24 mx-auto rounded-radius-full {{ $member['avatar_color'] }} flex items-center justify-center text-heading-lg font-bold transition-transform duration-200 group-hover:scale-105 shadow-md">
              {{ $member['initial'] }}
            </div>
            <h3 class="mt-4 text-heading-sm text-text-primary font-bold !font-family-display">{{ $member['name'] }}</h3>
            <span class="badge badge-sm {{ $member['type'] === 'primary' ? 'badge-primary' : 'badge-gold' }} mt-2">{{ $member['role'] }}</span>
            <p class="mt-3 text-body-sm text-text-secondary leading-relaxed">{{ $member['bio'] }}</p>
          </div>
          <div class="card-footer !bg-surface-secondary !border-t-0 pt-0 pb-6">
            <div class="flex items-center justify-center gap-3">
              <a href="#" class="w-7 h-7 rounded-radius-full bg-neutral-100 flex items-center justify-center hover:bg-deep-green-50 hover:text-deep-green-600 transition-colors text-text-tertiary" aria-label="LinkedIn">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
              </a>
              <a href="#" class="w-7 h-7 rounded-radius-full bg-neutral-100 flex items-center justify-center hover:bg-deep-green-50 hover:text-deep-green-600 transition-colors text-text-tertiary" aria-label="ইমেইল">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 4 — ORGANIZATIONAL STRUCTURE
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('সাংগঠনিক কাঠামো') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('কাঠামো') }}"
      title="{{ __('সাংগঠনিক কাঠামো') }}"
      description="{{ __('পেনের কার্যক্রম পরিচালিত হয় একটি সুস্পষ্ট ও স্তরভিত্তিক সাংগঠনিক কাঠামোর মাধ্যমে — জাতীয় থেকে উপজেলা স্তর পর্যন্ত।') }}" />

    <div class="relative mt-12 max-w-3xl mx-auto">
      {{-- Central line --}}
      <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-deep-green-200 -translate-x-px" aria-hidden="true"></div>

      @php
        $levels = [
          [
            'title' => __('জাতীয় কমিটি'),
            'description' => __('পেনের সর্বোচ্চ নীতি নির্ধারণী ফোরাম। সামগ্রিক দিকনির্দেশনা, নীতি প্রণয়ন ও কৌশলগত সিদ্ধান্ত গ্রহণ।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
            'color' => 'bg-deep-green-500 text-white',
            'count' => __('১১ সদস্য'),
            'side' => 'left',
          ],
          [
            'title' => __('বিভাগীয় কমিটি'),
            'description' => __('৮ বিভাগে পেনের কার্যক্রম সমন্বয় ও তদারকি। বিভাগীয় সমন্বয়কদের নেতৃত্বে আঞ্চলিক উদ্যোগ বাস্তবায়ন।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
            'color' => 'bg-gold-500 text-deep-green-950',
            'count' => __('৮ সমন্বয়ক'),
            'side' => 'right',
          ],
          [
            'title' => __('জেলা কমিটি'),
            'description' => __('৬৪ জেলায় পেনের স্থানীয় কার্যক্রম পরিচালনা। জেলা সমন্বয়কদের মাধ্যমে সদস্য সংগ্রহ, ইভেন্ট ও প্রশিক্ষণ আয়োজন।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>',
            'color' => 'bg-soft-blue-500 text-white',
            'count' => __('৬৪ সমন্বয়ক'),
            'side' => 'left',
          ],
          [
            'title' => __('উপজেলা কমিটি'),
            'description' => __('সর্বনিম্ন স্তরের সাংগঠনিক ইউনিট। উপজেলা পর্যায়ে শিক্ষকদের সরাসরি সংযোগ, মতবিনিময় ও কার্যক্রম বাস্তবায়ন।'),
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>',
            'color' => 'bg-success-500 text-white',
            'count' => __('৪৯২ উপজেলা'),
            'side' => 'right',
          ],
        ];
      @endphp

      @foreach($levels as $index => $level)
        @php
          $isLeft = $level['side'] === 'left';
        @endphp

        <div class="relative flex items-start gap-6 pb-12 last:pb-0 md:block md:pb-14">
          {{-- Dot marker --}}
          <div class="relative z-10 flex-shrink-0 w-10 h-10 rounded-radius-full {{ $level['color'] }} flex items-center justify-center shadow-md md:absolute md:left-1/2 md:-translate-x-1/2">
            {!! $level['icon'] !!}
          </div>

          {{-- Content --}}
          <div class="flex-1 min-w-0 md:w-[calc(50%-2rem)]
                      {{ $isLeft ? 'md:pr-10 md:text-right' : 'md:ml-auto md:pl-10' }}">
            <div class="card card-bordered p-6 hover:shadow-sm transition-shadow duration-200">
              <div class="flex items-center gap-2 {{ $isLeft ? 'md:flex-row-reverse' : '' }}">
                <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $level['title'] }}</h3>
              </div>
              <span class="badge badge-primary badge-sm mt-2 inline-block">{{ $level['count'] }}</span>
              <p class="mt-3 text-body text-text-secondary leading-relaxed">{{ $level['description'] }}</p>
            </div>
          </div>

          {{-- Spacer --}}
          @if($isLeft)
            <div class="hidden md:block md:w-[calc(50%-2rem)]"></div>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 5 — ADVISORY BOARD
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('উপদেষ্টা পরিষদ') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('উপদেষ্টা') }}"
      title="{{ __('উপদেষ্টা পরিষদ') }}"
      description="{{ __('পেনের উপদেষ্টা পরিষদে রয়েছেন শিক্ষা, গবেষণা ও উন্নয়ন খাতের বিশিষ্ট ব্যক্তিবর্গ — যারা তাদের অভিজ্ঞতা ও দিকনির্দেশনায় পেনের যাত্রাকে সমৃদ্ধ করছেন।') }}" />

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $advisors = [
          [
            'initial' => 'ড',
            'avatar_color' => 'bg-deep-green-100 text-deep-green-600',
            'name' => __('অধ্যাপক ড. মোহাম্মদ জহির'),
            'role' => __('শিক্ষা গবেষক ও জাতীয় অধ্যাপক'),
            'exp' => __('৪০+ বছর'),
          ],
          [
            'initial' => 'ড',
            'avatar_color' => 'bg-soft-blue-100 text-soft-blue-600',
            'name' => __('ড. শামীম আরা বেগম'),
            'role' => __('প্রাক্তন সচিব, প্রাথমিক ও গণশিক্ষা মন্ত্রণালয়'),
            'exp' => __('৩৫+ বছর'),
          ],
          [
            'initial' => 'অ',
            'avatar_color' => 'bg-gold-100 text-gold-700',
            'name' => __('অধ্যাপক আব্দুর রহমান'),
            'role' => __('শিক্ষা নীতি বিশ্লেষক ও লেখক'),
            'exp' => __('৩০+ বছর'),
          ],
          [
            'initial' => 'ড',
            'avatar_color' => 'bg-success-100 text-success-600',
            'name' => __('ড. ফারহানা ইয়াসমিন'),
            'role' => __('শিশু উন্নয়ন ও শিক্ষা বিশেষজ্ঞ'),
            'exp' => __('২৫+ বছর'),
          ],
          [
            'initial' => 'মো',
            'avatar_color' => 'bg-warning-100 text-warning-600',
            'name' => __('মো. নূরুল ইসলাম'),
            'role' => __('প্রাক্তন প্রধান শিক্ষক ও শিক্ষা প্রশাসক'),
            'exp' => __('৩৮+ বছর'),
          ],
          [
            'initial' => 'ড',
            'avatar_color' => 'bg-info-100 text-info-600',
            'name' => __('ড. সেলিনা আক্তার'),
            'role' => __('শিক্ষা প্রযুক্তি ও ই-লার্নিং বিশেষজ্ঞ'),
            'exp' => __('২০+ বছর'),
          ],
          [
            'initial' => 'অ',
            'avatar_color' => 'bg-deep-green-100 text-deep-green-600',
            'name' => __('অধ্যাপক গোলাম মোস্তফা'),
            'role' => __('প্রাথমিক শিক্ষা গবেষক, ঢাকা বিশ্ববিদ্যালয়'),
            'exp' => __('৩২+ বছর'),
          ],
          [
            'initial' => 'ড',
            'avatar_color' => 'bg-soft-blue-100 text-soft-blue-600',
            'name' => __('ড. তাসনিম হক'),
            'role' => __('এনজিও ব্যবস্থাপনা ও শিক্ষা উন্নয়ন বিশেষজ্ঞ'),
            'exp' => __('২২+ বছর'),
          ],
        ];
      @endphp

      @foreach($advisors as $advisor)
        <div class="card card-bordered text-center group hover:shadow-sm transition-all duration-200">
          <div class="card-body pt-8 pb-6">
            <div class="w-20 h-20 mx-auto rounded-radius-full {{ $advisor['avatar_color'] }} flex items-center justify-center text-heading font-bold shadow-sm">
              {{ $advisor['initial'] }}
            </div>
            <h3 class="mt-4 text-heading-sm text-text-primary font-bold !font-family-display">{{ $advisor['name'] }}</h3>
            <p class="mt-1 text-body-sm text-text-secondary leading-snug">{{ $advisor['role'] }}</p>
            <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-radius-full bg-neutral-50 text-caption text-text-tertiary">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              {{ __('অভিজ্ঞতা :exp', ['exp' => $advisor['exp']]) }}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 6 — LEADERSHIP VALUES
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('নেতৃত্বের মূল্যবোধ') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('মূল্যবোধ') }}"
      title="{{ __('নেতৃত্বের ভিত্তি') }}"
      description="{{ __('পেনের নেতৃত্ব পাঁচটি মূল মূল্যবোধ দ্বারা পরিচালিত — যা আমাদের সিদ্ধান্ত গ্রহণ, কার্যক্রম ও সংস্কৃতির ভিত্তি।') }}"
      align="center" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @php
        $values = [
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            'title' => __('সততা ও নৈতিকতা'),
            'description' => __('আমাদের সব কাজে স্বচ্ছতা, সততা ও নৈতিক মান বজায় রাখা — এটি পেনের নেতৃত্বের প্রধান ভিত্তি।'),
            'color' => 'bg-deep-green-50 text-deep-green-600',
            'hover' => 'group-hover:bg-deep-green-500 group-hover:text-white',
          ],
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>',
            'title' => __('সেবা ও নিবেদন'),
            'description' => __('নেতৃত্ব মানেই সেবা। শিক্ষক ও শিক্ষার্থীদের সেবায় নিজেদের নিয়োজিত রাখা আমাদের অঙ্গীকার।'),
            'color' => 'bg-soft-blue-50 text-soft-blue-600',
            'hover' => 'group-hover:bg-soft-blue-500 group-hover:text-white',
          ],
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            'title' => __('জবাবদিহিতা'),
            'description' => __('সদস্য, অংশীদার ও সমাজের কাছে আমরা জবাবদিহি। স্বচ্ছ প্রতিবেদন ও মূল্যায়ন নিশ্চিত করি।'),
            'color' => 'bg-gold-50 text-gold-600',
            'hover' => 'group-hover:bg-gold-500 group-hover:text-deep-green-950',
          ],
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
            'title' => __('সহযোগিতা'),
            'description' => __('একক নেতৃত্ব নয়, দলগত সিদ্ধান্ত। সব স্তরের মতামতকে মূল্যায়ন ও অন্তর্ভুক্ত করা আমাদের পদ্ধতি।'),
            'color' => 'bg-success-50 text-success-600',
            'hover' => 'group-hover:bg-success-500 group-hover:text-white',
          ],
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
            'title' => __('স্বচ্ছতা'),
            'description' => __('আমাদের সব কার্যক্রম, অর্থায়ন ও সিদ্ধান্ত গ্রহণ প্রক্রিয়া উন্মুক্ত ও স্বচ্ছ — সবার জন্য দৃশ্যমান।'),
            'color' => 'bg-info-50 text-info-600',
            'hover' => 'group-hover:bg-info-500 group-hover:text-white',
          ],
          [
            'icon' => '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>',
            'title' => __('অন্তর্ভুক্তি'),
            'description' => __('বৈচিত্র্যকে উদযাপন করি। লিঙ্গ, অঞ্চল ও মতাদর্শ নির্বিশেষে সবার অংশগ্রহণ নিশ্চিত করা আমাদের লক্ষ্য।'),
            'color' => 'bg-warning-50 text-warning-600',
            'hover' => 'group-hover:bg-warning-500 group-hover:text-white',
          ],
        ];
      @endphp

      @foreach($values as $value)
        <div class="card card-interactive card-bordered text-center group">
          <div class="card-body py-8">
            <div class="w-14 h-14 rounded-radius-2xl {{ $value['color'] }} flex items-center justify-center mx-auto mb-5 transition-colors duration-200 {{ $value['hover'] }}">
              {!! $value['icon'] !!}
            </div>
            <h3 class="card-title !text-heading mb-2">{{ $value['title'] }}</h3>
            <p class="card-text text-sm">{{ $value['description'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 7 — GOVERNANCE & TRANSPARENCY
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('শাসন ও স্বচ্ছতা') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('শাসন') }}"
      title="{{ __('শাসন ও স্বচ্ছতা') }}"
      description="{{ __('পেনের শাসন কাঠামো স্বচ্ছতা, জবাবদিহিতা ও অংশগ্রহণমূলক সিদ্ধান্ত গ্রহণের নীতির ওপর প্রতিষ্ঠিত।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $governance = [
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
            'title' => __('গঠনতন্ত্র'),
            'description' => __('পেনের গঠনতন্ত্র সদস্যদের অধিকার, দায়িত্ব ও কার্যক্রমের নিয়মাবলী স্পষ্টভাবে সংজ্ঞায়িত করে।'),
            'action' => __('গঠনতন্ত্র ডাউনলোড'),
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            'title' => __('নীতি ও পদ্ধতি'),
            'description' => __('স্বচ্ছ অর্থায়ন, নৈতিক আচরণ, দ্বন্দ্ব নিরসন ও সদস্য ব্যবস্থাপনা নীতি — সবই উন্মুক্ত।'),
            'action' => __('নীতিমালা দেখুন'),
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
            'title' => __('বার্ষিক প্রতিবেদন'),
            'description' => __('প্রতি বছর পেনের কার্যক্রম, অর্থায়ন ও অর্জনের পূর্ণাঙ্গ প্রতিবেদন প্রকাশ করা হয় সবার জন্য।'),
            'action' => __('প্রতিবেদন দেখুন'),
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            'title' => __('অভিযোগ ও জবাবদিহিতা'),
            'description' => __('সদস্য ও অংশীদারদের জন্য অভিযোগ দাখিল ও নিষ্পত্তির সুস্পষ্ট প্রক্রিয়া বিদ্যমান।'),
            'action' => __('প্রক্রিয়া জানুন'),
          ],
        ];
      @endphp

      @foreach($governance as $item)
        <div class="card card-bordered p-6 flex flex-col hover:shadow-sm transition-all duration-200">
          <div class="w-12 h-12 rounded-radius-lg bg-surface-secondary flex items-center justify-center text-deep-green-600 mb-4">
            {!! $item['icon'] !!}
          </div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $item['title'] }}</h3>
          <p class="mt-2 text-body-sm text-text-secondary leading-relaxed flex-1">{{ $item['description'] }}</p>
          <a href="#" class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-deep-green-600 hover:text-deep-green-700 no-underline hover:no-underline">
            {{ $item['action'] }}
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
        </div>
      @endforeach
    </div>

    {{-- Transparency highlight --}}
    <div class="mt-12 p-8 rounded-radius-2xl bg-gradient-to-br from-deep-green-50 to-gold-50 border border-deep-green-100">
      <div class="flex flex-col md:flex-row items-start gap-6">
        <div class="w-16 h-16 rounded-radius-full bg-deep-green-100 flex items-center justify-center flex-shrink-0">
          <svg class="w-8 h-8 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ __('আমাদের অঙ্গীকার') }}</h3>
          <p class="mt-2 text-body-lg text-text-secondary leading-relaxed">
            {{ __('পেন একটি স্বচ্ছ ও জবাবদিহিমূলক প্রতিষ্ঠান হিসেবে কাজ করতে অঙ্গীকারবদ্ধ। আমাদের সব আর্থিক লেনদেন, সিদ্ধান্ত গ্রহণ প্রক্রিয়া ও কার্যক্রমের বিবরণ সবার জন্য উন্মুক্ত। আমরা বিশ্বাস করি, স্বচ্ছতাই আস্থার ভিত্তি — এবং এই আস্থার ওপরই পেনের ভবিষ্যৎ নির্ভর করে। বার্ষিক সাধারণ সভায় নির্বাহী কমিটি সদস্যদের কাছে তাদের কার্যক্রমের পূর্ণাঙ্গ হিসাব উপস্থাপন করে।') }}
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 8 — JOIN PEN LEADERSHIP CTA
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28" aria-label="{{ __('নেতৃত্বে যোগ দিন') }}">
  <div class="absolute inset-0 opacity-[0.06]"
       style="background-image: radial-gradient(circle at 30% 30%, rgba(200,149,46,0.5) 0%, transparent 40%),
                             radial-gradient(circle at 70% 70%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 opacity-[0.03]"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.04) 2rem, rgba(0,0,0,0.04) 2.1rem);"
       aria-hidden="true"></div>

  <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="badge badge-gold badge-sm mb-5 inline-block">{{ __('নেতৃত্ব') }}</span>

    <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
      {{ __('নেতৃত্বের যাত্রায় অংশ নিন') }}
    </h2>

    <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-2xl mx-auto leading-relaxed">
      {{ __('পেনের নেতৃত্ব কেবল দায়িত্ব নয় — এটি শিক্ষার জন্য একটি আহ্বান। আপনি যদি প্রাথমিক শিক্ষার মানোন্নয়নে কাজ করতে আগ্রহী হন, তবে পেনের নেতৃত্বে আসার সুযোগ আপনার জন্য অপেক্ষা করছে।') }}
    </p>

    <div class="grid sm:grid-cols-3 gap-6 mt-12 max-w-3xl mx-auto">
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-gold-500/20 flex items-center justify-center mx-auto text-gold-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('অংশগ্রহণ') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('পেনের কার্যক্রমে সক্রিয় অংশ নিন এবং আপনার অভিজ্ঞতা শেয়ার করুন') }}</p>
      </div>
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-soft-blue-500/20 flex items-center justify-center mx-auto text-soft-blue-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('নেতৃত্ব দিন') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('স্থানীয় পর্যায়ে উদ্যোগ নিন এবং পরিবর্তনের নেতৃত্ব দিন') }}</p>
      </div>
      <div class="rounded-radius-xl bg-white/5 backdrop-blur-sm border border-white/10 p-6 text-center">
        <div class="w-12 h-12 rounded-radius-lg bg-success-500/20 flex items-center justify-center mx-auto text-success-300">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <h3 class="mt-4 text-heading-sm text-white font-bold !font-family-display">{{ __('প্রতিনিধি হোন') }}</h3>
        <p class="mt-2 text-caption text-deep-green-200/70">{{ __('আপনার জেলা বা উপজেলা থেকে পেনের প্রতিনিধি হিসেবে কাজ করুন') }}</p>
      </div>
    </div>

    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="{{ route('register') }}" class="btn btn-gold btn-xl">
        {{ __('আজই নিবন্ধন করুন') }}
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
      <a href="{{ route('contact') }}" class="btn btn-ghost btn-xl text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
        {{ __('আরও জানুন') }}
      </a>
    </div>

    <div class="mt-10 flex flex-wrap justify-center gap-8 text-caption text-deep-green-200/60">
      <span>{{ __('১১ কমিটি সদস্য') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('৮ উপদেষ্টা') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('৬৪ জেলা প্রতিনিধি') }}</span>
      <span class="w-px h-4 bg-white/10" aria-hidden="true"></span>
      <span>{{ __('৮ বিভাগ') }}</span>
    </div>
  </div>
</section>

@endsection
