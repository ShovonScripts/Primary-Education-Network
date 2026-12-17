@extends('layouts.public')

@section('title', 'নিবন্ধন | প্রাথমিক শিক্ষা নেটওয়ার্ক')
@section('description', 'প্রাথমিক শিক্ষা নেটওয়ার্কে সদস্য নিবন্ধন করুন। সহজ চার ধাপে সম্পূর্ণ করুন আপনার প্রোফাইল।')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
  {{-- ==============================================
       HEADER
       ============================================== --}}
  <div class="text-center mb-12" x-show="step < 5">
    <span class="badge badge-primary badge-sm mb-3 inline-block">নিবন্ধন</span>
    <h1 class="text-3xl sm:text-4xl font-bold font-display text-text-primary tracking-tight">
      সদস্য নিবন্ধন
    </h1>
    <p class="mt-3 text-lg text-text-secondary max-w-lg mx-auto leading-relaxed">
      প্রাথমিক শিক্ষা নেটওয়ার্কে যোগ দিতে নিচের ধাপগুলো পূরণ করুন
    </p>
  </div>

  {{-- ==============================================
       WIZARD
       ============================================== --}}
  <div
    x-data="registrationWizard()"
    class="card card-bordered"
    x-init="init()"
  >
    {{-- Progress bar --}}
    <div x-show="step < 5" class="px-6 sm:px-8 pt-6 sm:pt-8">
      <div class="flex items-center justify-between mb-6" dir="ltr">
        <template x-for="(s, i) in steps" :key="i">
          <div class="flex items-center flex-1">
            <button
              @click="goToStep(i + 1)"
              :class="step > i + 1 ? 'bg-primary text-white' : (step === i + 1 ? 'bg-accent text-text-on-gold' : 'bg-neutral-200 text-text-tertiary')"
              class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-semibold transition-all duration-300 shrink-0 hover:scale-110 hover:shadow-md"
              x-text="i + 1"
            ></button>
            <div
              :class="step > i + 1 ? 'bg-primary' : 'bg-neutral-200'"
              class="h-1 flex-1 mx-2 rounded-full transition-all duration-500"
              x-show="i < steps.length - 1"
            ></div>
          </div>
        </template>
      </div>

      {{-- Step labels --}}
      <div class="flex justify-between mb-6 text-xs font-medium text-text-tertiary -mt-3" dir="ltr">
        <template x-for="(s, i) in steps" :key="i">
          <span :class="step === i + 1 ? 'text-accent font-semibold' : ''" class="transition-colors duration-300"><span class="hidden sm:inline" x-text="s.label"></span></span>
        </template>
      </div>
    </div>

    {{-- ==========================================
         STEP 1 — PERSONAL INFORMATION
         ========================================== --}}
    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
      <div class="px-6 sm:px-8 py-6 sm:py-8">
        <div class="mb-8">
          <h2 class="text-2xl font-bold font-display text-text-primary">ব্যক্তিগত তথ্য</h2>
          <p class="text-text-secondary mt-1">আপনার মৌলিক পরিচয় দিন</p>
        </div>

        <div class="space-y-6">
          {{-- Full Name --}}
          <div>
            <label for="name" class="form-label form-label-required">পূর্ণ নাম</label>
            <input
              type="text" id="name" x-model="form.name" @input="clearError('name')"
              class="form-input form-input-lg" :class="{ 'error': errors.name }"
              placeholder="আপনার পূর্ণ নাম লিখুন"
            >
            <p x-show="errors.name" x-text="errors.name" class="form-error-text mt-1"></p>
          </div>

          {{-- Email --}}
          <div>
            <label for="email" class="form-label form-label-required">ইমেইল ঠিকানা</label>
            <input
              type="email" id="email" x-model="form.email" @input="clearError('email')"
              class="form-input form-input-lg" :class="{ 'error': errors.email }"
              placeholder="you@example.com"
            >
            <p x-show="errors.email" x-text="errors.email" class="form-error-text mt-1"></p>
          </div>

          {{-- Mobile --}}
          <div>
            <label for="mobile" class="form-label form-label-required">মোবাইল নম্বর</label>
            <div class="form-input-group">
              <span class="form-input-group-addon">+৮৮০</span>
              <input
                type="tel" id="mobile" x-model="form.mobile" @input="clearError('mobile')"
                class="form-input form-input-lg" :class="{ 'error': errors.mobile }"
                placeholder="১XXX XXXXXXX"
                maxlength="10"
              >
            </div>
            <p x-show="errors.mobile" x-text="errors.mobile" class="form-error-text mt-1"></p>
          </div>

          {{-- Date of Birth --}}
          <div>
            <label for="dob" class="form-label form-label-required">জন্ম তারিখ</label>
            <input
              type="date" id="dob" x-model="form.dob" @input="clearError('dob')"
              class="form-input form-input-lg" :class="{ 'error': errors.dob }"
            >
            <p x-show="errors.dob" x-text="errors.dob" class="form-error-text mt-1"></p>
          </div>

          {{-- Gender --}}
          <div>
            <label class="form-label form-label-required">লিঙ্গ</label>
            <div class="flex flex-wrap gap-4 mt-2">
              <label class="form-radio-group">
                <input type="radio" name="gender" value="male" x-model="form.gender" class="form-radio">
                <span class="form-radio-label">পুরুষ</span>
              </label>
              <label class="form-radio-group">
                <input type="radio" name="gender" value="female" x-model="form.gender" class="form-radio">
                <span class="form-radio-label">নারী</span>
              </label>
              <label class="form-radio-group">
                <input type="radio" name="gender" value="other" x-model="form.gender" class="form-radio">
                <span class="form-radio-label">অন্যান্য</span>
              </label>
            </div>
            <p x-show="errors.gender" x-text="errors.gender" class="form-error-text mt-1"></p>
          </div>

          {{-- Password --}}
          <div>
            <label for="password" class="form-label form-label-required">পাসওয়ার্ড</label>
            <input
              type="password" id="password" x-model="form.password" @input="clearError('password')"
              class="form-input form-input-lg" :class="{ 'error': errors.password }"
              placeholder="কমপক্ষে ৮ অক্ষর"
            >
            <p x-show="errors.password" x-text="errors.password" class="form-error-text mt-1"></p>
          </div>

          {{-- Password Confirmation --}}
          <div>
            <label for="password_confirmation" class="form-label form-label-required">পাসওয়ার্ড নিশ্চিত করুন</label>
            <input
              type="password" id="password_confirmation" x-model="form.password_confirmation" @input="clearError('password_confirmation')"
              class="form-input form-input-lg" :class="{ 'error': errors.password_confirmation }"
              placeholder="আবার পাসওয়ার্ড লিখুন"
            >
            <p x-show="errors.password_confirmation" x-text="errors.password_confirmation" class="form-error-text mt-1"></p>
          </div>
        </div>
      </div>

      <div class="card-footer flex justify-end">
        <button @click="next()" class="btn btn-primary btn-lg">পরবর্তী ধাপ</button>
      </div>
    </div>

    {{-- ==========================================
         STEP 2 — SCHOOL INFORMATION
         ========================================== --}}
    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
      <div class="px-6 sm:px-8 py-6 sm:py-8">
        <div class="mb-8">
          <h2 class="text-2xl font-bold font-display text-text-primary">শিক্ষা প্রতিষ্ঠানের তথ্য</h2>
          <p class="text-text-secondary mt-1">আপনার কর্মস্থল বা শিক্ষা প্রতিষ্ঠানের বিবরণ দিন</p>
        </div>

        <div class="space-y-6">
          {{-- School Name --}}
          <div>
            <label for="school" class="form-label form-label-required">প্রতিষ্ঠানের নাম</label>
            <input
              type="text" id="school" x-model="form.school" @input="clearError('school')"
              class="form-input form-input-lg" :class="{ 'error': errors.school }"
              placeholder="স্কুল/কলেজ/মadrasaর নাম লিখুন"
            >
            <p x-show="errors.school" x-text="errors.school" class="form-error-text mt-1"></p>
          </div>

          {{-- Designation --}}
          <div>
            <label for="designation" class="form-label form-label-required">পদবি</label>
            <select id="designation" x-model="form.designation" @change="clearError('designation')" class="form-select form-select-lg" :class="{ 'error': errors.designation }">
              <option value="">— নির্বাচন করুন —</option>
              <option value="সহকারী শিক্ষক">সহকারী শিক্ষক</option>
              <option value="প্রধান শিক্ষক">প্রধান শিক্ষক</option>
              <option value="সহকারী প্রধান শিক্ষক">সহকারী প্রধান শিক্ষক</option>
              <option value="প্রভাষক">প্রভাষক</option>
              <option value="সহযোগী অধ্যাপক">সহযোগী অধ্যাপক</option>
              <option value="অধ্যাপক">অধ্যাপক</option>
              <option value="শিক্ষার্থী">শিক্ষার্থী</option>
              <option value="অভিভাবক">অভিভাবক</option>
              <option value="সুপারিনটেন্ডেন্ট">সুপারিনটেন্ডেন্ট</option>
              <option value="উপজেলা শিক্ষা অফিসার">উপজেলা শিক্ষা অফিসার</option>
              <option value="জেলা শিক্ষা অফিসার">জেলা শিক্ষা অফিসার</option>
              <option value="অন্যান্য">অন্যান্য</option>
            </select>
            <p x-show="errors.designation" x-text="errors.designation" class="form-error-text mt-1"></p>
          </div>

          {{-- Division --}}
          <div>
            <label for="division" class="form-label form-label-required">বিভাগ</label>
            <select id="division" x-model="form.division_id" @change="onDivisionChange()" class="form-select form-select-lg" :class="{ 'error': errors.division }">
              <option value="">— বিভাগ নির্বাচন করুন —</option>
              <template x-for="d in divisions" :key="d.id">
                <option x-text="d.name" :value="d.id"></option>
              </template>
            </select>
            <p x-show="errors.division" x-text="errors.division" class="form-error-text mt-1"></p>
          </div>

          {{-- District --}}
          <div>
            <label for="district" class="form-label form-label-required">জেলা</label>
            <select id="district" x-model="form.district_id" @change="onDistrictChange()" class="form-select form-select-lg" :class="{ 'error': errors.district }">
              <option value="">— জেলা নির্বাচন করুন —</option>
              <template x-for="d in availableDistricts" :key="d.id">
                <option x-text="d.name" :value="d.id"></option>
              </template>
            </select>
            <p x-show="errors.district" x-text="errors.district" class="form-error-text mt-1"></p>
          </div>

          {{-- Upazila --}}
          <div>
            <label for="upazila" class="form-label form-label-required">উপজেলা/থানা</label>
            <select id="upazila" x-model="form.upazila_id" @change="clearError('upazila')" class="form-select form-select-lg" :class="{ 'error': errors.upazila }">
              <option value="">— উপজেলা নির্বাচন করুন —</option>
              <template x-for="u in availableUpazilas" :key="u.id">
                <option x-text="u.name" :value="u.id"></option>
              </template>
            </select>
            <p x-show="errors.upazila" x-text="errors.upazila" class="form-error-text mt-1"></p>
          </div>
        </div>
      </div>

      <div class="card-footer flex justify-between">
        <button @click="prev()" class="btn btn-ghost btn-lg">পূর্ববর্তী</button>
        <button @click="next()" class="btn btn-primary btn-lg">পরবর্তী ধাপ</button>
      </div>
    </div>

    {{-- ==========================================
         STEP 3 — PROFILE INFORMATION
         ========================================== --}}
    <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
      <div class="px-6 sm:px-8 py-6 sm:py-8">
        <div class="mb-8">
          <h2 class="text-2xl font-bold font-display text-text-primary">প্রোফাইল তথ্য</h2>
          <p class="text-text-secondary mt-1">আপনার ছবি ও পরিচিতি যুক্ত করুন</p>
        </div>

        <div class="space-y-6">
          {{-- Photo Upload --}}
          <div>
            <label class="form-label form-label-required">প্রোফাইল ছবি</label>
            <div class="mt-2 flex items-center gap-6">
              <div class="shrink-0">
                <template x-if="form.photoPreview">
                  <img :src="form.photoPreview" alt="প্রিভিউ" class="w-24 h-24 rounded-full object-cover border-2 border-border">
                </template>
                <template x-if="!form.photoPreview">
                  <div class="w-24 h-24 rounded-full bg-neutral-100 flex items-center justify-center border-2 border-dashed border-border">
                    <svg class="w-8 h-8 text-text-tertiary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  </div>
                </template>
              </div>
              <div class="flex-1">
                <label class="btn btn-secondary btn-lg cursor-pointer inline-flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                  ছবি আপলোড
                  <input type="file" accept="image/*" @change="handlePhotoUpload" class="sr-only" :class="{ 'error': errors.photo }">
                </label>
                <p class="form-hint mt-2">JPG, PNG বা GIF ফাইল। সর্বোচ্চ ২MB।</p>
                <p x-show="errors.photo" x-text="errors.photo" class="form-error-text mt-1"></p>
              </div>
            </div>
          </div>

          {{-- Biography --}}
          <div>
            <label for="bio" class="form-label">সংক্ষিপ্ত পরিচিতি</label>
            <textarea
              id="bio" x-model="form.bio" rows="4"
              class="form-textarea form-textarea-lg"
              placeholder="আপনার শিক্ষাগত যোগ্যতা, অভিজ্ঞতা ও আগ্রহ সম্পর্কে লিখুন (ঐচ্ছিক)"
            ></textarea>
            <p class="form-hint mt-1">
              <span x-text="form.bio.length"></span>/৫০০ অক্ষর
            </p>
          </div>

          {{-- Specialization --}}
          <div>
            <label for="specialization" class="form-label"> specialization</label>
            <select id="specialization" x-model="form.specialization" class="form-select form-select-lg">
              <option value="">— নির্বাচন করুন (ঐচ্ছিক) —</option>
              <option value="প্রাথমিক শিক্ষা">প্রাথমিক শিক্ষা</option>
              <option value="মাধ্যমিক শিক্ষা">মাধ্যমিক শিক্ষা</option>
              <option value="উচ্চ মাধ্যমিক শিক্ষা">উচ্চ মাধ্যমিক শিক্ষা</option>
              <option value="কারিগরি শিক্ষা">কারিগরি শিক্ষা</option>
              <option value="মাদ্রাসা শিক্ষা">মাদ্রাসা শিক্ষা</option>
              <option value="শিশু শিক্ষা">শিশু শিক্ষা</option>
              <option value="বিশেষ শিক্ষা">বিশেষ শিক্ষা</option>
              <option value="শিক্ষা প্রশাসন">শিক্ষা প্রশাসন</option>
              <option value="শিক্ষা গবেষণা">শিক্ষা গবেষণা</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card-footer flex justify-between">
        <button @click="prev()" class="btn btn-ghost btn-lg">পূর্ববর্তী</button>
        <button @click="next()" class="btn btn-primary btn-lg">পরবর্তী ধাপ</button>
      </div>
    </div>

    {{-- ==========================================
         STEP 4 — REVIEW & CONFIRM
         ========================================== --}}
    <div x-show="step === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
      <div class="px-6 sm:px-8 py-6 sm:py-8">
        <div class="mb-8">
          <h2 class="text-2xl font-bold font-display text-text-primary">তথ্য যাচাই</h2>
          <p class="text-text-secondary mt-1">আপনার দেওয়া তথ্য একবার দেখে নিন</p>
        </div>

        {{-- Personal Info Summary --}}
        <div class="mb-8">
          <h3 class="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
            <span class="w-7 h-7 rounded-full bg-primary-light text-primary flex items-center justify-center text-sm font-bold">১</span>
            ব্যক্তিগত তথ্য
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">পূর্ণ নাম</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.name || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">ইমেইল</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.email || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">মোবাইল</span>
              <p class="text-text-primary font-medium mt-1" x-text="'০'+form.mobile || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">জন্ম তারিখ</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.dob || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">লিঙ্গ</span>
              <p class="text-text-primary font-medium mt-1">
                <span x-show="form.gender === 'male'">পুরুষ</span>
                <span x-show="form.gender === 'female'">নারী</span>
                <span x-show="form.gender === 'other'">অন্যান্য</span>
                <span x-show="!form.gender">—</span>
              </p>
            </div>
          </div>
        </div>

        {{-- School Info Summary --}}
        <div class="mb-8">
          <h3 class="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
            <span class="w-7 h-7 rounded-full bg-primary-light text-primary flex items-center justify-center text-sm font-bold">২</span>
            শিক্ষা প্রতিষ্ঠানের তথ্য
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">প্রতিষ্ঠানের নাম</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.school || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">পদবি</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.designation || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">বিভাগ</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.division || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">জেলা</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.district || '—'"></p>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">উপজেলা</span>
              <p class="text-text-primary font-medium mt-1" x-text="form.upazila || '—'"></p>
            </div>
          </div>
        </div>

        {{-- Profile Summary --}}
        <div class="mb-8">
          <h3 class="text-lg font-semibold text-text-primary mb-4 flex items-center gap-2">
            <span class="w-7 h-7 rounded-full bg-primary-light text-primary flex items-center justify-center text-sm font-bold">৩</span>
            প্রোফাইল তথ্য
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl sm:col-span-2 flex items-center gap-4">
              <template x-if="form.photoPreview">
                <img :src="form.photoPreview" class="w-14 h-14 rounded-full object-cover border border-border">
              </template>
              <template x-if="!form.photoPreview">
                <div class="w-14 h-14 rounded-full bg-neutral-100 flex items-center justify-center border border-border">
                  <svg class="w-6 h-6 text-text-tertiary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
              </template>
              <div>
                <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">প্রোফাইল ছবি</span>
                <p class="text-text-primary mt-0.5" x-text="form.photo ? form.photo.name : 'আপলোড করা হয়নি'"></p>
              </div>
            </div>
            <div class="card card-flat bg-surface-secondary px-5 py-4 rounded-xl sm:col-span-2">
              <span class="text-xs font-medium text-text-tertiary uppercase tracking-wide">পরিচিতি</span>
              <p class="text-text-primary mt-1 text-sm leading-relaxed" x-text="form.bio || 'কিছু যোগ করা হয়নি'"></p>
            </div>
          </div>
        </div>

        {{-- Agreement --}}
        <label class="form-checkbox-group mt-6">
          <input type="checkbox" x-model="form.agree" class="form-checkbox" :class="{ 'error': errors.agree }">
          <span class="form-checkbox-label text-sm">
            আমি নিশ্চিত করছি যে উপরের তথ্যগুলো সঠিক এবং আমি <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="text-primary underline hover:text-primary-hover">নিবন্ধন শর্তাবলী</a> ও <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="text-primary underline hover:text-primary-hover">গোপনীয়তা নীতি</a> মেনে নিচ্ছি।
          </span>
        </label>
        <p x-show="errors.agree" x-text="errors.agree" class="form-error-text mt-2"></p>
      </div>

      <div class="card-footer flex justify-between">
        <button @click="prev()" class="btn btn-ghost btn-lg">পূর্ববর্তী</button>
        <button @click="submit()" :disabled="submitting" class="btn btn-gold btn-lg inline-flex items-center gap-2">
          <svg x-show="submitting" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
          <span x-text="submitting ? 'জমা হচ্ছে...' : 'নিবন্ধন সম্পন্ন করুন'"></span>
        </button>
      </div>
    </div>

    {{-- ==========================================
         STEP 5 — SUCCESS / PENDING APPROVAL
         ========================================== --}}
    <div x-show="step === 5" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
      <div class="px-6 sm:px-8 py-10 sm:py-14 text-center">
        {{-- Animated checkmark --}}
        <div class="mx-auto w-20 h-20 rounded-full bg-success-100 flex items-center justify-center mb-6">
          <svg class="w-10 h-10 text-success-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>
        </div>

        <h2 class="text-2xl sm:text-3xl font-bold font-display text-text-primary">নিবন্ধন জমা দেওয়া হয়েছে!</h2>
        <p class="mt-3 text-text-secondary text-lg max-w-md mx-auto leading-relaxed">
          আপনার নিবন্ধন তথ্য সফলভাবে জমা দেওয়া হয়েছে। এটি প্রশাসক কর্তৃক যাচাই করা হবে।
        </p>

        {{-- Timeline --}}
        <div class="max-w-sm mx-auto mt-10 text-left space-y-5">
          <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-gold-100 text-accent flex items-center justify-center shrink-0 mt-0.5">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
            </div>
            <div>
              <p class="font-semibold text-text-primary">যাচাইকরণ</p>
              <p class="text-sm text-text-tertiary mt-0.5">আপনার ইমেইল ও মোবাইল নম্বর যাচাই করা হবে</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 mt-0.5">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
              <p class="font-semibold text-text-primary">প্রশাসক অনুমোদন</p>
              <p class="text-sm text-text-tertiary mt-0.5">প্রশাসক আপনার তথ্য যাচাই করে সদস্যপদ অনুমোদন করবেন</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-success-100 text-success-600 flex items-center justify-center shrink-0 mt-0.5">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <div>
              <p class="font-semibold text-text-primary">সদস্যপদ সক্রিয়</p>
              <p class="text-sm text-text-tertiary mt-0.5">অনুমোদনের পর আপনি সব সুবিধা পাবেন</p>
            </div>
          </div>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
          <a href="{{ route('home') }}" class="btn btn-primary btn-lg">হোম পেজে যান</a>
          <button @click="resetForm()" class="btn btn-ghost btn-lg">আবার নিবন্ধন করুন</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Help note --}}
  <p class="text-center text-sm text-text-tertiary mt-8">
    ইতিমধ্যে সদস্য?
    <a href="{{ route('login') }}" class="text-primary font-medium underline hover:text-primary-hover">লগইন করুন</a>
  </p>
