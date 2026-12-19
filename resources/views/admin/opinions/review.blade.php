@extends('layouts.admin')

@section('title', __('Opinion Review') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Opinion'), 'url' => route('admin.opinions')],
    ['label' => __('Review')],
  ]" />
@endsection

@section('page_header')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="min-w-0">
      <h1 class="text-heading font-bold text-text-primary !font-family-display truncate">{{ $opinion->title }}</h1>
      <div class="flex items-center gap-2 mt-0.5">
        <span class="badge badge-sm badge-{{ $opinion->status->color() }}"><span class="badge-dot"></span>{{ $opinion->status->label() }}</span>
        <span class="text-micro text-text-tertiary">{{ __('Submitted') }}: {{ $opinion->submitted_at?->format('j F Y') ?? $opinion->created_at->format('j F Y') }}</span>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <button type="button" @click="$dispatch('review-revision')" class="btn btn-secondary btn-md hidden sm:inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
        <span>{{ __('Request Revision') }}</span>
      </button>
      <button type="button" @click="$dispatch('review-reject')" class="btn btn-danger btn-md inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        <span>{{ __('Reject') }}</span>
      </button>
      <button type="button" @click="$dispatch('review-approve')" class="btn btn-primary btn-md inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span>{{ __('Approve') }}</span>
      </button>
    </div>
  </div>
@endsection

