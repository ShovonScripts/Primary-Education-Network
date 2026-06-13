@extends('layouts.admin')

@section('title', __('Edit Resource') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => $resource->title, 'url' => route('admin.resources.review', $resource)],
    ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Edit Resource') }}" description="{{ $resource->title }}" />
@endsection

@section('content')
  <div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.resources.update', $resource) }}" method="POST" enctype="multipart/form-data"
          x-data="resourceUploadForm()"
          class="space-y-6">
      @csrf
      @method('PUT')

      {{-- Basic Info --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Basic Information') }}</h2>
        </div>
        <div class="px-6 py-5 space-y-5">
          <div class="form-field">
            <label for="title" class="form-label form-label-required">{{ __('Title') }}</label>
            <input type="text" name="title" id="title" value="{{ old('title', $resource->title) }}"
                   class="form-input form-input-lg w-full @error('title') border-error-500 @enderror"
                   placeholder="{{ __('Enter resource title') }}">
            @error('title') <p class="form-error-text">{{ $message }}</p> @enderror
          </div>

          <div class="form-field">
            <label for="description" class="form-label">{{ __('Description') }}</label>
            <x-rich-editor
                name="description"
                :value="old('description', $resource->description)"
                :height="400"
                placeholder="{{ __('Describe what this resource contains...') }}"
            />
            @error('description') <p class="form-error-text mt-2">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      {{-- File Details --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('File Details') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-field">
              <label for="resource_type" class="form-label form-label-required">{{ __('Resource Type') }}</label>
              <select name="resource_type" id="resource_type" x-model="type"
                      class="form-select form-select-lg w-full @error('resource_type') border-error-500 @enderror">
                <option value="">{{ __('Select type') }}</option>
                @foreach(\App\Enums\ResourceType::cases() as $rt)
                  <option value="{{ $rt->value }}" @selected(old('resource_type', $resource->resource_type->value) == $rt->value)>{{ $rt->label() }}</option>
                @endforeach
              </select>
              @error('resource_type') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="category_id" class="form-label">{{ __('Category') }}</label>
              <select name="category_id" id="category_id"
                      class="form-select form-select-lg w-full @error('category_id') border-error-500 @enderror">
                <option value="">{{ __('Select category') }}</option>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" @selected(old('category_id', $resource->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
              </select>
              @error('category_id') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div x-show="type && type !== 'video'" x-cloak class="form-field">
              <label for="file" class="form-label">
                {{ __('New File') }}
                <span x-text="type ? '(' + typeLabel() + ')' : ''" class="text-text-tertiary text-sm font-normal"></span>
              </label>
              <label class="btn btn-secondary btn-sm cursor-pointer block w-fit">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                {{ __('Choose File') }}
                <input type="file" name="file" id="file" :accept="acceptedMimes()" class="sr-only">
              </label>
              <p class="text-xs text-text-tertiary mt-1.5" x-show="type">
                {{ __('Allowed') }}: <span x-text="acceptedMimes()"></span>.
                {{ __('Max') }}: <span x-text="maxSizeLabel()"></span>
              </p>
              @error('file') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div x-show="type === 'video'" x-cloak class="form-field">
              <label for="file_url" class="form-label">{{ __('Video / Embed URL') }}</label>
              <input type="url" name="file_url" id="file_url" value="{{ old('file_url', $resource->file_url) }}"
                     placeholder="https://youtube.com/watch?v=..."
                     class="form-input form-input-lg w-full @error('file_url') border-error-500 @enderror">
              <p class="text-xs text-text-tertiary mt-1.5">{{ __('YouTube, Vimeo, or any embeddable video URL') }}</p>
              @error('file_url') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-field md:col-span-2">
              <label for="thumbnail" class="form-label">{{ __('New Thumbnail') }}</label>
              <div class="flex items-start gap-4">
                <div class="shrink-0">
                  <div class="w-28 h-20 rounded-lg border-2 border-dashed border-border bg-surface-secondary flex items-center justify-center text-text-tertiary overflow-hidden"
                       id="thumbPreview">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                  </div>
                </div>
                <div class="flex-1 min-w-0">
                  <label class="btn btn-secondary btn-sm cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    {{ __('Choose Image') }}
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="previewThumbnail($event)">
                  </label>
                  <p class="text-xs text-text-tertiary mt-1.5">{{ __('Optional. JPEG, PNG, WebP. Max 5MB. Leave empty to keep current.') }}</p>
                </div>
              </div>
              @if($resource->thumbnail)
                <div id="currentThumb" class="mt-3">
                  <img src="{{ Storage::url($resource->thumbnail) }}" alt="{{ $resource->title }}"
                       class="max-w-xs max-h-32 rounded-lg border border-border shadow-sm">
                  <p class="text-xs text-text-tertiary mt-1">{{ __('Current thumbnail') }}</p>
                </div>
              @endif
              @error('thumbnail') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Metadata --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Metadata') }}</h2>
        </div>
        <div class="px-6 py-5">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-field">
              <label for="author" class="form-label">{{ __('Author / Source') }}</label>
              <input type="text" name="author" id="author" value="{{ old('author', $resource->author) }}"
                     class="form-input form-input-lg w-full @error('author') border-error-500 @enderror"
                     placeholder="{{ __('e.g. Curriculum Board, NCTB') }}">
              @error('author') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="tags" class="form-label">{{ __('Tags') }}</label>
              <input type="text" name="tags" id="tags"
                     value="{{ old('tags', is_array($resource->tags) ? implode(', ', $resource->tags) : $resource->tags) }}"
                     class="form-input form-input-lg w-full @error('tags') border-error-500 @enderror"
                     placeholder="{{ __('comma separated, e.g. math, science, class-5') }}">
              @error('tags') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Publishing Options --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Publishing Options') }}</h2>
        </div>
        <div class="px-6 py-5 space-y-4">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" id="is_published" value="1"
                   class="w-4 h-4 rounded border-border text-deep-green-600 focus:ring-deep-green-500"
                   {{ old('is_published', $resource->is_published) ? 'checked' : '' }}>
            <div>
              <span class="font-medium text-text-primary">{{ __('Published') }}</span>
              <p class="text-xs text-text-tertiary">{{ __('Make this resource visible to everyone') }}</p>
            </div>
          </label>

          <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" id="is_featured" value="1"
                   class="w-4 h-4 rounded border-border text-amber-500 focus:ring-amber-500"
                   {{ old('is_featured', $resource->is_featured) ? 'checked' : '' }}>
            <div>
              <span class="font-medium text-text-primary">{{ __('Mark as featured') }}</span>
              <p class="text-xs text-text-tertiary">{{ __('Show this resource in the featured section on the public page') }}</p>
            </div>
          </label>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex items-center justify-between gap-3 pt-2">
        <a href="{{ route('admin.resources.review', $resource) }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
          {{ __('Update Resource') }}
        </button>
      </div>
    </form>
  </div>

  @push('admin-scripts')
    <script>
      function resourceUploadForm() {
        return {
          type: '{{ old('resource_type', $resource->resource_type->value) }}',

          typeLabel() {
            const labels = {
              pdf: 'PDF', docx: 'DOCX', pptx: 'PPTX', xlsx: 'XLSX',
              image: 'Image', zip: 'ZIP', video: 'Video',
            };
            return labels[this.type] || this.type.toUpperCase();
          },

          acceptedMimes() {
            const mimes = {
              pdf: '.pdf',
              docx: '.doc,.docx',
              pptx: '.ppt,.pptx',
              xlsx: '.xls,.xlsx',
              image: '.jpg,.jpeg,.png,.gif,.webp',
              zip: '.zip',
              video: '',
            };
            return mimes[this.type] || '';
          },

          maxSizeLabel() {
            const sizes = {
              pdf: '20MB', docx: '10MB', pptx: '20MB', xlsx: '10MB',
              image: '5MB', zip: '50MB', video: 'N/A',
            };
            return sizes[this.type] || '';
          },

          previewThumbnail(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
              const el = document.getElementById('thumbPreview');
              if (el) el.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
              const cur = document.getElementById('currentThumb');
              if (cur) cur.style.display = 'none';
            };
            reader.readAsDataURL(file);
          },
        };
      }
    </script>
  @endpush
@endsection
