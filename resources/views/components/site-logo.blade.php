@props([
    'href' => '/',
    'size' => 'md', // sm | md | lg
    'showTagline' => false,
    'dark' => false,
    'settingKey' => 'logo_path',
])

@php
    $sizes = [
        'sm' => ['icon' => 'text-xl', 'text' => 'text-sm', 'tagline' => 'text-micro', 'img' => 'h-8'],
        'md' => ['icon' => 'text-2xl', 'text' => 'text-heading', 'tagline' => 'text-caption', 'img' => 'h-10'],
        'lg' => ['icon' => 'text-3xl', 'text' => 'text-heading-lg', 'tagline' => 'text-body-sm', 'img' => 'h-12'],
    ];
    $s = $sizes[$size] ?? $sizes['md'];
    $logoPath = \App\Models\Setting::getValue($settingKey);
@endphp

<a href="{{ $href }}"
   class="inline-flex items-center gap-3 no-underline hover:no-underline group"
   aria-label="{{ config('app.name', 'Primary Education Network') }}">
  @if($logoPath)
    <img src="{{ asset('storage/' . $logoPath) }}"
         alt="{{ config('app.name') }}"
         class="{{ $s['img'] }} w-auto max-w-[160px] object-contain transition-transform duration-200 group-hover:scale-105">
  @else
    <div class="flex items-center justify-center w-10 h-10 rounded-radius-lg
                {{ $dark ? 'bg-deep-green-600' : 'bg-deep-green-500' }}
                text-white transition-transform duration-200 group-hover:scale-105">
      <span class="font-bold {{ $s['icon'] }}" style="font-family:var(--font-family-display)" aria-hidden="true">PEN</span>
    </div>
    <div class="flex flex-col">
      <span class="font-bold leading-tight {{ $s['text'] }}
                   {{ $dark ? 'text-white' : 'text-text-primary' }}"
            style="font-family:var(--font-family-display)">
        প্রাথমিক শিক্ষা নেটওয়ার্ক
      </span>
      <span class="font-medium leading-tight {{ $s['tagline'] }}
                   {{ $dark ? 'text-deep-green-200' : 'text-text-tertiary' }}">
        Primary Education Network
      </span>
      @if($showTagline)
        <span class="text-micro font-medium tracking-wider uppercase
                     {{ $dark ? 'text-gold-300' : 'text-gold-600' }}"
              style="letter-spacing:0.06em">
          {{ $showTagline === true ? 'বিশ্বাস • গুণগত মান • উদ্ভাবন' : $showTagline }}
        </span>
      @endif
    </div>
  @endif
</a>
