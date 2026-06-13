@props([
    'status' => 'draft', // draft, pending, approved, published, rejected
    'size' => 'sm', // sm, md, lg
])

@php
    $config = match($status) {
        'published' => [
            'badge' => 'badge-success',
            'label' => 'প্রকাশিত',
            'dot' => true,
        ],
        'approved' => [
            'badge' => 'badge-success',
            'label' => 'অনুমোদিত',
            'dot' => true,
        ],
        'pending' => [
            'badge' => 'badge-warning',
            'label' => 'বিচারাধীন',
            'dot' => true,
        ],
        'rejected' => [
            'badge' => 'badge-error',
            'label' => 'প্রত্যাখ্যাত',
            'dot' => true,
        ],
        default => [
            'badge' => 'badge-neutral',
            'label' => 'খসড়া',
            'dot' => false,
        ],
    };

    $sizeClass = match($size) {
        'lg' => 'badge-lg',
        'md' => '',
        default => 'badge-sm',
    };
@endphp

<span class="badge {{ $config['badge'] }} {{ $sizeClass }}">
    @if($config['dot'])
        <span class="badge-dot"></span>
    @endif
    {{ $config['label'] }}
</span>
