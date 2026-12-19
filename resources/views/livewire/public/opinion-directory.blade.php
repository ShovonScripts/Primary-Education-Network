<div>
  {{-- Live Search & Sort Bar --}}
  <div class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="relative flex-1">
      <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-text-tertiary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8" />
        <line x1="21" y1="21" x2="16.65" y2="16.65" />
      </svg>
      <input type="search"
             wire:model.live.debounce.300ms="search"
             class="form-input !pl-10 w-full"
             placeholder="{{ __('মতামত খুঁজুন...') }}"
             aria-label="{{ __('মতামত খুঁজুন') }}">
    </div>

    <select wire:model.live="sort" class="form-select sm:w-44" aria-label="{{ __('সাজান') }}">
      <option value="latest">{{ __('সর্বশেষ') }}</option>
      <option value="popular">{{ __('জনপ্রিয়') }}</option>
    </select>
  </div>

  {{-- Category filter pills --}}
  <div class="flex flex-wrap items-center gap-2 mb-8">
    <button type="button"
            wire:click="setCategory('')"
            class="px-4 py-2 rounded-radius-xl text-caption font-medium transition-all duration-200
                   {{ $categoryId === '' ? 'bg-deep-green-600 text-white shadow-sm' : 'bg-surface border border-border text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
      {{ __('সবগুলো') }}
    </button>
    @foreach($categories as $cat)
      <button type="button"
              wire:click="setCategory('{{ $cat->id }}')"
              class="px-4 py-2 rounded-radius-xl text-caption font-medium transition-all duration-200
                     {{ $categoryId === (string) $cat->id ? 'bg-deep-green-600 text-white shadow-sm' : 'bg-surface border border-border text-text-secondary hover:bg-surface-secondary hover:text-text-primary' }}">
        {{ $cat->name_bn ?? $cat->name }}
        <span class="text-micro opacity-60">({{ $cat->opinions_count }})</span>
      </button>
    @endforeach
    @if($authorId !== '')
      <button type="button"
              wire:click="clearAuthor"
              class="ml-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-radius-xl text-caption font-medium bg-gold-50 text-gold-800 border border-gold-200 hover:bg-gold-100 transition-colors">
        <span>{{ __('লেখক ফিল্টার সরান') }}</span>
        <span aria-hidden="true">&times;</span>
      </button>
    @endif
  </div>

  {{-- Feed cards --}}
  <div class="space-y-6 transition-opacity duration-150" wire:loading.class="opacity-60">
    @forelse($opinions as $opinion)
      @php
        $authorName = $opinion->author?->name ?? __('অতিথি');
        $initials = preg_match('/^[A-Za-z]/', $authorName)
          ? strtoupper(substr($authorName, 0, 1))
          : mb_substr($authorName, 0, 1);
        $readTime = $opinion->reading_time ?? max(1, (int) ceil(mb_strlen(strip_tags($opinion->content ?? '')) / 600));
      @endphp
      <article wire:key="opinion-{{ $opinion->id }}" class="bg-white rounded-radius-2xl border border-border overflow-hidden transition-all duration-300 hover:shadow-card-hover hover:-translate-y-0.5">
        <div class="p-5 sm:p-6">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-700 flex items-center justify-center text-sm font-bold font-display shadow-sm shrink-0">
              {{ $initials }}
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2">
                <p class="text-body-sm font-semibold text-text-primary truncate">{{ $authorName }}</p>
                <span class="badge badge-sm badge-primary shrink-0">{{ $opinion->category?->name_bn ?? $opinion->category?->name ?? __('Other') }}</span>
              </div>
              <p class="text-caption text-text-tertiary">
                {{ $opinion->author?->designation?->label() ?? '' }}{{ $opinion->author?->school ? ' · '.$opinion->author->school : '' }}
                @if($opinion->published_at)
                  <span class="mx-1.5">·</span>
                  <time>{{ $opinion->published_at->format('j F, Y') }}</time>
                @endif
              </p>
            </div>
          </div>

          <h2 class="text-heading font-bold !font-family-display text-text-primary leading-snug">
            <a href="{{ route('opinions.show', $opinion) }}" class="hover:text-deep-green-600 transition-colors no-underline hover:no-underline">
              {{ $opinion->title }}
            </a>
          </h2>
          <p class="mt-2 text-body-sm text-text-secondary leading-relaxed line-clamp-3">
            {{ $opinion->summary ?: Str::limit(strip_tags($opinion->content ?? ''), 200) }}
          </p>

          <div class="flex items-center gap-4 mt-4 pt-3 border-t border-border text-caption text-text-tertiary">
            <span class="inline-flex items-center gap-1">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              {{ number_format($opinion->view_count) }}
            </span>
            <span class="inline-flex items-center gap-1">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/></svg>
              {{ $readTime }} {{ __('মিনিট পড়া') }}
            </span>
            <a href="{{ route('opinions.show', $opinion) }}" class="ml-auto inline-flex items-center gap-1 text-deep-green-600 hover:text-deep-green-700 font-medium no-underline hover:no-underline">
              {{ __('পড়ুন') }}
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          </div>
        </div>
      </article>
    @empty
      <div class="text-center py-16">
        <div class="w-16 h-16 mx-auto rounded-radius-2xl bg-surface-secondary flex items-center justify-center text-text-tertiary mb-4">
          <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <p class="text-body text-text-tertiary">{{ __('কোনো মতামত পাওয়া যায়নি') }}</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($opinions->hasPages())
    <div class="mt-10">
      {{ $opinions->onEachSide(1)->links() }}
    </div>
  @endif
</div>
