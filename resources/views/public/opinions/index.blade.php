@extends('layouts.public')

@section('title', 'শিক্ষক মতামত | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('meta_description', 'প্রাথমিক শিক্ষা নিয়ে শিক্ষকদের মতামত, অভিজ্ঞতা ও পরামর্শ। পড়ুন এবং নিজের মতামত শেয়ার করুন।')
@section('og_type', 'website')

@section('content')
  {{-- ================================================================
       HERO
       ================================================================ --}}
  <section class="bg-gradient-to-br from-black via-deep-green-800 to-deep-green-900 text-white py-20 md:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight">
        শিক্ষকদের কণ্ঠস্বর
      </h1>
      <p class="mt-4 text-lg text-white/60 max-w-2xl mx-auto">
        পড়ুন এবং নিজের মতামত শেয়ার করুন
      </p>

      {{-- ============================================================
           POST BOX
           ============================================================ --}}
      <div class="mt-10 max-w-xl mx-auto">
        @auth
          @if(auth()->user()->isActive())
          @php
            $oldCategoryId = old('category_id', '');
            $oldCategoryObj = $oldCategoryId ? $allCategories->firstWhere('id', (int) $oldCategoryId) : null;
            $oldCategoryLabel = $oldCategoryObj ? ($oldCategoryObj->name_bn ?? $oldCategoryObj->name) : 'বিষয় নির্বাচন করুন';
          @endphp
          <div class="bg-deep-green-900 border border-deep-green-700/50 rounded-2xl text-left"
               x-data="{ expanded: {{ $errors->any() ? 'true' : 'false' }}, submitting: false, categoryError: false }">
            <form action="{{ route('opinions.quick') }}" method="POST"
                  @submit="if (!$el.querySelector('input[name=category_id]').value) { $event.preventDefault(); categoryError = true; return; } submitting = true">
              @csrf

              {{-- COLLAPSED --}}
              <div class="flex items-center gap-3 px-5 py-4 cursor-pointer select-none hover:bg-white/[0.03] transition-colors"
                   @click="if(!expanded) { expanded = true; $nextTick(() => document.getElementById('qt-title')?.focus()) }"
                   x-show="!expanded">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-300 to-gold-500 text-deep-green-950 flex items-center justify-center text-sm font-bold shrink-0">
                  {{ preg_match('/^[A-Za-z]/', auth()->user()->name) ? strtoupper(substr(auth()->user()->name, 0, 1)) : mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-white/70">আপনার মতামত লিখুন...</p>
                </div>
                <svg class="w-5 h-5 text-white/30 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </div>

              {{-- EXPANDED --}}
              <div x-show="expanded" x-cloak
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100">

                {{-- User info --}}
                <div class="flex items-center gap-3 px-5 pt-5 pb-3 border-b border-deep-green-700/30">
                  <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-300 to-gold-500 text-deep-green-950 flex items-center justify-center text-sm font-bold shrink-0">
                    {{ preg_match('/^[A-Za-z]/', auth()->user()->name) ? strtoupper(substr(auth()->user()->name, 0, 1)) : mb_substr(auth()->user()->name, 0, 1) }}
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    @if(auth()->user()->designation?->label() || auth()->user()->school)
                      <p class="text-xs text-white/40 truncate">{{ auth()->user()->designation?->label() ?? '' }}{{ auth()->user()->school ? ' · '.auth()->user()->school : '' }}</p>
                    @endif
                  </div>
                </div>

                {{-- Fields --}}
                <div class="p-5 space-y-4">
                  <div>
                    <input type="text" name="title" id="qt-title"
                           value="{{ old('title') }}"
                           placeholder="শিরোনাম"
                           maxlength="255" required
                           class="w-full bg-deep-green-800/60 border border-deep-green-600/40 rounded-xl px-4 py-3 text-sm text-white placeholder:text-white/30 focus:outline-none focus:border-gold-500/60 focus:ring-2 focus:ring-gold-500/20 transition-all">
                    @error('title')
                      <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
                    @enderror
                  </div>

                  {{-- Category --}}
                  <div class="relative"
                       x-data="{ open: false, selected: @js($oldCategoryId), selectedLabel: @js($oldCategoryLabel) }">
                    <button type="button"
                            @click="open = !open"
                            @click.away="open = false"
                            class="w-full flex items-center justify-between gap-2 px-4 py-3 rounded-xl text-sm text-left bg-deep-green-800 border border-deep-green-600/40 focus:outline-none focus:border-gold-500/60 focus:ring-2 focus:ring-gold-500/20 transition-all"
                            :class="selected ? 'text-white' : 'text-white/40'">
                      <span x-text="selectedLabel"></span>
                      <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute z-[100] top-full left-0 right-0 mt-1.5 rounded-xl bg-deep-green-800 border border-deep-green-600 shadow-xl max-h-56 overflow-y-auto">
                      <template x-for="cat in {{ json_encode($allCategories->map(fn($c) => ['id' => $c->id, 'label' => $c->name_bn ?? $c->name])->values()) }}" :key="cat.id">
                        <button type="button"
                                @click="selected = cat.id; selectedLabel = cat.label; open = false; categoryError = false; $el.closest('.relative').querySelector('input[name=category_id]').value = cat.id"
                                class="w-full flex items-center gap-3 px-4 py-3 text-sm text-left transition-colors hover:bg-white/[0.08]"
                                :class="selected == cat.id ? 'text-gold-300 font-medium bg-gold-500/15' : 'text-white/80'">
                          <span x-text="cat.label"></span>
                        </button>
                      </template>
                    </div>
                    <input type="hidden" name="category_id" :value="selected">
                    <p x-show="categoryError" x-cloak class="mt-1.5 text-xs text-red-300">অনুগ্রহ করে একটি বিষয় নির্বাচন করুন।</p>
                    @error('category_id')
                      <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
                    @enderror
                  </div>

                  <div>
                    <textarea name="content" rows="4"
                              placeholder="আপনার মতামত লিখুন... (ন্যূনতম ৫০ অক্ষর)"
                              minlength="50" required
                              class="w-full bg-deep-green-800/60 border border-deep-green-600/40 rounded-xl px-4 py-3 text-sm text-white placeholder:text-white/30 focus:outline-none focus:border-gold-500/60 focus:ring-2 focus:ring-gold-500/20 transition-all resize-y min-h-[120px] leading-relaxed">{{ old('content') }}</textarea>
                    @error('content')
                      <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
                    @enderror
                  </div>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-t border-deep-green-700/30">
                  <div class="flex items-center gap-2 ml-auto">
                    <button type="button"
                            @click="expanded = false; $el.closest('form').reset()"
                            class="text-sm text-white/40 hover:text-white transition-colors px-3 py-1.5">
                      বাতিল
                    </button>
                    <button type="submit"
                            :disabled="submitting"
                            :class="{ 'opacity-50 cursor-not-allowed': submitting }"
                            class="text-sm font-semibold bg-gold-500 hover:bg-gold-400 active:bg-gold-600 text-deep-green-950 px-5 py-2 rounded-xl transition-all">
                      <span x-show="!submitting">প্রকাশ করুন</span>
                      <span x-show="submitting">প্রকাশিত হচ্ছে...</span>
                    </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
          @else
          <div class="bg-deep-green-900 border border-deep-green-700/40 rounded-2xl px-8 py-6 text-center">
            <p class="text-sm text-white/75">আপনার অ্যাকাউন্টটি অনুমোদনের অপেক্ষায় আছে। অনুমোদিত হলে আপনি সরাসরি মতামত প্রকাশ করতে পারবেন।</p>
          </div>
          @endif
        @else
          {{-- Guest state --}}
          <div class="bg-deep-green-900 border border-deep-green-700/40 rounded-2xl px-8 py-8 text-center">
            <div class="w-12 h-12 rounded-full bg-deep-green-800 flex items-center justify-center mx-auto mb-3">
              <svg class="w-6 h-6 text-gold-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h3 class="text-base font-bold text-white">আপনার মতামত শেয়ার করুন</h3>
            <p class="text-sm text-white/50 mt-1 max-w-xs mx-auto">
              লগইন করুন এবং নিজের মতামত জানান।
            </p>
            <div class="flex items-center justify-center gap-3 mt-5">
              <a href="{{ route('login') }}" class="text-sm font-semibold bg-gold-500 hover:bg-gold-400 text-deep-green-950 px-4 py-2 rounded-xl transition-all">
                লগইন
              </a>
              <a href="{{ route('register') }}" class="text-sm text-white/70 border border-deep-green-600/50 hover:border-deep-green-500/50 hover:text-white px-4 py-2 rounded-xl transition-all">
                নিবন্ধন
              </a>
            </div>
          </div>
        @endauth
      </div>
    </div>
  </section>

  {{-- ================================================================
       FEED + SIDEBAR
       ================================================================ --}}
  <section class="py-12 md:py-16" aria-label="{{ __('মতামত ফিড') }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-3 gap-10">

        {{-- LEFT — FEED (Livewire) --}}
        <div class="lg:col-span-2">
          <livewire:public.opinion-directory
            :categories="$categories"
            :category-id="(string) request('category_id', '')"
            :author-id="(string) request('author_id', '')" />
        </div>

        {{-- RIGHT — SIDEBAR --}}
        <aside class="lg:col-span-1 space-y-8">

          {{-- TOP 10 --}}
          @if($popularOpinions->isNotEmpty())
            <div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary mb-4">{{ __('সেরা মতামত') }}</h3>
              <div class="space-y-1">
                @foreach($popularOpinions as $i => $opinion)
                  <a href="{{ route('opinions.show', $opinion) }}"
                     class="flex items-start gap-3 px-3 py-2.5 rounded-xl transition-colors duration-150 no-underline hover:no-underline hover:bg-surface-secondary group">
                    <span class="text-sm font-bold text-deep-green-600 w-6 shrink-0 pt-0.5 tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="text-sm text-text-secondary group-hover:text-text-primary transition-colors leading-snug line-clamp-2">{{ $opinion->title }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          @endif

          {{-- CATEGORIES --}}
          <div>
            <h3 class="text-heading-sm font-bold !font-family-display text-text-primary mb-4">{{ __('বিভাগ') }}</h3>
            <div class="space-y-1">
              <a href="{{ route('opinions') }}"
                 class="flex items-center justify-between px-4 py-2.5 rounded-radius-xl transition-colors duration-150 no-underline hover:no-underline
                        {{ !request('category_id') ? 'bg-deep-green-50 text-deep-green-700 font-semibold' : 'text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
                <span>{{ __('সবগুলো') }}</span>
                <span class="text-caption">{{ $stats['totalOpinions'] }}</span>
              </a>
              @foreach($categories as $cat)
                <a href="{{ route('opinions', ['category_id' => $cat->id]) }}"
                   class="flex items-center justify-between px-4 py-2.5 rounded-radius-xl transition-colors duration-150 no-underline hover:no-underline
                          {{ request('category_id') == $cat->id ? 'bg-deep-green-50 text-deep-green-700 font-semibold' : 'text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
                  <span>{{ $cat->name_bn ?? $cat->name }}</span>
                  <span class="text-caption">{{ $cat->opinions_count }}</span>
                </a>
              @endforeach
            </div>
          </div>

          {{-- TOP AUTHORS --}}
          @if($authors->isNotEmpty())
            <div>
              <h3 class="text-heading-sm font-bold !font-family-display text-text-primary mb-4">{{ __('সক্রিয় লেখক') }}</h3>
              <div class="space-y-3">
                @foreach($authors as $author)
                  @php
                    $aInitials = preg_match('/^[A-Za-z]/', $author->name)
                      ? strtoupper(substr($author->name, 0, 1))
                      : mb_substr($author->name, 0, 1);
                  @endphp
                  <a href="{{ route('opinions', ['author_id' => $author->id]) }}"
                     class="flex items-center gap-3 p-3 rounded-radius-xl transition-colors duration-150 no-underline hover:no-underline {{ request('author_id') == $author->id ? 'bg-deep-green-50 ring-1 ring-deep-green-200' : 'hover:bg-surface-secondary' }}">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-700 flex items-center justify-center text-xs font-bold font-display shrink-0">
                      {{ $aInitials }}
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-body-sm font-medium text-text-primary truncate">{{ $author->name }}</p>
                      <p class="text-caption text-text-tertiary truncate">{{ $author->designation?->label() ?? '' }}</p>
                    </div>
                    <span class="text-caption font-semibold text-deep-green-600">{{ $author->opinions_count }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          @endif

          {{-- NEWSLETTER --}}
          <div class="bg-gradient-to-br from-deep-green-50 to-gold-50 rounded-radius-2xl border border-deep-green-100 p-6"
               x-data="{ subscribed: false }">
            <div class="w-10 h-10 rounded-radius-lg bg-deep-green-100 flex items-center justify-center text-deep-green-600 mb-3">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <h3 class="text-heading-sm font-bold !font-family-display text-text-primary">{{ __('আপডেট পান') }}</h3>
            <p class="mt-1 text-body-sm text-text-secondary">{{ __('সপ্তাহে একবার নতুন মতামত ও ইভেন্টের তথ্য।') }}</p>
            <form x-show="!subscribed" class="mt-4 flex gap-2" @submit.prevent="subscribed = true">
              <input type="email" placeholder="{{ __('ইমেইল') }}" class="form-input form-input-sm flex-1 min-w-0 text-sm" required>
              <button type="submit" class="btn btn-primary btn-sm shrink-0">{{ __('সাবস্ক্রাইব') }}</button>
            </form>
            <p x-show="subscribed" x-cloak class="mt-4 text-xs font-medium text-deep-green-700">
              {{ __('ধন্যবাদ! সাবস্ক্রিপশন সম্পন্ন হয়েছে।') }}
            </p>
          </div>

        </aside>
      </div>
    </div>
  </section>
@endsection
