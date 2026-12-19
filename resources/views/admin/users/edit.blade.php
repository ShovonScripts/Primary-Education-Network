@extends('layouts.admin')

@section('title', __('Edit: ') . $user->name . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
      ['label' => __('Admin'), 'url' => route('admin.dashboard')],
      ['label' => __('Members'), 'url' => route('admin.members')],
      ['label' => $user->name, 'url' => route('admin.members.show', $user)],
      ['label' => __('Edit')],
  ]" />
@endsection

@section('page_header')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold font-display text-text-primary">{{ __('Edit Member') }}</h1>
      <p class="text-text-secondary mt-1">{{ $user->name . ' — ' . $user->email }}</p>
    </div>
    <a href="{{ route('admin.members.show', $user) }}" class="btn btn-ghost btn-sm shrink-0 self-start sm:self-auto">{{ __('Cancel') }}</a>
  </div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.members.update', $user) }}" enctype="multipart/form-data" class="max-w-3xl">
  @csrf
  @method('PUT')

  <div class="space-y-6">
    {{-- Personal Info --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('Personal Information') }}</h2>
      </div>
      <div class="px-6 py-5 space-y-5">
        <div class="flex items-center gap-6" x-data="{ photoPreview: null }">
          <div class="avatar avatar-lg bg-deep-green-100 text-deep-green-600 text-xl shrink-0">
            <template x-if="photoPreview">
              <img :src="photoPreview" alt="{{ $user->name }}">
            </template>
            <template x-if="!photoPreview">
              @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}">
              @else
                <span>{{ preg_match('/^[A-Za-z]/', $user->name) ? strtoupper(mb_substr($user->name, 0, 2)) : mb_substr($user->name, 0, 1) }}</span>
              @endif
            </template>
          </div>
          <div>
            <label for="photo" class="btn btn-secondary btn-sm cursor-pointer">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
              {{ __('Change Photo') }}
              <input type="file" id="photo" name="photo" accept="image/*" class="sr-only"
                     @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = e => photoPreview = e.target.result; r.readAsDataURL(f); }">
            </label>
            <p class="text-xs text-text-tertiary mt-1">{{ __('JPG, PNG, WEBP. Max 5MB.') }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="name" class="form-label form-label-required">{{ __('Full Name') }}</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-input form-input-lg w-full @error('name') error @enderror" required>
            @error('name')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="email" class="form-label form-label-required">{{ __('Email') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-input form-input-lg w-full @error('email') error @enderror" required>
            @error('email')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="mobile" class="form-label form-label-required">{{ __('Mobile') }}</label>
            <input type="text" id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" class="form-input form-input-lg w-full @error('mobile') error @enderror" required>
            @error('mobile')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="dob" class="form-label form-label-required">{{ __('Date of Birth') }}</label>
            <input type="date" id="dob" name="dob" value="{{ old('dob', $user->dob?->format('Y-m-d')) }}" class="form-input form-input-lg w-full @error('dob') error @enderror" required>
            @error('dob')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label form-label-required">{{ __('Gender') }}</label>
            <div class="flex gap-4 mt-2">
              @foreach(App\Enums\Gender::cases() as $gender)
                <label class="form-radio-group">
                  <input type="radio" name="gender" value="{{ $gender->value }}" class="form-radio" {{ old('gender', $user->gender?->value) === $gender->value ? 'checked' : '' }}>
                  <span class="form-radio-label">{{ $gender->label() }}</span>
                </label>
              @endforeach
            </div>
            @error('gender')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="status" class="form-label form-label-required">{{ __('Status') }}</label>
            <select id="status" name="status" class="form-select form-select-lg w-full @error('status') error @enderror">
              @foreach(App\Enums\UserStatus::cases() as $status)
                <option value="{{ $status->value }}" {{ old('status', $user->status->value) === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
              @endforeach
            </select>
            @error('status')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- School Info --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('School Information') }}</h2>
      </div>
      <div class="px-6 py-5 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="school" class="form-label form-label-required">{{ __('Institution Name') }}</label>
            <input type="text" id="school" name="school" value="{{ old('school', $user->school) }}" class="form-input form-input-lg w-full @error('school') error @enderror" required>
            @error('school')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="designation" class="form-label form-label-required">{{ __('Designation') }}</label>
            <select id="designation" name="designation" class="form-select form-select-lg w-full @error('designation') error @enderror">
              <option value="">— {{ __('Select') }} —</option>
              @foreach(App\Enums\Designation::cases() as $designation)
                <option value="{{ $designation->value }}" {{ old('designation', $user->designation?->value) === $designation->value ? 'selected' : '' }}>{{ $designation->label() }}</option>
              @endforeach
            </select>
            @error('designation')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="specialization" class="form-label">{{ __('Specialization') }}</label>
            <select id="specialization" name="specialization" class="form-select form-select-lg w-full">
              <option value="">— {{ __('Select (Optional)') }} —</option>
              @foreach(App\Enums\Specialization::cases() as $spec)
                <option value="{{ $spec->value }}" {{ old('specialization', $user->specialization?->value) === $spec->value ? 'selected' : '' }}>{{ $spec->label() }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    {{-- Bio --}}
    <div class="card card-bordered">
      <div class="px-6 py-5 border-b border-border">
        <h2 class="text-lg font-semibold text-text-primary">{{ __('Biography') }}</h2>
      </div>
      <div class="px-6 py-5">
        <textarea id="bio" name="bio" rows="4" class="form-textarea form-textarea-lg w-full @error('bio') error @enderror" placeholder="{{ __('Academic qualifications, experience and interests...') }}">{{ old('bio', $user->bio) }}</textarea>
        @error('bio')<p class="form-error-text mt-1">{{ $message }}</p>@enderror
      </div>
    </div>

    {{-- Submit --}}
    <div class="flex items-center justify-end gap-3">
      <a href="{{ route('admin.members.show', $user) }}" class="btn btn-ghost btn-lg">{{ __('Cancel') }}</a>
      <button type="submit" class="btn btn-primary btn-lg">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ __('Save') }}
      </button>
    </div>
  </div>
</form>
@endsection
