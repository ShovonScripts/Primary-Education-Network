@extends('layouts.member')

@section('title', __('My Profile') . ' | ' . config('app.name'))
@section('page_title', __('My Profile'))

@section('content')
  <div class="max-w-4xl mx-auto space-y-6">
    {{-- Profile completion --}}
    <div class="card overflow-hidden">
      <div class="h-1.5 bg-gradient-to-r from-primary via-accent to-primary"></div>
      <div class="card-body">
        <div class="flex items-center justify-between mb-2">
          <span class="text-sm font-medium text-text-secondary">{{ __('Profile Completeness') }}</span>
          <span class="text-sm font-bold text-accent">{{ $completion }}%</span>
        </div>
        <div class="progress">
          <div class="progress-bar gold" style="width: {{ $completion }}%"></div>
        </div>
        <p class="text-xs text-text-tertiary mt-1.5">
          @if($completion >= 100)
            {{ __('Your profile is complete!') }}
          @else
            {{ __('Fill in the missing fields to complete your profile') }}
          @endif
        </p>
      </div>
    </div>

    {{-- Profile form --}}
    <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data">
      @csrf

      <div class="card card-bordered overflow-hidden">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <div>
              <h2 class="text-lg font-bold text-text-primary">{{ __('Personal Information') }}</h2>
              <p class="text-sm text-text-tertiary">{{ __('Update your personal details and photo') }}</p>
            </div>
          </div>
        </div>

        <div class="px-6 py-5 space-y-6">
          {{-- Photo --}}
          <div class="flex items-center gap-6">
            <div class="relative group">
              <div class="w-20 h-20 rounded-full bg-gradient-to-br from-deep-green-100 to-deep-green-200 flex items-center justify-center overflow-hidden border-2 border-border" id="photoPreview">
                @if($user->photo)
                  <img src="{{ asset('storage/' . $user->photo) }}" class="w-full h-full object-cover">
                @else
                  <span class="text-2xl font-bold text-deep-green-600 font-display">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
              </div>
              <label for="photo" class="absolute inset-0 rounded-full bg-neutral-900/40 flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              </label>
              <input type="file" name="photo" id="photo" accept="image/*" class="sr-only" onchange="previewUpload(event, 'photoPreview')">
            </div>
            <div>
              <p class="text-sm font-medium text-text-primary">{{ $user->name }}</p>
              <p class="text-xs text-text-tertiary mt-0.5">{{ $user->email }}</p>
              <p class="text-xs text-text-tertiary mt-0.5">{{ __('JPG, PNG, WEBP. Max 5MB.') }}</p>
              @error('photo') <p class="form-error mt-1">{{ $message }}</p> @enderror
            </div>
          </div>

          {{-- Name + Mobile --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-group">
              <label for="name" class="form-label form-label-required">{{ __('Full Name') }}</label>
              <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                     class="form-input form-input-lg w-full @error('name') border-error-500 @enderror" required>
              @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
              <label for="mobile" class="form-label form-label-required">{{ __('Mobile') }}</label>
              <input type="text" name="mobile" id="mobile" value="{{ old('mobile', $user->mobile) }}"
                     class="form-input form-input-lg w-full @error('mobile') border-error-500 @enderror" required>
              @error('mobile') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>

          {{-- DOB + Gender --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-group">
              <label for="dob" class="form-label form-label-required">{{ __('Date of Birth') }}</label>
              <input type="date" name="dob" id="dob" value="{{ old('dob', $user->dob?->format('Y-m-d')) }}"
                     class="form-input form-input-lg w-full @error('dob') border-error-500 @enderror" required>
              @error('dob') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
              <label for="gender" class="form-label form-label-required">{{ __('Gender') }}</label>
              <select name="gender" id="gender" class="form-select form-select-lg w-full @error('gender') border-error-500 @enderror" required>
                <option value="">{{ __('Select Gender') }}</option>
                @foreach(App\Enums\Gender::cases() as $g)
                  <option value="{{ $g->value }}" @selected(old('gender', $user->gender?->value) == $g->value)>{{ $g->label() }}</option>
                @endforeach
              </select>
              @error('gender') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>

          {{-- School + Designation --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-group">
              <label for="school" class="form-label form-label-required">{{ __('Institution') }}</label>
              <input type="text" name="school" id="school" value="{{ old('school', $user->school) }}"
                     class="form-input form-input-lg w-full @error('school') border-error-500 @enderror" required>
              @error('school') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
              <label for="designation" class="form-label form-label-required">{{ __('Designation') }}</label>
              <select name="designation" id="designation" class="form-select form-select-lg w-full @error('designation') border-error-500 @enderror" required>
                <option value="">{{ __('Select Designation') }}</option>
                @foreach(App\Enums\Designation::cases() as $d)
                  <option value="{{ $d->value }}" @selected(old('designation', $user->designation?->value) == $d->value)>{{ $d->label() }}</option>
                @endforeach
              </select>
              @error('designation') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>

          {{-- Specialization + Bio --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="form-group">
              <label for="specialization" class="form-label">{{ __('Specialization') }}</label>
              <select name="specialization" id="specialization" class="form-select form-select-lg w-full @error('specialization') border-error-500 @enderror">
                <option value="">{{ __('Select Specialization') }}</option>
                @foreach(App\Enums\Specialization::cases() as $s)
                  <option value="{{ $s->value }}" @selected(old('specialization', $user->specialization?->value) == $s->value)>{{ $s->label() }}</option>
                @endforeach
              </select>
              @error('specialization') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
              <label for="bio" class="form-label">{{ __('Biography') }}</label>
              <textarea name="bio" id="bio" rows="3" class="form-input form-textarea-lg w-full @error('bio') border-error-500 @enderror" maxlength="500">{{ old('bio', $user->bio) }}</textarea>
              <p class="form-hint">{{ __('Brief description about yourself (max 500 characters)') }}</p>
              @error('bio') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Location --}}
      <div class="card card-bordered overflow-hidden" x-data="{
        divisions: @js($divisions),
        selectedDivision: '{{ old('division_id', $user->division_id) }}',
        selectedDistrict: '{{ old('district_id', $user->district_id) }}',
        get districts() {
          const div = this.divisions.find(d => d.id == this.selectedDivision);
          return div?.districts ?? [];
        },
        get upazilas() {
          const div = this.divisions.find(d => d.id == this.selectedDivision);
          const dist = div?.districts?.find(d => d.id == this.selectedDistrict);
          return dist?.upazilas ?? [];
        }
      }">
        <div class="bg-gradient-to-r from-deep-green-50 to-emerald-50 px-6 py-4 border-b border-border">
          <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-deep-green-500 to-deep-green-700 text-white flex items-center justify-center text-sm shadow-sm">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div>
              <h2 class="text-lg font-bold text-text-primary">{{ __('Location') }}</h2>
              <p class="text-sm text-text-tertiary">{{ __('Your division, district and upazila') }}</p>
            </div>
          </div>
        </div>

        <div class="px-6 py-5">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="form-group">
              <label for="division_id" class="form-label form-label-required">{{ __('Division') }}</label>
              <select name="division_id" id="division_id" x-model="selectedDivision"
                      class="form-select form-select-lg w-full @error('division_id') border-error-500 @enderror" required>
                <option value="">{{ __('Select Division') }}</option>
                <template x-for="div in divisions" :key="div.id">
                  <option :value="div.id" x-text="div.name"></option>
                </template>
              </select>
              @error('division_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="district_id" class="form-label form-label-required">{{ __('District') }}</label>
              <select name="district_id" id="district_id" x-model="selectedDistrict"
                      class="form-select form-select-lg w-full @error('district_id') border-error-500 @enderror" required>
                <option value="">{{ __('Select District') }}</option>
                <template x-for="dist in districts" :key="dist.id">
                  <option :value="dist.id" x-text="dist.name"></option>
                </template>
              </select>
              @error('district_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
              <label for="upazila_id" class="form-label form-label-required">{{ __('Upazila') }}</label>
              <select name="upazila_id" id="upazila_id"
                      class="form-select form-select-lg w-full @error('upazila_id') border-error-500 @enderror" required>
                <option value="">{{ __('Select Upazila') }}</option>
                <template x-for="upa in upazilas" :key="upa.id">
                  <option :value="upa.id" x-text="upa.name" :selected="upa.id == '{{ old('upazila_id', $user->upazila_id) }}'"></option>
                </template>
              </select>
              @error('upazila_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Actions --}}
      <div class="flex items-center justify-end gap-3">
        <a href="{{ route('member.dashboard') }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary btn-lg shadow-lg shadow-deep-green-500/20">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
          {{ __('Save Changes') }}
        </button>
      </div>
    </form>
  </div>
@endsection

@push('member-scripts')
<script>
  function previewUpload(event, previewId) {
    const file = event.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (e) => {
      const el = document.getElementById(previewId);
      if (el) el.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
    };
    reader.readAsDataURL(file);
  }
</script>
@endpush
