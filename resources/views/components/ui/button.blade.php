@props([
    'type' => 'button', // submit, button
    'variant' => 'primary', // primary, outline, danger, light...
    'icon' => null, // classe do ícone FontAwesome
    'block' => false, // true = w-100
    'href' => null, // se tiver href vira <a>, senão <button>
    'size' => 'md', // NOVO: sm, md, lg
])

@php
    $tag = $href ? 'a' : 'button';

    $baseClasses = 'te-btn d-inline-flex align-items-center justify-content-center';

    if ($block) {
        $baseClasses .= ' w-100';
    }

    // tamanho (NOVO)
    switch ($size) {
        case 'sm':
            $baseClasses .= ' te-btn-sm';
            break;
        case 'lg':
            $baseClasses .= ' te-btn-lg';
            break;
        default:
            $baseClasses .= ' te-btn-md';
            break;
    }

    // variantes
    switch ($variant) {
        case 'outline':
            $baseClasses .= ' te-btn-outline';
            break;
        case 'danger':
            $baseClasses .= ' te-btn-danger';
            break;
        case 'light':
            $baseClasses .= ' te-btn-light';
            break;
        default:
            // primary
            $baseClasses .= ' te-btn-primary';
            break;
    }
@endphp

@once
    @push('styles')
        <style>
            /* Base do botão - estilo "moderno" */
            .te-btn {
                border-radius: .65rem;
                /* mais arredondado, estilo Tailwind */
                border: 1px solid transparent;
                font-weight: 500;
                display: inline-flex;
                gap: .35rem;
                /* "gap-2" do Tailwind */
                box-shadow: 0 4px 10px rgba(15, 23, 42, 0.10);
                /* shadow-theme-xs */
                transition:
                    background-color .15s ease,
                    border-color .15s ease,
                    box-shadow .15s ease,
                    color .15s ease,
                    transform .08s ease;
                text-decoration: none !important;
            }

            /* Tamanhos (NOVO) */
            .te-btn-sm {
                padding: .35rem .85rem;
                font-size: .75rem;
            }

            .te-btn-md {
                padding: .5rem 1.1rem;
                font-size: .875rem;
            }

            .te-btn-lg {
                padding: .7rem 1.35rem;
                font-size: .95rem;
            }

            .te-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18);
            }

            .te-btn:active {
                transform: translateY(0);
                box-shadow: 0 2px 4px rgba(15, 23, 42, 0.30);
            }

            /* Mantém uso das variáveis já existentes */
            .te-btn.te-btn-primary {
                background-color: var(--primary);
                border-color: var(--primary);
                color: #fff;
            }

            .te-btn.te-btn-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: #fff;
            }

            .te-btn.te-btn-outline {
                background-color: #fff;
                border-color: #d1d5db;
                color: #374151;
            }

            .te-btn.te-btn-outline:hover {
                background-color: #f3f4f6;
                border-color: #9ca3af;
                color: #111827;
            }

            .te-btn.te-btn-danger {
                background-color: #e11d48;
                border-color: #e11d48;
                color: #fff;
            }

            .te-btn.te-btn-danger:hover {
                background-color: #be123c;
                border-color: #be123c;
                color: #fff;
            }

            .te-btn.te-btn-light {
                background-color: #fff;
                border-color: #e5e7eb;
                color: #374151;
            }

            .te-btn.te-btn-light:hover {
                background-color: #f9fafb;
                border-color: #d1d5db;
                color: #111827;
            }

            /* Espaço entre botões quando usados lado a lado */
            .te-btn + .te-btn {
                margin-left: .6rem;
            }

            .te-btn i {
                font-size: .85rem;
            }

            .te-btn:focus {
                outline: none;
                box-shadow: 0 0 0 .15rem rgba(4, 148, 170, 0.25);
            }
        </style>
    @endpush
@endonce

<{{ $tag }}
    @if ($href) href="{{ $href }}" @else type="{{ $type }}" @endif
    {{ $attributes->merge(['class' => $baseClasses]) }}>
    @if ($icon)
        <i class="{{ $icon }}"></i>
    @endif
    <span>{{ $slot }}</span>
    </{{ $tag }}>
