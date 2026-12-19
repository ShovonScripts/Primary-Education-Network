@props([
    'title' => '',
    'description' => '',
    'actions' => null,
    'breadcrumb' => [],
    'size' => 'default', // default | sm | lg
    'gradient' => false,
    'fullWidth' => false,
])

@php
    $isAdminContext = $fullWidth || request()->routeIs('admin.*') || request()->routeIs('member.*');
    $paddingClasses = match($size) {
        'sm' => $isAdminContext ? 'pt-1 pb-3' : 'py-6',
        'lg' => 'py-12 md:py-16',
        default => $isAdminContext ? 'pt-2 pb-4' : 'py-8 md:py-10',
    };
    $containerClasses = $isAdminContext ? 'w-full' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8';
@endphp

<div class="{{ $paddingClasses }} {{ $gradient ? 'bg-gradient-to-br from-deep-green-50 via-white to-neutral-50 rounded-radius-2xl' : '' }}">
  <div class="{{ $containerClasses }}">
    {{-- Breadcrumb --}}
    @if(!empty($breadcrumb))
      <div class="mb-4">
        <x-breadcrumb :items="$breadcrumb" />
      </div>
    @endif

    {{-- Title and actions row --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
      <div class="flex-1 min-w-0">
        <h1 class="text-display text-text-primary !font-bold !font-family-display">
          {{ $title }}
        </h1>
        @if($description)
          <p class="mt-3 text-body-lg text-text-secondary max-w-3xl leading-relaxed">
            {{ $description }}
          </p>
        @endif
      </div>

      {{-- Actions slot --}}
      @if($actions)
        <div class="flex items-center gap-3 flex-shrink-0">
          {{ $actions }}
        </div>
      @endif
    </div>

    {{-- Additional content (tabs, filters, etc.) --}}
    @isset($extra)
      <div class="mt-6">
        {{ $extra }}
      </div>
    @endisset
  </div>
</div>
