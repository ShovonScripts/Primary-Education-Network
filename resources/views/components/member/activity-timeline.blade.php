@props([
    'title' => 'সাম্প্রতিক কার্যক্রম',
    'viewAll' => null,
])

<div class="card card-bordered">
  <div class="card-header flex items-center justify-between">
    <h3 class="text-heading font-bold text-text-primary !font-family-display">{{ $title }}</h3>
    @if($viewAll)
      <a href="{{ $viewAll }}" class="text-sm text-primary hover:text-primary-hover font-medium">
        {{ __('View All') }}
      </a>
    @endif
  </div>
  <div class="card-body">
    @if(count($activities ?? []) > 0)
      <ul class="activity-feed" role="list">
        @foreach($activities as $activity)
          <li class="activity-item">
            <div class="activity-icon {{ $activity['color'] ?? '' }}">
              {!! $activity['icon'] ?? '' !!}
            </div>
            <div class="activity-content">
              <div class="activity-text">{!! $activity['text'] ?? '' !!}</div>
              <div class="activity-time">{{ $activity['time'] ?? '' }}</div>
            </div>
          </li>
        @endforeach
      </ul>
    @else
      {{ $slot }}
    @endif
  </div>
</div>
