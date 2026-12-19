@extends('layouts.admin')

@section('title', __('Opinion Management') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Admin'), 'url' => route('admin.dashboard')], ['label' => __('Opinions')]]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Opinion Management') }}" description="{{ __('Review, approve and publish all opinions') }}" size="sm">
    <x-slot:actions>
      <button type="button" @click="$dispatch('export-opinions')" class="btn btn-secondary btn-md">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        <span>{{ __('Export') }}</span>
      </button>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div
    x-data="opinionsAdmin()"
    x-init="init()"
    @export-opinions.window="exportCsv()"
    class="space-y-6"
  >
    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Total') }}</span></div><div class="stat-card-value" x-text="stats.total"></div><div class="stat-card-change positive" x-text="'+' + stats.thisMonth + ' {{ __('This Month') }}'"></div></div>
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Pending') }}</span></div><div class="stat-card-value text-warning-600" x-text="stats.pending"></div><div class="stat-card-change neutral" x-text="stats.pending + ' {{ __('pending') }}'"></div></div>
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Drafts') }}</span></div><div class="stat-card-value" x-text="stats.draft"></div><div class="stat-card-change neutral" x-text="stats.draft + ' {{ __('incomplete') }}'"></div></div>
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Published') }}</span></div><div class="stat-card-value text-success-600" x-text="stats.published"></div><div class="stat-card-change positive" x-text="'+' + stats.publishedToday + ' {{ __('Today') }}'"></div></div>
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Authors') }}</span></div><div class="stat-card-value" x-text="stats.authors"></div><div class="stat-card-change positive" x-text="'+' + stats.newAuthors + ' {{ __('New') }}'"></div></div>
      <div class="stat-card-premium"><div class="stat-card-header"><span class="stat-card-label">{{ __('Rejected') }}</span></div><div class="stat-card-value text-error-600" x-text="stats.rejected"></div><div class="stat-card-change neutral">{{ __('All Time') }}</div></div>
    </div>

    {{-- Search + Filters + Bulk Actions --}}
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
      <div class="relative flex-1 max-w-md">
        <div class="form-input-wrapper">
          <svg class="form-icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" x-model="search" @input="debouncedSearch()" class="form-input form-input-md" placeholder="{{ __('Search by title or author name...') }}">
        </div>
      </div>
      <div class="flex items-center gap-2 flex-wrap">
        <select x-model="filterCategory" @change="filterArticles()" class="form-select form-select-sm">
          <option value="">{{ __('All Categories') }}</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->name_bn ?? $cat->name }}">{{ $cat->name_bn ?? $cat->name }}</option>
          @endforeach
        </select>
        <select x-model="sortOrder" @change="filterArticles()" class="form-select form-select-sm">
          <option value="newest">{{ __('Newest') }}</option>
          <option value="oldest">{{ __('Oldest') }}</option>
          <option value="author">{{ __('Author') }}</option>
        </select>
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
          <button @click="open = !open" class="btn btn-secondary btn-sm">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
            <span>{{ __('Bulk') }}</span>
          </button>
          <div x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" class="absolute right-0 mt-1 w-48 rounded-radius-xl bg-white shadow-dropdown border border-border py-1.5 z-20">
            <button @click="bulkAction('approve'); open = false" class="w-full text-left px-4 py-2 text-sm text-text-primary hover:bg-neutral-50 dropdown-item">{{ __('Approve Selected') }}</button>
            <button @click="bulkAction('publish'); open = false" class="w-full text-left px-4 py-2 text-sm text-text-primary hover:bg-neutral-50 dropdown-item">{{ __('Publish Selected') }}</button>
            <button @click="bulkAction('reject'); open = false" class="w-full text-left px-4 py-2 text-sm text-error-600 hover:bg-error-50 dropdown-item">{{ __('Reject Selected') }}</button>
            <hr class="my-1 border-border">
            <button @click="selectAll(); open = false" class="w-full text-left px-4 py-2 text-sm text-text-primary hover:bg-neutral-50 dropdown-item">{{ __('Select All') }}</button>
            <button @click="deselectAll(); open = false" class="w-full text-left px-4 py-2 text-sm text-text-primary hover:bg-neutral-50 dropdown-item">{{ __('Deselect All') }}</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Status Tabs --}}
    <div class="border-b border-border" role="tablist">
      <nav class="flex gap-0 -mb-px overflow-x-auto">
        <template x-for="tab in tabs" :key="tab.key">
          <button
            @click="activeTab = tab.key; filterArticles()"
            :aria-selected="activeTab === tab.key"
            :class="activeTab === tab.key
              ? 'border-deep-green-500 text-deep-green-700 font-semibold'
              : 'border-transparent text-text-tertiary hover:text-text-secondary hover:border-neutral-300'"
            class="whitespace-nowrap px-4 py-3 text-sm font-medium border-b-2 transition-colors duration-150 shrink-0"
            role="tab"
            x-text="tab.label + ' (' + tab.count + ')'"
          ></button>
        </template>
      </nav>
    </div>

    {{-- Articles Table --}}
    <template x-if="filteredArticles.length > 0">
      <div class="card card-bordered overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-border bg-neutral-50/50">
                <th class="w-10 px-4 py-3">
                  <input type="checkbox" @change="toggleAll($event)" class="form-checkbox" :checked="selectedCount === filteredArticles.length">
                </th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Title') }}</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Author') }}</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden md:table-cell">{{ __('Category') }}</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Status') }}</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider hidden sm:table-cell">{{ __('Date') }}</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-text-tertiary uppercase tracking-wider">{{ __('Actions') }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border">
              <template x-for="article in currentArticles" :key="article.id">
                <tr :class="selectedIds.includes(article.id) ? 'bg-deep-green-50/30' : 'hover:bg-neutral-50/50'" class="transition-colors group">
                  <td class="px-4 py-3.5">
                    <input type="checkbox" :value="article.id" x-model.number="selectedIds" class="form-checkbox">
                  </td>
                  <td class="px-4 py-3.5">
                    <div class="flex items-center gap-2">
                      <a :href="article.reviewUrl" class="text-sm font-medium text-text-primary hover:text-deep-green-600 transition-colors truncate max-w-[200px] sm:max-w-xs block no-underline" x-text="article.title"></a>
                      <span x-show="article.isNew" class="w-2 h-2 rounded-full bg-error-500 shrink-0" title="{{ __('New') }}"></span>
                    </div>
                  </td>
                  <td class="px-4 py-3.5 hidden sm:table-cell"><span class="text-sm text-text-secondary" x-text="article.author"></span></td>
                  <td class="px-4 py-3.5 hidden md:table-cell"><span class="text-xs text-text-tertiary" x-text="article.category"></span></td>
                  <td class="px-4 py-3.5 text-center"><span x-html="renderStatus(article.status)"></span></td>
                  <td class="px-4 py-3.5 hidden sm:table-cell"><span class="text-xs text-text-tertiary" x-text="article.date"></span></td>
                  <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-0.5">
                      <a :href="article.reviewUrl" class="action-btn" aria-label="{{ __('Review') }}">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                      </a>
                      <a :href="article.editUrl" class="action-btn text-accent-600 hover:bg-accent-50 hover:text-accent-700" aria-label="{{ __('Edit') }}">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      </a>
                      <template x-if="article.status === 'pending'">
                        <div class="flex gap-0.5">
                          <button @click="quickAction(article.id, 'approve')" class="action-btn text-success-600 hover:bg-success-50 hover:text-success-700" aria-label="{{ __('Approve') }}">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                          </button>
                          <button @click="quickAction(article.id, 'reject')" class="action-btn text-error-600 hover:bg-error-50 hover:text-error-700" aria-label="{{ __('Reject') }}">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                          </button>
                        </div>
                      </template>
                      <button @click="deleteOpinion(article)" class="action-btn text-error-600 hover:bg-error-50 hover:text-error-700" aria-label="{{ __('Delete') }}">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                      </button>
                    </div>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
        {{-- Pagination --}}
        <div x-show="totalPages > 1" class="px-4 py-3 border-t border-border flex items-center justify-between">
          <span class="text-xs text-text-tertiary" x-text="`Showing ${((currentPage-1)*perPage)+1}-${Math.min(currentPage*perPage, filteredArticles.length)} of ${filteredArticles.length}`"></span>
          <div class="flex items-center gap-1">
            <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage === 1" class="btn btn-ghost btn-sm btn-icon"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg></button>
            <template x-for="p in totalPages" :key="p">
              <button @click="currentPage = p" :class="currentPage === p ? 'bg-deep-green-500 text-white shadow-sm' : 'text-text-secondary hover:bg-neutral-100'" class="w-8 h-8 rounded-radius-lg text-xs font-medium transition-colors" x-text="p"></button>
            </template>
            <button @click="currentPage = Math.min(totalPages, currentPage + 1)" :disabled="currentPage === totalPages" class="btn btn-ghost btn-sm btn-icon"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
        </div>
      </div>
    </template>

    {{-- Empty state --}}
    <template x-if="filteredArticles.length === 0">
      <x-empty-state
        icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
        title="{{ __('No opinions found') }}"
        description="{{ __('No opinions match this filter. Try changing your filter criteria.') }}"
      />
    </template>

    {{-- Priority Queue --}}
    <template x-if="activeTab === 'all' && newSubmissions.length > 0">
      <div class="card card-bordered overflow-hidden">
        <div class="px-5 py-3 flex items-center justify-between bg-warning-50 border-b border-warning-200">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-warning-500 animate-pulse"></span>
            <h3 class="text-sm font-bold text-warning-800">{{ __('New Submissions — Priority Queue') }}</h3>
          </div>
          <span class="text-xs text-warning-600 font-medium" x-text="newSubmissions.length + ' {{ __('pending') }}'"></span>
        </div>
        <div class="divide-y divide-border">
          <template x-for="article in newSubmissions" :key="article.id">
            <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-neutral-50 transition-colors group">
              <div class="w-9 h-9 rounded-full bg-gradient-to-br from-deep-green-50 to-deep-green-100 text-deep-green-600 flex items-center justify-center text-xs font-bold shrink-0 shadow-sm" x-text="article.initials"></div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                  <a :href="article.reviewUrl" class="text-sm font-semibold text-text-primary hover:text-deep-green-600 truncate no-underline" x-text="article.title"></a>
                  <span class="badge badge-sm badge-warning shrink-0">{{ __('New') }}</span>
                </div>
                <div class="flex items-center gap-2 mt-0.5 text-xs text-text-tertiary">
                  <span x-text="article.author"></span>
                  <span class="w-px h-3 bg-border"></span>
                  <span x-text="article.category"></span>
                  <span class="w-px h-3 bg-border"></span>
                  <span x-text="article.date"></span>
                </div>
              </div>
              <div class="flex items-center gap-1.5 shrink-0">
                <a :href="article.reviewUrl" class="btn btn-primary btn-sm">{{ __('Review') }}</a>
                <button @click="quickAction(article.id, 'reject')" class="action-btn text-error-500 hover:bg-error-50" aria-label="{{ __('Reject') }}">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
              </div>
            </div>
          </template>
        </div>
      </div>
    </template>
  </div>
