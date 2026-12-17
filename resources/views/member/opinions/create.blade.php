@extends('layouts.member')

@section('title', 'নতুন মতামত | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('page_title', 'নতুন মতামত')

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Dashboard'), 'url' => route('member.dashboard')],
    ['label' => __('My Opinions'), 'url' => route('member.opinions')],
    ['label' => __('New Opinion')],
  ]" />
@endsection

@section('content')
  <div
    x-data="articleEditor()"
    x-init="init()"
    class="max-w-6xl mx-auto"
  >
    {{-- ================================================================
         TOP BAR
         ================================================================ --}}
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center gap-3">
        <a href="{{ route('member.opinions') }}" class="btn btn-ghost btn-md btn-icon" aria-label="{{ __('Back') }}">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div>
          <h1 class="text-heading-lg font-bold text-text-primary !font-family-display">{{ __('New Opinion') }}</h1>
          <p class="text-xs text-text-tertiary" x-show="saveStatus" x-text="saveStatus"></p>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-micro text-text-tertiary px-2 hidden sm:block">
          <span x-text="charCount"></span>/৫০০০
        </span>
        <span class="w-px h-5 bg-border hidden sm:block"></span>
        <span class="text-micro text-text-tertiary px-2 hidden sm:block">
          <span x-text="readingTime"></span>
        </span>
        <button @click="saveDraft()" class="btn btn-secondary btn-sm" :disabled="!hasChanges">
          <span x-text="hasChanges ? 'খসড়া সংরক্ষণ' : 'সংরক্ষিত'"></span>
        </button>
        <a :href="previewUrl" class="btn btn-secondary btn-sm hidden sm:inline-flex items-center gap-1.5" :class="previewUrl ? '' : 'pointer-events-none opacity-50'">
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          {{ __('Preview') }}
        </a>
        <button @click="submitArticle()" class="btn btn-primary btn-sm whitespace-nowrap">{{ __('Submit') }}</button>
      </div>
    </div>

    {{-- ================================================================
         EDITOR LAYOUT
         ================================================================ --}}
    <div class="flex flex-col lg:flex-row gap-8">
      {{-- Main content area --}}
      <div class="flex-1 min-w-0 space-y-6">
        {{-- Featured image --}}
        <div
          class="relative w-full h-48 sm:h-64 rounded-radius-xl overflow-hidden bg-surface-secondary border border-dashed border-border cursor-pointer group"
          @click="document.getElementById('featured-image-input').click()"
        >
          <template x-if="!featuredImagePreview">
            <div class="absolute inset-0 flex flex-col items-center justify-center text-text-tertiary group-hover:text-text-secondary transition-colors">
              <svg class="w-10 h-10 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span class="text-sm font-medium">{{ __('Add Cover Image') }}</span>
              <span class="text-xs mt-1">{{ __('16:9 ratio, max 5MB') }}</span>
            </div>
          </template>
          <template x-if="featuredImagePreview">
            <div class="absolute inset-0">
              <img :src="featuredImagePreview" class="w-full h-full object-cover" alt="{{ __('Cover') }}">
              <button @click.stop="featuredImagePreview = ''" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center hover:bg-black/70 transition-colors" aria-label="{{ __('Remove') }}">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
            </div>
          </template>
          <input type="file" id="featured-image-input" accept="image/*" @change="handleFeaturedImage" class="sr-only">
        </div>

        {{-- Title --}}
        <input
          type="text"
          x-model="title"
          @input="onChange()"
          class="w-full text-2xl sm:text-3xl font-bold font-display text-text-primary placeholder-text-tertiary bg-transparent border-none outline-none focus:outline-none focus:ring-0 p-0 leading-tight"
          placeholder="{{ __('Write the title of your opinion...') }}"
          aria-label="{{ __('Title') }}"
        >

        {{-- Content (Rich-Text Editor) --}}
        <div class="rounded-radius-xl border border-border bg-surface overflow-hidden">
          <div x-ref="quillEditor" class="min-h-[360px] text-body-lg text-text-primary"></div>
        </div>

        {{-- Character count (mobile) --}}
        <div class="flex items-center justify-between text-micro text-text-tertiary border-t border-border pt-4 lg:hidden">
          <span><span x-text="charCount"></span>/৫০০০ অক্ষর</span>
          <span>~<span x-text="readingTime"></span></span>
        </div>
      </div>

      {{-- ================================================================
           RIGHT SIDEBAR
           ================================================================ --}}
      <div class="w-full lg:w-80 shrink-0">
        <div class="lg:sticky lg:top-24 space-y-5" x-data="{ sidebarOpen: true }">
          {{-- Mobile sidebar toggle --}}
          <button @click="sidebarOpen = !sidebarOpen" class="btn btn-secondary btn-sm btn-block lg:hidden inline-flex items-center justify-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
            {{ __('Article Settings') }}
          </button>

          <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2">
            {{-- Category --}}
            <div class="card card-bordered">
              <div class="card-body">
                <label class="form-label mb-2">{{ __('Category') }}</label>
                <select x-model="categoryId" @change="onChange()" class="form-select form-select-md">
                  <option value="">{{ __('Select Category') }}</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name_bn ?: $cat->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            {{-- SEO Preview --}}
            <div class="card card-bordered">
              <div class="card-body">
                <label class="form-label mb-2">{{ __('SEO Preview') }}</label>
                <div class="rounded-radius-md bg-surface-secondary p-3 space-y-1">
                  <p class="text-sm font-semibold text-primary truncate" x-text="seoTitle || 'মতামতের শিরোনাম'"></p>
                  <p class="text-xs text-text-tertiary line-clamp-2" x-text="seoDescription || 'শিক্ষা নিয়ে আপনার চিন্তাভাবনা...'"></p>
                  <p class="text-micro text-deep-green-600 truncate">{{ url()->current() }}</p>
                </div>
              </div>
            </div>

            {{-- Short summary --}}
            <div class="card card-bordered">
              <div class="card-body">
                <label for="summary" class="form-label mb-2">{{ __('Summary') }}</label>
                <textarea
                  id="summary"
                  x-model="summary"
                  @input="onChange()"
                  rows="3"
                  class="form-textarea form-textarea-md"
                  placeholder="{{ __('Give a brief summary of your opinion (2-3 sentences)') }}"
                ></textarea>
                <p class="form-hint mt-1"><span x-text="summary.length"></span>/২০০</p>
              </div>
            </div>

            {{-- Publish status --}}
            <div class="card card-bordered">
              <div class="card-body">
                <label class="form-label mb-3">{{ __('Status') }}</label>
                <div class="flex items-center gap-3">
                  <span class="badge badge-neutral badge-sm">খসড়া</span>
                  <span class="text-micro text-text-tertiary">{{ __('Unsaved Changes') }}</span>
                </div>
                <div class="mt-3 space-y-2">
                  <button @click="saveDraft()" class="btn btn-secondary btn-sm btn-block">
                    {{ __('Save Draft') }}
                  </button>
                  <button @click="submitArticle()" class="btn btn-primary btn-sm btn-block">
                    {{ __('Submit for Review') }}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('member-scripts')
