<!DOCTYPE html>
@php
  $lang = config('app.locale', 'en');
  $dir = ($lang === 'ar') ? 'rtl' : 'ltr';
@endphp
<html lang="{{ $lang }}" dir="{{ $dir }}"
      @hasSection('dark-mode') class="dark" @endif>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @php
    $favicon = \App\Models\Setting::getValue('favicon_path');
    $logoPath = \App\Models\Setting::getValue('logo_path');
  @endphp

  {{-- SEO --}}
  <title>@hasSection('title') @yield('title') — @endif
    {{ config('app.name', 'Primary Education Network (PEN)') }}
  </title>
  <meta name="description" content="@yield('meta_description', 'Primary Education Network (PEN) — A digital platform dedicated to improving primary education in Bangladesh.')">
  <meta name="keywords" content="@yield('meta_keywords', 'Primary Education Network, Bangladesh, teachers, primary education, PEN')">
  <meta name="author" content="Primary Education Network">

  {{-- Open Graph --}}
  <meta property="og:title" content="@yield('og_title', config('app.name', 'Primary Education Network'))">
  <meta property="og:description" content="@yield('og_description', 'Primary Education Network (PEN) — Improving primary education in Bangladesh')">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="@yield('og_image', $logoPath ? asset('storage/' . $logoPath) : asset('images/og-default.png'))">

  {{-- Favicon --}}
  @if($favicon)
    <link rel="icon" href="{{ asset('storage/' . $favicon) }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $favicon) }}">
  @else
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  @endif

  {{-- Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  {{-- Vite --}}
  @vite(['resources/css/design-system.css', 'resources/js/app.js'])
  @livewireStyles

  {{-- Additional head content --}}
  @stack('head')
  @yield('head')

  {{-- Dark mode override (uses same palette, inverted surfaces) --}}
  @hasSection('dark-mode')
  <style>
    .dark body {
      --color-surface: #0F172A;
      --color-surface-secondary: #1E293B;
      --color-surface-tertiary: #334155;
      --color-bg-body: #0F172A;
      --color-bg-card: #1E293B;
      --color-text-primary: #F1F5F9;
      --color-text-secondary: #94A3B8;
      --color-text-tertiary: #64748B;
      --color-border: #334155;
      --color-border-strong: #475569;
    }
    .dark .glass {
      background: rgba(15, 23, 42, 0.8);
      border-color: rgba(51, 65, 85, 0.3);
    }
  </style>
  @endif
</head>
<body>

  {{-- Skip navigation link for keyboard users --}}
  <a href="#main-content"
     class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50
            focus:px-4 focus:py-2 focus:bg-deep-green-500 focus:text-white
            focus:rounded-radius-md focus:shadow-lg focus:outline-none">
    {{ __('Skip to main content') }}
  </a>

  {{-- Main content area --}}
  @yield('body')

  {{-- Alpine store initialization --}}
  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.store('mobile', { open: false });
    });
  </script>

  {{-- Scripts --}}
  @livewireScripts
  @stack('scripts')
  @yield('scripts')
</body>
</html>
