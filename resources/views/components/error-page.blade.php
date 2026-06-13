<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }} | {{ config('app.name', 'Laravel') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite('resources/css/design-system.css')
</head>
<body class="bg-surface min-h-screen flex items-center justify-center p-4">
  <main class="max-w-lg w-full text-center" role="main">
    {{-- Icon --}}
    @if(isset($icon))
      <div class="w-24 h-24 mx-auto mb-6 rounded-radius-2xl bg-[var(--color-surface-secondary)] flex items-center justify-center">
        {{ $icon }}
      </div>
    @endif

    {{-- Code --}}
    <h1 class="text-display-lg font-bold !font-family-display text-text-primary mb-2">{{ $code }}</h1>

    {{-- Title --}}
    <p class="text-heading font-semibold text-text-primary mb-2">{{ $title }}</p>

    {{-- Description --}}
    @if($description)
      <p class="text-body text-text-secondary mb-8">{{ $description }}</p>
    @endif

    {{-- Actions --}}
    @if(isset($actions))
      <div class="flex flex-wrap justify-center gap-3">
        {{ $actions }}
      </div>
    @endif
  </main>
</body>
</html>