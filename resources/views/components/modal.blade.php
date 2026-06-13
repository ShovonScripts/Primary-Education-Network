@php
    $sizeClasses = match($size ?? 'md') {
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-xl',
        'xl' => 'max-w-2xl',
        default => 'max-w-lg',
    };
@endphp

<div 
    x-data="{ open: {{ $open ?? 'false' }} }"
    x-init="
        $watch('open', value => { if (!value) { $dispatch('modal-closed', { id: '{{ $id }}' }) } });
        if ({{ $open ?? 'false' }}) open = true;
    "
    @open-modal.window="if ($event.detail && $event.detail.id === '{{ $id }}') open = true"
    @close-modal.window="if ($event.detail && $event.detail.id === '{{ $id }}') open = false"
    @keydown.escape.window="open = false"
    {{ $attributes->except(['id', 'title', 'show', 'size', 'open']) }}
>
    {{-- Backdrop --}}
    <div 
        x-show="open" 
        x-cloak 
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm transition ease-out duration-200"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        aria-hidden="true"
    ></div>

    {{-- Dialog container --}}
    <div 
        x-show="open" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        x-transition
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $id }}-title"
    >
        {{-- Panel --}}
        <div 
            class="bg-[var(--color-surface)] rounded-xl shadow-xl w-full max-h-[90vh] overflow-y-auto {{ $sizeClasses }}"
            @click.stop
        >
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-[var(--color-border)]">
                <h3 id="{{ $id }}-title" class="text-lg font-semibold text-[var(--color-text-primary)]">
                    {{ $title }}
                </h3>
                <button 
                    type="button"
                    class="p-1.5 rounded-lg text-[var(--color-text-secondary)] hover:bg-[var(--color-surface-secondary)] hover:text-[var(--color-text-primary)] transition-colors"
                    @click="open = false"
                    aria-label="{{ __('Close') }}"
                >
                    <x-icon name="x" size="sm" />
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if(isset($footer))
                <div class="px-6 py-4 border-t border-[var(--color-border)] bg-[var(--color-surface-secondary)] rounded-b-xl">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>