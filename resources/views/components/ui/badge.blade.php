@props([
    'variant' => 'primary', // primary, success, warning, danger, secondary, info, light
    'icon' => null, // ex: 'fas fa-check-circle'
    'size' => 'md', // sm, md, lg
])

@php
    $baseClasses = 'te-badge d-inline-flex align-items-center justify-content-center';

    // tamanho
    switch ($size) {
        case 'sm':
            $baseClasses .= ' te-badge-sm';
            break;
        case 'lg':
            $baseClasses .= ' te-badge-lg';
            break;
        default:
            $baseClasses .= ' te-badge-md';
            break;
    }

    // variante
    $baseClasses .= ' te-badge-' . $variant;
@endphp

@once
    @push('styles')
        <style>
            .te-badge {
                border-radius: 999px;
                /* pill */
                font-weight: 600;
                letter-spacing: .02em;
                gap: .35rem;
                text-transform: none;
                white-space: nowrap;
                padding: .25rem .75rem;
                font-size: .8rem;
            }

            .te-badge-sm {
                padding: .15rem .55rem;
                font-size: .7rem;
            }

            .te-badge-md {
                padding: .25rem .8rem;
                font-size: .8rem;
            }

            .te-badge-lg {
                padding: .4rem 1.1rem;
                font-size: .9rem;
            }

            .te-badge i {
                font-size: .9em;
            }

            /* cores (puxando a mesma pegada dos botões) */
            .te-badge-primary {
                background-color: var(--primary);
                color: #fff;
            }

            .te-badge-success {
                background-color: #22c55e;
                color: #fff;
            }

            .te-badge-danger {
                background-color: #ef4444;
                color: #fff;
            }

            .te-badge-warning {
                background-color: #f59e0b;
                color: #111827;
            }

            .te-badge-secondary {
                background-color: #6b7280;
                color: #f9fafb;
            }

            .te-badge-info {
                background-color: #0ea5e9;
                color: #f9fafb;
            }

            .te-badge-light {
                background-color: #f3f4f6;
                color: #374151;
            }
        </style>
    @endpush
@endonce

<span {{ $attributes->merge(['class' => $baseClasses]) }}>
    @if ($icon)
        <i class="{{ $icon }}"></i>
    @endif
    <span>{{ $slot }}</span>
</span>
