@props([
    'label' => null,
    'name',
    'type' => 'text',
    'required' => false,
    'value' => null,
    'placeholder' => null,
    'hint' => null,
    'id' => null,
])

@php
    $id = $id ?? $name;
    $classes = 'form-control form-control-sm';

    if ($errors->has($name)) {
        $classes .= ' is-invalid';
    }
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label small fw-semibold mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
        placeholder="{{ $placeholder }}" {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => $classes]) }}>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if ($hint)
        <small class="form-text text-muted">{{ $hint }}</small>
    @endif
</div>
