@extends('layouts.admin')

@section('title', __('Notifications') . ' | ' . config('app.name'))
@section('meta_description', __('Notification Center'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Notifications')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Notifications') }}" description="{{ __(':count unread notifications', ['count' => $unreadCount]) }}" size="sm">
    @if ($unreadCount > 0)
      <x-slot:actions>
        <form action="{{ route('admin.notifications.read-all') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary btn-md">
            {{ __('Mark All Read') }}
          </button>
        </form>
      </x-slot:actions>
    @endif
  </x-page-header>
@endsection

@section('content')
  @if ($notifications->isEmpty())
    <x-empty-state icon="bell" title="{{ __('No Notifications') }}" description="{{ __('Your notifications will appear here.') }}" />
  @else
    <div class="space-y-3">
      @foreach ($notifications as $notification)
        @php $data = $notification->data; @endphp
        <div class="card card-bordered overflow-hidden {{ $notification->read_at ? '' : 'ring-2 ring-deep-green-500/20' }}">
          <div class="px-5 py-4 flex items-start justify-between gap-4">
            <div class="flex items-start gap-3 flex-1 min-w-0">
              <div class="w-9 h-9 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 flex items-center justify-center shrink-0 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="font-medium text-text-primary">
                  {{ $data['title'] ?? __('Notification') }}
                </p>
                <p class="text-sm text-text-secondary mt-1">
                  {{ $data['message'] ?? '' }}
                </p>
                <p class="text-xs text-text-tertiary mt-2">
                  {{ $notification->created_at->diffForHumans() }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 mt-1">
              @if (isset($data['url']))
                <a href="{{ $data['url'] }}"
                   class="btn btn-ghost btn-sm">
                  {{ __('View') }}
                </a>
              @endif
              @if (!$notification->read_at)
                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                  @csrf
                  <button type="submit"
                          class="action-btn"
                          title="{{ __('Mark as read') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                  </button>
                </form>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-6">
      {{ $notifications->links('components.pagination') }}
    </div>
  @endif
@endsection