@endsection

@push('admin-scripts')
<script>
  window.__opinions = <?php echo json_encode($opinions->map(function ($o) {
      $authorName = $o->author?->name_bn ?? $o->author?->name ?? __('Unknown');
      $initials = preg_match('/^[A-Za-z]/', $authorName) ? strtoupper(mb_substr($authorName, 0, 1)) : mb_substr($authorName, 0, 1);
      return [
          'id' => $o->id,
          'title' => $o->title,
          'author' => $authorName,
          'initials' => $initials,
          'category' => $o->category?->name_bn ?? $o->category?->name ?? '',
          'status' => $o->status->value,
          'date' => $o->created_at->format('j F Y'),
          'readingTime' => ($o->reading_time ?? ceil(mb_strlen(strip_tags($o->content)) / 600)) . ' min',
          'isNew' => $o->created_at->gt(now()->subDays(2)),
          'reviewUrl' => route('admin.opinions.review', $o),
          'editUrl' => route('admin.opinions.edit', $o),
      ];
  })->values()); ?>
</script>
<script>
  function opinionsAdmin() {
    const initialStatus = @js(request('status', 'all'));
    const validTabs = (@json($tabs) || []).map(t => t.key);
    return {
      search: '',
      filterCategory: '',
      sortOrder: 'newest',
      activeTab: validTabs.includes(initialStatus) ? initialStatus : 'all',
      currentPage: 1,
      perPage: 15,
      selectedIds: [],
      stats: @json($stats),
      tabs: @json($tabs),
      articles: window.__opinions || [],

      get filteredArticles() {
        let result = [...this.articles];
        if (this.activeTab !== 'all') {
          result = result.filter(a => a.status === this.activeTab);
        }
        if (this.search.trim()) {
          const q = this.search.trim().toLowerCase();
          result = result.filter(a => a.title.toLowerCase().includes(q) || a.author.toLowerCase().includes(q));
        }
        if (this.filterCategory) {
          result = result.filter(a => a.category === this.filterCategory);
        }
        if (this.sortOrder === 'oldest') {
          result.reverse();
        } else if (this.sortOrder === 'author') {
          result.sort((a, b) => a.author.localeCompare(b.author, 'en'));
        }
        return result;
      },

      get newSubmissions() {
        return this.articles.filter(a => a.status === 'pending' && a.isNew);
      },

      get currentArticles() {
        const start = (this.currentPage - 1) * this.perPage;
        return this.filteredArticles.slice(start, start + this.perPage);
      },

      get totalPages() {
        return Math.ceil(this.filteredArticles.length / this.perPage) || 1;
      },

      get selectedCount() { return this.selectedIds.length; },

      init() {},

      debouncedSearch() {
        clearTimeout(this._searchTimer);
        this._searchTimer = setTimeout(() => { this.currentPage = 1; this.filterArticles(); }, 300);
      },

      filterArticles() { this.currentPage = 1; },

      toggleAll(e) { this.selectedIds = e.target.checked ? this.filteredArticles.map(a => a.id) : []; },
      selectAll() { this.selectedIds = this.filteredArticles.map(a => a.id); },
      deselectAll() { this.selectedIds = []; },

      async bulkAction(action) {
        if (this.selectedIds.length === 0) { alert('{{ __('No opinions selected') }}'); return; }
        const routes = { approve: 'approve', publish: 'publish', reject: 'reject' };
        const route = routes[action];
        if (!route) return;
        const headers = { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' };
        try {
          for (const id of this.selectedIds) {
            await fetch('/admin/opinions/' + id + '/' + route, { method: 'POST', headers });
          }
          alert(`${this.selectedIds.length} {{ __('opinions processed') }}`);
          this.selectedIds = [];
          location.reload();
        } catch { alert('{{ __('Server error') }}'); }
      },

      async quickAction(id, action) {
        const article = this.articles.find(a => a.id === id);
        if (!article) return;
        const routes = { approve: 'approve', reject: 'reject' };
        const route = routes[action];
        if (!route) return;
        try {
          const res = await fetch('/admin/opinions/' + id + '/' + route, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert(`${article.title} — {{ __('processed successfully') }}`); location.reload(); }
          else { alert(data.message || '{{ __('Action failed') }}'); }
        } catch { alert('{{ __('Server error') }}'); }
      },

      async deleteOpinion(article) {
        if (!confirm(`"${article.title}" — ${'{{ __('Are you sure you want to delete this opinion?') }}'}`)) return;
        try {
          const form = new FormData();
          form.append('_method', 'DELETE');
          const res = await fetch('/admin/opinions/' + article.id, { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          if (res.ok) { alert('{{ __('Opinion deleted') }}'); location.reload(); }
          else { alert('{{ __('Delete failed') }}'); }
        } catch { alert('{{ __('Server error') }}'); }
      },

      exportCsv() {
        const rows = [['ID', 'Title', 'Author', 'Category', 'Status', 'Date']];
        for (const a of this.filteredArticles) {
          rows.push([a.id, a.title, a.author, a.category, a.status, a.date]);
        }
        const csv = rows.map(r => r.map(v => '"' + String(v ?? '').replace(/"/g, '""') + '"').join(',')).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'opinions-' + new Date().toISOString().slice(0, 10) + '.csv';
        link.click();
        URL.revokeObjectURL(url);
      },

      renderStatus(status) {
        const map = {
          published: '<span class="badge badge-sm badge-success"><span class="badge-dot bg-success-500"></span>{{ __('Published') }}</span>',
          approved: '<span class="badge badge-sm badge-success"><span class="badge-dot bg-success-500"></span>{{ __('Approved') }}</span>',
          pending: '<span class="badge badge-sm badge-warning"><span class="badge-dot bg-warning-500"></span>{{ __('Pending') }}</span>',
          revision_requested: '<span class="badge badge-sm badge-warning"><span class="badge-dot bg-warning-500"></span>{{ __('Revision Requested') }}</span>',
          draft: '<span class="badge badge-sm badge-neutral">{{ __('Draft') }}</span>',
          rejected: '<span class="badge badge-sm badge-error"><span class="badge-dot bg-error-500"></span>{{ __('Rejected') }}</span>',
        };
        return map[status] || '';
      },
    };
  }
</script>
@endpush
