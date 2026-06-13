@extends('layouts.public')

@section('content')

{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-950 via-deep-green-800 to-deep-green-900 text-white"
         aria-label="{{ __('পেন সম্পর্কে') }}">
  {{-- Decorative overlays --}}
  <div class="absolute inset-0 opacity-[0.07]"
       style="background-image: radial-gradient(circle at 20% 30%, rgba(200,149,46,0.6) 0%, transparent 50%),
                             radial-gradient(circle at 80% 70%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 opacity-[0.04]"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.04) 2rem, rgba(0,0,0,0.04) 2.1rem);"
       aria-hidden="true"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-32">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
      {{-- Text content --}}
      <div>
        <span class="badge badge-gold badge-sm mb-4 inline-block">{{ __('Biography') }}</span>
        <h1 class="text-display-xl text-white !font-bold !font-family-display leading-tight">
          {{ __('Primary Education Network (PEN)') }}
        </h1>
        <p class="mt-4 text-heading-sm text-deep-green-100/80 !font-family-display">
          {{ __('একসাথে গড়ছি প্রাথমিক শিক্ষার ভবিষ্যৎ') }}
        </p>
        <p class="mt-6 text-body-lg text-deep-green-100/70 leading-relaxed max-w-xl">
          {{ __('প্রাথমিক শিক্ষা নেটওয়ার্ক (পেন) একটি অরাজনৈতিক, অলাভজনক শিক্ষক সম্প্রদায় যা বাংলাদেশের প্রাথমিক শিক্ষার মানোন্নয়নে নিবেদিত। আমরা ৮,৫০০+ শিক্ষক, শিক্ষাবিদ ও শিক্ষানুরাগীকে একত্রিত করে একটি জ্ঞান-ভিত্তিক নেটওয়ার্ক গড়ে তুলছি।') }}
        </p>
        <div class="mt-8 flex flex-wrap gap-4">
          <a href="{{ route('register') }}" class="btn btn-gold btn-lg">
            {{ __('আমাদের সাথে যোগ দিন') }}
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
          <a href="#story" class="btn btn-ghost btn-lg text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
            {{ __('আমাদের গল্প') }}
          </a>
        </div>

        {{-- Quick stats --}}
        <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
          <div>
            <p class="text-display-sm text-gold-300 !font-bold !font-family-display">৮,৫০০+</p>
            <p class="text-caption text-deep-green-200/70 mt-1">{{ __('Members') }}</p>
          </div>
          <div>
            <p class="text-display-sm text-gold-300 !font-bold !font-family-display">৬৪</p>
            <p class="text-caption text-deep-green-200/70 mt-1">{{ __('District') }}</p>
          </div>
          <div>
            <p class="text-display-sm text-gold-300 !font-bold !font-family-display">২৮০+</p>
            <p class="text-caption text-deep-green-200/70 mt-1">{{ __('Events') }}</p>
          </div>
        </div>
      </div>

      {{-- Visual --}}
      <div class="hidden lg:block" aria-hidden="true">
        <div class="relative">
          {{-- Abstract illustration --}}
          <div class="rounded-radius-2xl bg-white/5 backdrop-blur-sm border border-white/10 p-8">
            <div class="flex items-center gap-3 mb-6">
              <div class="w-10 h-10 rounded-radius-lg bg-gold-500/20 flex items-center justify-center">
                <svg class="w-5 h-5 text-gold-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
              </div>
              <span class="text-body font-medium text-white/60">{{ __('পেন — সংক্ষিপ্ত পরিচিতি') }}</span>
            </div>
            <div class="space-y-4">
              <div class="flex items-start gap-4 p-4 rounded-radius-xl bg-white/5">
                <div class="w-8 h-8 rounded-radius-lg bg-deep-green-500/30 flex items-center justify-center text-gold-300 flex-shrink-0">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-white/80">{{ __('প্রতিষ্ঠিত') }}</p>
                  <p class="text-caption text-white/50">{{ __('২০১৮ সালে শিক্ষকদের উদ্যোগে') }}</p>
                </div>
              </div>
              <div class="flex items-start gap-4 p-4 rounded-radius-xl bg-white/5">
                <div class="w-8 h-8 rounded-radius-lg bg-soft-blue-500/30 flex items-center justify-center text-soft-blue-300 flex-shrink-0">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-white/80">{{ __('পরিচালিত') }}</p>
                  <p class="text-caption text-white/50">{{ __('শিক্ষকদের দ্বারাই') }}</p>
                </div>
              </div>
              <div class="flex items-start gap-4 p-4 rounded-radius-xl bg-white/5">
                <div class="w-8 h-8 rounded-radius-lg bg-success-500/30 flex items-center justify-center text-success-300 flex-shrink-0">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div>
                  <p class="text-sm font-medium text-white/80">{{ __('Approved') }}</p>
                  <p class="text-caption text-white/50">{{ __('যাচাইকৃত শিক্ষক নেটওয়ার্ক') }}</p>
                </div>
              </div>
            </div>
          </div>
          {{-- Floating badge --}}
          <div class="absolute -bottom-3 -right-3 px-5 py-3 rounded-radius-xl bg-white/10 backdrop-blur-md border border-white/10">
            <p class="text-sm font-semibold text-white">{{ __('১০০% বিনামূল্যে ও উন্মুক্ত') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Bottom fade --}}
  <div class="absolute bottom-0 inset-x-0 h-16 bg-gradient-to-t from-surface-secondary to-transparent" aria-hidden="true"></div>
</section>


{{-- ============================================================
     OUR STORY — TIMELINE
     ============================================================ --}}
<section id="story" class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('আমাদের গল্প') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('আমাদের গল্প') }}"
      title="{{ __('পেনের যাত্রা') }}"
      description="{{ __('২০১৮ সালে কয়েকজন প্রাথমিক শিক্ষকের হাত ধরে যাত্রা শুরু। আজ আমরা দেশের বৃহত্তম প্রাথমিক শিক্ষক নেটওয়ার্ক — আর যাত্রা থেমে নেই।') }}" />

    {{-- Timeline --}}
    <div class="relative mt-12">
      {{-- Vertical line --}}
      <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-0.5 bg-deep-green-200 md:-translate-x-px" aria-hidden="true"></div>

      @php
        $milestones = [
          [
            'year' => '২০১৮',
            'title' => __('যাত্রা শুরু'),
            'description' => __('ঢাকার কয়েকজন প্রাথমিক শিক্ষক একটি ফেসবুক গ্রুপের মাধ্যমে মতবিনিময় শুরু করেন। সেই ছোট পরিসরই আজকের পেনের ভিত্তি।'),
            'align' => 'left',
          ],
          [
            'year' => '২০১৯',
            'title' => __('প্রথম কর্মশালা'),
            'description' => __('৫০ শিক্ষকের অংশগ্রহণে প্রথম শারীরিক কর্মশালা অনুষ্ঠিত। বিষয়: শ্রেণিকক্ষে প্রযুক্তির ব্যবহার।'),
            'align' => 'right',
          ],
          [
            'year' => '২০২০',
            'title' => __('ডিজিটাল প্ল্যাটফর্ম'),
            'description' => __('মহামারীর সময় পেন অনলাইন প্ল্যাটফর্মে স্থানান্তরিত হয়। ২০০+ অনলাইন সেশন, ৩,০০০+ শিক্ষকের অংশগ্রহণ।'),
            'align' => 'left',
          ],
          [
            'year' => '২০২২',
            'title' => __('জাতীয় সম্প্রসারণ'),
            'description' => __('৬৪ জেলায় পেনের কার্যক্রম বিস্তৃত। শিক্ষক প্রশিক্ষণ মডিউল, গবেষণা ও প্রকাশনা শুরু।'),
            'align' => 'right',
          ],
          [
            'year' => '২০২৪',
            'title' => __('৮,৫০০+ সদস্য'),
            'description' => __('পেন দেশের সর্ববৃহৎ প্রাথমিক শিক্ষক নেটওয়ার্কে পরিণত। ২৮০+ ইভেন্ট, ৫০০+ রিসোর্স, সরকারি-বেসরকারি অংশীদারিত্ব।'),
            'align' => 'left',
          ],
          [
            'year' => '২০২৬',
            'title' => __('নতুন উচ্চতায়'),
            'description' => __('প্রাতিষ্ঠানিক কাঠামো শক্তিশালীকরণ, আঞ্চলিক অধ্যায় সম্প্রসারণ, আন্তর্জাতিক সংযোগ স্থাপন।'),
            'align' => 'right',
          ],
        ];
      @endphp

      @foreach($milestones as $index => $item)
        @php
          $isLeft = $item['align'] === 'left';
          $isEven = $index % 2 === 0;
        @endphp

        <div class="relative flex items-start gap-6 pb-12 last:pb-0
                    {{ $loop->first ? '' : '' }}
                    md:block md:pb-16">
          {{-- Mobile: always left --}}
          <div class="relative z-10 flex-shrink-0 w-8 h-8 rounded-radius-full bg-deep-green-500 border-4 border-surface-secondary flex items-center justify-center md:absolute md:left-1/2 md:-translate-x-1/2">
            <div class="w-2 h-2 rounded-radius-full bg-white"></div>
          </div>

          {{-- Content --}}
          <div class="flex-1 min-w-0 md:w-[calc(50%-2rem)]
                      {{ $isLeft ? 'md:pr-8 md:text-right' : 'md:ml-auto md:pl-8' }}">
            <span class="badge badge-gold badge-sm mb-2">{{ $item['year'] }}</span>
            <h3 class="text-heading-sm text-text-primary font-bold !font-family-display mt-1">{{ $item['title'] }}</h3>
            <p class="mt-2 text-body text-text-secondary leading-relaxed">{{ $item['description'] }}</p>
          </div>

          {{-- Spacer for right items on desktop --}}
          @if($isLeft)
            <div class="hidden md:block md:w-[calc(50%-2rem)]"></div>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     VISION & MISSION
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('দৃষ্টি ও লক্ষ্য') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('আমাদের লক্ষ্য') }}"
      title="{{ __('দৃষ্টি ও অভিযান') }}"
      description="{{ __('পেনের কার্যক্রম পরিচালিত হয় একটি সুস্পষ্ট দৃষ্টিভঙ্গি ও নির্দিষ্ট লক্ষ্যের ভিত্তিতে।') }}"
      align="center" />

    <div class="grid md:grid-cols-2 gap-8 mt-10">
      {{-- Vision --}}
      <div class="card card-elevated p-8 md:p-10 relative overflow-hidden">
        {{-- Decorative corner --}}
        <div class="absolute -top-8 -right-8 w-32 h-32 bg-deep-green-50 rounded-radius-full opacity-50" aria-hidden="true"></div>
        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-gold-50 rounded-radius-full opacity-40" aria-hidden="true"></div>

        <div class="relative">
          <div class="w-14 h-14 rounded-radius-xl bg-deep-green-50 flex items-center justify-center text-deep-green-600 mb-5">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </div>
          <h3 class="text-heading-lg text-text-primary font-bold !font-family-display">{{ __('আমাদের দৃষ্টি') }}</h3>
          <p class="text-body-lg text-text-secondary leading-relaxed mt-3">
            {{ __('একটি উন্নত বাংলাদেশ গড়তে প্রাথমিক শিক্ষার মানোন্নয়ন — যেখানে প্রতিটি শিশু মানসম্মত প্রাথমিক শিক্ষা গ্রহণের সুযোগ পায় এবং প্রতিটি শিক্ষক তার পেশাগত দক্ষতা বিকাশের সুযোগ পান।') }}
          </p>
          <blockquote class="mt-6 pl-4 border-l-4 border-deep-green-400 text-body text-deep-green-600 font-medium italic">
            {{ __('"শিক্ষকই জাতির নির্মাতা — আমরা সেই নির্মাতাদের শক্তিশালী করতে চাই।"') }}
          </blockquote>
        </div>
      </div>

      {{-- Mission --}}
      <div class="card card-elevated p-8 md:p-10 relative overflow-hidden">
        <div class="absolute -top-8 -right-8 w-32 h-32 bg-soft-blue-50 rounded-radius-full opacity-50" aria-hidden="true"></div>
        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-gold-50 rounded-radius-full opacity-40" aria-hidden="true"></div>

        <div class="relative">
          <div class="w-14 h-14 rounded-radius-xl bg-soft-blue-50 flex items-center justify-center text-soft-blue-600 mb-5">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          </div>
          <h3 class="text-heading-lg text-text-primary font-bold !font-family-display">{{ __('আমাদের অভিযান') }}</h3>
          <p class="text-body-lg text-text-secondary leading-relaxed mt-3">
            {{ __('প্রাথমিক শিক্ষকদের একটি শক্তিশালী, জ্ঞান-ভিত্তিক সম্প্রদায় গড়ে তোলা; পেশাগত উন্নয়ন, জ্ঞান বিনিময়, গবেষণা ও অ্যাডভোকেসির মাধ্যমে প্রাথমিক শিক্ষার মানোন্নয়নে কাজ করা।') }}
          </p>
          <ul class="mt-6 space-y-3">
            <li class="flex items-start gap-3">
              <svg class="w-5 h-5 text-deep-green-500 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              <span class="text-body text-text-secondary">{{ __('শিক্ষকদের পেশাগত দক্ষতা ও সক্ষমতা বৃদ্ধি') }}</span>
            </li>
            <li class="flex items-start gap-3">
              <svg class="w-5 h-5 text-deep-green-500 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              <span class="text-body text-text-secondary">{{ __('শিক্ষক বান্ধব ডিজিটাল রিসোর্স ও টুলস তৈরি') }}</span>
            </li>
            <li class="flex items-start gap-3">
              <svg class="w-5 h-5 text-deep-green-500 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              <span class="text-body text-text-secondary">{{ __('প্রাথমিক শিক্ষা নীতিমালায় শিক্ষক কণ্ঠস্বর প্রতিফলিত করা') }}</span>
            </li>
            <li class="flex items-start gap-3">
              <svg class="w-5 h-5 text-deep-green-500 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              <span class="text-body text-text-secondary">{{ __('সকল শিক্ষকের জন্য উন্মুক্ত, বৈচিত্র্যময় ও অন্তর্ভুক্তিমূলক নেটওয়ার্ক') }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ============================================================
     CORE VALUES
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('মূল্যবোধ') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('আমাদের মূল্যবোধ') }}"
      title="{{ __('পেনের ভিত্তি') }}"
      description="{{ __('পাঁচটি মূল মূল্যবোধ পেনের প্রতিটি কার্যক্রমকে পরিচালিত করে — শিক্ষক, শিক্ষা ও সমাজের প্রতি আমাদের দায়বদ্ধতা।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
      @php
        $values = [
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>',
            'title' => __('শিক্ষক-কেন্দ্রিকতা'),
            'description' => __('শিক্ষকই আমাদের মূল চালিকাশক্তি। তাদের প্রয়োজন, অভিজ্ঞতা ও স্বপ্নকে কেন্দ্র করেই পেনের সব কার্যক্রম।'),
            'color' => 'bg-deep-green-50 text-deep-green-600',
            'border' => 'hover:border-deep-green-300',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            'title' => __('পেশাদারিত্ব'),
            'description' => __('গবেষণা-ভিত্তিক চর্চা, নৈতিকতা ও জবাবদিহিতা — পেনের প্রতি কার্যক্রমে পেশাদার মান বজায় রাখা।'),
            'color' => 'bg-soft-blue-50 text-soft-blue-600',
            'border' => 'hover:border-soft-blue-300',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
            'title' => __('সহযোগিতা'),
            'description' => __('একক প্রচেষ্টার চেয়ে সম্মিলিত উদ্যোগ বেশি কার্যকর। জ্ঞান বিনিময় ও সহযোগিতায় আমরা বিশ্বাসী।'),
            'color' => 'bg-gold-50 text-gold-600',
            'border' => 'hover:border-gold-300',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>',
            'title' => __('অন্তর্ভুক্তি'),
            'description' => __('লিঙ্গ, ধর্ম, অঞ্চল নির্বিশেষে সকল শিক্ষকের জন্য উন্মুক্ত। বৈচিত্র্য আমাদের শক্তি।'),
            'color' => 'bg-success-50 text-success-600',
            'border' => 'hover:border-success-300',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
            'title' => __('প্রভাব ও উদ্ভাবন'),
            'description' => __('স্থিতাবস্থায় সন্তুষ্ট নই। নতুন চিন্তা, প্রযুক্তি ও পদ্ধতি গ্রহণ করে শিক্ষার মানোন্নয়নে কাজ করছি।'),
            'color' => 'bg-info-50 text-info-600',
            'border' => 'hover:border-info-300',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            'title' => __('স্থায়িত্ব'),
            'description' => __('আমাদের উদ্যোগ দীর্ঘমেয়াদী প্রভাব তৈরিতে সক্ষম। স্বচ্ছতা ও জবাবদিহিতার মাধ্যমে টেকসই প্রতিষ্ঠান গড়ছি।'),
            'color' => 'bg-warning-50 text-warning-600',
            'border' => 'hover:border-warning-300',
          ],
        ];
      @endphp

      @foreach($values as $value)
        <div class="card card-bordered p-6 hover:shadow-sm transition-all duration-200 {{ $value['border'] }}">
          <div class="w-12 h-12 rounded-radius-lg {{ $value['color'] }} flex items-center justify-center mb-4">
            {!! $value['icon'] !!}
          </div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $value['title'] }}</h3>
          <p class="mt-2 text-body text-text-secondary leading-relaxed">{{ $value['description'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     ORGANIZATIONAL IMPACT
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('প্রভাব') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('আমাদের প্রভাব') }}"
      title="{{ __('পেনের অর্জন ও পরিসংখ্যান') }}"
      description="{{ __('সংখ্যায় পেনের কার্যক্রম — প্রতিটি সংখ্যার পেছনে রয়েছে শিক্ষক ও শিক্ষার্থীদের জীবন পরিবর্তনের গল্প।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $stats = [
          ['value' => '৮,৫০০+', 'label' => __('নিবন্ধিত শিক্ষক'), 'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>', 'color' => 'text-deep-green-600'],
          ['value' => '৬৪', 'label' => __('জেলায় কার্যক্রম'), 'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>', 'color' => 'text-gold-600'],
          ['value' => '২৮০+', 'label' => __('শিক্ষা ইভেন্ট'), 'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>', 'color' => 'text-soft-blue-600'],
          ['value' => '৫০০+', 'label' => __('রিসোর্স ও মডিউল'), 'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>', 'color' => 'text-success-600'],
        ];
      @endphp

      @foreach($stats as $stat)
        <div class="stat-card text-center">
          <div class="w-12 h-12 rounded-radius-lg bg-neutral-50 flex items-center justify-center mx-auto {{ $stat['color'] }}">
            {!! $stat['icon'] !!}
          </div>
          <p class="mt-4 text-display-sm text-text-primary !font-bold !font-family-display">{{ $stat['value'] }}</p>
          <p class="mt-1 text-body text-text-secondary">{{ $stat['label'] }}</p>
        </div>
      @endforeach
    </div>

    {{-- Impact story highlight --}}
    <div class="mt-12 p-8 rounded-radius-2xl bg-gradient-to-br from-deep-green-50 to-gold-50 border border-deep-green-100">
      <div class="flex flex-col md:flex-row items-start gap-6">
        <div class="w-16 h-16 rounded-radius-full bg-deep-green-100 flex items-center justify-center flex-shrink-0">
          <svg class="w-8 h-8 text-deep-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ __('শিক্ষকদের কণ্ঠস্বর') }}</h3>
          <p class="mt-2 text-body-lg text-text-secondary leading-relaxed">
            {{ __('পেনের যাত্রায় লক্ষ লক্ষ শিক্ষার্থী ও হাজার হাজার শিক্ষকের জীবন পরিবর্তিত হয়েছে। আমাদের সদস্যরা জানান, পেনের নেটওয়ার্ক তাদের পেশাগত দক্ষতা বাড়াতে, ক্লাসরুমের চ্যালেঞ্জ মোকাবিলায় এবং শিক্ষক সম্প্রদায়ের সাথে যুক্ত থাকতে অসামান্য ভূমিকা রাখছে। পেন কেবল একটি নেটওয়ার্ক নয় — এটি একটি আন্দোলন।') }}
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ============================================================
     WHY PEN EXISTS
     ============================================================ --}}
