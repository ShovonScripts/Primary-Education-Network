@extends('layouts.admin')

@section('title', __('System Status') . ' | ' . config('app.name'))
@section('meta_description', __('System Health Monitoring'))

@section('breadcrumb')
  <x-breadcrumb :items="[
    ['label' => __('Admin'), 'url' => route('admin.dashboard')],
    ['label' => __('System')],
  ]" />
@endsection

@section('page_header')
  <x-page-header title="{{ __('System Status') }}" description="{{ __('System Health & Performance Monitoring') }}" size="sm" />
@endsection

@section('content')
  <div
    x-data="systemStatus()"
    x-init="init()"
    class="space-y-6"
  >
    {{-- Environment Info Bar --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      <div class="card card-bordered px-4 py-3">
        <p class="text-xs text-text-tertiary uppercase tracking-wide font-medium">{{ __('Environment') }}</p>
        <p class="text-sm font-semibold text-text-primary mt-0.5">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-1.5 h-1.5 rounded-full"
                  :class="env === 'production' ? 'bg-green-500' : env === 'local' ? 'bg-amber-500' : 'bg-blue-500'"
            ></span>
            <span x-text="env.toUpperCase()"></span>
          </span>
        </p>
      </div>
      <div class="card card-bordered px-4 py-3">
        <p class="text-xs text-text-tertiary uppercase tracking-wide font-medium">{{ __('Laravel') }}</p>
        <p class="text-sm font-semibold text-text-primary mt-0.5">{{ app()->version() }}</p>
      </div>
      <div class="card card-bordered px-4 py-3">
        <p class="text-xs text-text-tertiary uppercase tracking-wide font-medium">{{ __('PHP') }}</p>
        <p class="text-sm font-semibold text-text-primary mt-0.5">{{ PHP_VERSION }}</p>
      </div>
      <div class="card card-bordered px-4 py-3">
        <p class="text-xs text-text-tertiary uppercase tracking-wide font-medium">{{ __('Debug') }}</p>
        <p class="text-sm font-semibold mt-0.5"
           :class="debug ? 'text-red-600' : 'text-green-600'"
           x-text="debug ? '{{ __('ON') }}' : '{{ __('OFF') }}'">
        </p>
      </div>
    </div>

    {{-- Health Status Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="health-cards">
      <template x-for="item in checks" :key="item.id">
        <div class="card card-bordered p-4" :class="{ 'ring-2 ring-red-500/20': item.status === 'error', 'ring-2 ring-green-500/20': item.status === 'active' }">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0" :class="item.bg">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" :class="item.iconColor">
                <template x-if="item.id === 'database'">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                </template>
                <template x-if="item.id === 'cache'">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </template>
                <template x-if="item.id === 'queue'">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </template>
                <template x-if="item.id === 'storage'">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </template>
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <p class="text-sm text-text-secondary" x-text="item.label"></p>
              <div class="flex items-center gap-2 mt-0.5">
                <template x-if="item.status === 'loading'">
                  <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                </template>
                <template x-if="item.status === 'active'">
                  <span class="w-2 h-2 rounded-full bg-green-500"></span>
                </template>
                <template x-if="item.status === 'error'">
                  <span class="w-2 h-2 rounded-full bg-red-500"></span>
                </template>
                <p class="font-semibold text-text-primary text-sm" x-text="item.statusText"></p>
              </div>
            </div>
          </div>
        </div>
      </template>
    </div>

    {{-- Response Time & Last Check --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-4 text-sm text-text-secondary">
        <span class="inline-flex items-center gap-1.5">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
          </svg>
          <span>{{ __('Response') }}: <strong class="text-text-primary" x-text="responseTime + 'ms'"></strong></span>
        </span>
        <span class="w-px h-4 bg-border"></span>
        <span class="inline-flex items-center gap-1.5">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <span>{{ __('Last check') }}: <strong class="text-text-primary" x-text="lastChecked"></strong></span>
        </span>
      </div>
      <div class="flex items-center gap-3">
        <label class="inline-flex items-center gap-2 text-sm cursor-pointer select-none">
          <input type="checkbox" x-model="autoRefresh"
                 class="w-4 h-4 rounded border-border text-deep-green-600 focus:ring-deep-green-500">
          <span class="text-xs text-text-secondary">{{ __('Auto refresh (30s)') }}</span>
        </label>
        <button @click="checkHealth()" class="btn btn-secondary btn-sm" :disabled="loading">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
               :class="{ 'animate-spin': loading }">
            <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
          </svg>
          <span x-text="loading ? '{{ __('Checking...') }}' : '{{ __('Refresh') }}'"></span>
        </button>
      </div>
    </div>

    {{-- Detailed Sections --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      {{-- Queue Monitor --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50 flex items-center justify-between">
          <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Queue Monitor') }}</h3>
          <span class="text-xs px-1.5 py-0.5 rounded-full font-medium" :class="queueHealthy ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="queueHealthy ? '{{ __('Active') }}' : '{{ __('Error') }}'"></span>
        </div>
        <div class="px-5 py-4 space-y-4">
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Driver') }}</span>
            <span class="font-medium text-text-primary" x-text="queueDriver || '{{ __('N/A') }}'"></span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Failed Jobs') }}</span>
            <span class="font-medium" :class="queueFailed > 0 ? 'text-red-600' : 'text-text-primary'" x-text="queueFailed ?? 0"></span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Last Processed') }}</span>
            <span class="font-medium text-text-primary" x-text="queueLast ?? '{{ __('N/A') }}'"></span>
          </div>
        </div>
      </div>

      {{-- Schedule Monitor --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50 flex items-center justify-between">
          <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Schedule Monitor') }}</h3>
          <span class="text-xs px-1.5 py-0.5 rounded-full font-medium" :class="scheduleHealthy ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'" x-text="scheduleHealthy ? '{{ __('Running') }}' : '{{ __('Stale') }}'"></span>
        </div>
        <div class="px-5 py-4 space-y-4">
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Status') }}</span>
            <span class="font-medium" :class="scheduleHealthy ? 'text-green-600' : 'text-amber-600'" x-text="scheduleHealthy ? '{{ __('Healthy') }}' : '{{ __('Not running') }}'"></span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Last Run') }}</span>
            <span class="font-medium text-text-primary" x-text="scheduleLast ?? '{{ __('Never') }}'"></span>
          </div>
          <div x-show="scheduleMessage" class="text-xs text-text-tertiary" x-text="scheduleMessage"></div>
          <div class="pt-1">
            <p class="text-xs text-text-tertiary leading-relaxed">
              {{ __('The scheduler should run every minute via a cron job:') }}
              <code class="block mt-1.5 px-2.5 py-1.5 bg-neutral-50 rounded text-xs font-mono border border-border">* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1</code>
            </p>
          </div>
        </div>
      </div>

      {{-- Storage Usage --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50">
          <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('Storage Usage') }}</h3>
        </div>
        <div class="px-5 py-4 space-y-5">
          <div>
            <div class="flex justify-between text-sm mb-1.5">
              <span class="text-text-secondary">{{ __('Public Disk') }}</span>
              <span class="font-medium text-text-primary" x-text="storagePublic"></span>
            </div>
            <div class="w-full h-2 bg-neutral-100 rounded-full overflow-hidden">
              <div class="h-full rounded-full transition-all duration-500" :style="'width: ' + storagePublicPct + '%'" :class="storagePublicPct > 80 ? 'bg-red-500' : storagePublicPct > 50 ? 'bg-amber-500' : 'bg-green-500'"></div>
            </div>
          </div>
          <div>
            <div class="flex justify-between text-sm mb-1.5">
              <span class="text-text-secondary">{{ __('Local Disk') }}</span>
              <span class="font-medium text-text-primary" x-text="storageLocal"></span>
            </div>
            <div class="w-full h-2 bg-neutral-100 rounded-full overflow-hidden">
              <div class="h-full rounded-full transition-all duration-500" :style="'width: ' + storageLocalPct + '%'" :class="storageLocalPct > 80 ? 'bg-red-500' : storageLocalPct > 50 ? 'bg-amber-500' : 'bg-green-500'"></div>
            </div>
          </div>
          <div class="flex justify-between text-sm pt-2 border-t border-border">
            <span class="text-text-secondary">{{ __('Upload Files Count') }}</span>
            <span class="font-medium text-text-primary" x-text="uploadCount ?? '—'"></span>
          </div>
        </div>
      </div>

      {{-- System Info --}}
      <div class="card card-bordered overflow-hidden">
        <div class="px-5 py-3.5 border-b border-border bg-neutral-50/50">
          <h3 class="text-xs font-bold text-text-primary uppercase tracking-wider">{{ __('System Information') }}</h3>
        </div>
        <div class="px-5 py-4 space-y-3">
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Application Name') }}</span>
            <span class="font-medium text-text-primary">{{ config('app.name') }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Application URL') }}</span>
            <span class="font-medium text-text-primary text-right max-w-[60%] truncate">{{ config('app.url') }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Timezone') }}</span>
            <span class="font-medium text-text-primary">{{ config('app.timezone') }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Cache Driver') }}</span>
            <span class="font-medium text-text-primary">{{ config('cache.default') }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Session Driver') }}</span>
            <span class="font-medium text-text-primary">{{ config('session.driver') }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-text-secondary">{{ __('Queue Driver') }}</span>
            <span class="font-medium text-text-primary">{{ config('queue.default') }}</span>
          </div>
          <div class="flex justify-between text-sm pt-2 border-t border-border">
            <span class="text-text-secondary">{{ __('Overall Status') }}</span>
            <span class="font-medium inline-flex items-center gap-1.5" id="overall-status">
              <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
              <span>{{ __('Checking...') }}</span>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  @push('admin-scripts')
    <script>
      function systemStatus() {
        return {
          loading: false,
          autoRefresh: false,
          refreshTimer: null,
          env: '{{ app()->environment() }}',
          debug: {{ config('app.debug') ? 'true' : 'false' }},
          responseTime: 0,
          lastChecked: '—',
          queueDriver: null,
          queueFailed: 0,
          queueLast: null,
          queueHealthy: false,
          scheduleHealthy: false,
          scheduleLast: null,
          scheduleMessage: null,
          storagePublic: '—',
          storagePublicPct: 0,
          storageLocal: '—',
          storageLocalPct: 0,
          uploadCount: null,

          checks: [
            { id: 'database', label: '{{ __('Database') }}', status: 'loading', statusText: '{{ __('Checking...') }}', bg: 'bg-blue-100', iconColor: 'text-blue-600' },
            { id: 'cache', label: '{{ __('Cache') }}', status: 'loading', statusText: '{{ __('Checking...') }}', bg: 'bg-green-100', iconColor: 'text-green-600' },
            { id: 'queue', label: '{{ __('Queue') }}', status: 'loading', statusText: '{{ __('Checking...') }}', bg: 'bg-purple-100', iconColor: 'text-purple-600' },
            { id: 'storage', label: '{{ __('Storage') }}', status: 'loading', statusText: '{{ __('Checking...') }}', bg: 'bg-orange-100', iconColor: 'text-orange-600' },
          ],

          init() {
            this.checkHealth();
            if (this.autoRefresh) this.startAutoRefresh();
            this.$watch('autoRefresh', val => {
              if (val) this.startAutoRefresh();
              else this.stopAutoRefresh();
            });
          },

          startAutoRefresh() {
            this.stopAutoRefresh();
            this.refreshTimer = setInterval(() => this.checkHealth(), 30000);
          },

          stopAutoRefresh() {
            if (this.refreshTimer) {
              clearInterval(this.refreshTimer);
              this.refreshTimer = null;
            }
          },

          async checkHealth() {
            this.loading = true;
            const start = performance.now();

            try {
              const res = await fetch('/api/health', { headers: { 'Accept': 'application/json' } });
              const data = await res.json();

              this.responseTime = Math.round(data.duration_ms ?? (performance.now() - start));
              this.lastChecked = new Date().toLocaleTimeString();

              const checks = data.checks || {};

              // Database
              this.updateCheck('database', checks.database?.healthy ?? false, checks.database?.message ?? '{{ __('Error') }}');

              // Cache
              this.updateCheck('cache', checks.cache?.healthy ?? false, checks.cache?.message ?? '{{ __('Error') }}');

              // Queue
              const q = checks.queue || {};
              this.queueHealthy = q.healthy ?? false;
              this.queueDriver = q.connection ?? '—';
              this.queueFailed = q.failed_jobs ?? 0;
              this.updateCheck('queue', q.healthy ?? false, q.healthy ? (q.connection ?? '{{ __('Active') }}') : '{{ __('Error') }}');

              // Storage
              this.updateCheck('storage', checks.storage?.healthy ?? false, checks.storage?.message ?? '{{ __('Error') }}');

              // Schedule
              const s = checks.schedule || {};
              this.scheduleHealthy = s.healthy ?? false;
              this.scheduleLast = s.last_run ? new Date(s.last_run).toLocaleString() : null;
              this.scheduleMessage = s.message ?? null;

              // Storage details from a secondary call
              this.fetchStorageDetails();

              // Overall status
              const allHealthy = Object.values(checks).every(c => c.healthy);
              document.getElementById('overall-status').innerHTML = allHealthy
                ? '<span class="text-green-600 font-semibold">✓ {{ __('Healthy') }}</span>'
                : '<span class="text-red-600 font-semibold">✗ {{ __('Degraded') }}</span>';

            } catch (e) {
              this.checks.forEach(c => {
                c.status = 'error';
                c.statusText = '{{ __('Connection Failed') }}';
              });
              document.getElementById('overall-status').innerHTML = '<span class="text-red-600 font-semibold">✗ {{ __('Unreachable') }}</span>';
            } finally {
              this.loading = false;
            }
          },

          updateCheck(id, healthy, message) {
            const check = this.checks.find(c => c.id === id);
            if (check) {
              check.status = healthy ? 'active' : 'error';
              check.statusText = healthy ? ('✓ ' + message) : ('✗ ' + message);
            }
          },

          async fetchStorageDetails() {
            try {
              const res = await fetch('{{ route('admin.system.storage') }}', { headers: { 'Accept': 'application/json' } });
              const data = await res.json();
              this.storagePublic = data.public?.used ?? '—';
              this.storagePublicPct = data.public?.percent ?? 0;
              this.storageLocal = data.local?.used ?? '—';
              this.storageLocalPct = data.local?.percent ?? 0;
              this.uploadCount = data.upload_count ?? null;
            } catch {
              // silent
            }
          },
        };
      }
    </script>
  @endpush
@endsection
