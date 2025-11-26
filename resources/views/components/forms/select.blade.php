@props([
    'label' => null,
    'name',
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'required' => false,
    'id' => null,
])

@php
    $id = $id ?? $name;
    $classes = 'form-control form-control-sm select2';

    if ($errors->has($name)) {
        $classes .= ' is-invalid';
    }
@endphp

@once
    @push('styles')
        <style>
            /* Ajuste fino do Select2 para bater com .form-control-sm */
            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single {
                height: calc(1.5em + .5rem + 2px) !important;
                /* mesma altura do .form-control-sm */
                padding: 0 .75rem;
                font-size: .875rem;
                display: flex;
                align-items: center;
                /* centraliza o conteúdo verticalmente */
                position: relative;
                /* base pro absolute do arrow/clear */
            }

            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
                padding-left: 0;
                padding-right: 1.8rem;
                /* espaço pro arrow e pro X */
                line-height: 1.5;
            }

            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
                position: absolute;
                top: 50%;
                right: .85rem;
                transform: translateY(-50%);
                height: auto;
            }

            /* 🔹 Ajusta o X (clear) */
            .te-select-wrapper .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear {
                position: absolute;
                top: 50%;
                right: 2.2rem;
                /* fica antes da setinha */
                transform: translateY(-50%);
                margin: 0;
                padding: 0;
                float: none;
                /* remove float padrão do tema */
            }
        </style>
    @endpush
@endonce



<div class="mb-3 te-select-wrapper">
    @if ($label)
        <label for="{{ $id }}" class="form-label small fw-semibold mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <select name="{{ $name }}" id="{{ $id }}" data-placeholder="{{ $placeholder }}"
        data-allow-clear="true" {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        @if ($placeholder)
            <option value=""></option>
        @endif

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ (string) $selected === (string) $value ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