@section('content')
  <div x-data="reviewScreen()" x-init="init()"
       @review-revision.window="openRevisionModal()"
       @review-reject.window="rejectArticle()"
       @review-approve.window="approveArticle()">
    <a href="{{ route('admin.opinions') }}" class="btn btn-ghost btn-sm inline-flex items-center gap-1.5 mb-4">
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      <span>{{ __('Back to list') }}</span>
    </a>

    {{-- ================================================================
         MAIN CONTENT: TWO COLUMNS
         ================================================================ --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start">
      {{-- LEFT: Article content --}}
      <div class="flex-1 min-w-0 max-w-4xl">
        <div class="card overflow-hidden">
          {{-- Cover --}}
          <div class="w-full h-48 sm:h-64 bg-gradient-to-br from-deep-green-100 to-deep-green-50 flex items-center justify-center" style="{{ $opinion->featured_image ? 'background-image: url('.asset('storage/'.$opinion->featured_image).'); background-size: cover; background-position: center;' : '' }}">
            @unless($opinion->featured_image)
            <svg class="w-14 h-14 text-deep-green-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            @endunless
          </div>
          <div class="px-6 sm:px-10 py-8 sm:py-10">
            {{-- Meta --}}
            <div class="flex flex-wrap items-center gap-3 text-micro text-text-tertiary mb-4">
              <span class="badge badge-sm badge-primary">{{ $opinion->category?->name ?? __('Education Quality') }}</span>
              <span class="w-px h-3 bg-border"></span>
              <span>{{ $opinion->created_at->format('j F Y') }}</span>
              <span class="w-px h-3 bg-border"></span>
              <span class="inline-flex items-center gap-1">
                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ max(1, ceil(mb_strlen(strip_tags($opinion->content)) / 600)) }} {{ __('min read') }}</span>
              </span>
              <span class="w-px h-3 bg-border"></span>
              <span class="inline-flex items-center gap-1">
                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>~{{ number_format(max(1, (int) ceil(mb_strlen(strip_tags($opinion->content)) / 6))) }} {{ __('words') }}</span>
              </span>
            </div>

            {{-- Title --}}
            <h1 class="text-2xl sm:text-3xl font-bold font-display text-text-primary leading-tight tracking-tight">
              {{ $opinion->title }}
            </h1>

            {{-- Author --}}
            <div class="flex items-center gap-3 mt-5 pb-5 border-b border-border">
              <div class="w-10 h-10 rounded-full bg-primary-light text-primary flex items-center justify-center text-sm font-bold shrink-0">{{ mb_substr($opinion->author->name_bn ?? $opinion->author->name, 0, 1) }}</div>
              <div>
                <p class="text-sm font-semibold text-text-primary">{{ $opinion->author->name_bn ?? $opinion->author->name }}</p>
                <p class="text-micro text-text-tertiary">{{ $opinion->author->teacherProfile?->designation ?? '' }}{{ $opinion->author->teacherProfile?->school_name ? ' · '.$opinion->author->teacherProfile->school_name : '' }}</p>
              </div>
            </div>

            {{-- Content --}}
            <div class="mt-6 text-body-lg text-text-secondary leading-relaxed space-y-5">
              {!! \App\Services\HtmlSanitizer::clean($opinion->content) !!}
            </div>

            {{-- Tags --}}
            @if($opinion->tags ?? false)
            <div class="flex flex-wrap gap-2 mt-8 pt-6 border-t border-border">
              @foreach($opinion->tags as $tag)
              <span class="badge badge-neutral">{{ $tag }}</span>
              @endforeach
            </div>
            @endif
          </div>
        </div>
      </div>

      {{-- RIGHT: Review sidebar --}}
      <div class="w-full lg:w-96 shrink-0">
        <div class="lg:sticky lg:top-24 space-y-5">

          {{-- Author info --}}
          <div class="card card-bordered overflow-hidden">
            <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50">
              <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Author') }}</h3>
            </div>
            <div class="px-5 py-4">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 text-deep-green-600 flex items-center justify-center text-lg font-bold shrink-0 shadow-sm">{{ mb_substr($opinion->author->name_bn ?? $opinion->author->name, 0, 1) }}</div>
                <div class="min-w-0">
                  <h3 class="text-sm font-semibold text-text-primary">{{ $opinion->author->name_bn ?? $opinion->author->name }}</h3>
                  <p class="text-xs text-text-tertiary">{{ $opinion->author->teacherProfile?->designation ?? '' }}</p>
                  <p class="text-micro text-text-tertiary">{{ $opinion->author->teacherProfile?->school_name ?? '' }}</p>
                </div>
              </div>
              <div class="flex items-center gap-1.5 mt-3 text-micro text-text-tertiary">
                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>{{ $opinion->author->teacherProfile?->district ?? '' }}{{ $opinion->author->teacherProfile?->division ? ', '.$opinion->author->teacherProfile->division : '' }}</span>
              </div>
              <div class="flex items-center gap-3 mt-3 pt-3 border-t border-border">
                <div class="text-center"><span class="text-sm font-bold text-text-primary">{{ $opinion->author->opinions()->count() }}</span><p class="text-micro text-text-tertiary">{{ __('Opinion') }}</p></div>
                <span class="w-px h-8 bg-border"></span>
                <div class="text-center"><span class="text-sm font-bold text-text-primary">{{ $opinion->author->opinions()->where('status', \App\Enums\OpinionStatus::Published)->count() }}</span><p class="text-micro text-text-tertiary">{{ __('Published') }}</p></div>
              </div>
              <a href="#" class="btn btn-ghost btn-sm btn-block mt-3">{{ __('Author Profile') }}</a>
            </div>
          </div>

          {{-- Quick actions --}}
          <div class="card card-bordered overflow-hidden">
            <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50">
              <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Quick Actions') }}</h3>
            </div>
            <div class="px-5 py-4 space-y-2">
              <a href="{{ route('admin.opinions.edit', $opinion) }}" class="btn btn-secondary btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span>{{ __('Edit Opinion') }}</span>
              </a>
              <button @click="approveArticle()" class="btn btn-primary btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>{{ __('Approve & Publish') }}</span>
              </button>
              <button @click="openRevisionModal()" class="btn btn-secondary btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/></svg>
                <span>{{ __('Request Revision') }}</span>
              </button>
              <button @click="rejectArticle()" class="btn btn-danger btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                <span>{{ __('Reject') }}</span>
              </button>
            </div>
          </div>

          {{-- Publishing controls --}}
          <div class="card card-bordered overflow-hidden">
            <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50 flex items-center justify-between">
              <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Publishing Controls') }}</h3>
            </div>
            <div class="px-5 py-4 space-y-3">
              <div>
                <label class="form-label text-xs mb-1.5">{{ __('Schedule Publication') }}</label>
                <input type="datetime-local" x-model="scheduleDate" class="form-input form-input-sm w-full">
              </div>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" x-model="isFeatured" class="w-4 h-4 rounded border-border text-deep-green-600 focus:ring-deep-green-500">
                <span class="text-sm text-text-primary">{{ __('Featured') }}</span>
              </label>
              <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" x-model="isOnHomepage" class="w-4 h-4 rounded border-border text-deep-green-600 focus:ring-deep-green-500">
                <span class="text-sm text-text-primary">{{ __('Homepage') }}</span>
              </label>
              <button @click="publishNow()" class="btn btn-secondary btn-sm btn-block mt-2">{{ __('Publish Now') }}</button>
              <template x-if="scheduleDate">
                <button @click="schedulePublish()" class="btn btn-primary btn-sm btn-block">{{ __('Set Schedule') }}</button>
              </template>
              @if($opinion->status->value === 'published')
              <hr class="border-border">
              <button @click="unpublishOpinion()" class="btn btn-warning btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/></svg>
                <span>{{ __('Unpublish') }}</span>
              </button>
              @endif
              <hr class="border-border">
              <button @click="deleteOpinion()" class="btn btn-danger btn-sm btn-block inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                <span>{{ __('Delete Opinion') }}</span>
              </button>
            </div>
          </div>

          {{-- Status history --}}
          <x-admin.status-history :history="$statusHistory ?? []" />

          {{-- Moderation notes --}}
          <x-admin.moderation-notes :notes="$modNotes ?? []" />
        </div>
      </div>
    </div>

    {{-- ================================================================
         REVISION MODAL
         ================================================================ --}}
    <div
      x-show="revisionModalOpen"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-100"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
      @click.self="revisionModalOpen = false"
      @keydown.escape.window="revisionModalOpen = false"
      role="dialog"
      aria-modal="true"
      aria-labelledby="revision-title"
    >
      <div
        x-show="revisionModalOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="bg-white rounded-radius-2xl shadow-modal max-w-lg w-full mx-4 p-6"
      >
        <h2 id="revision-title" class="text-heading font-bold text-text-primary !font-family-display mb-1">{{ __('Request Revision') }}</h2>
        <p class="text-sm text-text-secondary mb-5">{{ __('Let the author know what changes are needed') }}</p>

        <div class="space-y-3">
          <label class="form-checkbox-group">
            <input type="checkbox" x-model="revisionReasons" value="title" class="form-checkbox">
            <span class="form-checkbox-label text-sm">{{ __('Improve the title') }}</span>
          </label>
          <label class="form-checkbox-group">
            <input type="checkbox" x-model="revisionReasons" value="references" class="form-checkbox">
            <span class="form-checkbox-label text-sm">{{ __('Add references') }}</span>
          </label>
          <label class="form-checkbox-group">
            <input type="checkbox" x-model="revisionReasons" value="formatting" class="form-checkbox">
            <span class="form-checkbox-label text-sm">{{ __('Fix formatting') }}</span>
          </label>
          <label class="form-checkbox-group">
            <input type="checkbox" x-model="revisionReasons" value="content" class="form-checkbox">
            <span class="form-checkbox-label text-sm">{{ __('Expand content') }}</span>
          </label>
          <label class="form-checkbox-group">
            <input type="checkbox" x-model="revisionReasons" value="language" class="form-checkbox">
            <span class="form-checkbox-label text-sm">{{ __('Language revision') }}</span>
          </label>

          <div class="pt-2">
            <label for="revision-note" class="form-label text-xs">{{ __('Special instructions') }}</label>
            <textarea id="revision-note" x-model="revisionNote" rows="3" class="form-textarea form-textarea-sm mt-1" placeholder="{{ __('Provide details on what needs to be changed...') }}"></textarea>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-border">
          <button @click="revisionModalOpen = false" class="btn btn-ghost btn-md">{{ __('Cancel') }}</button>
          <button @click="submitRevision()" class="btn btn-primary btn-md">{{ __('Send Request') }}</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('admin-scripts')
