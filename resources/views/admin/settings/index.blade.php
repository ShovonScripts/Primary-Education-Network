@extends('layouts.admin')

@section('title', __('Settings') . ' | ' . config('app.name'))

@section('breadcrumb')
  <x-breadcrumb :items="[
      ['label' => __('Admin'), 'url' => route('admin.dashboard')],
      ['label' => __('Settings')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('Settings') }}" description="{{ __('All platform settings in one place') }}" size="sm" />
@endsection

@section('content')
  <div x-data="{ activeTab: '{{ request('defaultTab', $tabs[0]['key'] ?? 'general') }}' }" class="space-y-6">
    {{-- Tabs --}}
    <div class="flex gap-1 border-b border-border overflow-x-auto" role="tablist">
      @foreach($tabs as $tab)
        <button
          @click="activeTab = '{{ $tab['key'] }}'"
          :class="activeTab === '{{ $tab['key'] }}' ? 'border-deep-green-500 text-deep-green-700 font-semibold' : 'border-transparent text-text-secondary hover:text-text-primary hover:border-neutral-300'"
          class="px-5 py-3 text-sm font-medium border-b-2 transition-colors duration-150 whitespace-nowrap"
          :aria-selected="activeTab === '{{ $tab['key'] }}'"
          role="tab"
        >{{ $tab['label'] }}</button>
      @endforeach
      <button
        @click="activeTab = 'admins'"
        :class="activeTab === 'admins' ? 'border-deep-green-500 text-deep-green-700 font-semibold' : 'border-transparent text-text-secondary hover:text-text-primary hover:border-neutral-300'"
        class="px-5 py-3 text-sm font-medium border-b-2 transition-colors duration-150 whitespace-nowrap"
        :aria-selected="activeTab === 'admins'"
        role="tab"
      >
        <svg class="w-4 h-4 inline -mt-0.5 mr-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
          <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        {{ __('Admin Users') }}
      </button>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Tab panels --}}
      @foreach($tabs as $tab)
        <div x-show="activeTab === '{{ $tab['key'] }}'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" role="tabpanel">
          <div class="space-y-6">
            @foreach($tab['settings'] as $setting)
              <div class="card card-bordered overflow-hidden">
                <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
                  <h3 class="text-sm font-bold text-text-primary">{{ $setting['label'] }}</h3>
                  <p class="text-xs text-text-tertiary mt-0.5">{{ $setting['key'] }}</p>
                </div>
                <div class="px-6 py-5">
                  @if(in_array($setting['key'], ['logo_path', 'footer_logo_path', 'favicon_path']))
                    @if($setting['value'])
                      <div class="mb-4">
                        <img src="{{ asset('storage/' . $setting['value']) }}" alt="{{ $setting['label'] }}" class="max-w-[200px] max-h-[60px] rounded-lg border border-border shadow-sm">
                      </div>
                    @endif
                    <div class="form-field">
                      <label for="{{ $setting['key'] }}" class="form-label">{{ __('Upload') }}</label>
                      <input type="file" name="{{ $setting['key'] }}" id="{{ $setting['key'] }}" class="form-input form-input-lg w-full" accept="image/*">
                    </div>
                  @else
                    @switch($setting['type'])
                      @case('boolean')
                        <label class="inline-flex items-center gap-3 cursor-pointer">
                          <input type="hidden" name="{{ $setting['key'] }}" value="false">
                          <input type="checkbox" name="{{ $setting['key'] }}" value="true" class="w-4 h-4 rounded border-border text-deep-green-600 focus:ring-deep-green-500" {{ $setting['value'] === 'true' ? 'checked' : '' }}>
                          <span class="text-sm text-text-primary font-medium">{{ $setting['value'] === 'true' ? __('Active') : __('Inactive') }}</span>
                        </label>
                        @break
                      @case('integer')
                        <div class="form-field">
                          <input type="number" name="{{ $setting['key'] }}" value="{{ $setting['value'] }}" class="form-input form-input-lg w-full sm:w-48" id="{{ $setting['key'] }}">
                        </div>
                        @break
                      @default
                        <div class="form-field">
                          <input type="text" name="{{ $setting['key'] }}" value="{{ $setting['value'] }}" class="form-input form-input-lg w-full" id="{{ $setting['key'] }}">
                        </div>
                    @endswitch
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach

      <div x-show="activeTab !== 'admins'" class="flex justify-end pt-4">
        <button type="submit" class="btn btn-primary btn-lg">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
          </svg>
          {{ __('Save Settings') }}
        </button>
      </div>
    </form>

    {{-- ============================================================
         ADMIN USERS TAB
         ============================================================ --}}
    <div x-show="activeTab === 'admins'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" role="tabpanel">

      {{-- Existing admin users --}}
      <div class="card card-bordered overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h3 class="text-sm font-bold text-text-primary">{{ __('Current Admin Users') }}</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-border bg-neutral-50/50 text-left">
                <th class="px-6 py-3 font-semibold text-text-secondary text-xs uppercase tracking-wider">{{ __('Name') }}</th>
                <th class="px-6 py-3 font-semibold text-text-secondary text-xs uppercase tracking-wider">{{ __('Email') }}</th>
                <th class="px-6 py-3 font-semibold text-text-secondary text-xs uppercase tracking-wider">{{ __('Created') }}</th>
                <th class="px-6 py-3 font-semibold text-text-secondary text-xs uppercase tracking-wider">{{ __('Last Login') }}</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border">
              @forelse($adminUsers as $admin)
                <tr class="hover:bg-neutral-50 transition-colors">
                  <td class="px-6 py-4 font-medium text-text-primary">{{ $admin->name }}</td>
                  <td class="px-6 py-4 text-text-secondary">{{ $admin->email }}</td>
                  <td class="px-6 py-4 text-text-secondary">{{ $admin->created_at->format('d M Y') }}</td>
                  <td class="px-6 py-4 text-text-secondary">{{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : __('Never') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="px-6 py-8 text-center text-text-tertiary">{{ __('No admin users found.') }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Add new admin form --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-6 py-4 border-b border-border bg-neutral-50/50">
          <h3 class="text-sm font-bold text-text-primary">{{ __('Add New Admin') }}</h3>
        </div>
        <div class="px-6 py-5">
          <form method="POST" action="{{ route('admin.settings.admins.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="form-field">
                <label for="admin_name" class="form-label form-label-required">{{ __('Name') }}</label>
                <input type="text" name="name" id="admin_name"
                       class="form-input form-input-lg w-full @error('name') error @enderror"
                       value="{{ old('name') }}" required autocomplete="off">
                @error('name')
                  <p class="form-error">{{ $message }}</p>
                @enderror
              </div>
              <div class="form-field">
                <label for="admin_email" class="form-label form-label-required">{{ __('Email') }}</label>
                <input type="email" name="email" id="admin_email"
                       class="form-input form-input-lg w-full @error('email') error @enderror"
                       value="{{ old('email') }}" required autocomplete="off">
                @error('email')
                  <p class="form-error">{{ $message }}</p>
                @enderror
              </div>
              <div class="form-field">
                <label for="admin_password" class="form-label form-label-required">{{ __('Password') }}</label>
                <input type="password" name="password" id="admin_password"
                       class="form-input form-input-lg w-full @error('password') error @enderror"
                       required autocomplete="new-password">
                @error('password')
                  <p class="form-error">{{ $message }}</p>
                @enderror
              </div>
              <div class="form-field">
                <label for="admin_password_confirmation" class="form-label form-label-required">{{ __('Confirm Password') }}</label>
                <input type="password" name="password_confirmation" id="admin_password_confirmation"
                       class="form-input form-input-lg w-full"
                       required autocomplete="new-password">
              </div>
            </div>
            <div class="mt-6 flex justify-end">
              <button type="submit" class="btn btn-primary btn-lg">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                  <circle cx="9" cy="7" r="4" />
                  <line x1="19" y1="8" x2="19" y2="14" />
                  <line x1="22" y1="11" x2="16" y2="11" />
                </svg>
                {{ __('Add Admin') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
