@extends('layouts.member')

@section('title', 'আমার মতামত | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('page_title', 'আমার মতামত')

@section('breadcrumb')
  <x-breadcrumb :items="[['label' => __('Dashboard'), 'url' => route('member.dashboard')], ['label' => __('My Opinions')]]" />
@endsection

@section('page_header')
  <x-page-header
    title="আমার মতামত"
    description="আপনার লেখা সকল মতামত এক জায়গায় — খসড়া, বিচারাধীন ও প্রকাশিত"
  >
    <x-slot:actions>
      <a href="{{ route('member.opinions.create') }}" class="btn btn-primary btn-md inline-flex items-center gap-2">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>{{ __('New Opinion') }}</span>
      </a>
    </x-slot:actions>
  </x-page-header>
@endsection

@section('content')
  <div
    x-data="opinionsManager()"
    x-init="init()"
    class="space-y-6"
  >
    {{-- ================================================================
         SEARCH + FILTERS
         ================================================================ --}}
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
      <div class="relative flex-1 max-w-md">
        <div class="form-input-wrapper">
          <svg class="form-icon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input
            type="text"
            x-model="search"
            @input="debouncedSearch()"
            class="form-input form-input-md"
            placeholder="{{ __('Search opinions...') }}"
          >
        </div>
      </div>
      <div class="flex items-center gap-2">
        <select x-model="filterCategory" @change="filterArticles()" class="form-select form-select-sm" aria-label="{{ __('Category') }}">
          <option value="">{{ __('All Categories') }}</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->name_bn ?: $cat->name }}">{{ $cat->name_bn ?: $cat->name }}</option>
          @endforeach
        </select>
        <select x-model="sortOrder" @change="filterArticles()" class="form-select form-select-sm" aria-label="{{ __('Sort') }}">
          <option value="newest">{{ __('Newest') }}</option>
          <option value="oldest">{{ __('Oldest') }}</option>
          <option value="title">{{ __('Title') }}</option>
        </select>
      </div>
    </div>

    {{-- ================================================================
         STATUS TABS
         ================================================================ --}}
    <div class="border-b border-border" role="tablist" aria-label="{{ __('Opinion Status') }}">
      <nav class="flex gap-0 -mb-px overflow-x-auto">
        <template x-for="tab in tabs" :key="tab.key">
          <button
            @click="activeTab = tab.key; filterArticles()"
            :aria-selected="activeTab === tab.key"
            :class="activeTab === tab.key
              ? 'border-accent text-accent'
              : 'border-transparent text-text-tertiary hover:text-text-secondary hover:border-neutral-300'"
            class="whitespace-nowrap px-4 py-3 text-sm font-medium border-b-2 transition-colors duration-150 shrink-0"
            role="tab"
            x-text="tab.label + ' (' + tab.count + ')'"
          ></button>
        </template>
      </nav>
    </div>

    {{-- ================================================================
         ARTICLES GRID
         ================================================================ --}}
    <template x-if="filteredArticles.length > 0">
      <div class="grid gap-4">
        <template x-for="article in filteredArticles" :key="article.id">
          <div class="card card-bordered hover:shadow-card-hover transition-shadow duration-200">
            <div class="card-body sm:flex sm:items-start sm:justify-between sm:gap-6">
              {{-- Left: article info --}}
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2.5 mb-2">
                  <span x-html="renderStatus(article.status)"></span>
                  <span class="text-micro text-text-tertiary" x-text="article.category"></span>
                </div>
                <h3 class="text-heading font-bold text-text-primary !font-family-display leading-snug">
                  <a :href="article.editUrl" class="hover:text-primary transition-colors" x-text="article.title"></a>
                </h3>
                <p class="text-sm text-text-secondary mt-1.5 leading-relaxed line-clamp-2" x-text="article.excerpt"></p>
                <div class="flex items-center gap-3 mt-3 text-micro text-text-tertiary">
                  <span x-text="article.date"></span>
                  <span class="w-px h-3 bg-border"></span>
                  <span class="inline-flex items-center gap-1">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span x-text="article.readingTime"></span>
                  </span>
                  <span class="w-px h-3 bg-border"></span>
                  <span class="inline-flex items-center gap-1">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    <span x-text="article.commentCount"></span>
                  </span>
                </div>
              </div>

              {{-- Right: actions --}}
              <div class="flex sm:flex-col items-center sm:items-end gap-2 mt-3 sm:mt-0 sm:ml-6 shrink-0">
                <template x-if="article.status === 'draft'">
                  <div class="flex gap-1.5">
                    <a :href="article.editUrl" class="btn btn-secondary btn-sm inline-flex items-center gap-1.5">
                      <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      <span>{{ __('Edit') }}</span>
                    </a>
                    <a :href="article.previewUrl" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('Preview') }}">
                      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                  </div>
                </template>
                <template x-if="article.status === 'pending'">
                  <div class="flex gap-1.5">
                    <a :href="article.previewUrl" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('Preview') }}">
                      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                  </div>
                </template>
                <template x-if="article.status === 'published' || article.status === 'approved'">
                  <div class="flex gap-1.5">
                    <a :href="article.previewUrl" class="btn btn-ghost btn-sm inline-flex items-center gap-1">
                      <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                      <span>{{ __('View') }}</span>
                    </a>
                  </div>
                </template>
                <template x-if="article.status === 'rejected'">
                  <div class="flex gap-1.5">
                    <a :href="article.editUrl" class="btn btn-secondary btn-sm inline-flex items-center gap-1.5">
                      <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      <span>{{ __('Rewrite') }}</span>
                    </a>
                  </div>
                </template>
              </div>
            </div>
          </div>
        </template>
      </div>
    </template>

    {{-- ================================================================
         EMPTY STATE
         ================================================================ --}}
    <template x-if="filteredArticles.length === 0">
      <div>
        <template x-if="activeTab === 'all' && search === ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>'
            title="আপনার প্রথম মতামত লিখুন"
            description="শিক্ষা নিয়ে আপনার চিন্তাভাবনা শেয়ার করুন। অন্যান্য শিক্ষকদের সাথে মতবিনিময় করুন এবং পেশাগত উন্নয়নে অবদান রাখুন।"
            :action='<a href="{{ route('member.opinions.create') }}" class="btn btn-primary btn-lg">{{ __('Write Your First Opinion') }}</a>'
          />
        </template>
        <template x-if="activeTab === 'draft' && search === ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'
            title="কোনো খসড়া নেই"
            description="আপনার কোনো খসড়া মতামত নেই। একটি নতুন মতামত লিখে শুরু করুন।"
            :action='<a href="{{ route('member.opinions.create') }}" class="btn btn-primary btn-md">{{ __('New Opinion') }}</a>'
          />
        </template>
        <template x-if="activeTab === 'pending' && search === ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
            title="কোনো মতামত বিচারাধীন নেই"
            description="আপনার জমা দেওয়া সব মতামত ইতিমধ্যে পর্যালোচনা করা হয়েছে।"
          />
        </template>
        <template x-if="activeTab === 'published' && search === ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'
            title="কোনো প্রকাশিত মতামত নেই"
            description="আপনার লেখা মতামত প্রকাশিত হলে এখানে দেখা যাবে। একটি মতামত লিখে জমা দিন।"
            :action='<a href="{{ route('member.opinions.create') }}" class="btn btn-primary btn-md">{{ __('New Opinion') }}</a>'
          />
        </template>
        <template x-if="activeTab === 'rejected' && search === ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'
            title="কোনো প্রত্যাখ্যাত মতামত নেই"
            description="ভালো খবর! আপনার কোনো মতামত প্রত্যাখ্যান করা হয়নি।"
          />
        </template>
        <template x-if="search !== ''">
          <x-empty-state
            icon='<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>'
            title="{{ __('No search results found') }}"
            description="অনুগ্রহ করে ভিন্ন শিরোনাম দিয়ে অনুসন্ধান করুন বা ফিল্টার পরিবর্তন করুন।"
          />
        </template>
      </div>
    </template>

    {{-- ================================================================
         PAGINATION (placeholder for backend data)
         ================================================================ --}}
    <template x-if="filteredArticles.length > 0 && totalPages > 1">
      <div class="flex items-center justify-center gap-2 pt-4">
        <button
          @click="currentPage = Math.max(1, currentPage - 1)"
          :disabled="currentPage === 1"
          class="btn btn-ghost btn-sm btn-icon"
          aria-label="{{ __('Previous') }}"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <template x-for="p in totalPages" :key="p">
          <button
            @click="currentPage = p"
            :class="currentPage === p ? 'bg-primary text-white' : 'text-text-secondary hover:bg-neutral-100'"
            class="w-9 h-9 rounded-radius-lg text-sm font-medium transition-colors"
            x-text="p"
          ></button>
        </template>
        <button
          @click="currentPage = Math.min(totalPages, currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="btn btn-ghost btn-sm btn-icon"
          aria-label="{{ __('Next') }}"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      </div>
    </template>
  </div>
