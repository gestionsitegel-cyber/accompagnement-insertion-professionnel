
@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
    'size' => 'md',
    'disabled' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-dark',
        'secondary' => 'bg-primary-light text-primary-dark hover:bg-sky-100',
        'outline' => 'border border-border bg-white text-text hover:border-primary hover:text-primary',
        'ghost' => 'bg-transparent text-text hover:bg-background',
    ];

    $sizes = [
        'sm' => 'px-3 py-2 text-sm',
        'md' => 'px-5 py-3 text-sm',
        'lg' => 'px-6 py-3.5 text-base',
    ];

    $variantClasses = $variants[$variant] ?? $variants['primary'];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];

    $classes = "$baseClasses $variantClasses $sizeClasses";

    if ($disabled) {
        $classes .= ' cursor-not-allowed opacity-50';
    }
@endphp

@if ($href && !$disabled)
    <a
        href="{{ $href }}"
        {{ $attributes->class([$classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($disabled)
        {{ $attributes->class([$classes]) }}
    >
        {{ $slot }}
    </button>
@endif
