@props([
    'status' => 'draft',
    'size' => 'md',
])

@php
$sizeClass = match($size) {
    'sm' => 'badge-sm',
    'lg' => 'badge-lg',
    default => '',
};

$class = match($status) {
    'draft' => 'badge-neutral',
    'pending' => 'badge-warning',
    'approved' => 'badge-success',
    'published' => 'badge-success',
    'rejected' => 'badge-error',
    'online' => 'badge-info',
    'offline' => 'badge-neutral',
    'cancelled' => 'badge-error',
    'featured' => 'badge-gold',
    'registered' => 'badge-success',
    'attended' => 'badge-primary',
    default => 'badge-neutral',
};

$label = match($status) {
    'draft' => __('Drafts'),
    'pending' => __('Awaiting'),
    'approved' => __('Approved'),
    'published' => __('Published'),
    'rejected' => __('Rejected'),
    'online' => __('Online'),
    'offline' => __('Offline'),
    'cancelled' => __('Cancel'),
    'featured' => __('Featured'),
    'registered' => __('Registered'),
    'attended' => __('Attended'),
    default => $status,
};
@endphp

<span class="badge {{ $class }} {{ $sizeClass }}">{{ $label }}</span>