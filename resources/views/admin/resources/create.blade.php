@extends('layouts.admin')

@section('title', __('New Resource') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('Resources'), 'url' => route('admin.resources')],
    ['label' => __('New')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Upload New Resource') }}" />
@endsection

@section('content')
  <div class="max-w-3xl mx-auto">
    <form action="{{ route('admin.resources.store') }}" method="POST" enctype="multipart/form-data"
          x-data="resourceUploadForm()"
          x-init="init()"
          class="space-y-6">
      @csrf

      {{-- Basic Info --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h2 class="text-sm font-bold text-text-primary">{{ __('Basic Information') }}</h2>
        </div>
        <div class="px-6 py-5 space-y-5">
          <div class="form-field">
            <label for="title" class="form-label form-label-required">{{ __('Title') }}</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}"
                   class="form-input form-input-lg w-full @error('title') border-error-500 @enderror"
                   placeholder="{{ __('Enter resource title') }}">
            @error('title') <p class="form-error-text">{{ $message }}</p> @enderror
          </div>

          <div class="form-field">
            <label for="description" class="form-label">{{ __('Description') }}</label>
            <x-rich-editor
                name="description"
                :value="old('description')"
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
                  <option value="{{ $rt->value }}" @selected(old('resource_type') == $rt->value)>{{ $rt->label() }}</option>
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
                  <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
              </select>
              @error('category_id') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div x-show="type && type !== 'video'" x-cloak class="form-field">
              <label for="file" class="form-label">
                {{ __('File') }}
                <span x-text="type ? '(' + typeLabel() + ')' : ''" class="text-text-tertiary text-sm font-normal"></span>
              </label>
              <input type="file" name="file" id="file"
                     :accept="acceptedMimes()"
                     class="form-input form-input-lg w-full @error('file') border-error-500 @enderror">
              <p class="text-xs text-text-tertiary mt-1.5" x-show="type">
                {{ __('Allowed') }}: <span x-text="acceptedMimes()"></span>.
                {{ __('Max') }}: <span x-text="maxSizeLabel()"></span>
              </p>
              @error('file') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div x-show="type === 'video'" x-cloak class="form-field">
              <label for="file_url" class="form-label">{{ __('Video / Embed URL') }}</label>
              <input type="url" name="file_url" id="file_url" value="{{ old('file_url') }}"
                     placeholder="https://youtube.com/watch?v=..."
                     class="form-input form-input-lg w-full @error('file_url') border-error-500 @enderror">
              <p class="text-xs text-text-tertiary mt-1.5">{{ __('YouTube, Vimeo, or any embeddable video URL') }}</p>
              @error('file_url') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="thumbnail" class="form-label">{{ __('Thumbnail Image') }}</label>
              <input type="file" name="thumbnail" id="thumbnail" accept="image/jpeg,image/png,image/webp"
                     class="form-input form-input-lg w-full @error('thumbnail') border-error-500 @enderror"
                     @change="previewThumbnail($event)">
              <p class="text-xs text-text-tertiary mt-1.5">{{ __('Optional. JPEG, PNG, WebP. Max 5MB.') }}</p>
              @error('thumbnail') <p class="form-error-text">{{ $message }}</p> @enderror
              <div x-show="thumbPreview" x-cloak class="mt-3">
                <img :src="thumbPreview" class="max-w-xs max-h-32 rounded-lg border border-border shadow-sm">
              </div>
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
              <input type="text" name="author" id="author" value="{{ old('author') }}"
                     class="form-input form-input-lg w-full @error('author') border-error-500 @enderror"
                     placeholder="{{ __('e.g. Curriculum Board, NCTB') }}">
              @error('author') <p class="form-error-text">{{ $message }}</p> @enderror
            </div>

            <div class="form-field">
              <label for="tags" class="form-label">{{ __('Tags') }}</label>
              <input type="text" name="tags" id="tags" value="{{ old('tags') }}"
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
                   {{ old('is_published') ? 'checked' : '' }}>
            <div>
              <span class="font-medium text-text-primary">{{ __('Publish immediately') }}</span>
              <p class="text-xs text-text-tertiary">{{ __('Make this resource visible to everyone right away') }}</p>
            </div>
          </label>

          <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" id="is_featured" value="1"
                   class="w-4 h-4 rounded border-border text-amber-500 focus:ring-amber-500"
                   {{ old('is_featured') ? 'checked' : '' }}>
            <div>
              <span class="font-medium text-text-primary">{{ __('Mark as featured') }}</span>
              <p class="text-xs text-text-tertiary">{{ __('Show this resource in the featured section on the public page') }}</p>
            </div>
          </label>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
          {{ __('Upload Resource') }}
        </button>
        <a href="{{ route('admin.resources') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
      </div>
    </form>
  </div>

  @push('admin-scripts')
    <script>
      function resourceUploadForm() {
        return {
          type: '{{ old('resource_type', '') }}',
          thumbPreview: null,

          init() {},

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
            if (file) {
              const reader = new FileReader();
              reader.onload = (e) => { this.thumbPreview = e.target.result; };
              reader.readAsDataURL(file);
            } else {
              this.thumbPreview = null;
            }
          },
        };
      }
    </script>
  @endpush
@endsection
