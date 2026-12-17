<div>
  @if($submitted)
    <div class="mt-6 rounded-radius-xl bg-success-50 border border-success-200 text-success-800 px-5 py-4 text-body-sm font-medium flex items-center justify-between gap-3" role="status">
      <span>{{ __('আপনার বার্তা সফলভাবে পাঠানো হয়েছে। আমরা শীঘ্রই উত্তর দেব।') }}</span>
      <button type="button" wire:click="$set('submitted', false)" class="text-success-700 hover:text-success-900 font-bold" aria-label="{{ __('Close') }}">&times;</button>
    </div>
  @endif

  <form wire:submit="submit" class="mt-8 space-y-5">
    <div class="grid sm:grid-cols-2 gap-5">
      <div>
        <label for="lw-name" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('আপনার নাম') }} <span class="text-error-500">*</span></label>
        <input type="text" id="lw-name" wire:model.blur="name" class="form-input @error('name') border-error-500 @enderror" placeholder="{{ __('আপনার পুরো নাম') }}" required>
        @error('name')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="lw-email" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Email Address') }} <span class="text-error-500">*</span></label>
        <input type="email" id="lw-email" wire:model.blur="email" class="form-input @error('email') border-error-500 @enderror" placeholder="{{ __('you@example.com') }}" required>
        @error('email')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
      <div>
        <label for="lw-mobile" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Mobile Number') }}</label>
        <input type="tel" id="lw-mobile" wire:model.blur="mobile" class="form-input @error('mobile') border-error-500 @enderror" placeholder="{{ __('+৮৮০ ১XXX XXX XXX') }}">
        @error('mobile')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="lw-subject" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('বিষয়') }} <span class="text-error-500">*</span></label>
        <select id="lw-subject" wire:model.blur="subject" class="form-input @error('subject') border-error-500 @enderror" required>
          <option value="">{{ __('বিষয় নির্বাচন করুন') }}</option>
          <option value="membership">{{ __('সদস্যতা সম্পর্কে') }}</option>
          <option value="training">{{ __('প্রশিক্ষণ সম্পর্কে') }}</option>
          <option value="partnership">{{ __('অংশীদারিত্ব') }}</option>
          <option value="volunteer">{{ __('স্বেচ্ছাসেবক') }}</option>
          <option value="feedback">{{ __('মতামত ও পরামর্শ') }}</option>
          <option value="other">{{ __('Other') }}</option>
        </select>
        @error('subject')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
      </div>
    </div>

    <div>
      <label for="lw-message" class="block text-body-sm font-medium text-text-primary mb-1.5">{{ __('Messages') }} <span class="text-error-500">*</span></label>
      <textarea id="lw-message" wire:model.blur="message" rows="5" class="form-input @error('message') border-error-500 @enderror" placeholder="{{ __('আপনার বার্তা লিখুন...') }}" required></textarea>
      @error('message')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <div class="flex items-start gap-3">
        <input type="checkbox" id="lw-agree" wire:model="agree" class="form-checkbox mt-0.5" required>
        <label for="lw-agree" class="text-body-sm text-text-secondary">
          {{ __('আমি পেনের') }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="text-deep-green-600 hover:underline">{{ __('Privacy Policy') }}</a> {{ __('পড়েছি এবং মেনে নিচ্ছি।') }}
        </label>
      </div>
      @error('agree')<p class="mt-1 text-caption text-error-600">{{ $message }}</p>@enderror
    </div>

    <button type="submit" wire:loading.attr="disabled" class="btn btn-primary btn-lg inline-flex items-center gap-2">
      <span wire:loading.remove wire:target="submit">{{ __('বার্তা পাঠান') }}</span>
      <span wire:loading wire:target="submit">{{ __('পাঠানো হচ্ছে...') }}</span>
      <svg wire:loading.remove wire:target="submit" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
    </button>
  </form>
</div>
