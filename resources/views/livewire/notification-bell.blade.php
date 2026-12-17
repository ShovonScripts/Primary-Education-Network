<div class="relative" x-data="{ open: false }" wire:poll.30s>
  <button type="button"
          @click="open = !open"
          @click.away="open = false"
          class="relative btn btn-ghost btn-sm btn-icon"
          aria-label="{{ __('Notifications') }}"
          :aria-expanded="open">
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
      <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
    </svg>
    @if($unreadCount > 0)
      <span class="absolute -top-0.5 -right-0.5 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-error-500 text-white text-[10px] font-bold flex items-center justify-center leading-none">
        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
      </span>
    @endif
  </button>

  <div x-show="open"
       x-cloak
       x-transition:enter="transition ease-out duration-150"
       x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
       x-transition:enter-end="opacity-100 scale-100 translate-y-0"
       class="absolute right-0 mt-2 w-80 bg-surface rounded-radius-xl shadow-xl border border-border z-50 overflow-hidden">
    <div class="px-4 py-3 border-b border-border flex items-center justify-between">
      <span class="text-body-sm font-semibold text-text-primary">{{ __('Notifications') }}</span>
      @if($unreadCount > 0)
        <button type="button" wire:click="markAllAsRead" class="text-caption font-medium text-deep-green-600 hover:text-deep-green-700">
          {{ __('Mark all read') }}
        </button>
      @endif
    </div>

    <div class="max-h-72 overflow-y-auto divide-y divide-border">
      @forelse($notifications as $notification)
        <div class="px-4 py-3 flex items-start gap-3 {{ $notification->unread() ? 'bg-deep-green-50/40' : '' }}">
          <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $notification->unread() ? 'bg-deep-green-500' : 'bg-transparent' }}"></span>
          <div class="flex-1 min-w-0">
            <p class="text-body-sm font-medium text-text-primary truncate">
              {{ $notification->data['title'] ?? __('Notification') }}
            </p>
            @if(!empty($notification->data['message']))
              <p class="text-caption text-text-secondary line-clamp-2 mt-0.5">{{ $notification->data['message'] }}</p>
            @endif
            <p class="text-[11px] text-text-tertiary mt-1">{{ $notification->created_at?->diffForHumans() }}</p>
          </div>
          @if($notification->unread())
            <button type="button" wire:click="markAsRead('{{ $notification->id }}')" class="text-caption text-deep-green-600 hover:underline shrink-0">
              {{ __('Read') }}
            </button>
          @endif
        </div>
      @empty
        <div class="px-4 py-6 text-center text-body-sm text-text-tertiary">
          {{ __('No notifications yet') }}
        </div>
      @endforelse
    </div>

    <a href="{{ route($indexRoute) }}" class="block px-4 py-2.5 text-center text-caption font-semibold text-deep-green-600 bg-surface-secondary hover:bg-neutral-100 border-t border-border no-underline hover:no-underline">
      {{ __('View all notifications') }}
    </a>
  </div>
</div>