@endsection

@push('member-scripts')
<script>
  window.__opinions = <?php echo json_encode($opinions->map(function ($o) {
      $excerpt = $o->summary;
      if (!$excerpt) {
          $plain = strip_tags($o->content);
          $excerpt = mb_strlen($plain) > 120 ? mb_substr($plain, 0, 120) . '...' : $plain;
      }
      return [
          'id' => $o->id,
          'title' => $o->title,
          'excerpt' => $excerpt,
          'status' => $o->status->value,
          'category' => $o->category?->name_bn ?? $o->category?->name ?? '',
          'date' => $o->created_at->format('j F Y'),
          'readingTime' => ($o->reading_time ?? 1) . __(' min'),
          'commentCount' => 0,
          'editUrl' => route('member.opinions.edit', $o),
          'previewUrl' => route('member.opinions.preview', $o),
      ];
  })->values()); ?>
</script>
<script>
  function opinionsManager() {
    return {
      search: '',
      filterCategory: '',
      sortOrder: 'newest',
      activeTab: 'all',
      currentPage: 1,
      perPage: 10,

      tabs: [
        { key: 'all', label: 'সকল', count: 0 },
        { key: 'draft', label: 'খসড়া', count: 0 },
        { key: 'pending', label: 'বিচারাধীন', count: 0 },
        { key: 'published', label: 'প্রকাশিত', count: 0 },
        { key: 'rejected', label: 'প্রত্যাখ্যাত', count: 0 },
      ],

      articles: window.__opinions || [],

      get filteredArticles() {
        let result = [...this.articles];

        if (this.activeTab !== 'all') {
          result = result.filter(a => a.status === this.activeTab);
        }

        if (this.search.trim()) {
          const q = this.search.trim().toLowerCase();
          result = result.filter(a =>
            a.title.toLowerCase().includes(q) ||
            a.excerpt.toLowerCase().includes(q) ||
            a.category.toLowerCase().includes(q)
          );
        }

        if (this.filterCategory) {
          result = result.filter(a => a.category === this.filterCategory);
        }

        if (this.sortOrder === 'oldest') {
          result.reverse();
        } else if (this.sortOrder === 'title') {
          result.sort((a, b) => a.title.localeCompare(b.title, 'en'));
        }

        return result;
      },

      get totalPages() {
        return Math.ceil(this.filteredArticles.length / this.perPage) || 1;
      },

      get currentArticles() {
        const start = (this.currentPage - 1) * this.perPage;
        return this.filteredArticles.slice(start, start + this.perPage);
      },

      init() {
        this.updateCounts();
      },

      updateCounts() {
        for (const tab of this.tabs) {
          if (tab.key === 'all') {
            tab.count = this.articles.length;
          } else {
            tab.count = this.articles.filter(a => a.status === tab.key).length;
          }
        }
      },

      debouncedSearch() {
        clearTimeout(this._searchTimer);
        this._searchTimer = setTimeout(() => {
          this.currentPage = 1;
          this.filterArticles();
        }, 300);
      },

      filterArticles() {
        this.currentPage = 1;
        this.updateCounts();
      },

      renderStatus(status) {
        const map = {
          published: '<span class="badge badge-sm badge-success"><span class="badge-dot"></span>প্রকাশিত</span>',
          approved: '<span class="badge badge-sm badge-success"><span class="badge-dot"></span>অনুমোদিত</span>',
          pending: '<span class="badge badge-sm badge-warning"><span class="badge-dot"></span>বিচারাধীন</span>',
          rejected: '<span class="badge badge-sm badge-error"><span class="badge-dot"></span>প্রত্যাখ্যাত</span>',
          draft: '<span class="badge badge-sm badge-neutral">খসড়া</span>',
        };
        return map[status] || '';
      },
    };
  }
</script>
@endpush