</div>
@endsection

@push('public-scripts')
<script>
  function registrationWizard() {
    return {
      step: 1,
      submitting: false,
      submittingError: '',
      steps: [
        { label: 'ব্যক্তিগত তথ্য' },
        { label: 'প্রতিষ্ঠান' },
        { label: 'প্রোফাইল' },
        { label: 'যাচাইকরণ' },
      ],

      form: {
        name: '',
        email: '',
        mobile: '',
        password: '',
        password_confirmation: '',
        dob: '',
        gender: '',
        school: '',
        designation: '',
        division_id: '',
        district_id: '',
        upazila_id: '',
        photo: null,
        photoPreview: '',
        bio: '',
        specialization: '',
        agree: false,
      },

      errors: {},
      loading: false,
      loaders: {
        divisions: false,
        districts: false,
        upazilas: false,
      },
      divisions: [],
      districts: [],
      upazilas: [],

      get availableDistricts() {
        return this.districts;
      },

      get availableUpazilas() {
        return this.upazilas;
      },

      async init() {
        this.loaders.divisions = true;
        try {
          const res = await fetch('/api/divisions');
          this.divisions = await res.json();
        } catch (e) {
          this.errors._api = 'বিভাগ তালিকা লোড করতে ব্যর্থ';
        } finally {
          this.loaders.divisions = false;
        }

        const saved = sessionStorage.getItem('penet_registration');
        if (saved) {
          try {
            const data = JSON.parse(saved);
            if (data.division_id) {
              await this.fetchDistricts(data.division_id);
            }
            if (data.district_id) {
              await this.fetchUpazilas(data.district_id);
            }
            Object.assign(this.form, data);
          } catch (e) {}
        }
      },

      async onDivisionChange() {
        this.clearError('division');
        this.form.district_id = '';
        this.form.upazila_id = '';
        this.districts = [];
        this.upazilas = [];
        if (!this.form.division_id) return;
        await this.fetchDistricts(this.form.division_id);
        this.saveDraft();
      },

      async fetchDistricts(divisionId) {
        this.loaders.districts = true;
        try {
          const res = await fetch(`/api/divisions/${divisionId}/districts`);
          this.districts = await res.json();
        } catch (e) {
          this.errors._api = 'জেলা তালিকা লোড করতে ব্যর্থ';
        } finally {
          this.loaders.districts = false;
        }
      },

      async onDistrictChange() {
        this.clearError('district');
        this.form.upazila_id = '';
        this.upazilas = [];
        if (!this.form.district_id) return;
        await this.fetchUpazilas(this.form.district_id);
        this.saveDraft();
      },

      async fetchUpazilas(districtId) {
        this.loaders.upazilas = true;
        try {
          const res = await fetch(`/api/districts/${districtId}/upazilas`);
          this.upazilas = await res.json();
        } catch (e) {
          this.errors._api = 'উপজেলা তালিকা লোড করতে ব্যর্থ';
        } finally {
          this.loaders.upazilas = false;
        }
      },

      saveDraft() {
        const data = { ...this.form };
        data.photo = null;
        data.photoPreview = '';
        sessionStorage.setItem('penet_registration', JSON.stringify(data));
      },

      clearError(field) {
        delete this.errors[field];
      },

      validateStep(step) {
        const err = {};
        if (step === 1) {
          if (!this.form.name.trim()) err.name = 'নাম আবশ্যক';
          if (!this.form.email.trim()) err.email = 'ইমেইল আবশ্যক';
          else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) err.email = 'বৈধ ইমেইল দিন';
          if (!this.form.mobile.trim()) err.mobile = 'মোবাইল নম্বর আবশ্যক';
          else if (!/^1[3-9]\d{8}$/.test(this.form.mobile)) err.mobile = 'বৈধ মোবাইল নম্বর দিন (১XXX XXXXXXX)';
          if (!this.form.dob) err.dob = 'জন্ম তারিখ আবশ্যক';
          if (!this.form.gender) err.gender = 'লিঙ্গ নির্বাচন করুন';
          if (!this.form.password) err.password = 'পাসওয়ার্ড আবশ্যক';
          else if (this.form.password.length < 8) err.password = 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষর হতে হবে';
          if (this.form.password !== this.form.password_confirmation) err.password_confirmation = 'পাসওয়ার্ড মিলছে না';
        } else if (step === 2) {
          if (!this.form.school.trim()) err.school = 'প্রতিষ্ঠানের নাম আবশ্যক';
          if (!this.form.designation) err.designation = 'পদবি নির্বাচন করুন';
          if (!this.form.division_id) err.division = 'বিভাগ নির্বাচন করুন';
          if (!this.form.district_id) err.district = 'জেলা নির্বাচন করুন';
          if (!this.form.upazila_id) err.upazila = 'উপজেলা নির্বাচন করুন';
        } else if (step === 3) {
          if (!this.form.photo) err.photo = 'প্রোফাইল ছবি আবশ্যক';
        } else if (step === 4) {
          if (!this.form.agree) err.agree = 'নিবন্ধন শর্তাবলী accept করুন';
        }
        this.errors = err;
        return Object.keys(err).length === 0;
      },

      next() {
        if (this.validateStep(this.step)) {
          this.step++;
          this.saveDraft();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      },

      prev() {
        if (this.step > 1) {
          this.step--;
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      },

      goToStep(n) {
        if (n < this.step) {
          this.step = n;
          window.scrollTo({ top: 0, behavior: 'smooth' });
          return;
        }
        let canGo = true;
        for (let i = this.step; i < n; i++) {
          if (!this.validateStep(i)) {
            canGo = false;
            break;
          }
        }
        if (canGo) {
          this.step = n;
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      },

      handlePhotoUpload(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
          this.errors.photo = 'ছবির আকার ২MB এর কম হতে হবে';
          return;
        }
        if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(file.type)) {
          this.errors.photo = 'শুধুমাত্র JPG, PNG, GIF বা WebP ফাইল গ্রহণযোগ্য';
          return;
        }
        delete this.errors.photo;
        this.form.photo = file;
        this.form.photoPreview = URL.createObjectURL(file);
      },

      async submit() {
        if (this.submitting) return;
        if (!this.validateStep(4)) return;
        this.submitting = true;
        this.submittingError = '';

        const fd = new FormData();
        fd.append('name', this.form.name);
        fd.append('email', this.form.email);
        fd.append('mobile', this.form.mobile);
        fd.append('password', this.form.password);
        fd.append('password_confirmation', this.form.password_confirmation);
        fd.append('dob', this.form.dob);
        fd.append('gender', this.form.gender);
        fd.append('school', this.form.school);
        fd.append('designation', this.form.designation);
        fd.append('division_id', this.form.division_id);
        fd.append('district_id', this.form.district_id);
        fd.append('upazila_id', this.form.upazila_id);
        fd.append('bio', this.form.bio);
        fd.append('specialization', this.form.specialization);
        if (this.form.photo) {
          fd.append('photo', this.form.photo);
        }

        try {
          const res = await fetch('/register', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json',
            },
            body: fd,
          });

          if (res.ok) {
            const data = await res.json();
            sessionStorage.removeItem('penet_registration');
            if (data.redirect) {
              window.location.href = data.redirect;
            } else {
              this.step = 5;
            }
          } else {
            const data = await res.json();
            if (data.errors) {
              this.errors = data.errors;
              this.step = Math.min(...Object.keys(data.errors).map(k => {
                const map = { name:1, email:1, mobile:1, password:1, dob:1, gender:1, school:2, designation:2, division_id:2, district_id:2, upazila_id:2, photo:3, bio:3, specialization:3, agree:4 };
                return map[k] || 1;
              }));
              window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
              this.submittingError = data.message || 'নিবন্ধন ব্যর্থ হয়েছে';
            }
          }
        } catch (e) {
          this.submittingError = 'সার্ভারে সংযোগ ব্যর্থ';
        } finally {
          this.submitting = false;
        }
      },

      resetForm() {
        this.form = {
          name: '', email: '', mobile: '', password: '', password_confirmation: '',
          dob: '', gender: '', school: '', designation: '',
          division_id: '', district_id: '', upazila_id: '',
          photo: null, photoPreview: '', bio: '', specialization: '', agree: false,
        };
        this.errors = {};
        this.submittingError = '';
        this.step = 1;
        window.scrollTo({ top: 0, behavior: 'smooth' });
      },
    };
  }
</script>
@endpush