<script>
  function articleEditor() {
    return {
      title: '',
      content: '',
      summary: '',
      categoryId: '',
      featuredImagePreview: '',
      featuredImageFile: null,
      saveStatus: '',
      hasChanges: false,
      autoSaveTimer: null,
      articleId: null,

      init() {
        const saved = localStorage.getItem('penet_article_draft');
        if (saved) {
          try {
            const data = JSON.parse(saved);
            this.title = data.title || '';
            this.content = data.content || '';
            this.summary = data.summary || '';
            this.categoryId = data.categoryId || '';
            this.saveStatus = '📄 খসড়া পুনরুদ্ধার করা হয়েছে';
            setTimeout(() => { this.saveStatus = ''; }, 3000);
          } catch (e) {}
        }

        this.$nextTick(() => {
          if (window.Quill && this.$refs.quillEditor) {
            const quill = new window.Quill(this.$refs.quillEditor, {
              theme: 'snow',
              placeholder: '{{ __('Write your opinion... Share your thoughts, experiences and suggestions here.') }}',
              modules: {
                toolbar: [
                  [{ header: [2, 3, false] }],
                  ['bold', 'italic', 'underline', 'blockquote'],
                  [{ list: 'ordered' }, { list: 'bullet' }],
                  ['link', 'clean'],
                ],
              },
            });
            if (this.content) {
              quill.clipboard.dangerouslyPasteHTML(this.content);
            }
            quill.on('text-change', () => {
              this.content = quill.getText().trim() ? quill.root.innerHTML : '';
              this.onChange();
            });
          }
        });
      },

      get plainContent() {
        return (this.content || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
      },

      get charCount() {
        return (this.title + this.plainContent).length;
      },

      get readingTime() {
        const words = this.plainContent.length / 5;
        const minutes = Math.max(1, Math.ceil(words / 200));
        return `~${minutes} ${minutes === 1 ? 'মিনিট' : 'মিনিট'} পড়া`;
      },

      get seoTitle() {
        return this.title || 'মতামতের শিরোনাম';
      },

      get seoDescription() {
        return this.summary || (this.plainContent ? this.plainContent.substring(0, 120) + '...' : 'শিক্ষা নিয়ে আপনার চিন্তাভাবনা...');
      },

      get previewUrl() {
        return this.articleId ? '{{ route('member.opinions.preview', '__OPINION_ID__') }}'.replace('__OPINION_ID__', this.articleId) : '';
      },

      onChange() {
        this.hasChanges = true;
        this.saveStatus = '🔄 অটো-সেভ...';
        clearTimeout(this.autoSaveTimer);
        this.autoSaveTimer = setTimeout(() => {
          this.saveDraft();
        }, 2000);
      },

      handleFeaturedImage(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
          alert('ছবির আকার ৫MB এর কম হতে হবে');
          return;
        }
        this.featuredImageFile = file;
        this.featuredImagePreview = URL.createObjectURL(file);
        this.onChange();
      },

      buildFormData() {
        const fd = new FormData();
        fd.append('title', this.title);
        fd.append('content', this.content);
        fd.append('summary', this.summary);
        fd.append('category_id', this.categoryId);
        if (this.featuredImageFile) {
          fd.append('featured_image', this.featuredImageFile);
        }
        return fd;
      },

      async saveDraft(submitAfter = false) {
        if (this.articleId) {
          await this.updateExisting(submitAfter);
        } else {
          await this.createNew(submitAfter);
        }
      },

      async createNew(submitAfter) {
        const fd = this.buildFormData();
        fd.append('_token', '{{ csrf_token() }}');
        try {
          const res = await fetch('{{ route('member.opinions.store') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: fd,
          });
          if (res.ok) {
            const data = await res.json();
            this.articleId = data.opinion.id;
            this.hasChanges = false;
            this.saveStatus = '✅ খসড়া সংরক্ষিত';
            localStorage.removeItem('penet_article_draft');
            if (submitAfter) {
              await this.submitForReview();
            }
          } else {
            const err = await res.json();
            this.saveStatus = '❌ সংরক্ষণ ব্যর্থ';
            if (err.errors) {
              const first = Object.values(err.errors)[0];
              if (first) alert(first[0] || first);
            }
          }
        } catch (e) {
          this.saveStatus = '❌ সংরক্ষণ ব্যর্থ';
        }
        setTimeout(() => { if (this.saveStatus.startsWith('✅')) this.saveStatus = ''; }, 3000);
      },

      async updateExisting(submitAfter) {
        const fd = this.buildFormData();
        fd.append('_method', 'PUT');
        fd.append('_token', '{{ csrf_token() }}');
        try {
          const res = await fetch('{{ route('member.opinions.update', '__OPINION_ID__') }}'.replace('__OPINION_ID__', this.articleId), {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: fd,
          });
          if (res.ok) {
            this.hasChanges = false;
            this.saveStatus = '✅ খসড়া সংরক্ষিত';
            localStorage.removeItem('penet_article_draft');
            if (submitAfter) {
              await this.submitForReview();
            }
          } else {
            const err = await res.json();
            this.saveStatus = '❌ সংরক্ষণ ব্যর্থ';
            if (err.errors) {
              const first = Object.values(err.errors)[0];
              if (first) alert(first[0] || first);
            }
          }
        } catch (e) {
          this.saveStatus = '❌ সংরক্ষণ ব্যর্থ';
        }
        setTimeout(() => { if (this.saveStatus.startsWith('✅')) this.saveStatus = ''; }, 3000);
      },

      async submitForReview() {
        if (!this.articleId) return;
        const fd = new FormData();
        fd.append('_token', '{{ csrf_token() }}');
        try {
          const res = await fetch('{{ route('member.opinions.submit', '__OPINION_ID__') }}'.replace('__OPINION_ID__', this.articleId), {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: fd,
          });
          if (res.ok) {
            this.saveStatus = '✅ জমা দেওয়া হয়েছে!';
            setTimeout(() => {
              window.location.href = '{{ route('member.opinions') }}';
            }, 1500);
          } else {
            const err = await res.json();
            this.saveStatus = '❌ জমা দিতে ব্যর্থ';
            alert(err.message || 'জমা দিতে ব্যর্থ');
          }
        } catch (e) {
          this.saveStatus = '❌ জমা দিতে ব্যর্থ';
        }
      },

      async submitArticle() {
        if (!this.title.trim()) {
          alert('দয়া করে একটি শিরোনাম দিন');
          return;
        }
        if (!this.content.trim()) {
          alert('দয়া করে আপনার মতামত লিখুন');
          return;
        }
        if (!this.categoryId) {
          alert('দয়া করে একটি বিভাগ নির্বাচন করুন');
          return;
        }
        this.saveStatus = '📤 জমা দেওয়া হচ্ছে...';
        await this.saveDraft(true);
      },
    };
  }
</script>
@endpush
