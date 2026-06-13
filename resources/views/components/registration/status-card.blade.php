@props([
    'status' => 'pending', // pending | approved | rejected
    'name' => '',
    'date' => '',
    'message' => '',
])

@php
    $config = match($status) {
        'approved' => [
            'badge' => 'badge-success',
            'icon' => 'check',
            'title' => 'সদস্যপদ সক্রিয়',
            'description' => $message ?: 'আপনার সদস্যপদ অনুমোদিত হয়েছে। সব সুবিধা এখন উন্মুক্ত।',
            'bg' => 'bg-success-50',
            'border' => 'border-success-200',
            'iconBg' => 'bg-success-100',
            'iconColor' => 'text-success-600',
        ],
        'rejected' => [
            'badge' => 'badge-error',
            'icon' => 'x',
            'title' => 'সদস্যপদ প্রত্যাখ্যাত',
            'description' => $message ?: 'আপনার নিবন্ধন প্রত্যাখ্যান করা হয়েছে। বিস্তারিত জানতে প্রশাসকের সাথে যোগাযোগ করুন।',
            'bg' => 'bg-error-50',
            'border' => 'border-error-200',
            'iconBg' => 'bg-error-100',
            'iconColor' => 'text-error-600',
        ],
        default => [
            'badge' => 'badge-gold',
            'icon' => 'clock',
            'title' => 'যাচাইকরণ চলছে',
            'description' => $message ?: 'আপনার নিবন্ধন যাচাই করা হচ্ছে। প্রশাসক অনুমোদন দিলে আপনি notification পাবেন।',
            'bg' => 'bg-gold-50',
            'border' => 'border-gold-200',
            'iconBg' => 'bg-gold-100',
            'iconColor' => 'text-accent',
        ],
    };
@endphp

<div class="card card-bordered {{ $config['bg'] }} {{ $config['border'] }}" role="status">
  <div class="card-body">
    <div class="flex items-start gap-4">
      {{-- Icon --}}
      <div class="w-12 h-12 rounded-full {{ $config['iconBg'] }} {{ $config['iconColor'] }} flex items-center justify-center shrink-0">
        @if($config['icon'] === 'check')
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
        @elseif($config['icon'] === 'x')
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        @else
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
          </svg>
        @endif
      </div>

      {{-- Content --}}
      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-3 flex-wrap">
          <h3 class="text-lg font-semibold text-text-primary">{{ $config['title'] }}</h3>
          <span class="badge {{ $config['badge'] }}">
            <span class="badge-dot"></span>
            @if($status === 'approved') অনুমোদিত
            @elseif($status === 'rejected') প্রত্যাখ্যাত
            @else বিবেচনাধীন
            @endif
          </span>
        </div>

        @if($name)
          <p class="text-text-primary font-medium mt-2">{{ $name }}</p>
        @endif

        <p class="text-text-secondary mt-1 text-sm leading-relaxed">{{ $config['description'] }}</p>

        @if($date)
          <p class="text-xs text-text-tertiary mt-3">{{ $date }}</p>
        @endif

        {{-- Action slot --}}
        @if(isset($action))
          <div class="mt-4">
            {{ $action }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
