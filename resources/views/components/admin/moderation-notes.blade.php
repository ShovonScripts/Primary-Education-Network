@props([
    'notes' => [],
    'title' => 'মডারেশন নোট',
])

<div
  x-data="moderationNotes()"
  x-init='setNotes(@json($notes))'
  class="card card-bordered"
>
  <div class="card-header flex items-center justify-between">
    <h3 class="text-sm font-semibold text-text-primary">{{ $title }}</h3>
    <span class="text-micro text-text-tertiary" x-text="notes.length + ' টি'"></span>
  </div>
  <div class="card-body space-y-4">
    {{-- Notes list --}}
    <template x-if="notes.length === 0">
      <p class="text-sm text-text-tertiary text-center py-4">{{ __('No notes') }}</p>
    </template>
    <template x-for="(note, i) in notes" :key="i">
      <div class="flex gap-3 pb-4 border-b border-border last:border-b-0 last:pb-0">
        <div class="w-8 h-8 rounded-full bg-primary-light text-primary flex items-center justify-center text-xs font-bold shrink-0" x-text="note.initials"></div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-semibold text-text-primary" x-text="note.author"></span>
            <span class="text-micro text-text-tertiary shrink-0" x-text="note.time"></span>
          </div>
          <p class="text-sm text-text-secondary mt-1 leading-relaxed" x-text="note.text"></p>
        </div>
      </div>
    </template>

    {{-- Add note form --}}
    <div class="pt-3 border-t border-border">
      <label for="mod-note" class="sr-only">{{ __('Add Note') }}</label>
      <textarea
        id="mod-note"
        x-model="newNote"
        @keydown.enter.prevent="addNote()"
        rows="2"
        class="form-textarea form-textarea-sm mb-2"
        placeholder="{{ __('Write moderation note...') }}"
      ></textarea>
      <div class="flex items-center justify-between">
        <span class="text-micro text-text-tertiary" x-text="newNote.length + '/৩০০'"></span>
        <button @click="addNote()" :disabled="!newNote.trim()" class="btn btn-primary btn-sm">
          {{ __('Add Note') }}
        </button>
      </div>
    </div>
  </div>
</div>

@once
  @push('admin-scripts')
    <script>
      function moderationNotes() {
        return {
          notes: [],
          newNote: '',
          setNotes(data) {
            this.notes = data || [];
          },
          addNote() {
            if (!this.newNote.trim() || this.newNote.length > 300) return;
            this.notes.push({
              author: '{{ auth()->user()->name ?? 'এডিটর' }}',
              initials: '{{ auth()->user() ? mb_substr(auth()->user()->name, 0, 1) : 'এ' }}',
              text: this.newNote.trim(),
              time: '{{ __('Just now') }}',
            });
            this.newNote = '';
          },
        };
      }
    </script>
  @endpush
@endonce
