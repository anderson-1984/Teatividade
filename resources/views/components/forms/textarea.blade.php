@props([
    'label' => null,
    'name',
    'rows' => 3,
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

    <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => $classes]) }}>{{ old($name, $value) }}</textarea>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if ($hint)
        <small class="form-text text-muted">{{ $hint }}</small>
    @endif
</div>
