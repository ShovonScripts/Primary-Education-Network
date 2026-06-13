@props([
    'user' => null,
    'align' => 'right', // right | left
    'items' => [],
])

<div x-data="{ open: false }" class="relative">
  {{-- Trigger --}}
  <button type="button"
          @click="open = !open"
          @click.away="open = false"
          @keydown.escape.window="open = false"
          class="flex items-center gap-2.5 p-1.5 rounded-radius-lg
                 hover:bg-neutral-100 transition-colors duration-150
                 focus:outline-none focus:ring-2 focus:ring-soft-blue-500"
          aria-haspopup="true"
          :aria-expanded="open"
          aria-label="{{ __('User menu') }}">
    <div class="avatar avatar-md" aria-hidden="true">
      @if($user && $user->photo)
        <img src="{{ Storage::url($user->photo) }}" alt="{{ $user->name ?? '' }}" loading="lazy">
      @else
        {{ $user ? strtoupper(substr($user->name, 0, 2)) : '??' }}
      @endif
    </div>
    <div class="hidden md:block text-left">
      <p class="text-sm font-medium text-text-primary leading-tight">
        {{ $user ? $user->name : __('User') }}
      </p>
      <p class="text-caption text-text-tertiary leading-tight">
        {{ $user ? $user->email : '' }}
      </p>
    </div>
    <svg class="w-4 h-4 text-text-tertiary transition-transform duration-150"
         :class="{ 'rotate-180': open }"
         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <polyline points="6 9 12 15 18 9" />
    </svg>
  </button>

  {{-- Dropdown --}}
  <div x-show="open"
       x-cloak
       x-transition:enter="transition ease-out duration-150"
       x-transition:enter-start="opacity-0 scale-95 translate-y-1"
       x-transition:enter-end="opacity-100 scale-100 translate-y-0"
       x-transition:leave="transition ease-in duration-100"
       x-transition:leave-start="opacity-100 scale-100 translate-y-0"
       x-transition:leave-end="opacity-0 scale-95 translate-y-1"
       class="absolute z-50 mt-2 w-64 bg-surface rounded-radius-xl shadow-dropdown
              border border-border py-1.5
              {{ $align === 'right' ? 'right-0' : 'left-0' }}"
       role="menu"
       @click="open = false">

    {{-- User info header --}}
    @if($user)
      <div class="px-4 py-3 border-b border-border">
        <p class="text-sm font-medium text-text-primary">{{ $user->name }}</p>
        <p class="text-caption text-text-tertiary mt-0.5">{{ $user->email }}</p>
        @if(method_exists($user, 'roles') && $user->roles->isNotEmpty())
          <span class="badge badge-primary badge-sm mt-1.5">
            {{ $user->roles->first()->display_name ?? $user->roles->first()->name }}
          </span>
        @endif
      </div>
    @endif

    {{-- Menu items --}}
    <div class="py-1">
      @forelse($items as $item)
        @if(isset($item['divider']) && $item['divider'])
          <hr class="my-1 mx-2 border-border">
        @else
          <a href="{{ $item['url'] ?? '#' }}"
             role="menuitem"
             class="flex items-center gap-3 px-4 py-2.5 text-sm text-text-secondary
                    hover:bg-neutral-50 hover:text-text-primary transition-colors duration-100
                    {{ isset($item['danger']) && $item['danger'] ? 'text-error-600 hover:bg-error-50 hover:text-error-700' : '' }}"
             {{ isset($item['external']) && $item['external'] ? 'target="_blank" rel="noopener"' : '' }}>
            @if(isset($item['icon']))
              <span class="flex-shrink-0 w-4.5 h-4.5" aria-hidden="true">{!! $item['icon'] !!}</span>
            @endif
            <span class="flex-1">{{ $item['label'] }}</span>
            @if(isset($item['badge']))
              <span class="badge badge-sm badge-neutral">{{ $item['badge'] }}</span>
            @endif
          </a>
        @endif
      @empty
        <p class="px-4 py-3 text-sm text-text-tertiary">{{ __('No menu items') }}</p>
      @endforelse
    </div>

    {{-- Logout --}}
    @if($user)
      <div class="border-t border-border pt-1 mt-1">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" role="menuitem"
                  class="flex items-center gap-3 w-full px-4 py-2.5 text-sm
                         text-error-600 hover:bg-error-50 hover:text-error-700
                         transition-colors duration-100 text-left">
            <svg class="flex-shrink-0 w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            <span>{{ __('Logout') }}</span>
          </button>
        </form>
      </div>
    @endif
  </div>
</div>
