@props([
    'history' => [],
    'title' => 'স্টেটাস হিস্ট্রি',
])

<div x-data="statusHistory()" x-init='setHistory(@json($history))' class="card card-bordered">
  <div class="card-header">
    <h3 class="text-sm font-semibold text-text-primary">{{ $title }}</h3>
  </div>
  <div class="card-body">
    <template x-if="history.length === 0">
      <p class="text-sm text-text-tertiary text-center py-4">{{ __('No history') }}</p>
    </template>
    <ul class="space-y-0">
      <template x-for="(item, i) in history" :key="i">
        <li class="flex gap-3 relative pb-6 last:pb-0">
          <div class="flex flex-col items-center shrink-0">
            <div :class="getIconBg(item.status)" class="w-7 h-7 rounded-full flex items-center justify-center">
              <span x-html="getIcon(item.status)"></span>
            </div>
            <div x-show="i < history.length - 1" class="w-px flex-1 bg-border mt-1"></div>
          </div>
          <div class="flex-1 min-w-0 pt-0.5">
            <div class="flex items-center justify-between gap-2">
              <span class="text-sm font-semibold text-text-primary" x-text="getLabel(item.status)"></span>
              <span class="text-micro text-text-tertiary shrink-0" x-text="item.date"></span>
            </div>
            <p x-show="item.note" class="text-xs text-text-tertiary mt-0.5 leading-relaxed" x-text="item.note"></p>
          </div>
        </li>
      </template>
    </ul>
  </div>
</div>

@once
  @push('admin-scripts')
    <script>
      function statusHistory() {
        return {
          history: [],
          setHistory(data) { this.history = data || []; },
          getIcon(status) {
            const icons = {
              submitted: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>',
              draft: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 5v14"/><path d="M5 12h14"/></svg>',
              pending: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
              approved: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>',
              published: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
              rejected: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
              revision: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>',
            };
            return icons[status] || icons.submitted;
          },
          getLabel(status) {
            const labels = {
              submitted: '{{ __('Submitted') }}',
              draft: '{{ __('Drafts') }}',
              pending: '{{ __('Pending') }}',
              approved: '{{ __('Approved') }}',
              published: '{{ __('Published') }}',
              rejected: '{{ __('Rejected') }}',
              revision: '{{ __('Revision needed') }}',
            };
            return labels[status] || status;
          },
          getIconBg(status) {
            const bg = {
              submitted: 'bg-success-100 text-success-600',
              draft: 'bg-neutral-100 text-text-tertiary',
              pending: 'bg-warning-100 text-warning-600',
              approved: 'bg-success-100 text-success-600',
              published: 'bg-primary-light text-primary',
              rejected: 'bg-error-100 text-error-600',
              revision: 'bg-warning-100 text-warning-600',
            };
            return bg[status] || 'bg-neutral-100 text-text-tertiary';
          },
        };
      }
    </script>
  @endpush
@endonce
