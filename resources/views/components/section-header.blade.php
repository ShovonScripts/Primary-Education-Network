@props([
    'title' => '',
    'description' => '',
    'action' => null,
    'tag' => null,
    'align' => 'left', // left | center
])

<div class="mb-8 {{ $align === 'center' ? 'text-center' : '' }}">
  {{-- Optional tag --}}
  @if($tag)
    <span class="badge badge-primary badge-sm mb-3 inline-block">{{ $tag }}</span>
  @endif

  {{-- Title --}}
  <h2 class="text-heading-xl text-text-primary font-bold !font-family-display tracking-tight">
    {{ $title }}
  </h2>

  {{-- Description --}}
  @if($description)
    <p class="mt-3 text-body-lg text-text-secondary max-w-2xl leading-relaxed
              {{ $align === 'center' ? 'mx-auto' : '' }}">
      {{ $description }}
    </p>
  @endif

  {{-- Action button/link --}}
  @if($action)
    <div class="mt-5">
      {{ $action }}
    </div>
  @endif

  {{-- Slot for extra content (tabs, etc.) --}}
  {{ $slot ?? '' }}
</div>
