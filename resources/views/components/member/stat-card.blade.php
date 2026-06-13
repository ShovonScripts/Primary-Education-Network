@props([
    'icon' => '',
    'label' => '',
    'value' => '—',
    'change' => null,
    'changeType' => 'positive', // positive | negative | neutral
    'href' => null,
    'class' => '',
])

@php
    $tag = $href ? 'a' : 'div';
    $attrs = $href ? "href=\"{$href}\"" : '';
@endphp

<{{ $tag }} {{ $attrs }} class="stat-card {{ $class }}">
  <div class="stat-card-header">
    <span class="stat-card-label">{{ $label }}</span>
    @if($icon)
      <div class="stat-card-icon" aria-hidden="true">{!! $icon !!}</div>
    @endif
  </div>
  <div class="stat-card-value">{{ $value }}</div>
  @if($change)
    <div class="stat-card-change {{ $changeType }}">{{ $change }}</div>
  @endif
</{{ $tag }}>