<section class="py-16 md:py-24 bg-surface-secondary" aria-label="{{ __('কেন পেন') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('প্রয়োজনীয়তা') }}"
      title="{{ __('কেন পেনের অস্তিত্ব') }}"
      description="{{ __('বাংলাদেশের প্রাথমিক শিক্ষা খাতের চ্যালেঞ্জ মোকাবিলায় পেন একটি প্রয়োজনীয় উদ্যোগ।') }}" />

    <div class="grid md:grid-cols-2 gap-8 mt-10">
      @php
        $reasons = [
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
            'title' => __('বিচ্ছিন্ন শিক্ষক সম্প্রদায়'),
            'description' => __('দেশের প্রাথমিক শিক্ষকরা সঠিক নেটওয়ার্ক ও জ্ঞান বিনিময়ের সুযোগ পান না। পেন সেই শূন্যতা পূরণ করে।'),
            'color' => 'bg-error-50 text-error-600',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 6V2M12 6v4M12 6a6 6 0 0 0-6 6v4a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4a6 6 0 0 0-6-6z"/></svg>',
            'title' => __('প্রশিক্ষণের অভাব'),
            'description' => __('প্রাথমিক শিক্ষকদের নিয়মিত পেশাগত উন্নয়ন ও প্রশিক্ষণের সুযোগ সীমিত। পেন বিনামূল্যে প্রশিক্ষণ দিচ্ছে।'),
            'color' => 'bg-warning-50 text-warning-600',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
            'title' => __('গবেষণা ও তথ্যের সীমাবদ্ধতা'),
            'description' => __('প্রাথমিক শিক্ষা বিষয়ক গবেষণা ও শিক্ষক-বান্ধব রিসোর্সের ঘাটতি রয়েছে। পেন নিজস্ব গবেষণা ও রিসোর্স তৈরি করছে।'),
            'color' => 'bg-soft-blue-50 text-soft-blue-600',
          ],
          [
            'icon' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
            'title' => __('নীতিতে শিক্ষকের কণ্ঠস্বর'),
            'description' => __('প্রাথমিক শিক্ষা নীতিমালায় শিক্ষকদের মতামত ও অভিজ্ঞতা প্রতিফলিত হয় না। পেন শিক্ষকদের কণ্ঠস্বর তৈরি করছে।'),
            'color' => 'bg-deep-green-50 text-deep-green-600',
          ],
        ];
      @endphp

      @foreach($reasons as $reason)
        <div class="flex items-start gap-5 p-6 rounded-radius-xl bg-surface border border-border hover:shadow-sm transition-shadow duration-200">
          <div class="w-12 h-12 rounded-radius-lg {{ $reason['color'] }} flex items-center justify-center flex-shrink-0">
            {!! $reason['icon'] !!}
          </div>
          <div>
            <h3 class="text-heading-sm text-text-primary font-bold !font-family-display">{{ $reason['title'] }}</h3>
            <p class="mt-1.5 text-body text-text-secondary leading-relaxed">{{ $reason['description'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     FUTURE ROADMAP
     ============================================================ --}}
<section class="py-16 md:py-24" aria-label="{{ __('ভবিষ্যৎ পরিকল্পনা') }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-section-header
      tag="{{ __('পরিকল্পনা') }}"
      title="{{ __('পেনের ভবিষ্যৎ পথপরিক্রমা') }}"
      description="{{ __('২০২৬-২০২৮ — পেনের জন্য রয়েছে বড় পরিকল্পনা। আমরা প্রাথমিক শিক্ষার মানোন্নয়নে আরও বড় ভূমিকা রাখতে প্রস্তুত।') }}" />

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
      @php
        $roadmap = [
          [
            'year' => '২০২৬',
            'title' => __('স্থানীয় অধ্যায়'),
            'description' => __('প্রতি জেলায় পেনের স্থানীয় অধ্যায় গঠন, আঞ্চলিক সমন্বয়কের মাধ্যমে কার্যক্রম সম্প্রসারণ।'),
            'color' => 'bg-deep-green-500',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
          ],
          [
            'year' => '২০২৭',
            'title' => __('ডিজিটাল ক্যাম্পাস'),
            'description' => __('পূর্ণাঙ্গ অনলাইন লার্নিং প্ল্যাটফর্ম — শিক্ষক প্রশিক্ষণ, কোর্স, সার্টিফিকেশন।'),
            'color' => 'bg-soft-blue-500',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
          ],
          [
            'year' => '২০২৮',
            'title' => __('গবেষণা ও প্রকাশনা'),
            'description' => __('প্রাথমিক শিক্ষা বিষয়ক নিয়মিত গবেষণা জার্নাল, নীতি সুপারিশমালা ও প্রকাশনা।'),
            'color' => 'bg-gold-500',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
          ],
          [
            'year' => '২০২৮+',
            'title' => __('আন্তর্জাতিক সংযোগ'),
            'description' => __('দক্ষিণ এশিয়া ও বৈশ্বিক প্রাথমিক শিক্ষা নেটওয়ার্কের সাথে সংযোগ ও জ্ঞান বিনিময়।'),
            'color' => 'bg-success-500',
            'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
          ],
        ];
      @endphp

      @foreach($roadmap as $item)
        <div class="card card-bordered p-6 text-center hover:shadow-sm transition-all duration-200">
          <div class="w-14 h-14 mx-auto rounded-radius-full {{ $item['color'] }} flex items-center justify-center text-white shadow-md">
            {!! $item['icon'] !!}
          </div>
          <span class="badge badge-gold badge-sm mt-4 inline-block">{{ $item['year'] }}</span>
          <h3 class="text-heading-sm text-text-primary font-bold !font-family-display mt-2">{{ $item['title'] }}</h3>
          <p class="text-body text-text-secondary mt-2 leading-relaxed">{{ $item['description'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ============================================================
     JOIN THE MOVEMENT — FINAL CTA
     ============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-deep-green-900 via-deep-green-800 to-deep-green-950 text-white py-20 md:py-28" aria-label="{{ __('Join') }}">
  {{-- Decorative --}}
  <div class="absolute inset-0 opacity-[0.06]"
       style="background-image: radial-gradient(circle at 30% 30%, rgba(200,149,46,0.5) 0%, transparent 40%),
                             radial-gradient(circle at 70% 70%, rgba(59,130,246,0.3) 0%, transparent 40%);"
       aria-hidden="true"></div>
  <div class="absolute inset-0 opacity-[0.03]"
       style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2rem, rgba(0,0,0,0.04) 2rem, rgba(0,0,0,0.04) 2.1rem);"
       aria-hidden="true"></div>

  <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="badge badge-gold badge-sm mb-5 inline-block">{{ __('Join') }}</span>

    <h2 class="text-display-lg md:text-display-xl text-white !font-bold !font-family-display leading-tight">
      {{ __('এই আন্দোলনের অংশ হোন') }}
    </h2>

    <p class="mt-6 text-body-lg text-deep-green-100/80 max-w-2xl mx-auto leading-relaxed">
      {{ __('পেন কেবল একটি নেটওয়ার্ক নয় — এটি প্রাথমিক শিক্ষার জন্য একটি আন্দোলন। আজই যোগ দিন এবং আপনার জ্ঞান, অভিজ্ঞতা ও সময় দিয়ে প্রাথমিক শিক্ষার ভবিষ্যৎ গড়তে সাহায্য করুন।') }}
    </p>

    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="{{ route('register') }}" class="btn btn-gold btn-xl">
        {{ __('বিনামূল্যে নিবন্ধন করুন') }}
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
      <a href="{{ route('contact') }}" class="btn btn-ghost btn-xl text-white border-white/30 hover:bg-white/10 hover:text-white hover:border-white/60">
        {{ __('যোগাযোগ করুন') }}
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

@endsection