<script>
  function reviewScreen() {
    return {
      revisionModalOpen: false,
      revisionReasons: [],
      revisionNote: '',
      scheduleDate: '',
      isFeatured: {{ $opinion->is_featured ? 'true' : 'false' }},
      isOnHomepage: {{ $opinion->is_on_homepage ? 'true' : 'false' }},
      submitting: false,

      init() {
        // Init any dynamic data here
      },

      async approveArticle() {
        if (this.submitting) return;
        if (!confirm('{{ __('This opinion will be approved and published?') }}')) return;
        this.submitting = true;
        try {
          const res = await fetch('{{ route("admin.opinions.approve", $opinion) }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert('{{ __('Opinion approved successfully') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Approval failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      async rejectArticle() {
        if (this.submitting) return;
        if (!confirm('{{ __('This opinion will be rejected?') }}')) return;
        this.submitting = true;
        try {
          const res = await fetch('{{ route("admin.opinions.reject", $opinion) }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert('{{ __('Opinion rejected') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Rejection failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      openRevisionModal() {
        this.revisionReasons = [];
        this.revisionNote = '';
        this.revisionModalOpen = true;
      },

      async submitRevision() {
        if (this.submitting) return;
        if (this.revisionReasons.length === 0 && !this.revisionNote.trim()) {
          alert('{{ __('Please select at least one reason or write instructions') }}');
          return;
        }
        this.submitting = true;
        try {
          const form = new FormData();
          form.append('reasons', JSON.stringify(this.revisionReasons));
          form.append('note', this.revisionNote);
          const res = await fetch('{{ route("admin.opinions.revision", $opinion) }}', { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { this.revisionModalOpen = false; alert('{{ __('Revision request sent') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Request failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      async publishNow() {
        if (this.submitting) return;
        if (!confirm('{{ __('Publish this opinion now?') }}')) return;
        this.submitting = true;
        try {
          const form = new FormData();
          form.append('is_featured', this.isFeatured ? '1' : '0');
          form.append('is_on_homepage', this.isOnHomepage ? '1' : '0');
          const res = await fetch('{{ route("admin.opinions.publish", $opinion) }}', { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert('{{ __('Opinion published') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Publish failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      async schedulePublish() {
        if (this.submitting || !this.scheduleDate) return;
        this.submitting = true;
        try {
          const form = new FormData();
          form.append('scheduled_at', this.scheduleDate);
          form.append('is_featured', this.isFeatured ? '1' : '0');
          form.append('is_on_homepage', this.isOnHomepage ? '1' : '0');
          const res = await fetch('{{ route("admin.opinions.schedule", $opinion) }}', { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert('{{ __('Schedule set') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Schedule failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      async unpublishOpinion() {
        if (this.submitting) return;
        if (!confirm('{{ __('This opinion will be unpublished and hidden from public?') }}')) return;
        this.submitting = true;
        try {
          const res = await fetch('{{ route("admin.opinions.unpublish", $opinion) }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          const data = await res.json();
          if (data.success) { alert('{{ __('Opinion unpublished') }}'); location.reload(); }
          else { alert('{{ __('Error') }}: ' + (data.message || '{{ __('Unpublish failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },

      async deleteOpinion() {
        if (this.submitting) return;
        if (!confirm('{{ __('Are you sure you want to delete this opinion? This cannot be undone.') }}')) return;
        this.submitting = true;
        try {
          const form = new FormData();
          form.append('_method', 'DELETE');
          const res = await fetch('{{ route("admin.opinions.destroy", $opinion) }}', { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } });
          if (res.ok) { window.location.href = '{{ route("admin.opinions") }}'; }
          else { const data = await res.json(); alert('{{ __('Error') }}: ' + (data.message || '{{ __('Delete failed') }}')); }
        } catch { alert('{{ __('Server error') }}'); }
        finally { this.submitting = false; }
      },
    };
  }
</script>
@endpush
